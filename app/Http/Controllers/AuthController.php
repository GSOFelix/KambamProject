<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Email ou senha incorretos'
                ]
            ], 401);
        }

        $tokenData = $user->createToken();

        return response()->json([
            'user' => $user,
            'token' => $tokenData
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $token = $request->bearerToken();

        if ($token) {
            $user = $request->user();
            $user->revokeToken($token);
        }

        return response()->json(['message' => 'Logout realizado com sucesso']);
    }

    // Refresh token
    public function refresh(Request $request)
    {
        $request->validate([
            'refresh_token' => 'required|string',
        ]);

        $user = $request->user();
        $newToken = $user->refreshToken($request->refresh_token);

        if (!$newToken) {
            return response()->json([
                'error' => [
                    'code' => 'REFRESH_TOKEN_INVALID',
                    'message' => 'Refresh token inválido ou expirado'
                ]
            ], 401);
        }

        return response()->json(['token' => $newToken]);
    }
}
