<?php

namespace App\Domains\Wallet;

use App\Domains\Wallet\Contracts\DailyLimitRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Domains\Wallet\Contracts\WalletTransactionRepositoryInterface;
use App\Domains\Wallet\Repositories\DailyLimitRepository;
use App\Domains\Wallet\Repositories\WalletRepository;
use App\Domains\Wallet\Repositories\WalletTransactionRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class WalletServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(WalletRepositoryInterface::class, WalletRepository::class);
        $this->app->bind(WalletTransactionRepositoryInterface::class, WalletTransactionRepository::class);
        $this->app->bind(DailyLimitRepositoryInterface::class, DailyLimitRepository::class);

        $this->mergeConfigFrom(__DIR__.'/config/wallet.php', 'wallet');
    }

    public function boot(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(__DIR__.'/routes/api.php');
    }
}
