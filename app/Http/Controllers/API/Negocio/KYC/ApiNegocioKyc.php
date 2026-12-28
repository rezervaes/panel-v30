<?php

namespace App\Http\Controllers\API\Negocio\KYC;

use App\Exceptions\DiditException;
use App\Http\Controllers\Controller;
use App\Models\Negocios\Negocio;
use App\Services\DiditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiNegocioKyc extends Controller
{
    public function store(Negocio $negocio, Request $request, DiditService $didit): JsonResponse
    {
        abort_unless($negocio->usuario_id == $request->user()->getKey(), 404);

        $kyc = $negocio->verificacionesKyc()->make();
        $kyc->uuid = $kyc->newUniqueId();

        try {
            $kyc->didit_compilance = $didit->crearSesion($kyc->uuid, $negocio->uuid);
        } catch (DiditException $e) {
            return response()->json(['message' => $e->getMessage()], $e->configurationError ? 503 : 502);
        }

        $kyc->save();

        return response()->json(['data' => ['uuid' => $kyc->uuid, 'url' => $kyc->didit_compilance['url']]], 201);
    }
}
