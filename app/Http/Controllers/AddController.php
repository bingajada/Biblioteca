<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Utilizador;
use App\Models\Livro;
use App\Models\Emprestimo;

class AddController extends Controller
{

private $campos = [
        1 => ['titulo', 'autor', 'ano', 'disponivel', 'imagem'],
        2 => ['nome', 'email', 'telefone'],
        3 => ['livro_id', 'utilizador_id', 'data_emprestimo', 'devolvido'],
    ];

    private $modelos = [
        1 => Livro::class,
        2 => Utilizador::class,
        3 => Emprestimo::class,
    ];

    public function create($id)
    {
        $id = intval($id);

        if (!isset($this->campos[$id])) {
            abort(404);
        }

        $inputs = collect($this->campos[$id])->map(fn($campo) => [
            'type' => $campo === 'disponivel' ? 'select' : 'text',
            'name' => $campo,
            'placeholder' => "Digite $campo"
        ])->toArray();

        return view('tabela.create', compact('id', 'inputs'));
    }

public function store(Request $request, $id)
{
    $id = intval($id);

    if (!isset($this->campos[$id]) || !isset($this->modelos[$id])) {
        abort(404);
    }

    $rules = collect($this->campos[$id])->mapWithKeys(function($campo) {
        if ($campo === 'imagem') {
            return [$campo => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'];
        }
        return [$campo => 'required'];
    })->toArray();

    $validated = $request->validate($rules);
    if (in_array('disponivel', $this->campos[$id])) {
        $validated['disponivel'] = intval($validated['disponivel'] ?? 0);
    }

    if ($request->hasFile('imagem')) {
        $validated['imagem'] = $request->file('imagem')->store('imagens', 'public');
    }

    $modelo = $this->modelos[$id];

    if ($id === 3) {
        $exists = Emprestimo::where('livro_id', $validated['livro_id'])
            ->where('utilizador_id', $validated['utilizador_id'])
            ->where('data_emprestimo', $validated['data_emprestimo'] ?? null)
            ->where('devolvido', $validated['devolvido'] ?? 0)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Empréstimo já existe.');
        }
    }

    $modelo::create($validated);

    if ($id === 3) {
        $livro = Livro::find($validated['livro_id']);
        if ($livro) {
            $livro->disponivel = (!empty($validated['devolvido']) && $validated['devolvido']) ? 1 : 0;
            $livro->save();
        }
    }

    return redirect()->back()->with('success', 'Dados salvos com sucesso!');
}


}
