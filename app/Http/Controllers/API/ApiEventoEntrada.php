<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento;
use App\Models\Evento\EventoEntradas;
use App\Support\ImagenesEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ApiEventoEntrada extends Controller
{
    public function index(Evento $evento)
    {
        return response()->json($evento->entradas()->latest('id')->paginate(25));
    }

    public function show(Evento $evento, EventoEntradas $entrada)
    {
        return response()->json($entrada);
    }

    public function store(Request $request, Evento $evento)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = Str::slug($data['nombre']);
        Validator::make($data, [
            'slug' => ['required', 'max:255', Rule::unique('eventos_entradas', 'slug')],
        ])->validate();

        $entrada = ImagenesEvento::guardar($data, 'eventos/entradas', fn ($datos) => $evento->entradas()->create($datos));

        return response()->json(['msg' => 'Creado', 'data' => $entrada->refresh()], 201);
    }

    public function update(Request $request, Evento $evento, EventoEntradas $entrada)
    {
        $data = $request->validate($this->rules($entrada));
        ImagenesEvento::guardar($data, 'eventos/entradas', fn ($datos) => $entrada->update($datos));

        return response()->json(['msg' => 'Actualizado', 'data' => $entrada->refresh()]);
    }

    public function destroy(Evento $evento, EventoEntradas $entrada)
    {
        $entrada->delete();

        return response()->json(['msg' => 'Eliminado']);
    }

    private function rules(?EventoEntradas $entrada = null): array
    {
        $required = $entrada ? ['sometimes', 'required'] : ['required'];
        return [
            'nombre' => [...$required, 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'icono' => ImagenesEvento::REGLAS,
            'banner' => ImagenesEvento::REGLAS,
            'visible' => ['sometimes', 'boolean'],
            'stockable' => ['sometimes', 'boolean'],
            'stock' => ['sometimes', 'integer', 'min:0', 'max:2147483647'],
            'max_compra' => ['sometimes', 'integer', 'min:0', 'max:2147483647'],
        ];
    }
}
