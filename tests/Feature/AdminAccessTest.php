<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN_ONLY = ['admin.leads.', 'admin.files.', 'admin.settings.', 'admin.users.'];

    public function test_every_admin_route_needs_a_login_and_the_right_role(): void
    {
        $names = collect(Route::getRoutes()->getRoutesByName())->filter(fn ($route, $name) => str_starts_with($name, 'admin.'));
        $this->assertGreaterThan(50, $names->count());

        foreach ($names as $name => $route) {
            $middleware = $route->gatherMiddleware();

            foreach (['auth', 'auth.session', 'active'] as $required) {
                $this->assertContains($required, $middleware, $name);
            }

            $adminOnly = str($name)->startsWith(self::ADMIN_ONLY);
            $this->assertSame($adminOnly, in_array('can:admin-only', $middleware, true), $name);
        }

        $this->get('/admin/team')->assertRedirect('/login');
        $this->patch('/admin/team/reorder', ['ids' => [1]])->assertRedirect('/login');
    }

    public function test_editor_manages_content_but_not_customer_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lead = Lead::create(['name' => 'Private Person', 'email' => 'p@example.com', 'message' => 'Hi']);
        $this->actingAs(User::factory()->create());

        foreach (['/admin/team', '/admin/services', '/admin/projects', '/admin/faqs', '/admin/blog/posts', '/admin/blog/categories', '/admin/testimonials'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('/admin/leads')->assertDontSee('/admin/users');
        }

        $this->get('/dashboard')->assertOk()->assertSee('Team members')->assertDontSee('Private Person');

        foreach (['/admin/leads', "/admin/leads/{$lead->id}", '/admin/leads/pipeline', '/admin/files', '/admin/settings', '/admin/users'] as $path) {
            $this->get($path)->assertForbidden();
        }

        $this->post('/admin/users', ['name' => 'X'])->assertForbidden();
        $this->put('/admin/settings', ['name' => 'X'])->assertForbidden();
    }

    public function test_admin_creates_a_working_login(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $data = ['name' => 'Nilesh', 'email' => 'nilesh@example.com', 'role' => 'editor', 'is_active' => '1',
            'password' => 'long-password', 'password_confirmation' => 'long-password'];

        $this->post('/admin/users', [...$data, 'password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $this->post('/admin/users', [...$data, 'role' => 'owner'])->assertSessionHasErrors('role');
        $this->post('/admin/users', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/users');
        $this->get('/admin/users')->assertOk()->assertSee('nilesh@example.com');

        $this->post('/logout');
        $this->post('/login', ['email' => 'nilesh@example.com', 'password' => 'long-password'])->assertRedirect('/dashboard');
        $this->assertFalse(auth()->user()->isAdmin());
    }

    public function test_there_is_always_an_active_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $data = ['name' => $admin->name, 'email' => $admin->email];

        $this->put("/admin/users/{$admin->id}", [...$data, 'role' => 'editor', 'is_active' => '1'])->assertSessionHasErrors('role');
        $this->put("/admin/users/{$admin->id}", [...$data, 'role' => 'admin', 'is_active' => '0'])->assertSessionHasErrors('role');
        $this->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->delete('/profile', ['password' => 'password'])->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->isLastActiveAdmin());

        $other = User::factory()->admin()->create();
        $this->assertFalse($admin->fresh()->isLastActiveAdmin());
        $this->delete("/admin/users/{$other->id}")->assertSessionHas('success');
        $this->assertModelMissing($other);
    }

    public function test_switching_a_user_off_ends_the_open_session(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk();

        $user->forceFill(['is_active' => false])->save();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_a_new_password_ends_other_sessions_but_not_your_own(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->get('/dashboard')->assertOk();

        $this->put('/password', ['current_password' => 'password', 'password' => 'my-new-password', 'password_confirmation' => 'my-new-password'])
            ->assertSessionHasNoErrors();
        $this->get('/dashboard')->assertOk();

        // The same change made by an admin, in another browser.
        User::find($user->id)->forceFill(['password' => Hash::make('set-by-an-admin')])->save();
        auth()->forgetGuards();

        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_search_and_local_times(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $lead = Lead::create(['name' => 'Asha', 'email' => 'asha@example.com', 'message' => 'Hi']);
        $lead->forceFill(['created_at' => '2026-12-26 09:18:00'])->save();

        $this->get('/admin/leads?search=asha')->assertOk()->assertSee('asha@example.com');
        $this->get("/admin/leads/{$lead->id}")->assertOk()->assertSee('Dec 26, 2026 at 02:48 PM');
    }
}
