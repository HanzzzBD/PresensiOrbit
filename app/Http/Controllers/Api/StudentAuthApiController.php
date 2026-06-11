<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\RespondsWithApi;
use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAuthApiController extends Controller
{
    use RespondsWithApi;

    public function registrationDisabled(): JsonResponse
    {
        return $this->error('Pendaftaran siswa hanya bisa dilakukan oleh admin.', 403);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $student = siswa::query()->where('email', $validated['email'])->first();

        if (!$student || !Hash::check($validated['password'], $student->password)) {
            return $this->error('Email atau password salah.', 401);
        }

        $token = $student->createApiToken(
            $validated['device_name'] ?? 'mobile',
            ['siswa'],
            now()->addDays(30)
        );

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->studentPayload($student),
        ], 'Login berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        return $this->success([
            'user' => $this->studentPayload($student),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        /** @var ApiToken|null $token */
        $token = $request->attributes->get('api_token');

        if ($token) {
            $token->delete();
        }

        return $this->success(message: 'Logout berhasil.');
    }

    private function studentPayload(siswa $student): array
    {
        return [
            'email' => $student->email,
            'nama_lengkap' => $student->nama_lengkap,
            'kelas' => $student->kelas,
            'divisi' => $student->divisi,
            'no_hp' => $student->no_hp,
            'gender' => $student->gender,
            'avatar' => $student->avatar,
            'avatar_url' => $this->avatarUrl($student->avatar),
        ];
    }

    private function avatarUrl(?string $avatar): ?string
    {
        if (!$avatar) {
            return null;
        }

        if (str_contains($avatar, 'assets/img/')) {
            return asset($avatar);
        }

        return asset('storage/'.$avatar);
    }
}
