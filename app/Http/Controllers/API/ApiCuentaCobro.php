<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pagos\CuentaCobro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApiCuentaCobro extends Controller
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

        CuentaCobro::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(CuentaCobro $cuentaCobro, Request $request)
    {
        abort_unless((string) $cuentaCobro->usuario_id === (string) $request->user()->id, 403);

        DB::transaction(function () use ($cuentaCobro, $request) {
            // Serializa los cambios de predeterminado de un mismo usuario.
            $request->user()->newQuery()->whereKey($request->user()->id)->lockForUpdate()->firstOrFail();

            CuentaCobro::where('usuario_id', $cuentaCobro->usuario_id)
                ->whereKeyNot($cuentaCobro->id)
                ->where('predeterminado', true)
                ->update(['predeterminado' => false]);

            $cuentaCobro->update(['predeterminado' => true]);
        });

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(CuentaCobro $cuentaCobro)
    {
        $cuentaCobro->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
