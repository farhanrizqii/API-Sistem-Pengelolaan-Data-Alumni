<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 🟢 REGISTER (Endpoint: POST /api/register)
    public function register(Request $request)
    {
        // 1. Validasi data
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:users|max:255',
            'email' => 'nullable|email|unique:users|max:255',
            'password' => 'required|string|min:6|confirmed', // 'confirmed' butuh field password_confirmation
        ]);

        // 2. Buat user baru
        $user = User::create([
            'name'     => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Berikan response
        return response()->json([
            'message' => 'Registrasi berhasil ✅',
            'user' => $user
        ], 201);
    }

    // 🟡 LOGIN (Endpoint: POST /api/login)
    public function login(Request $request)
    {
        // 1. Validasi data
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Cek user ada dan password benar
        $user = User::where('username', $validated['username'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Username atau password salah ❌'], 401);
        }

        // 3. Buat token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Berikan response
        return response()->json([
            'message' => 'Login berhasil ✅',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    // 🔴 LOGOUT (Endpoint: POST /api/logout)
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        // Ini hanya bisa dipanggil jika user sudah terautentikasi (via middleware)
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil ✅']);
    }
}