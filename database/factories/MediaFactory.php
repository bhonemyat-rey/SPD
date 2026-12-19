<?php

namespace Database\Factories;

use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Media>
 */
class MediaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $filename = fake()->unique()->lexify('image-??????').'.webp';

        return [
            'filename' => $filename,
            'disk' => 'public',
            'path' => 'media/library/'.$filename,
            'mime_type' => 'image/webp',
            'size' => fake()->numberBetween(12000, 480000),
            'width' => 1200,
            'height' => 800,
            'alt_text' => fake()->sentence(5),
        ];
    }
}
