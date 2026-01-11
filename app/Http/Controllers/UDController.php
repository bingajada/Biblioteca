<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Livro;

class UDController extends Controller
{
    public function index()
    {
        $dados = Livro::all(); 
        return view('livros.index', compact('dados')); 
    }

    public function destroy($id)
    {
        $dados = Livro::findOrFail($id);

        $dados->apagado = $dados->apagado ? 0 : 1;
        $dados->save();

        return redirect()->back();
    }

public function update(Request $request, $id)
{
    $dados = $request->all();

    $dados['disponivel'] = $request->has('disponivel') ? 1 : 0;
    $dados['apagado']    = $request->has('apagado') ? 1 : 0;

    Livro::findOrFail($id)->update(
        collect($dados)->except(['_token', '_method'])->toArray()
    );

    return redirect()->back();
}

}
