<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BindServicioNegocio
{
    public function handle(Request $request, Closure $next): Response
    {
        $datos = $request->validate(['negocio' => ['required', 'uuid']]);

        // Preserve the existing query/body API while injecting a resolved model.
        $negocio = $request->user()->negocios()->where('uuid', $datos['negocio'])->firstOrFail();
        $request->route()->setParameter('negocio', $negocio);

        return $next($request);
    }
}
