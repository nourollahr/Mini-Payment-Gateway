<?php

namespace App\Domains\Account\Actions;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($data)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('api-token');

        return response()->json([
            'user' => $user,
            'token' => [
                'token_type' => $token->tokenType,
                'expires_in' => $token->expiresIn,
                'access_token' => $token->accessToken,
            ],
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        $request->validate([
            'refresh_token' => ['required', 'string'],
        ]);

        $passwordGrantClient = Config::get('passport.password_client');

        $response = Http::asForm()->post(url('/oauth/token'), [
            'grant_type' => 'refresh_token',
            'refresh_token' => $request->refresh_token,
            'client_id' => $passwordGrantClient['id'],
            'client_secret' => $passwordGrantClient['secret'],
            'scope' => '',
        ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Invalid refresh token',
                'errors' => $response->json()
            ], 401);
        }

        $tokenData = $response->json();

        return response()->json([
            'access_token' => $tokenData['access_token'],
            'refresh_token' => $tokenData['refresh_token'],
            'expires_in' => $tokenData['expires_in'],
            'token_type' => $tokenData['token_type'],
        ]);
    }
}
