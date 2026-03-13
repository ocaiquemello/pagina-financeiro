<?php

namespace App\Domain\Wallet\Events;

use App\Domain\Wallet\Models\Transaction;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransactionCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Transaction $transaction)
    {
    }
}
