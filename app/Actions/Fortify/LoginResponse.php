<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Handle the login response.
     */
    public function toResponse($request)
    {
        $user = $request->user();

        // 🔹 Redirección según rol del usuario
        if ($user->hasRole('Administrador')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('Conductor')) {
            return redirect()->route('conductor.dashboard');
        }

        // Por defecto, usuarios normales
        return redirect()->route('dashboard');
    }
}
