<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isActive()) {
            abort(403);
        }

        if (! $user->isSeller() || ! $user->hasApprovedStore()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'A tua loja ainda não está aprovada. Conclui o pedido de abertura de loja para acederes à área de vendedor.');
        }

        return $next($request);
    }
}
