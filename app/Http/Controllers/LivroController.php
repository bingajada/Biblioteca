<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livro;

class LivroController extends Controller
{
    public function dashboard()
    {
        $livros = Livro::all(); 
        return view('dashboard', compact('livros')); 
    }
    public function index()
    {
        $livros = Livro::all();
        return view('livros.index', compact('livros'));
    }
}
