<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\NegocioHorario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ApiNegocioHorario extends Controller
{
    public function index(Negocio $negocio)
    {
        return response()->json($negocio->horarios()->latest('id')->paginate(25));
    }

    public function show(Negocio $negocio, NegocioHorario $horario)
    {
        return response()->json($horario);
    }

    public function store(Request $request, Negocio $negocio)
    {
        $horario = $negocio->horarios()->create($this->validar($request));

        return response()->json(['msg' => 'Creado', 'data' => $horario->refresh()], 201);
    }

    public function update(Request $request, Negocio $negocio, NegocioHorario $horario)
    {
        $horario = $horario->getConnection()->transaction(function () use ($request, $horario) {
            $actual = $horario->newQuery()->lockForUpdate()->findOrFail($horario->getKey());
            $actual->update($this->validar($request, $actual));

            return $actual->refresh();
        });

        return response()->json(['msg' => 'Actualizado', 'data' => $horario]);
    }

    public function destroy(Negocio $negocio, NegocioHorario $horario)
    {
        $horario->delete();

        return response()->json(['msg' => 'Eliminado']);
    }

    private function validar(Request $request, ?NegocioHorario $horario = null): array
    {
        $datos = $request->only(['dia', 'fecha', 'franja_inicio', 'franja_final', 'bloqueo']);
        $actuales = $horario ? [
            'dia' => $horario->dia,
            'fecha' => $horario->fecha?->toDateString(),
            'franja_inicio' => $horario->franja_inicio,
            'franja_final' => $horario->franja_final,
        ] : [];

        $validados = Validator::make($datos + $actuales, [
            'dia' => ['nullable', 'required_without:fecha', 'prohibits:fecha', Rule::in(array_keys(NegocioHorario::DIAS))],
            'fecha' => ['nullable', 'required_without:dia', 'date_format:Y-m-d'],
            'franja_inicio' => ['required', 'date_format:H:i'],
            'franja_final' => ['required', 'date_format:H:i', 'after:franja_inicio'],
            'bloqueo' => ['sometimes', 'boolean'],
        ])->validate();

        return array_intersect_key($validados, $datos);
    }
}
