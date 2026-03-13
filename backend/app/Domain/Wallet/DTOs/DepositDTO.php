<?php

namespace App\Domain\Wallet\DTOs;

use App\Domain\Wallet\ValueObjects\Amount;

readonly class DepositDTO
{
    public function __construct(
        public int $userId,
        public Amount $amount
    ) {
    }
}
