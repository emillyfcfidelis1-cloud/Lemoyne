<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\coluna;

class ColunaController extends Controller
{
    public function cadastro_html(Request $request){
        return view('cadastro_aviso');

    }

    public function coluna_cadastro(Request $request){
        $request->validate([
            'descricao' => 'required',
           
        ]);

        

        try {

            $coluna = new coluna();
          
        
            $coluna->descricao = $request->descricao;
        

            $coluna->save();


            return response()->json(['message' => 'Coluna cadastrada com sucesso!', 'erro' => 'n'], 200);

        }catch(\trowable $th){
            return response()->json(['message' => 'Erro ao cadastrar coluna: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }



    }

     public function listar_coluna(Request $request)
    {
        $coluna = coluna::all();

        return response()->json(['resultados' => $coluna, 'erro' => 'n'], 200);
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
        } catch (\throwable $th) {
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

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao alterar funcionário: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }
}
