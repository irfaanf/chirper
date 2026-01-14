<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Certification extends Model
{
    protected $fillable = [
        'product_id',
        'certification_body_id',
        'certificate_number',
        'status',
        'issued_at',
        'expires_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
    ];

    /**
     * Certification belongs to a product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Certification belongs to a certification body.
     */
    public function certificationBody(): BelongsTo
    {
        return $this->belongsTo(CertificationBody::class);
    }

    /**
     * Certification has many pieces of evidence.
     */
    public function evidence(): HasMany
    {
        return $this->hasMany(Evidence::class);
    }

    /**
     * Certification creator (user).
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}