<?php

namespace App\SharedKernel\Providers;

use Illuminate\Support\ServiceProvider;

class BaseServiceProvider extends ServiceProvider
{
    protected array $domains = [
        \App\SharedKernel\Contracts\Domains\AccountDomainInterface::class => \App\Domains\Account\Main::class,
        \App\SharedKernel\Contracts\Domains\InvoiceDomainInterface::class => \App\Domains\Invoice\Main::class,
        \App\SharedKernel\Contracts\Domains\WalletDomainInterface::class => \App\Domains\Wallet\Main::class,
    ];

    public function register(): void
    {
        parent::register();

        foreach ($this->domains as $domainContract => $domainMainEntry) {
            $this->app->singleton($domainContract, function ($app) use ($domainMainEntry) {
                return $app->make($domainMainEntry);
            });
        }
    }
}
