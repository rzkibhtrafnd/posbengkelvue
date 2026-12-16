<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Transaction;
use App\Models\User;

class TransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::ADMIN, UserRole::KASIR], true);
    }

    public function view(User $user, Transaction $transaction): bool
    {
        return $user->role === UserRole::ADMIN
            || ($user->role === UserRole::KASIR && (int) $transaction->user_id === (int) $user->id);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Transaction $transaction): bool
    {
        return $user->role === UserRole::ADMIN;
    }

    public function delete(User $user, Transaction $transaction): bool
    {
        return $user->role === UserRole::ADMIN;
    }
}
