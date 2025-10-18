<?php

namespace App\Domains\Account\Actions;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Laravel\Passport\Bridge\RefreshTokenRepository;

class AuthController extends Controller
{
    public function __construct(
        protected RefreshTokenRepository $refreshTokenRepository,
    ) {}

    public function showLoginForm(): Factory|View
    {
        return view('auth.login');
    }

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
                'errors' => $response->json(),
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

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $accessToken = $user->currentAccessToken(); // logout one device
            //  $user->tokens()->delete(); // logout all devices

            if ($accessToken) {
                DB::table('oauth_refresh_tokens')
                    ->where('access_token_id', $accessToken->id)
                    ->update(['revoked' => true]);
            }

            $accessToken?->delete();
        }

        return response()->json([
            'message' => __('Logged out successfully'),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    public function handleCallback()
    {
        dd(1111);
    }
}
