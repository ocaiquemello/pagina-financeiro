<?php

namespace App\Providers;

use App\Domain\Wallet\Models\Transaction;
use App\Domain\Wallet\Observers\TransactionObserver;
use App\Domain\Wallet\Repositories\EloquentTransactionRepository;
use App\Domain\Wallet\Repositories\EloquentUserRepository;
use App\Domain\Wallet\Repositories\TransactionRepositoryInterface;
use App\Domain\Wallet\Repositories\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class WalletServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            TransactionRepositoryInterface::class,
            EloquentTransactionRepository::class
        );

        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Transaction::observe(TransactionObserver::class);
    }
}
