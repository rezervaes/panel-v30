<?php

namespace App\Exceptions;

use RuntimeException;

class DiditException extends RuntimeException
{
    public function __construct(string $message, public readonly ?int $providerStatus = null, public readonly bool $configurationError = false)
    {
        parent::__construct($message);
    }
}
