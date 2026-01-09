<?php

namespace App\Policies;

use App\Models\Ranking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RankingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role->name === 'admin';
    }

    public function view(User $user, Ranking $ranking): bool
    {
        return $user->role->name === 'admin'
            || $ranking->participant->user_id === $user->id;
    }
}
