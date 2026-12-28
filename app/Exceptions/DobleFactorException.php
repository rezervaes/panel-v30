<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class DobleFactorException extends RuntimeException
{
    public function __construct(string $message = 'Introduce el código de tu aplicación autenticadora.')
    {
        parent::__construct($message);
    }

    public function report(): bool
    {
        return true;
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'code' => 'two_factor_required',
            'errors' => ['secret' => [$this->getMessage()]],
        ], 422);
    }
}
