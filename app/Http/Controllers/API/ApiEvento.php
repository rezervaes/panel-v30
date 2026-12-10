<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento;
use App\Support\ImagenesEvento;
use Illuminate\Http\Request;

class ApiEvento extends Controller
{
    public function index(Request $request)
    {
        return response()->json(Evento::whereHas(
            'negocio',
            fn ($query) => $query->where('usuario_id', $request->user()->id)
        )->latest('id')->paginate(25));
    }

    public function show(Evento $evento)
    {
        return response()->json($evento);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['negocio_id' => ['required', 'uuid']]);
        $negocio = $request->user()->negocios()->whereUuid($data['negocio_id'])->firstOrFail();
        $evento = ImagenesEvento::guardar($data, 'eventos', fn ($datos) => $negocio->eventos()->create($datos));

        return response()->json(['msg' => 'Creado', 'data' => $evento->refresh()], 201);
    }

    public function update(Request $request, Evento $evento)
    {
        $data = $request->validate($this->rules(partial: true));
        ImagenesEvento::guardar($data, 'eventos', fn ($datos) => $evento->update($datos));

        return response()->json(['msg' => 'Actualizado', 'data' => $evento->refresh()]);
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();

        return response()->json(['msg' => 'Eliminado']);
    }

    private function rules(bool $partial = false): array
    {
        $required = $partial ? ['sometimes', 'required'] : ['required'];

        return [
            'nombre' => [...$required, 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'banner' => ImagenesEvento::REGLAS,
            'visible' => ['sometimes', 'boolean'],
            'fecha' => [...$required, 'date'],
            'ciudad' => [...$required, 'string', 'max:255'],
            'direccion' => [...$required, 'string', 'max:255'],
            'pago_online' => ['sometimes', 'boolean'],
            'pago_manual' => ['sometimes', 'boolean'],
        ];
    }
}
