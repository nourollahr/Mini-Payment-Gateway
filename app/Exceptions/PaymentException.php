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

    public static function invoiceIsNotOwnership(): self
    {
        return new self(__('Invoice Is Not Ownership this user.'));
    }

    public static function invoiceIsExpired(): self
    {
        return new self(__('Invoice Is Expired.'));
    }

    public static function insufficientBalance(): self
    {
        return new static('Insufficient wallet balance.');
    }

    public static function dailyLimitExceeded(): self
    {
        return new static('Daily spending limit exceeded.');
    }

    public static function verificationNotConfirmed(): self
    {
        return new static('Invoice has not been confirmed via two-step verification.');
    }
}
