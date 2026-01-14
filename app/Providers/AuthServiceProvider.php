<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\CertifierProfile;
use App\Models\Certification;
use App\Models\Evidence;
use App\Models\Product;
use App\Policies\ActivityLogPolicy;
use App\Policies\CertifierProfilePolicy;
use App\Policies\CertificationPolicy;
use App\Policies\EvidencePolicy;
use App\Policies\ProductPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Product::class => ProductPolicy::class,
        Certification::class => CertificationPolicy::class,
        Evidence::class => EvidencePolicy::class,
        CertifierProfile::class => CertifierProfilePolicy::class,
        ActivityLog::class => ActivityLogPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}