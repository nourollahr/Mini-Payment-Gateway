<?php

return [
    App\Domains\Account\AccountServiceProvider::class,
    App\Domains\Invoice\InvoiceServiceProvider::class,
    App\Domains\Wallet\WalletServiceProvider::class,
    App\Providers\AppServiceProvider::class,
    App\SharedKernel\Providers\BaseServiceProvider::class,
];
