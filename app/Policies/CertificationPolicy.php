<?php

namespace App\Policies;

use App\Models\Certification;
use App\Models\User;

class CertificationPolicy
{
    /**
     * Anyone can view certifications.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Certification $certification): bool
    {
        return true;
    }

    /**
     * Only approved certifiers can create certifications.
     */
    public function create(User $user): bool
    {
        return $user->role === 'certifier'
            && $user->certifierProfile
            && $user->certifierProfile->approved_at !== null;
    }

    /**
     * Certifier who created it OR admin can update.
     */
    public function update(User $user, Certification $certification): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->id === $certification->created_by;
    }

    /**
     * Only admins can revoke/delete certifications.
     */
    public function delete(User $user, Certification $certification): bool
    {
        return $user->role === 'admin';
    }
}