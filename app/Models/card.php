<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class card extends Model
{
    protected $table = 'card';

    protected $fillable = [
        'nome',
        'descricao',
        'id_funcionario',
        'id_coluna',
        'imagem',

    ];

    public function funcionario()
    {

        return $this->belongsTo(funcionario::class, 'id_funcionario');

    }

    public function coluna()
    {

        return $this->belongsTo(coluna::class, 'id_coluna');

    }
}
