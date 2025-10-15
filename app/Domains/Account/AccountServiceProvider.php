<?php

namespace App\Domains\Account;

use App\Domains\Account\Contracts\UserRepositoryInterface;
use App\Domains\Account\Repositories\UserRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }

    public function boot(): void
    {
        $this->loadJsonTranslationsFrom(__DIR__.'/lang');

        Route::prefix('api')
            ->middleware('api')
            ->group(__DIR__.'/routes/api.php');

        Route::middleware('web')
            ->group(__DIR__.'/routes/web.php');
    }
}
