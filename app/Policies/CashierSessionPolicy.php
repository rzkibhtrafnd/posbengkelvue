<?php

namespace App\Policies;

use App\Enums\CashierSessionStatus;
use App\Enums\UserRole;
use App\Models\CashierSession;
use App\Models\User;

class CashierSessionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::KASIR], true);
    }

    public function view(User $user, CashierSession $session): bool
    {
        return $user->role === UserRole::ADMIN
            || ($user->role === UserRole::KASIR && (int) $session->user_id === (int) $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::KASIR;
    }

    public function update(User $user, CashierSession $session): bool
    {
        return $user->role === UserRole::KASIR
            && (int) $session->user_id === (int) $user->id
            && $session->status === CashierSessionStatus::OPEN;
    }
}
