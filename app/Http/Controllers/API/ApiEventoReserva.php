<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento;
use App\Models\Evento\EventoReserva;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApiEventoReserva extends Controller
{
    public function index(Evento $evento)
    {
        return response()->json($evento->reservas()->latest('id')->paginate(25));
    }

    public function show(Evento $evento, EventoReserva $reserva)
    {
        return response()->json($reserva);
    }

    public function store(Request $request, Evento $evento)
    {
        $data = $this->validated($request, $evento);
        $reserva = $evento->reservas()->create($data);

        return response()->json(['msg' => 'Creado', 'data' => $reserva->refresh()], 201);
    }

    public function update(Request $request, Evento $evento, EventoReserva $reserva)
    {
        $reserva->update($this->validated($request, $evento, $reserva));

        return response()->json(['msg' => 'Actualizado', 'data' => $reserva->refresh()]);
    }

    public function destroy(Evento $evento, EventoReserva $reserva)
    {
        $reserva->delete();

        return response()->json(['msg' => 'Eliminado']);
    }

    private function validated(Request $request, Evento $evento, ?EventoReserva $reserva = null): array
    {
        $required = $reserva ? ['sometimes', 'required'] : ['required'];
        $unique = Rule::unique('eventos_reservas', 'codigo');
        if ($reserva) {
            $unique->ignore($reserva);
        }

        $data = $request->validate([
            'codigo' => [...$required, 'string', 'max:255', $unique],
            'cliente' => [...$required, 'array'],
            'pedido' => [...$required, 'array'],
            'checkout' => [...$required, 'array'],
        ]);

        if ($request->has('pedido.entrada_uuid')) {
            $request->validate([
                'pedido.entrada_uuid' => ['required', 'uuid', Rule::exists('eventos_entradas', 'uuid')->where('evento_id', $evento->id)],
                'pedido.cantidad' => ['required', 'integer', 'min:1'],
            ]);
        }

        return $data;
    }
}
