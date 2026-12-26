<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    protected $attributes = ['status' => 'New'];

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
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function timelines()
    {
        return $this->hasMany(LeadTimeline::class)->latest();
    }

    public function files()
    {
        return $this->hasMany(LeadFile::class)->latest();
    }
}
