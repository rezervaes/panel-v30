<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\CartaArticulo;
use App\Models\Cartas\CartaCategoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ApiCartaArticulo extends Controller
{
    public function index()
    {
        return response()->json(CartaArticulo::paginate(25));
    }

    public function show(CartaArticulo $articulo)
    {
        return response()->json($articulo);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'categoria_id' => ['required', 'uuid', 'exists:carta_categoria,uuid'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:255'],
            'icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'precio' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        $categoria = CartaCategoria::whereUuid($val['categoria_id'])
            ->whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))
            ->firstOrFail();
        unset($val['categoria_id']);
        $disk = Storage::disk();
        $ruta = null;
        try {
            if (isset($val['icono'])) {
                $ruta = $disk->putFile('cartas/articulos', $val['icono']);
                if ($ruta === false) {
                    throw new RuntimeException('No se pudo guardar el icono.');
                }
                $val['icono'] = $ruta;
            }
            $categoria->articulos()->create($val);
        } catch (Throwable $exception) {
            if ($ruta) {
                $disk->delete($ruta);
            }
            throw $exception;
        }

        return response()->json(['msg' => 'Creado']);
    }

    public function update(CartaArticulo $articulo, Request $request)
    {
        abort_unless($articulo->categoria->carta->negocio?->usuario_id === $request->user()->id, 403);
        $val = $request->validate([
            'categoria_id' => ['sometimes', 'required', 'uuid', 'exists:carta_categoria,uuid'],
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'required', 'string', 'max:255'],
            'icono' => ['sometimes', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'precio' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        if (isset($val['categoria_id'])) {
            $val['categoria_id'] = CartaCategoria::whereUuid($val['categoria_id'])->whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))->firstOrFail()->id;
        }

        $disk = Storage::disk();
        $ruta = null;
        if (! isset($val['icono'])) {
            unset($val['icono']);
        }
        try {
            if (isset($val['icono'])) {
                $ruta = $disk->putFile('cartas/articulos', $val['icono']);
                if ($ruta === false) {
                    throw new RuntimeException('No se pudo guardar el icono.');
                }
                $val['icono'] = $ruta;
            }
            $articulo->update($val);
        } catch (Throwable $exception) {
            if ($ruta) {
                $disk->delete($ruta);
            }
            throw $exception;
        }

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(CartaArticulo $articulo)
    {
        $articulo->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
