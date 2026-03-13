<?php

namespace App\Domain\Wallet\Repositories;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function updateBalance(int $userId, float $amount): bool;
}
