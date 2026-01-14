<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'barcode',
        'description',
        'status',
    ];

    /**
     * A product can have many certifications.
     */
    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class);
    }

    /**
     * Computed product status based on certifications.
     * Returns: verified | expired | unverified
     */
    public function getComputedStatusAttribute(): string
    {
        if ($this->certifications()
            ->where('status', 'active')
            ->whereDate('expires_at', '>=', now())
            ->exists()) {
            return 'verified';
        }

        if ($this->certifications()->exists()) {
            return 'expired';
        }

        return 'unverified';
    }
}