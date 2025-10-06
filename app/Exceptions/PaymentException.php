<?php

namespace App\Exceptions;

use Exception;

class PaymentException extends Exception
{
    public static function userIsNotActive(): self
    {
        return new self(__('User Is Not Active.'));
    }
}
