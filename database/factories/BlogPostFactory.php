<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<BlogPost>
 */
class BlogPostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $description = fake()->sentence(16);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 999999),
            'description' => $description,
            'body' => '<p>'.fake()->paragraph(3).'</p><p>'.fake()->paragraph(4).'</p>',
            'meta_title' => Str::limit($title, 255, ''),
            'meta_description' => Str::limit($description, 500, ''),
            'is_published' => true,
            'is_featured' => false,
            'published_at' => fake()->dateTimeBetween('-45 days', 'now'),
        ];
    }
}
