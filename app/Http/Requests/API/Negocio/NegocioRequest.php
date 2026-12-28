<?php

namespace App\Http\Requests\API\Negocio;

use Illuminate\Foundation\Http\FormRequest;

class NegocioRequest extends FormRequest
{
    public function rules(): array
    {
        $texto = $this->isMethod('patch') ? 'sometimes|required|string|max:255' : 'required|string|max:255';

        $imagen = $this->isMethod('post')
            ? 'nullable|string|max:255'
            : 'nullable|image|mimes:jpg,png,jpeg|max:5000';

        return [
            'nombre' => $texto,
            'direccion' => $texto,
            'c_postal' => $texto,
            'ciudad' => $texto,
            'categoria' => 'sometimes|required|in:peluqueria,hosteleria,hotel,taller,psicologia,otro',
            'icono' => $imagen,
            'horarios' => 'sometimes|array|list',
            'horarios.*' => 'array:dia,inicio,fin',
            ...self::reglasHorario('horarios.*.'),
            'banner' => $imagen,
        ];
    }

    public static function reglasHorario(string $prefijo = ''): array
    {
        return [
            $prefijo.'dia' => 'required|string|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            $prefijo.'inicio' => 'required|date_format:H:i',
            $prefijo.'fin' => 'required|date_format:H:i|after:'.$prefijo.'inicio',
        ];
    }
}
