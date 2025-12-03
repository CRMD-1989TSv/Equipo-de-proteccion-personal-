<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Este controlador maneja la autenticación de usuarios y la redirección
    | dependiendo de su rol (superAdmin, admin o empleado).
    |
    */

    use AuthenticatesUsers;

    /**
     * Sobrescribimos la redirección después del login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $registrerRol = Auth::user()->role; // O cambia a 'rol' si tu columna se llama así

        if ($registrerRol === 'superAdmin' || $registrerRol === 'admin') {
            // Redirige al panel de control
            return route('panel.index');
        }

        if ($registrerRol === 'empleado') {
            // Redirige a la sección de vales de combustible
            return route('valeEquipo.create');
        }

        // Si el rol no coincide, redirige al login
        return route('login');
    }

    /**
     * Crear una nueva instancia del controlador.
     *
     * Aplica el middleware 'guest' excepto para logout.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
