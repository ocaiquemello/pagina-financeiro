<?php

namespace App\Domain\Wallet\DTOs;

use App\Domain\Wallet\ValueObjects\Amount;

readonly class TransferDTO
{
    public function __construct(
        public int $senderId,
        public int $receiverId,
        public Amount $amount
    ) {
    }
}
