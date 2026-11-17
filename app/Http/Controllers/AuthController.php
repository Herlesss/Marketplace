<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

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

    public function showRegister()
    {
        return view('auth.register');
    }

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
                'descripcion' => 'Tienda artesanal configurada inicialmente.',
            ]);
        }

        Auth::login($user);

        return $this->redirectByRole();
    }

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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('welcome');
    }
}
