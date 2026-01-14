<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
    ];

    /**
     * Polymorphic relation to the entity being acted upon.
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * User who performed the action (nullable for system actions)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}