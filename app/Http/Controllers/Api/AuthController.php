<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/auth/login  -> menerima email & password, mengembalikan Bearer token.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => 'Kredensial tidak cocok.']);
        }

        $token = $user->generateApiToken();
        $user->forceFill(['last_login_at' => now()])->save();

        $device = $credentials['device_name'] ?? 'unknown';
        ActivityLog::record('api_login', "{$user->name} login via API ({$device})");

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'expires_hint' => 'Token tidak kedaluwarsa otomatis; gunakan /api/auth/logout untuk mencabut.',
        ]);
    }

    /** GET /api/me */
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'last_login_at' => $user->last_login_at?->toIso8601String(),
        ]);
    }

    /** POST /api/auth/logout -> mencabut token aktif. */
    public function logout(Request $request)
    {
        $request->user()->forceFill(['api_token' => null])->save();

        return response()->json(['message' => 'Token berhasil dicabut.'], 200);
    }
}
