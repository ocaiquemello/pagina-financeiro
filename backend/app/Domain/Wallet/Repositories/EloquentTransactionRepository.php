<?php

namespace App\Domain\Wallet\Repositories;

use App\Domain\Wallet\Models\Transaction;
use Illuminate\Support\Collection;

class EloquentTransactionRepository implements TransactionRepositoryInterface
{
    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function findById(int $id): ?Transaction
    {
        return Transaction::find($id);
    }

    public function getUserTransactions(int $userId): Collection
    {
        return Transaction::where('user_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->latest()
            ->get();
    }

    public function updateStatus(int $transactionId, string $status): bool
    {
        return (bool) Transaction::where('id', $transactionId)->update(['status' => $status]);
    }
}
