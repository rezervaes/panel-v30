<?php

namespace App\Support;

use App\Exceptions\DobleFactorException;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;

class DobleFactorVerifier
{
    public function verify(Request $request, User $user): void
    {
        $factor = $user->dobleFactor;
        if (! $factor) {
            return;
        }

        $digits = $request->input('secret');
        if ($digits === null) {
            throw new DobleFactorException;
        }

        if (! is_array($digits) || ! array_is_list($digits) || count($digits) !== 6) {
            throw new DobleFactorException('Introduce los seis dígitos del código.');
        }
        foreach ($digits as $digit) {
            if (! is_string($digit) || ! preg_match('/^[0-9]$/D', $digit)) {
                throw new DobleFactorException('Introduce los seis dígitos del código.');
            }
        }

        try {
            $secret = $factor->secret;
        } catch (DecryptException $exception) {
            // Legacy hashed secrets cannot be recovered; never bypass the challenge.
            throw new DobleFactorException('No se puede leer el doble factor. Contacta con soporte para recuperarlo.');
        }

        if (! app('pragmarx.google2fa')->verifyKey($secret, implode('', $digits))) {
            throw new DobleFactorException('El código no es válido o ha caducado.');
        }
    }
}
