<?php

namespace App\Http\Controllers;

use App\Models\funcionario;
use App\Models\FuncionarioToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FuncionarioController extends Controller
{
    public function cadastro_html(Request $request)
    {
        return view('login_principal');

    }

    public function funcionario_cadastro(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'email' => 'required|email',
            'senha' => 'required|min:6',
        ]);

        try {

            $funcionario = new funcionario;

            $funcionario->nome = $request->nome;
            $funcionario->email = $request->email;
            $funcionario->senha = md5($request->senha);

            $funcionario->save();

            return response()->json(['message' => 'Funcionário cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao cadastrar funcionário: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }

    }

    public function ver_funcionario(Request $request)
    {
        request()->validate([
            'id' => 'required|integer',
        ]);
        $funcionario = funcionario::find($request->id);
        $funcionario->Card;
        $funcionario->Coluna;
        if ($funcionario) {
            return response()->json(['funcionario' => $funcionario, 'erro' => 'n'], 200);
        } else {
            return response()->json(['message' => 'Funcionário não encontrado', 'erro' => 's'], 404);
        }
    }

    public function listar_funcionario(Request $request)
    {
        $funcionario = funcionario::all();

        return response()->json(['funcionario' => $funcionario, 'erro' => 'n'], 200);
    }

    public function alterar_funcionario(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:funcionario,id',
            'nome' => 'required',
            'email' => 'required|email',
            'senha' => 'required|min:6',
        ]);

        try {

            $funcionario = funcionario::find($request->id);

            if ($funcionario->email !== $request->email) {
                $funcionario_email_igual = funcionario::where('email', $request->email)->first();
                if ($funcionario_email_igual) {
                    return response()->json(['message' => 'Email já cadastrado', 'erro' => 's'], 200);
                }
            }

            $funcionario->nome = $request->nome;
            $funcionario->email = $request->email;
            $funcionario->senha = md5($request->senha);

            $funcionario->save();

            return response()->json(['message' => 'Funcionário cadastrado com sucesso!', 'erro' => 'n'], 200);

        } catch (\trowable $th) {
            return response()->json(['message' => 'Erro ao cadastrar funcionário: ', 'erro' => 's', 'msg_erro' => $th->getMessage()], 200);
        }
    }

    public function deletar_funcionario(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:funcionario,id',
        ]);

        try {
            $funcionario = funcionario::find($request->id);
            $funcionario->delete();

            return response()->json(['message' => 'Funcionário deletado com sucesso!', 'erro' => 'n'], 200);
        } catch (\throwable $th) {
            return response()->json(['message' => 'Erro ao deletar funcionário: ', 'erro' => 's', 'msg_erro' => $th->getMessage(), 'erro' => 's'], 200);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'senha' => 'required',

        ]);

        $funcionario = funcionario::where('email', $request->email)->first();
     
        if ($funcionario) {
            if ($funcionario->senha == md5($request->senha)) {
                $funcionario_token = new FuncionarioToken;
                $funcionario_token->funcionario_id = $funcionario->id;
                $funcionario_token->token = Hash::make($funcionario->id.$funcionario->email.now());
                $funcionario_token->valido_ate = now()->addDays(7);
            
                $funcionario_token->save();

                return response()->json(['message' => 'Login realizado com sucesso', 'erro' => 'n', 'token' => $funcionario_token->token,'funcionario_id' => $funcionario->id ], 200);
            } else {
                return response()->json(['message' => 'Senha incorreta', 'erro' => 's'], 200);

            }

        } else {
            return response()->json(['message' => 'Usuário não encontrado', 'erro' => 's'], 200);
        }

    }

     public function logout(Request $request)
    {
        $request->validate([
            'funcionario_id' => 'required|integer|exists:funcionario,id',
        ]);

        try {
            $funcionario_token = funcionarioToken::where('funcionario_id', $request->funcionario_id)->first();
            $funcionario_token->delete();

            return response()->json(['message' => 'Token deletado com sucesso!', 'erro' => 'n'], 200);
        } catch (\throwable $th) {
            return response()->json(['message' => 'Erro ao deletar token: ', 'erro' => 's', 'msg_erro' => $th->getMessage(), 'erro' => 's'], 200);
        }
}

}
