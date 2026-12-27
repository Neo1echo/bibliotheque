<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Ouvrir la page de connexion
    public function create()
    {
        return view('auth.login');
    }

    // Se connecter
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect('/auteurs')->with('successMsg', 'Bienvenue !');
        }

        return redirect('/login')->with('errorMsg', 'Email ou mot de passe incorrect.')->withInput($request->only('email'));
    }

    // Se déconnecter
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
