<?php

namespace Database\Factories;

use App\Models\Ad;
use App\Models\AdImage;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

/**
 * @extends Factory<Ad>
 */
class AdFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(rand(3, 6), true);

        return [
            'user_id' => User::factory(),
            'category_id' => fn () => Category::query()->value('id')
                ?? throw new \RuntimeException('No categories in database. Seed categories before using AdFactory without category_id.'),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::random(8),
            'description' => fake()->paragraphs(rand(2, 4), true),
            'price' => fake()->randomFloat(2, 10, 2000),
            'condition' => fake()->randomElement(['new', 'used', 'for_parts']),
            'phone_number' => fake()->e164PhoneNumber(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'country_id' => null,
            'state_id' => null,
            'status' => 'draft',
            'views' => fake()->numberBetween(0, 500),
            'featured' => false,
        ];
    }

    /**
     * Attach the given number of stored fake images after the ad is created.
     */
    public function withImages(int $count = 3): static
    {
        $states = [];
        for ($i = 0; $i < $count; $i++) {
            $states[] = [
                'is_primary' => $i === 0,
                'sort_order' => $i,
            ];
        }

        return $this->has(
            AdImage::factory()
                ->count($count)
                ->state(new Sequence(...$states)),
            'images'
        );
    }
}
