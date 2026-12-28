<?php

namespace App\Services;

use App\Exceptions\DiditException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use InvalidArgumentException;

class DiditService
{
    /** GET envía parámetros de consulta. Los demás métodos envían JSON. */
    public function request(string $method, string $path, array $data = []): array
    {
        $method = strtoupper($method);
        if (! in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)
            || ! preg_match('~^/?[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*/?$~D', $path)) {
            throw new InvalidArgumentException('Método o ruta relativa de Didit no válidos.');
        }

        $base = rtrim((string) config('services.didit.api_url'), '/');
        $key = config('services.didit.api_key');
        if (blank($key) || ! filter_var($base, FILTER_VALIDATE_URL) || ! str_starts_with($base, 'https://')) {
            throw new DiditException('Falta configurar la URL HTTPS o la clave de Didit.', configurationError: true);
        }

        $options = $data === [] ? [] : [($method === 'GET' ? 'query' : 'json') => $data];
        try {
            $response = Http::acceptJson()->withHeaders(['x-api-key' => $key])
                ->withoutRedirecting()->connectTimeout(5)->timeout(15)
                ->send($method, $base.'/'.ltrim($path, '/'), $options);
        } catch (ConnectionException) {
            throw new DiditException('No se pudo contactar con Didit.');
        }

        if (! $response->successful()) {
            throw new DiditException('Didit no pudo procesar la petición.', $response->status());
        }
        if ($response->noContent()) {
            return [];
        }

        $result = $response->json();
        if (! is_array($result)) {
            throw new DiditException('Respuesta inesperada de Didit.', $response->status());
        }

        return $result;
    }

    public function obtenerDecision(string $sessionId): array
    {
        if (! Str::isUuid($sessionId)) {
            throw new InvalidArgumentException('El identificador de sesión de Didit debe ser un UUID.');
        }

        return $this->request('GET', "/v3/session/{$sessionId}/decision/");
    }

    public function crearSesion(string $kycUuid, string $negocioUuid): array
    {
        $config = config('services.didit');
        if (blank($config['workflow_id'])) {
            throw new DiditException('Falta configurar el workflow de Didit.', configurationError: true);
        }

        $payload = [
            'workflow_id' => $config['workflow_id'],
            'vendor_data' => $kycUuid,
            'callback' => url()->query($config['callback_url'] ?: url('/didit/callback'), ['negocio' => $negocioUuid]),
        ];

        $response = $this->request('POST', '/v3/session/', $payload);
        $url = $response['url'] ?? null;
        $id = $response['session_id'] ?? null;
        if (! is_string($id) || ! Str::isUuid($id)
            || ! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)
            || ! str_starts_with($url, 'https://verify.didit.me/')) {
            throw new DiditException('Didit no pudo iniciar la verificación.');
        }

        return ['payload' => $payload, 'session_id' => $id, 'url' => $url];
    }
}
