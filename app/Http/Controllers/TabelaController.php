<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Utilizador;
use App\Models\Livro;
use App\Models\Emprestimo;
use Illuminate\Support\Facades\Schema;

class TabelaController extends Controller
{
    public function tabela($id)
    {
        $id = intval($id);

        if (!in_array($id, [1,2,3])) {
            abort(404);
        }

        $dados = match ($id) {
            1 => Livro::all()->map(function($livro) {
                return [
                    'ID' => $livro->id,
                    'Titulo' => $livro->titulo,
                    'Autor' => $livro->autor,
                    'Ano' => $livro->ano,
                    'Disponivel' => $livro->disponivel ? 'Sim' : 'Não',
                    'Apagado' => $livro->apagado ? 'Sim' : 'Não',
                ];
            })->toArray(),

            2 => Utilizador::all()->map(function($u) {
                return [
                    'ID' => $u->id,
                    'Nome' => $u->nome,
                    'Email' => $u->email,
                    'Telefone' => $u->telefone,
                ];
            })->toArray(),

            3 => (Schema::hasTable('emprestimos') ? Emprestimo::with(['livro','utilizador'])->get() : collect())->map(function($e) {
                return [
                    'ID' => $e->id,
                    'Livro' => $e->livro->titulo ?? 'N/A',
                    'Utilizador' => $e->utilizador->nome ?? 'N/A',
                    'Data Empréstimo' => $e->data_emprestimo,
                    'Devolvido' => $e->devolvido ? 'Sim' : 'Não',
                ];
            })->toArray(),

            default => [],
        };

        return view('partials.tabela', compact('dados','id'));
    }

    public function inputs($id)
    {
        $fields = [
            1 => [
                ['titulo', 'text', 'Título do livro'],
                ['autor', 'text', 'Autor'],
                ['ano', 'number', 'Ano'],
                ['disponivel', 'checkbox', 'Disponível'],
                ['imagem', 'file', 'Imagem'],
            ],
            2 => [
                ['nome', 'text', 'Nome'],
                ['email', 'email', 'Email'],
                ['telefone', 'text', 'Telefone'],
            ],
        ];

        if ($id == 3) {
            $livros = Livro::where('disponivel', 1)->get();
            $utilizadores = Utilizador::all();

            $inputs = [
                [
                    'name' => 'livro_id',
                    'type' => 'select',
                    'placeholder' => 'Livro',
                    'options' => $livros->map(fn($l) => ['value' => $l->id, 'label' => $l->titulo])->toArray(),
                ],
                [
                    'name' => 'utilizador_id',
                    'type' => 'select',
                    'placeholder' => 'Utilizador',
                    'options' => $utilizadores->map(fn($u) => ['value' => $u->id, 'label' => $u->nome])->toArray(),
                ],
                [
                    'name' => 'data_emprestimo',
                    'type' => 'date',
                    'placeholder' => 'Data de Empréstimo',
                ],
                [
                    'name' => 'devolvido',
                    'type' => 'checkbox',
                    'placeholder' => 'Devolvido',
                ],
            ];

            return view('partials.inputs', compact('id', 'inputs'));
        }

        if (!isset($fields[$id])) {
            abort(404);
        }

        $inputs = array_map(fn($f) => [
            'name' => $f[0],
            'type' => $f[1],
            'placeholder' => $f[2]
        ], $fields[$id]);

        return view('partials.inputs', compact('id', 'inputs'));
    }
}