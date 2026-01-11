<?php

namespace App\Http\Controllers;

use App\Models\Utilizador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LRController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:utilizadores,email',
            'telefone' => 'required|string|max:20',
            'password' => 'required|min:3',
        ]);

        Utilizador::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'password' => bcrypt($request->password),
        ]);
        
        return redirect('/login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Utilizador::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Email ou senha inválidos']);
        }

        Session::put('user', $user);

        return redirect('/');
    }

    public function logout()
    {
        Session::forget('user');
        return redirect('/');
    }
}
