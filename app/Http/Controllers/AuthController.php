<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Usuarios\Modulo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    # -- Registro 
    public function registro(Request $request)
    {
        # -- Validación
        $validacion = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|max:100',
            'password' => 'required|string|min:5|max:25'
        ]);

        # -- Función
        $usuario = User::create($validacion);

        # -- Crea la configuración de modulos
        Modulo::create([
            'usuario_id' => $usuario->id,
        ]);

        # -- Respuesta
        return response()->json([
            'msg' => 'Usuario creado correctamente',
            'redirect' => route('login')
        ]);
    }

    # -- Login
    public function login(Request $request): JsonResponse
    {
        # -- Validación
        $validacion = $request->validate([
            'email' => 'required|email|max:100',
            'password' => 'required|string|min:5|max:25'
        ]);

        # -- Función
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        # -- Respuesta
        return response()->json([
            'msg' => 'Usuario autenticado',
            'redirect' => route('panel.inicio')
        ]);
    }

    # -- Actualización datos del usuario 
    public function act_usuario(Request $request)
    {
        # -- Validación
        $validacion = $request->validate([
            'nombre'   => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'email'    => ['nullable', 'email', 'max:100'],
            'avatar'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        # -- Función
        $usuario = Auth::user();

        $validacion['nombre'] = ucfirst($validacion['nombre']);
        $validacion['apellido'] = ucfirst($validacion['apellido']);

        if ($request->hasFile('avatar')) {
            $validacion['avatar'] = $request->image('avatar')
                ->orient()
                ->cover(400, 400)
                ->toWebp()
                ->quality(80)
                ->storePublicly('avatars', 's3');
        } else {
            unset($validacion['avatar']);
        }

        $usuario->update($validacion);

        # -- Respuesta
        return response()->json([
            'msg' => 'Usuario actualizado correctamente'
        ]);
    }

    # -- Actualización contraseña del usuario
    public function act_pass(Request $request)
    {
        # -- Validación
        $validacion = $request->validate([
            'old-password' => 'required|string',
            'password' => 'required|string|min:8|max:25|confirmed',
        ]);

        if (! Hash::check($validacion['old-password'], Auth::user()->password)) {
            return response()->json([
                'message' => 'La contraseña actual no es correcta',
            ], 403);
        }

        $usuario = Auth::user();
        $usuario->update([
            'password' => Hash::make($validacion['password']),
        ]);

        # -- Respuesta
        return response()->json([
            'msg' => 'Usuario actualizado correctamente'
        ]);
    }

    # -- Actualización contraseña del usuario
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'msg' => 'Sesión cerrada correctamente',
        ]);
    }
}
