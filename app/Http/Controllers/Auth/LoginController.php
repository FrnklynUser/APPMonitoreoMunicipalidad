<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // If user is authenticated but has a success message, show the login page with the modal
        if (Auth::check() && session('login_success')) {
            return view('paginas.auth.login');
        }

        // If user is authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }

        return view('paginas.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            // Store success message in session for modal
            $request->session()->flash('login_success', '¡Bienvenido! Has iniciado sesión correctamente.');
            
            return redirect('/login');  // Redirect back to login to show success modal
        }

        // Store error message in session for modal
        $request->session()->flash('login_error', 'Los datos de acceso son incorrectos. Por favor, verifica tu usuario y contraseña e intenta de nuevo.');
        
        return back()->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function showRegisterForm()
    {
        return view('paginas.auth.register');
    }
}
