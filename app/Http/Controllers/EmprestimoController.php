<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Emprestimo;
use App\Models\Livro;

class EmprestimoController extends Controller
{
    public function update(Request $request, $id)
    {
        $e = Emprestimo::findOrFail($id);

        $devolvido = $request->has('devolvido') ? 1 : 0;

        $e->devolvido = $devolvido;
        if ($request->has('data_emprestimo')) {
            $e->data_emprestimo = $request->input('data_emprestimo');
        }
        $e->save();

        $livro = Livro::find($e->livro_id);
        if ($livro) {
            $livro->disponivel = $devolvido ? 1 : 0;
            $livro->save();
        }

        return redirect()->back();
    }

    public function destroy($id)
    {
        $e = Emprestimo::findOrFail($id);

        $livro = Livro::find($e->livro_id);
        if ($livro) {
            $livro->disponivel = 1;
            $livro->save();
        }

        $e->delete();

        return redirect()->back();
    }
}
