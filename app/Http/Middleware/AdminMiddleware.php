<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * MIDDLEWARE: AdminMiddleware
 *
 * Protege todas as rotas do painel administrativo (/admin/*).
 * Verifica se o usuário autenticado tem role = 'admin'.
 * Se não for admin, redireciona para a home com mensagem de erro.
 *
 *   $middleware->alias([
 *       'admin' => \App\Http\Middleware\AdminMiddleware::class,
 *   ]);
 *
 * Uso nas rotas:
 *   Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
 *       // rotas do admin aqui
 *   });
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o usuário está logado E se é admin
        if (!$request->user() || !$request->user()->isAdmin()) {
            // abort(403) retorna a página de "Acesso Negado"
            abort(403, 'Acesso restrito a administradores.');
        }

        // Se passou na verificação, continua para a rota normalmente
        return $next($request);
    }
}
