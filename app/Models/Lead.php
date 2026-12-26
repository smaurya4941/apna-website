<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'industry',
        'service_id',
        'project_type',
        'budget',
        'timeline',
        'message',
        'status',
        'priority',
        'source',
        'landing_page',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'assigned_to',
    ];

    public const STATUSES = ['New', 'Contacted', 'Discovery Scheduled', 'Proposal Sent', 'Negotiation', 'Won', 'Lost'];

    public const PRIORITIES = ['High', 'Medium', 'Low'];

    /** Days until a lead in the spam list is deleted. */
    public const SPAM_DAYS = 30;

    protected $attributes = ['status' => 'New', 'priority' => 'Medium', 'mail_attempts' => 0];

    protected function casts(): array
    {
        return [
            'team_alerted_at' => 'datetime',
            'customer_replied_at' => 'datetime',
            'mail_retry_at' => 'datetime',
            'mail_attempts' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // The database deletes the file records itself, so the files need their own step.
        static::deleting(fn (Lead $lead) => $lead->load('files'));
        static::deleted(fn (Lead $lead) => Storage::disk(LeadFile::DISK)->delete($lead->files->pluck('file_path')->all()));
    }

    #[Scope]
    protected function genuine(Builder $query): void
    {
        $query->whereNull('spam_reason');
    }

    #[Scope]
    protected function spam(Builder $query): void
    {
        $query->whereNotNull('spam_reason');
    }

    /** The filled-in details, for the lead page and the emails. @return array<string, string> */
    public function summary(): array
    {
        $campaign = implode(' / ', array_filter([$this->utm_source, $this->utm_medium, $this->utm_campaign]));

        return array_filter([
            'Email' => $this->email,
            'Phone' => $this->phone,
            'Business' => $this->company,
            'Industry' => $this->industry,
            'Service' => $this->project_type,
            'Budget' => $this->budget,
            'Timeline' => $this->timeline,
            'First page visited' => $this->landing_page,
            'Campaign' => $campaign,
            'Attached file' => $this->files->pluck('original_name')->join(', '),
        ], filled(...));
    }

    /** What happened to one of the two emails: "team_alerted_at" or "customer_replied_at". */
    public function mailStatus(string $column): string
    {
        return match (true) {
            $this->{$column} !== null => 'Sent '.$this->{$column}->forStaff()->format('d M Y, h:i A'),
            $this->mail_retry_at !== null => $this->mail_attempts > 0 ? 'Failed so far. It is tried again automatically.' : 'Waiting to be sent',
            $this->mail_attempts > 0 && $this->team_alerted_at === null => 'Could not be sent. Check the email settings.',
            default => 'Not sent',
        };
    }

    /** Adds a line to the history, with the person who is logged in. */
    public function record(string $action, ?string $description): void
    {
        $this->timelines()->create(['user_id' => Auth::id(), 'action' => $action, 'description' => $description]);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class)->latest()->latest('id');
    }

    public function timelines()
    {
        return $this->hasMany(LeadTimeline::class)->latest()->latest('id');
    }

    public function files()
    {
        return $this->hasMany(LeadFile::class)->latest();
    }
}
