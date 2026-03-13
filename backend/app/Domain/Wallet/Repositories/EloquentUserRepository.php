<?php

namespace App\Domain\Wallet\Repositories;

use App\Models\User;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function updateBalance(int $userId, float $amount): bool
    {
        $user = User::find($userId);
        if (! $user) {
            return false;
        }

        $user->balance += $amount;

        return $user->save();
    }
}
