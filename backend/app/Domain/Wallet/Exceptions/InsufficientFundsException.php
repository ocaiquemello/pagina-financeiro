<?php

namespace App\Domain\Wallet\Exceptions;

class InsufficientFundsException extends WalletDomainException
{
    protected $message = 'Saldo insuficiente para realizar esta operação.';
}
