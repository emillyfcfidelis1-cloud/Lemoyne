<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\coluna;
use App\Models\card;


class ColunaController extends Controller
{
    public function coluna_html(Request $request){

        $dados = Coluna::select('coluna.descricao', 'card.nome', 'card.descricao')
        ->join('card', 'coluna.id', '=', 'card.id_coluna')
        ->get();

        return view('Coluna_Cadastro')->with('dados', $dados);


    }

    public function cadastrar_coluna(Request $request){
        $request->validate([
            'descricao' => 'required',

        ]);



        try {

            $coluna = new coluna();


            $coluna->descricao = $request->descricao;


            $coluna->save();


            return response()->json(['message' => 'Coluna cadastrada com sucesso!', 'erro' => 'n'], 200);

        }catch(\Throwable $th){
            return response()->json(['message' => 'Erro ao cadastrar coluna: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }



    }

    public function listar_coluna(Request $request)
    {
        $coluna = coluna::all();

        return response()->json(['resultados' => $coluna, 'erro ' => 'n'], 200);
    }

    public function deletar_coluna(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        try {
            $coluna = coluna::find($request->id);
            $coluna->delete();

            return response()->json(['message' => 'Coluna deletada com sucesso!', 'erro' => 'n'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao deletar coluna: ', 'erro' => 's', 'msg_erro' => $th->getMessage(), 'erro' => 's'], 200);
        }
    }

    public function alterar_coluna(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:coluna,id',
            'descricao' => 'required',
        ]);

        try {

            $coluna = coluna::find($request->id);

            $coluna->descricao = $request->descricao;

            $coluna->save();

            return response()->json(['message' => 'Coluna alterada com sucesso!', 'erro' => 'n'], 200);

        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao alterar funcionário: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function coluna_cadastro(Request $request)
{
    return view('Coluna_Cadastro');
}
}