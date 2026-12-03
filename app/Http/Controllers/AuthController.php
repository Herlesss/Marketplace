<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Autentica al usuario y regenera la sesión para prevenir fijación de sesión.
     * @param Request $request Credenciales email y password
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()->withErrors([
            'email' => 'Las credenciales ingresadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Muestra el formulario de registro de nuevo usuario.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Registra un nuevo usuario cifrando su contraseña y crea tienda base si es artesano.
     * @param Request $request Datos del formulario de registro
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'rol' => ['required', 'in:artesano,comprador'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'rol' => $request->rol,
            'password' => Hash::make($request->password),
        ]);

        if ($user->rol === 'artesano') {
            Tienda::guardarConfiguracion($user->id, [
                'nombre_tienda' => 'Taller de ' . $user->name,
                'region' => 'Huánuco',
                'descripcion' => 'Tienda artesanal recién registrada en Sumaq Maki.',
            ]);
        }

        Auth::login($user);

        return $this->redirectByRole();
    }

    /**
     * Redirige al panel principal según el rol del usuario autenticado.
     */
    public function dashboard()
    {
        return $this->redirectByRole();
    }

    private function redirectByRole()
    {
        return auth()->user()->rol === 'artesano'
            ? redirect()->route('artesano.dashboard')
            : redirect()->route('comprador.dashboard');
    }

    /**
     * Cierra la sesión activa e invalida el token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
