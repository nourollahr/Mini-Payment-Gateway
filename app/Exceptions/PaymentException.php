<?php

namespace App\Exceptions;

use Exception;

class PaymentException extends Exception
{
    public static function userIsNotActive(): self
    {
        return new self(__('User Is Not Active.'));
    }

    public static function walletIsNotActive(): self
    {
        return new self(__('Wallet Is Not Active.'));
    }

    public static function invoiceIsOwnership(): self
    {
        return new self(__('Invoice Is Not Ownership this user.'));
    }
}
