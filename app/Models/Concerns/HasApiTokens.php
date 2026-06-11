<?php

namespace App\Models\Concerns;

use App\Models\ApiToken;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

trait HasApiTokens
{
    public function apiTokens(): MorphMany
    {
        return $this->morphMany(
            ApiToken::class,
            'tokenable',
            'tokenable_type',
            'tokenable_id',
            $this->getKeyName()
        );
    }

    public function createApiToken(
        string $name = 'mobile',
        array $abilities = ['*'],
        ?CarbonInterface $expiresAt = null
    ): string {
        $plainTextToken = Str::random(80);

        $this->apiTokens()->create([
            'name' => $name,
            'token_hash' => hash('sha256', $plainTextToken),
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
        ]);

        return $plainTextToken;
    }
}
