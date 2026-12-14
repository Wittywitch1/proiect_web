<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }
    
    
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[^a-zA-Z0-9]/',
                'confirmed',
            ],
        ], [
            'name.min' => 'Numele trebuie sa aiba intre 3 si 150 de caractere.',
            'name.max' => 'Numele trebuie sa aiba intre 3 si 150 de caractere.',
            'email.email' => 'Introduceti o adresa de email valida (exemplu: nume@gmail.com).',
            'email.max' => 'Adresa de email nu poate depasi 100 de caractere.',
            'email.unique' => 'Aceasta adresa de email este deja folosita.',
            'password.min' => 'Parola trebuie sa aiba minimum 8 caractere.',
            'password.regex' => 'Parola trebuie sa contina cel putin o litera mare, o cifra si un caracter special.',
            'password.confirmed' => 'Parolele introduse nu coincid.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        return redirect()->route('login')
            ->with('success', 'Contul a fost creat cu succes!');
    }


    public function login(Request $request)
    {
       $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
       ]);

       if (Auth::attempt($credentials)) {
          $request->session()->regenerate();

          return redirect('/');
       }

       return back()->withErrors([
        'email' => 'Email sau parolă incorectă.',
       ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }

}




