<?php

namespace App\Http\Middleware;

use App\Models\Funcionario;
use App\Models\FuncionarioToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class SouAlunoMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Se o acesso foi solicitado como aluno, não considera o login do funcionário
        if ($request->query('aluno') === 'S') {
            $request->sou_aluno = "S";
            return $next($request);
        }

        if (Cookie::has('funcionario_id') && Cookie::has('token')) {
            $funcionario_id = Cookie::get('funcionario_id');
            $token = Cookie::get('token');

            $token_funcionario = FuncionarioToken::where('funcionario_id', $funcionario_id)
                ->where('token', $token)
                ->where('valido_ate', '>', Carbon::now())
                ->first();

            if ($token_funcionario) {
                $funcionario = Funcionario::find($funcionario_id);
                $request->funcionario = $funcionario;
                $request->sou_aluno = "N";

                return $next($request);
            }
        }

        $request->sou_aluno = "S";
        return $next($request);
    }
}