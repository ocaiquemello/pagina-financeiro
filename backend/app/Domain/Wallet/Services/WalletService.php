<?php

namespace App\Domain\Wallet\Services;

use App\Domain\Wallet\DTOs\DepositDTO;
use App\Domain\Wallet\DTOs\TransferDTO;
use App\Domain\Wallet\Exceptions\InsufficientFundsException;
use App\Domain\Wallet\Exceptions\InvalidTransactionException;
use App\Domain\Wallet\Models\Transaction;
use App\Domain\Wallet\Repositories\TransactionRepositoryInterface;
use App\Domain\Wallet\Repositories\UserRepositoryInterface;
use App\Domain\Wallet\ValueObjects\Amount;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    public function deposit(DepositDTO $dto): Transaction
    {
        if ($dto->amount->isNegative() || $dto->amount->isZero()) {
            throw new InvalidTransactionException('O valor do depósito deve ser positivo.');
        }

        return DB::transaction(function () use ($dto): Transaction {
            $transaction = $this->transactionRepository->create([
                'user_id' => $dto->userId,
                'type' => 'deposit',
                'amount' => $dto->amount->getValue(),
                'status' => 'completed',
            ]);

            $this->userRepository->updateBalance($dto->userId, $dto->amount->getValue());

            return $transaction;
        });
    }

    public function transfer(TransferDTO $dto): Transaction
    {
        if ($dto->amount->isNegative() || $dto->amount->isZero()) {
            throw new InvalidTransactionException('O valor da transferência deve ser positivo.');
        }

        if ($dto->senderId === $dto->receiverId) {
            throw new InvalidTransactionException('Não é possível transferir para você mesmo.');
        }

        return DB::transaction(function () use ($dto): Transaction {
            $sender = $this->userRepository->findById($dto->senderId);

            $senderBalance = Amount::fromFloat((float) $sender->balance);

            if ($senderBalance->getValue() < $dto->amount->getValue()) {
                throw new InsufficientFundsException();
            }

            $transaction = $this->transactionRepository->create([
                'user_id' => $dto->senderId,
                'receiver_id' => $dto->receiverId,
                'type' => 'transfer',
                'amount' => $dto->amount->getValue(),
                'status' => 'completed',
            ]);

            $this->userRepository->updateBalance($dto->senderId, -$dto->amount->getValue());
            $this->userRepository->updateBalance($dto->receiverId, $dto->amount->getValue());

            return $transaction;
        });
    }

    public function reverse(int $transactionId): Transaction
    {
        return DB::transaction(function () use ($transactionId): Transaction {
            $original = $this->transactionRepository->findById($transactionId);

            if (! $original || $original->status === 'reversed') {
                throw new InvalidTransactionException('Transação inválida ou já estornada.');
            }

            $amount = Amount::fromFloat((float) $original->amount);

            $reversal = $this->transactionRepository->create([
                'user_id' => $original->user_id,
                'receiver_id' => $original->receiver_id,
                'type' => 'reversal',
                'amount' => $amount->getValue(),
                'reversal_original_id' => $original->id,
                'status' => 'completed',
            ]);

            $this->transactionRepository->updateStatus($original->id, 'reversed');

            if ($original->type === 'deposit') {
                $this->userRepository->updateBalance($original->user_id, -$amount->getValue());
            } elseif ($original->type === 'transfer') {
                $this->userRepository->updateBalance($original->user_id, $amount->getValue());
                $this->userRepository->updateBalance($original->receiver_id, -$amount->getValue());
            }

            return $reversal;
        });
    }
}
