<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\ApiToken;
use App\Models\siswa;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $plainTextToken = $request->bearerToken();

        if (!$plainTextToken) {
            return $this->unauthorized();
        }

        $token = ApiToken::findFromPlainText($plainTextToken);

        if (!$token) {
            return $this->unauthorized();
        }

        if ($token->isExpired()) {
            $token->delete();

            return $this->unauthorized('Token expired.');
        }

        $expectedModel = match ($role) {
            'siswa' => siswa::class,
            'admin' => Admin::class,
            default => null,
        };

        if ($expectedModel !== null && $token->tokenable_type !== $expectedModel) {
            return $this->forbidden();
        }

        $user = $token->tokenable;

        if (!$user) {
            $token->delete();

            return $this->unauthorized();
        }

        $guard = match (true) {
            $user instanceof siswa => 'siswa',
            $user instanceof Admin => 'admin',
            default => null,
        };

        if ($guard === null) {
            return $this->unauthorized();
        }

        Auth::shouldUse($guard);
        Auth::guard($guard)->setUser($user);

        $request->setUserResolver(static fn () => $user);
        $request->attributes->set('api_token', $token);

        $token->forceFill(['last_used_at' => now()])->save();

        return $next($request);
    }

    private function unauthorized(string $message = 'Unauthenticated.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 401);
    }

    private function forbidden(string $message = 'Forbidden.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 403);
    }
}
