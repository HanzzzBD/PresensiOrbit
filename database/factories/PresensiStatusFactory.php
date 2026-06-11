<?php

namespace Database\Factories;

use App\Models\PresensiStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class PresensiStatusFactory extends Factory
{
    protected $model = PresensiStatus::class;

    public function definition(): array
    {
        return [
            'status' => false,
        ];
    }
}
