<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilizador extends Model
{
    protected $table = 'utilizadores';
    protected $fillable = ['nome', 'email', 'telefone', 'password'];
}
