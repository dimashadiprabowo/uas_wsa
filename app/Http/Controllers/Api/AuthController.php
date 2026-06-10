<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @group Authentication
     *
     * Register user baru dan langsung mengembalikan token Sanctum.
     *
     * @bodyParam name string required Nama user. Example: Dimas Admin
     * @bodyParam email string required Email user. Example: dimas@example.com
     * @bodyParam password string required Password minimal 8 karakter. Example: password123
     * @bodyParam password_confirmation string required Konfirmasi password. Example: password123
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::query()->create($validated);
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Register berhasil.',
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    /**
     * @group Authentication
     *
     * Login user dan menghasilkan token Sanctum.
     *
     * @bodyParam email string required Email user. Example: admin@tokokomputer.test
     * @bodyParam password string required Password user. Example: password
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 422);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $token,
            'user' => $user,
        ]);
    }

    /**
     * @group Authentication
     *
     * @authenticated
     *
     * Logout user dan menghapus token saat ini.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}
