<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProjectImage>
 */
class ProjectImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'project_id' => Project::factory(),
            'image_path' => 'projects/sample/gallery-'.fake()->unique()->lexify('??????').'.webp',
            'alt_text' => fake()->sentence(6),
            'caption' => fake()->optional()->sentence(8),
            'sort_order' => 0,
        ];
    }
}
