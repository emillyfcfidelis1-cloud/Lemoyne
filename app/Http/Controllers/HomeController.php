<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\card;

class HomeController extends Controller
{
    public function mostrarhome(Request $request){
        $funcionario = $request->funcionario;
        $sou_aluno = $request->sou_aluno;
        $dados = Card::all();
        return view('home')->with('funcionario', $funcionario)->with('sou_aluno', $sou_aluno)->with('dados',$dados);
    }
}
