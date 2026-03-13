<?php

namespace App\Domain\Wallet\Observers;

use App\Domain\Wallet\Models\AuditLog;
use App\Domain\Wallet\Models\Transaction;

class TransactionObserver
{
    public function created(Transaction $transaction): void
    {
        AuditLog::create([
            'user_id' => $transaction->user_id,
            'action' => 'transaction_created',
            'description' => "Transaction of type {$transaction->type} with amount {$transaction->amount} created.",
            'payload' => $transaction->toArray(),
        ]);
    }

    public function updated(Transaction $transaction): void
    {
        if ($transaction->isDirty('status') && $transaction->status === 'reversed') {
            AuditLog::create([
                'user_id' => $transaction->user_id,
                'action' => 'transaction_reversed',
                'description' => "Transaction {$transaction->id} was reversed.",
                'payload' => $transaction->toArray(),
            ]);
        }
    }
}
