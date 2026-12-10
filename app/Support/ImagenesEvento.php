<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ImagenesEvento
{
    public const REGLAS = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'];

    public static function guardar(array $datos, string $directorio, Closure $persistir): mixed
    {
        $rutas = [];

        try {
            foreach (['icono', 'banner'] as $campo) {
                if (! isset($datos[$campo])) {
                    unset($datos[$campo]);
                    continue;
                }

                $ruta = Storage::putFile($directorio, $datos[$campo]);
                if ($ruta === false) {
                    throw new RuntimeException("No se pudo guardar el archivo de {$campo}.");
                }

                $rutas[] = $ruta;
                $datos[$campo] = $ruta;
            }

            return $persistir($datos);
        } catch (Throwable $exception) {
            if ($rutas !== []) {
                Storage::delete($rutas);
            }

            throw $exception;
        }
    }
}
