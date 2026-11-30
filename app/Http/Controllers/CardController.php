<?php

namespace App\Http\Controllers;

use App\Models\card;
use App\Models\coluna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CardController extends Controller
{
    public function listar_card(Request $request)
    {
        $card = card::all();

        return response()->json(['card' => $card, 'erro' => 'n'], 200);
    }

    public function card_cadastro(Request $request)
    {
        $request->validate([
            'descricao' => 'required',
            'nome' => 'required',
            'id_coluna' => 'required',

        ]);

        try {

            $card = new card;

            if ($request->hasFile('imagem')) {
                //   dd("AQUI CHEGUEI");
                $imagem = $request->file('imagem');
                $caminho = $imagem->store('imagens', 'public');
                $card->imagem = $caminho;
            }

            $card->descricao = $request->descricao;
            $card->nome = $request->nome;
            $card->id_funcionario = $request->funcionario_id;
            $card->id_coluna = $request->id_coluna;

            $card->save();

            return response()->json(['message' => 'Card cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao cadastrar card: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function alterar_card(Request $request)
    {
        $request->validate([
            'descricao' => 'required',
            'nome' => 'required',
            'id_funcionario' => 'required',
            'id_coluna' => 'required',
        ]);

        try {
            $card = new card;
            if ($request->hasFile('imagem')) {
                $imagem = $request->file('imagem');
                $caminho = $imagem->store('public', 'imagens');
                $card->imagem = $caminho;
            }

            $card = card::find($request->id);
            $card->descricao = $request->descricao;
            $card->nome = $request->nome;
            $card->id_funcionario = $request->id_funcionario;
            $card->id_coluna = $request->id_coluna;

            $card->save();

            return response()->json(['message' => 'Card alterada com sucesso!', 'erro' => 'n'], 200);

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao alterar card: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function deletar_card(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

      
            $card = card::find($request->id);
            if ($card){
                if($card->imagem != null){
                    \Storage::Disk('public')->delete($card);
                }

                 $card->delete();
                 return response()->json(['message' => 'Card deletado com sucesso!', 'erro' => 'n'], 200);
                }else{
                     
                    return response()->json(['message' => 'Card não encontrado!', 'erro' => 's'], 200);
                }
           

           
    } 
    

    public function card_cadastro_html(Request $request)
    {

        $colunas = coluna::all();

        return view('cadastro_aviso')->with('colunas', $colunas);
    }

    public function editar_card_html (Request $request,$id)
    {
        $card = card::find($id)
        
        if($card){
        $colunas = coluna::all();
        return view ('editar_card')->with('colunas', $colunas);
        }
        return redirect()->route('home')
        
    }

    public function editar_card (Request $request){
        
        $request->validate([
            'descricao' => 'required',
            'nome' => 'required',
            'id_coluna' => 'required',

        ]);

        try {

            $card = card::find($request->card_id);
            if(!$card){
                return response()->json['message' => 'Erro ao cadastrar card: ', 'erro' => 's', 'msg_erro' => $th->getMessage()]
            }
            if ($request->hasFile('imagem')) {
                if($card->imagem != null){
                    Storage::disk('public')->delete($card->imagem)
                }
                //   dd("AQUI CHEGUEI");
                $imagem = $request->file('imagem');
                $caminho = $imagem->store('imagens', 'public');
                $card->imagem = $caminho;
            }

            $card->descricao = $request->descricao;
            $card->nome = $request->nome;
            $card->id_funcionario = $request->funcionario_id;
            $card->id_coluna = $request->id_coluna;

            $card->save();

            return response()->json(['message' => 'Card cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao cadastrar card: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        } 
    }
}
