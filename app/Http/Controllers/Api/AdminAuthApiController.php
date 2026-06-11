<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\RespondsWithApi;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\ApiToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthApiController extends Controller
{
    use RespondsWithApi;

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $admin = Admin::query()->where('username', $validated['username'])->first();

        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return $this->error('Username atau password salah.', 401);
        }

        if (!$admin->is_active) {
            return $this->error('Akun admin telah dinonaktifkan.', 403);
        }

        $token = $admin->createApiToken(
            $validated['device_name'] ?? 'mobile',
            ['admin'],
            now()->addDays(30)
        );

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->adminPayload($admin),
        ], 'Login admin berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var Admin $admin */
        $admin = $request->user();

        return $this->success([
            'user' => $this->adminPayload($admin),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var ApiToken|null $token */
        $token = $request->attributes->get('api_token');

        if ($token) {
            $token->delete();
        }

        return $this->success(message: 'Logout admin berhasil.');
    }

    private function adminPayload(Admin $admin): array
    {
        return [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
            'username' => $admin->username,
            'role' => $admin->role,
            'is_active' => $admin->is_active,
        ];
    }
}
