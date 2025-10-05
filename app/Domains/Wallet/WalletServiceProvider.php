<?php

namespace App\Domains\Wallet;

use App\Domains\Wallet\Contracts\WalletRepositoryInterface;
use App\Domains\Wallet\Repositories\WalletRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class WalletServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(WalletRepositoryInterface::class, WalletRepository::class);
    }

    public function boot(): void
    {
        Route::prefix('api')
            ->middleware('api')
            ->group(__DIR__.'/routes/api.php');
    }
}
