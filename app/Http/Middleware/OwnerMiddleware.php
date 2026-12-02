<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OwnerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar autenticación
        if (!auth()->check()) {
            abort(403, 'Usuario no autenticado');
        }

        $user = auth()->user();

        // Si el OWNER está mimetizado ("Entrar como usuario") y navega de vuelta a /owner/*,
        // restaurar automáticamente su sesión OWNER real para evitar bloqueos 403 innecesarios.
        if ((!isset($user->role) || strtolower($user->role) !== 'owner') && session()->has('impersonator_id')) {
            $ownerOriginal = \App\Models\User::find(session('impersonator_id'));
            if ($ownerOriginal && strtolower($ownerOriginal->role ?? '') === 'owner' && $ownerOriginal->activo) {
                auth()->login($ownerOriginal);
                session()->forget('impersonator_id');
                $user = $ownerOriginal;
            }
        }

        // Verificar rol OWNER (case insensitive)
        if (!isset($user->role) || strtolower($user->role) !== 'owner') {
            abort(403, 'Acceso solo para Owner');
        }

        return $next($request);
    }
}
