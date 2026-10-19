<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\coluna;
use App\Models\funcionario;

class card extends Model
{
    protected $table = 'card';

    protected $fillable = [
            'nome',
            'descricao',
            'id_funcionario',
            'id_coluna'

    ];

    public function funcionario()
    {
      
            return $this->belongsTo(Funcionario::class, 'id_funcionario');
        


    
    }    

    public function coluna()
    {
       
            return $this->belongsTo(Coluna::class, 'id_coluna');
        
    }
}
