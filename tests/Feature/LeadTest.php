<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Mail\LeadAssigned;
use App\Mail\NewLead;
use App\Mail\TestMessage;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

/** Enquiries, their emails and files, spam, lead management, scheduled tasks and protection. */
class LeadTest extends TestCase
{
    use RefreshDatabase;

    private function enquiry(array $changes = []): array
    {
        return [
            'name' => 'Asha Verma', 'email' => 'asha@example.com', 'message' => 'Need a website',
            'confirm_details' => '', 'form_token' => Crypt::encryptString('form:'.now()->subMinute()->timestamp),
            ...$changes,
        ];
    }

    private function lead(array $changes = []): Lead
    {
        return tap((new Lead)->forceFill(['name' => 'Asha', 'email' => 'asha@example.com', 'message' => 'Hi', ...$changes]))->save();
    }

    private function admin(string $name = 'Prabhat'): User
    {
        return User::factory()->admin()->create(['name' => $name]);
    }

    public function test_an_enquiry_alerts_the_team_and_answers_the_customer(): void
    {
        Mail::fake();
        Setting::create(['key' => 'lead_emails', 'value' => 'one@example.com, two@example.com']);
        Setting::applyToConfig();

        $this->post('/contact/submit', $this->enquiry(['phone' => '98765']))->assertSessionHas('success');

        $lead = Lead::sole();
        Mail::assertSent(NewLead::class, fn (NewLead $mail) => $mail->hasTo('one@example.com') && $mail->hasTo('two@example.com')
            && $mail->hasReplyTo('asha@example.com') && $mail->hasSubject('New enquiry: Asha Verma'));
        Mail::assertSent(EnquiryReceived::class, fn (EnquiryReceived $mail) => $mail->hasTo('asha@example.com') && $mail->hasReplyTo(config('company.email')));
        $this->assertNotNull($lead->team_alerted_at);
        $this->assertNotNull($lead->customer_replied_at);
        $this->assertNull($lead->mail_retry_at);
    }

    public function test_emails_are_safe_to_read(): void
    {
        $lead = $this->lead(['name' => "<b>Win</b>\nBcc: x@example.com", 'message' => "<script>alert(1)</script>\nSecond line"]);

        $alert = new NewLead($lead);
        $alert->assertSeeInHtml('&lt;script&gt;', false)->assertDontSeeInHtml('<script>', false);
        $alert->assertSeeInHtml(route('admin.leads.show', $lead), false)->assertSeeInText('Second line');
        $this->assertStringNotContainsString("\n", $alert->envelope()->subject);

        // Anyone can enter a stranger's address, so nothing they typed may reach it.
        $reply = new EnquiryReceived($lead);
        $reply->assertDontSeeInHtml('Win')->assertDontSeeInHtml('Second line')->assertSeeInText('Hello,');
        (new EnquiryReceived($this->lead(['name' => 'आशा वर्मा'])))->assertSeeInHtml('Hello आशा,');
    }

    public function test_failed_emails_are_sent_again_without_repeating_the_ones_that_worked(): void
    {
        $sent = [];
        $broken = true;
        Mail::shouldReceive('to')->andReturnUsing(function ($to) use (&$sent, &$broken) {
            $mailer = \Mockery::mock();
            $mailer->shouldReceive('send')->andReturnUsing(function ($mail) use (&$sent, &$broken) {
                if ($broken && $mail instanceof NewLead) {
                    throw new RuntimeException('Mail server is down');
                }
                $sent[] = $mail::class;
            });

            return $mailer;
        });

        $this->post('/contact/submit', $this->enquiry())->assertSessionHas('success');
        $lead = Lead::sole();
        $this->assertSame([EnquiryReceived::class], $sent);
        $this->assertNull($lead->team_alerted_at);
        $this->assertSame(1, $lead->mail_attempts);
        $this->assertStringContainsString('tried again', $lead->mailStatus('team_alerted_at'));

        $this->artisan('leads:send-emails')->assertSuccessful();
        $this->assertSame(1, $lead->fresh()->mail_attempts, 'Not before the waiting time is over');

        $broken = false;
        $this->travel(2)->minutes();
        $this->artisan('leads:send-emails')->assertSuccessful();
        $this->artisan('leads:send-emails')->assertSuccessful();
        $this->assertSame([EnquiryReceived::class, NewLead::class], $sent);
        $this->assertNull($lead->fresh()->mail_retry_at);
    }

    public function test_it_gives_up_after_the_last_try_and_shows_it(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('Mail server is down'));
        $lead = $this->lead(['mail_retry_at' => now(), 'mail_attempts' => 7]);

        $this->artisan('leads:send-emails');

        $this->assertNull($lead->fresh()->mail_retry_at);
        $this->actingAs($this->admin())->get("/admin/leads/{$lead->id}")->assertSee('Could not be sent');
        $this->get('/admin/settings')->assertOk()->assertViewHas('unsentAlerts', 1);
    }

    public function test_one_confirmation_a_day_per_address(): void
    {
        Mail::fake();

        $this->post('/contact/submit', $this->enquiry());
        $this->post('/contact/submit', $this->enquiry(['message' => 'Another question']));
        // The same form sent twice is one lead.
        $this->post('/contact/submit', $this->enquiry(['message' => 'Another question']))->assertSessionHas('success');

        $this->assertSame(2, Lead::count());
        Mail::assertSent(NewLead::class, 2);
        Mail::assertSent(EnquiryReceived::class, 1);
    }

    public function test_spam_is_kept_apart_and_sends_nothing(): void
    {
        Mail::fake();

        $spam = [
            ['confirm_details' => 'https://buy.example'],
            ['form_token' => 'made-up'],
            ['form_token' => null],
            ['form_token' => Crypt::encryptString('form:'.now()->timestamp)],
            ['message' => 'Hello [url=https://x.example]cheap[/url]'],
            ['message' => str_repeat('https://x.example ', 6)],
        ];

        foreach ($spam as $i => $changes) {
            $this->post('/contact/submit', $this->enquiry(['email' => "s{$i}@example.com", ...$changes]))->assertSessionHas('success');
        }

        $this->assertSame(count($spam), Lead::query()->spam()->count());
        Mail::assertNothingSent();

        $lead = Lead::first();
        $this->actingAs($this->admin());
        $this->get('/admin/leads')->assertOk()->assertDontSee('s0@example.com')->assertSee('Spam (6)');
        $this->get('/admin/leads/pipeline')->assertOk()->assertDontSee('Asha');
        $this->get('/dashboard')->assertOk()->assertViewHas('totalLeads', 0);
        $this->get('/admin/leads?spam=1')->assertOk()->assertSee('s0@example.com');
        $this->get("/admin/leads/{$lead->id}")->assertSee('This is a real customer');

        $this->patch("/admin/leads/{$lead->id}/spam", ['is_spam' => '0'])->assertSessionHas('success');
        $this->get('/admin/leads')->assertSee('s0@example.com');
        $this->patch("/admin/leads/{$lead->id}/spam", ['is_spam' => '1']);
        $this->assertSame('Marked by Prabhat', $lead->fresh()->spam_reason);
    }

    public function test_a_corrected_form_is_not_taken_for_spam(): void
    {
        $data = $this->enquiry(['email' => 'wrong']);
        $this->from('/contact')->post('/contact/submit', $data)->assertSessionHasErrors('email');
        $this->get('/contact')->assertSee('value="'.$data['form_token'].'"', false);

        foreach (['/', '/contact', '/project-estimator'] as $page) {
            $this->get($page)->assertSee('name="form_token"', false)->assertSee('name="confirm_details"', false);
        }
    }

    public function test_bad_input_is_refused(): void
    {
        $this->post('/contact/submit', $this->enquiry(['name' => 'Visit www.spam.example']))->assertSessionHasErrors('name');
        $this->post('/contact/submit', $this->enquiry(['message' => str_repeat('a', 5001)]))->assertSessionHasErrors('message');
        $this->post('/contact/submit', $this->enquiry(['message' => ['a']]))->assertSessionHasErrors('message');
        $this->post('/contact/submit', $this->enquiry(['file' => UploadedFile::fake()->create('run.php', 5, 'application/x-php')]))->assertSessionHasErrors('file');
        $this->post('/contact/submit', $this->enquiry(['file' => UploadedFile::fake()->create('big.pdf', 10241, 'application/pdf')]))->assertSessionHasErrors('file');
        $this->assertSame(0, Lead::count());
    }

    public function test_repeated_submissions_are_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/contact/submit', $this->enquiry(['message' => "Message {$i}"]))->assertSessionHasNoErrors();
        }

        $this->from('/contact')->followingRedirects()->post('/contact/submit', $this->enquiry(['message' => 'One too many']))
            ->assertOk()->assertSee('Please wait a few minutes')->assertSee('One too many');
        $this->assertSame(10, Lead::count());

        $this->travel(11)->minutes();
        $this->post('/contact/submit', $this->enquiry(['message' => 'Later']))->assertSessionHasNoErrors();
    }

    public function test_customer_files_are_private(): void
    {
        Storage::fake('public');
        Storage::fake('local');

        $this->post('/contact/submit', $this->enquiry(['file' => UploadedFile::fake()->create('plan.pdf', 5, 'application/pdf')]))->assertSessionHasNoErrors();

        $file = Lead::sole()->files()->sole();
        Storage::disk('local')->assertExists($file->file_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame('plan.pdf', $file->original_name);

        $url = "/admin/files/{$file->id}/download";
        $this->get($url)->assertRedirect('/login');
        $this->get('/storage/'.$file->file_path)->assertNotFound();
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs($this->admin())->get($url)->assertOk()->assertDownload('plan.pdf');
        $this->get('/admin/files?category=Contracts&search=Asha')->assertOk()->assertDontSee('plan.pdf');
        $this->get('/admin/files?search[]=x&category[]=x')->assertOk();
        $this->get('/admin/files?category=Other&search=Asha')->assertOk()->assertSee('plan.pdf');

        $this->delete("/admin/leads/{$file->lead_id}")->assertRedirect('/admin/leads');
        Storage::disk('local')->assertMissing($file->file_path);
        $this->assertDatabaseCount('lead_files', 0);
    }

    public function test_old_public_files_are_moved_to_private_storage(): void
    {
        Storage::fake('public');
        Storage::fake('local');
        Storage::disk('public')->put('leads/old.pdf', 'old file');
        $this->lead()->files()->createMany([
            ['original_name' => 'old.pdf', 'file_path' => 'leads/old.pdf'],
            ['original_name' => 'lost.pdf', 'file_path' => 'leads/lost.pdf'],
        ]);

        $migration = require database_path('migrations/2026_12_26_130100_move_lead_files_to_private_storage.php');
        $migration->up();
        $migration->up();

        $this->assertSame('old file', Storage::disk('local')->get('leads/old.pdf'));
        Storage::disk('public')->assertMissing('leads/old.pdf');
    }

    public function test_a_lead_is_assigned_to_an_admin(): void
    {
        Mail::fake();
        [$me, $sachin, $editor] = [$this->admin(), $this->admin('Sachin'), User::factory()->create()];
        $lead = $this->lead();
        $data = ['status' => 'New', 'priority' => 'Medium'];
        $this->actingAs($me);

        $this->patch("/admin/leads/{$lead->id}", [...$data, 'assigned_to' => $editor->id])->assertSessionHasErrors('assigned_to');
        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Discussion', 'priority' => 'Urgent'])->assertSessionHasErrors(['status', 'priority']);

        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Negotiation', 'priority' => 'High', 'assigned_to' => $sachin->id])->assertSessionHasNoErrors();
        Mail::assertSent(LeadAssigned::class, fn (LeadAssigned $mail) => $mail->hasTo($sachin->email));
        Mail::assertSentCount(1);
        $this->assertEqualsCanonicalizing(['Status Updated', 'Priority Updated', 'Lead Assigned'], $lead->timelines()->pluck('action')->all());
        $this->get("/admin/leads/{$lead->id}")->assertOk()->assertSee('Assigned to Sachin.');

        $this->get("/admin/leads?assigned={$sachin->id}")->assertSee('asha@example.com');
        $this->get('/admin/leads?assigned=me')->assertDontSee('asha@example.com');
        $this->get('/admin/leads?assigned=none')->assertDontSee('asha@example.com');
        $this->get('/admin/leads?search[]=x&assigned[]=1')->assertOk()->assertSee('asha@example.com');
        $this->get('/admin/leads/pipeline')->assertOk()->assertSee('Sachin');

        // Switched-off colleagues stay on their leads but get no new ones. Your own leads send no email.
        $sachin->forceFill(['is_active' => false])->save();
        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Won', 'priority' => 'High', 'assigned_to' => $sachin->id])->assertSessionHasNoErrors();
        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Won', 'priority' => 'High', 'assigned_to' => $me->id])->assertSessionHasNoErrors();
        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Won', 'priority' => 'High', 'assigned_to' => $sachin->id])->assertSessionHasErrors('assigned_to');
        $this->patch("/admin/leads/{$lead->id}", ['status' => 'Won', 'priority' => 'High', 'assigned_to' => ''])->assertSessionHasNoErrors();
        $this->assertNull($lead->fresh()->assigned_to);
        Mail::assertSentCount(1);
    }

    public function test_old_spam_is_deleted(): void
    {
        $old = $this->lead(['spam_reason' => 'x']);
        $real = $this->lead();
        $this->travel(31)->days();
        $new = $this->lead(['spam_reason' => 'x']);

        $this->artisan('leads:delete-old-spam')->assertSuccessful();

        $this->assertModelMissing($old);
        $this->assertModelExists($real);
        $this->assertModelExists($new);
    }

    public function test_scheduled_posts_appear_at_their_time(): void
    {
        $post = BlogPost::create(['title' => 'Later post', 'slug' => 'later-post', 'content' => 'Text', 'status' => 'Scheduled', 'published_at' => now()->addHour(),
            'blog_category_id' => BlogCategory::create(['name' => 'Tips', 'slug' => 'tips'])->id, 'author_id' => $this->admin()->id]);

        $this->artisan('blog:publish-scheduled');
        $this->get('/blog/later-post')->assertNotFound();
        $this->get('/blog')->assertDontSee('Later post');
        $this->assertSame('Scheduled', $post->fresh()->status);

        $this->travel(61)->minutes();
        $this->get('/blog/later-post')->assertOk();
        $this->get('/blog')->assertSee('Later post');
        $this->get('/sitemap.xml')->assertSee('later-post');

        $this->artisan('schedule:run')->assertSuccessful();
        $this->assertSame('Published', $post->fresh()->status);
        $this->assertNotNull(Cache::get('scheduler_ran_at'));
    }

    public function test_email_settings_and_test_email(): void
    {
        Mail::fake();
        $this->actingAs($this->admin());
        $settings = ['name' => 'X', 'tagline' => 'X', 'description' => 'X', 'email' => 'x@example.com', 'phone' => '+91 98765 43210', 'whatsapp' => '+91 98765 43210',
            'address' => ['locality' => 'Noida', 'country' => 'India', 'country_code' => 'IN']];

        $this->put('/admin/settings', [...$settings, 'lead_emails' => 'a@example.com, wrong'])->assertSessionHasErrors('lead_emails');
        $this->put('/admin/settings', [...$settings, 'lead_emails' => 'a@example.com;b@example.com'])->assertSessionHasNoErrors();
        $this->assertSame('a@example.com, b@example.com', Setting::firstWhere('key', 'lead_emails')->value);

        Setting::applyToConfig();
        $this->get('/admin/settings')->assertOk()->assertSee('Not running')->assertSee('b@example.com');
        $this->post('/admin/settings/test-email')->assertSessionHas('success');
        Mail::assertSent(TestMessage::class, fn (TestMessage $mail) => $mail->hasTo('b@example.com'));
        (new TestMessage)->assertSeeInHtml('Your website can send email');
    }

    public function test_without_a_mailbox_enquiries_are_kept_and_the_admin_is_warned(): void
    {
        $this->app['env'] = 'production';
        config(['mail.default' => 'log']);
        Mail::shouldReceive('to')->never();
        $lead = $this->lead(['mail_retry_at' => now()->subMinute()]);

        $this->artisan('leads:send-emails')->assertSuccessful();

        $this->assertSame(0, $lead->fresh()->mail_attempts);
        $this->actingAs($this->admin())->get('/admin/settings')->assertSee('No mailbox is connected yet');
        $this->from('/admin/settings')->withoutMiddleware(ValidateCsrfToken::class)
            ->post('/admin/settings/test-email')->assertSessionHas('error');
    }

    public function test_pages_have_security_headers(): void
    {
        foreach (['/', '/missing-page', '/robots.txt', '/login'] as $path) {
            $response = $this->get($path);
            $response->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('Referrer-Policy');
            $policy = $response->headers->get('Content-Security-Policy');
            $this->assertStringContainsString("script-src 'self' 'unsafe-eval';", $policy, $path);
        }

        $this->assertStringNotContainsString('no-store', $this->get('/')->headers->get('Cache-Control'));
        $this->actingAs($this->admin());

        foreach (['/dashboard', '/admin/leads', '/admin/settings', '/admin/users', '/admin/blog/posts', '/admin/testimonials', '/admin/files', '/profile'] as $path) {
            $response = $this->get($path)->assertOk();
            $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
            // The policy blocks these, so a button that uses one would silently stop working.
            $this->assertDoesNotMatchRegularExpression('/\son[a-z]+="|<script(?![^>]*(src=|ld\+json))/', $response->getContent(), $path);
        }
    }

    public function test_password_guessing_is_limited(): void
    {
        $user = User::factory()->create();
        $attempt = fn (string $email, string $password, string $ip) => $this->withServerVariables(['REMOTE_ADDR' => $ip])->post('/login', compact('email', 'password'));

        // One connection trying many accounts.
        for ($i = 0; $i < 30; $i++) {
            $attempt("user{$i}@example.com", 'wrong', '10.0.0.1');
        }
        $attempt($user->email, 'password', '10.0.0.1')->assertSessionHasErrors('email');
        $this->assertGuest();

        // Many connections trying one account.
        for ($i = 0; $i < 100; $i++) {
            $attempt('target@example.com', 'wrong', "10.1.0.{$i}");
        }
        $attempt('target@example.com', 'wrong', '10.2.0.1');
        $this->assertStringContainsString('Too many login attempts', session('errors')->first('email'));

        $attempt($user->email, 'password', '10.0.0.2')->assertRedirect('/dashboard');
    }

    public function test_password_reset_does_not_show_who_has_an_account(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $off = User::factory()->create();
        $off->forceFill(['is_active' => false])->save();

        $answers = array_map(fn (string $email) => $this->post('/forgot-password', compact('email'))->assertSessionHasNoErrors()->getSession()->get('status'),
            [$user->email, $off->email, 'nobody@example.com']);

        $this->assertCount(1, array_unique($answers));
        Notification::assertSentTo($user, ResetPassword::class);
        Notification::assertNothingSentTo($off);
    }

    public function test_reset_link_always_uses_our_own_address(): void
    {
        $this->app['env'] = 'production';
        config(['app.url' => 'https://apna.example']);
        $user = User::factory()->create();

        $this->assertStringStartsWith('https://apna.example/reset-password/abc?email=', (new ResetPassword('abc'))->toMail($user)->actionUrl);
    }
}
