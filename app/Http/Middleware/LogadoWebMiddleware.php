<?php

namespace App\Http\Middleware;

use App\Models\Funcionario;
use App\Models\FuncionarioToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
 

class LogadoWebMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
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

                return $next($request);
            } else {
                Cookie::forget('token');
                Cookie::forget('funcionario_id');

                return redirect()->route('login');
            }

            return $next($request);
        } else {
            Cookie::forget('token');
            Cookie::forget('funcionario_id');
            return redirect()->route('login');
        }

    }
}
