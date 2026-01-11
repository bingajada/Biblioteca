<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    protected $table = 'emprestimos';
    protected $fillable = ['livro_id', 'utilizador_id', 'data_emprestimo', 'devolvido'];

    public function livro()
    {
        return $this->belongsTo(Livro::class, 'livro_id');
    }

    public function utilizador()
    {
        return $this->belongsTo(Utilizador::class, 'utilizador_id');
    }
}
