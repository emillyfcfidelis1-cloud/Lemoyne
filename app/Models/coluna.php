<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class coluna extends Model
{
    protected $table = 'coluna';

    protected $fillable = [
            'descricao'
        ];

    public function card()
    {
        return $this->hasMany(Card::class, "coluna_id");
    
    }    
}
    

