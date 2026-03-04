<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1️⃣ Verifica se está logado (usa o guard web)
        if (!$request->user()) {
            abort(401, 'Não autenticado');
        }


        // 2️⃣ Verifica se tem role
        if (!$request->user()->role) {
            abort(403, 'Usuário sem função');
        }

        // 3️⃣ Verifica se a role é a exigida
        if ($request->user()->role->name !== $role) {
            abort(403, 'Acesso negado');
        }

        // 4️⃣ Se tudo ok, deixa passar
        return $next($request);
    }
}
