<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pagos\Bankouts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiBankouts extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'iban' => ['required', 'string'],
            'bic' => ['required', 'string'],
            'titular' => ['required', 'string'],
            'predeterminado' => ['nullable', 'boolean'],
        ]);

        $val['usuario_id'] = Auth::user()->id;

        Bankouts::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Bankouts $bankout, Request $request)
    {
        $val = $request->validate([
            'iban' => ['sometimes', 'string'],
            'bic' => ['sometimes', 'string'],
            'titular' => ['sometimes', 'string'],
            'predeterminado' => ['nullable', 'boolean'],
        ]);

        $bankout->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }
}
