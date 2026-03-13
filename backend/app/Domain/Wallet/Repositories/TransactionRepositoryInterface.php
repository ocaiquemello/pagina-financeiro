<?php

namespace App\Domain\Wallet\Repositories;

use App\Domain\Wallet\Models\Transaction;
use Illuminate\Support\Collection;

interface TransactionRepositoryInterface
{
    public function create(array $data): Transaction;

    public function findById(int $id): ?Transaction;

    public function getUserTransactions(int $userId): Collection;

    public function updateStatus(int $transactionId, string $status): bool;
}
