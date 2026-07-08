<?php

namespace Database\Factories;

use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'url' => fake()->imageUrl(640, 480, 'animals', true), // Genera una URL de imagen falsa
            'imageable_id' => null,   // Laravel asignará esto automáticamente al asociarlo
            'imageable_type' => null, // Laravel asignará esto automáticamente al asociarlo
        ];
    }
}
