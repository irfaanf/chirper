<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificationBody extends Model
{
    protected $fillable = [
        'name',
        'country',
        'website_url',
        'contact_email',
        'is_recognised',
    ];

    protected $casts = [
        'is_recognised' => 'boolean',
    ];

    /**
     * A certification body can issue many certifications.
     */
    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class);
    }

    /**
     * Certification body has many certifiers (users linked via profiles)
     */
    public function certifierProfiles(): HasMany
    {
        return $this->hasMany(CertifierProfile::class);
    }
}