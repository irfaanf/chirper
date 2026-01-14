<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CertifierProfile extends Model
{
    protected $fillable = [
        'user_id',
        'certification_body_id',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    /**
     * Profile belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Profile belongs to a certification body.
     */
    public function certificationBody(): BelongsTo
    {
        return $this->belongsTo(CertificationBody::class);
    }
}