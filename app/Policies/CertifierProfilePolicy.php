<?php

namespace App\Policies;

use App\Models\CertifierProfile;
use App\Models\User;

class CertifierProfilePolicy
{
    /**
     * Admins can view all profiles.
     * Users can view their own.
     */
    public function view(User $user, CertifierProfile $profile): bool
    {
        return $user->role === 'admin'
            || $user->id === $profile->user_id;
    }

    /**
     * Only admins can approve certifiers.
     */
    public function approve(User $user, CertifierProfile $profile): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Only admins can revoke certifier status.
     */
    public function revoke(User $user, CertifierProfile $profile): bool
    {
        return $user->role === 'admin';
    }
}