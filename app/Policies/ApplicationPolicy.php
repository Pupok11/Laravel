<?php

namespace App\Policies;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function review(User $user, Application $application): bool
    {
        return $user->role === 'client' && $application->user_id === $user->id
        && $application->status === ApplicationStatus::Completed && ! $application->review;
    }

    public function updateStatus(User $user, Application $application): bool
    {
        return $user->role === 'admin' || ($user->role === 'master' && $application->master_id === $user->id);
    }
}
