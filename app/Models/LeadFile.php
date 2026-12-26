<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadFile extends Model
{
    /** Private: nothing on this disk has a web address. */
    public const DISK = 'local';

    public const CATEGORIES = ['Requirements', 'Design Files', 'References', 'Contracts', 'Screenshots', 'Other'];

    protected $fillable = [
        'lead_id',
        'original_name',
        'file_path',
        'file_type',
        'file_size',
        'category',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
