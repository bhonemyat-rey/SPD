<?php

namespace Database\Factories;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialLink>
 */
class SocialLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'platform' => 'github',
            'label' => 'GitHub',
            'handle' => '@'.fake()->userName(),
            'url' => 'https://github.com/'.fake()->userName(),
            'icon' => 'github',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
