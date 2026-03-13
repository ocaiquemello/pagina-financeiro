<?php

namespace App\Http\Controllers\Api;

use App\Domain\Wallet\DTOs\DepositDTO;
use App\Domain\Wallet\DTOs\TransferDTO;
use App\Domain\Wallet\Exceptions\WalletDomainException;
use App\Domain\Wallet\Repositories\TransactionRepositoryInterface;
use App\Domain\Wallet\Services\WalletService;
use App\Domain\Wallet\ValueObjects\Amount;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DepositRequest;
use App\Http\Requests\Api\TransferRequest;
use App\Http\Resources\TransactionResource;
use App\Models\User;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(
        private readonly WalletService $walletService,
        private readonly TransactionRepositoryInterface $transactionRepository
    ) {
    }

    public function balance(Request $request)
    {
        return response()->json([
            'balance' => $request->user()->balance,
        ]);
    }

    public function transactions(Request $request)
    {
        $transactions = $this->transactionRepository->getUserTransactions($request->user()->id);

        return TransactionResource::collection($transactions);
    }

    public function deposit(DepositRequest $request)
    {
        try {
            $dto = new DepositDTO(
                $request->user()->id,
                Amount::fromFloat((float) $request->amount)
            );

            $transaction = $this->walletService->deposit($dto);

            return (new TransactionResource($transaction))
                ->additional(['message' => 'Depósito realizado com sucesso.']);
        } catch (WalletDomainException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function transfer(TransferRequest $request)
    {
        try {
            $receiver = User::where('email', $request->receiver_email)->firstOrFail();

            $dto = new TransferDTO(
                $request->user()->id,
                $receiver->id,
                Amount::fromFloat((float) $request->amount)
            );

            $transaction = $this->walletService->transfer($dto);

            return (new TransactionResource($transaction))
                ->additional(['message' => 'Transferência realizada com sucesso.']);
        } catch (WalletDomainException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function reverse(int $id)
    {
        try {
            $reversal = $this->walletService->reverse($id);

            return (new TransactionResource($reversal))
                ->additional(['message' => 'Transação estornada com sucesso.']);
        } catch (WalletDomainException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
