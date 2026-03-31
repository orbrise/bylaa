<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = BlogCategory::query()
            ->where('is_active', true)
            ->get();

        foreach ($categories as $category) {
            BlogPost::factory()
                ->count(3)
                ->for($category, 'category')
                ->sequence(
                    ['is_featured' => true],
                    ['is_featured' => false],
                    ['is_featured' => false],
                )
                ->create();
        }
    }
}
