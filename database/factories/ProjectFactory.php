<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);
        $categories = (array) config('portfolio.categories', ['Full-stack Applications']);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'category' => fake()->randomElement($categories),
            'short_description' => fake()->sentence(14),
            'description' => fake()->paragraphs(2, true),
            'problem' => fake()->sentence(16),
            'purpose' => fake()->sentence(14),
            'contribution' => fake()->sentence(15),
            'year' => (string) fake()->numberBetween(2024, 2026),
            'role' => 'Full-stack Web Development',
            'technologies' => ['Laravel', 'PHP', 'Tailwind CSS', 'MySQL'],
            'features' => [
                'Server-side validation and clean MVC architecture',
                'Responsive dark editorial UI',
            ],
            'thumbnail_path' => null,
            'live_url' => null,
            'github_url' => null,
            'featured' => false,
            'published' => false,
            'sort_order' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published' => true,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published' => true,
            'featured' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published' => false,
            'featured' => false,
        ]);
    }
}
