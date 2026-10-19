<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\coluna;
use App\Models\card;
class funcionario extends Model
{
  
    protected $table = 'funcionario';

    protected $fillable = [
            'nome',
            'email',
            'senha'
            

    ];


    public function card()
    {
        return $this->hasMany(Card::class, "id_funcionario");
    
    }
    public function coluna()
    {
        return $this->hasMany(Coluna::class, "id_funcionario");
    
    }

}
