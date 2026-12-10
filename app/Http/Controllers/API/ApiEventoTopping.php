<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento;
use App\Models\Evento\EventoToppings;
use App\Support\ImagenesEvento;
use Illuminate\Http\Request;

class ApiEventoTopping extends Controller
{
    public function index(Evento $evento)
    {
        return response()->json($evento->toppings()->latest('id')->paginate(25));
    }

    public function show(Evento $evento, EventoToppings $topping)
    {
        return response()->json($topping);
    }

    public function store(Request $request, Evento $evento)
    {
        $data = $request->validate($this->rules());
        $data['entrada_id'] = $evento->entradas()->whereUuid($data['entrada_id'])->firstOrFail()->id;
        $topping = ImagenesEvento::guardar($data, 'eventos/toppings', fn ($datos) => $evento->toppings()->create($datos));

        return response()->json(['msg' => 'Creado', 'data' => $topping->refresh()], 201);
    }

    public function update(Request $request, Evento $evento, EventoToppings $topping)
    {
        $data = $request->validate($this->rules(partial: true));
        if (isset($data['entrada_id'])) {
            $data['entrada_id'] = $evento->entradas()->whereUuid($data['entrada_id'])->firstOrFail()->id;
        }
        ImagenesEvento::guardar($data, 'eventos/toppings', fn ($datos) => $topping->update($datos));

        return response()->json(['msg' => 'Actualizado', 'data' => $topping->refresh()]);
    }

    public function destroy(Evento $evento, EventoToppings $topping)
    {
        $topping->delete();

        return response()->json(['msg' => 'Eliminado']);
    }

    private function rules(bool $partial = false): array
    {
        $required = $partial ? ['sometimes', 'required'] : ['required'];

        return [
            'entrada_id' => [...$required, 'uuid'],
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
