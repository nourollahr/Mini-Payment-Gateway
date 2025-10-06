<?php

return [
    App\Providers\AppServiceProvider::class,
    App\SharedKernel\Providers\BaseServiceProvider::class,
    App\Domains\Account\AccountServiceProvider::class,
    App\Domains\Invoice\InvoiceServiceProvider::class,
    App\Domains\Wallet\WalletServiceProvider::class,
];
