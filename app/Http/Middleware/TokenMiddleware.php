<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TokenMiddleware
{
    
    public function handle(Request $request, Closure $next)
    {
         $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json([
                'error' => [
                    'code' => 'TOKEN_MISSING',
                    'message' => 'Token de acesso é obrigatório'
                ]
            ], 401);
        }
        
        $user = User::findByToken($token);
        
        if (!$user) {
            return response()->json([
                'error' => [
                    'code' => 'TOKEN_INVALID',
                    'message' => 'Token inválido ou expirado'
                ]
            ], 401);
        }
        
        // Disponibilizar usuário para o controller
        $request->setUserResolver(function () use ($user) {
            return $user;
        });
        
        return $next($request);
    }
}
