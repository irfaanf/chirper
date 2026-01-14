<?php

namespace App\Policies;

use App\Models\Evidence;
use App\Models\User;

class EvidencePolicy
{
    /**
     * Anyone can view evidence (transparency).
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Evidence $evidence): bool
    {
        return true;
    }

    /**
     * Only certifiers can upload evidence.
     */
    public function create(User $user): bool
    {
        return $user->role === 'certifier'
            && $user->certifierProfile
            && $user->certifierProfile->approved_at !== null;
    }

    /**
     * Uploader or admin can delete.
     */
    public function delete(User $user, Evidence $evidence): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->id === $evidence->uploaded_by;
    }
}