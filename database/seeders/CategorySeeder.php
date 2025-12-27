<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = $this->getCategoriesData();

        foreach ($categories as $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'slug' => $this->generateSlug($categoryData['name']),
                'icon' => $categoryData['icon'] ?? null,
                'color' => $categoryData['color'] ?? null,
                'level' => 1,
                'sort_order' => $categoryData['sort_order'] ?? 0,
                'is_active' => true,
            ]);

            // Create subcategories (level 2)
            if (isset($categoryData['subcategories'])) {
                $subSortOrder = 0;
                foreach ($categoryData['subcategories'] as $subData) {
                    $subcategory = Category::create([
                        'name' => is_array($subData) ? $subData['name'] : $subData,
                        'slug' => $this->generateSlug(is_array($subData) ? $subData['name'] : $subData, $category->slug),
                        'icon' => is_array($subData) && isset($subData['icon']) ? $subData['icon'] : null,
                        'color' => is_array($subData) && isset($subData['color']) ? $subData['color'] : $category->color,
                        'parent_id' => $category->id,
                        'level' => 2,
                        'sort_order' => $subSortOrder++,
                        'is_active' => true,
                    ]);

                    // Create sub-subcategories (level 3)
                    if (is_array($subData) && isset($subData['subcategories'])) {
                        $subSubSortOrder = 0;
                        foreach ($subData['subcategories'] as $subSubName) {
                            Category::create([
                                'name' => $subSubName,
                                'slug' => $this->generateSlug($subSubName, $subcategory->slug),
                                'color' => $subcategory->color,
                                'parent_id' => $subcategory->id,
                                'level' => 3,
                                'sort_order' => $subSubSortOrder++,
                                'is_active' => true,
                            ]);
                        }
                    }
                }
            }
        }
    }

    /**
     * Generate a unique slug for a category.
     */
    private function generateSlug(string $name, ?string $parentSlug = null): string
    {
        $slug = Str::slug($name);
        
        if ($parentSlug) {
            $slug = $parentSlug . '-' . $slug;
        }

        // Ensure uniqueness
        $originalSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Get all categories data.
     */
    private function getCategoriesData(): array
    {
        return [
            [
                'name' => 'Classes',
                'icon' => 'classes',
                'color' => '#9B59B6', // Purple
                'sort_order' => 1,
                'subcategories' => [
                    'Art, Music & Dance Classes',
                    'Computer Classes',
                    'Continuing Education',
                    'Language Classes',
                    'Sports & Fitness Classes',
                    'SSC Exam Coaching',
                    'Tutoring & Learning Centres',
                    'Other Classes',
                ],
            ],
            [
                'name' => 'Community',
                'icon' => 'community',
                'color' => '#1ABC9C', // Teal
                'sort_order' => 2,
                'subcategories' => [
                    'Activity Partners',
                    'Artists',
                    'Creche & Babysitter',
                    'Home Care & Old Age Homes',
                    'Household Help',
                    'Lost & Found',
                    'Missed Connections',
                    'Musicians & Bands',
                    'Pet Sitting',
                    'Rideshare & Carpool',
                    'Skills & Language Swap',
                ],
            ],
            [
                'name' => 'Events',
                'icon' => 'events',
                'color' => '#E91E63', // Pink
                'sort_order' => 3,
                'subcategories' => [
                    'Concerts',
                    'Cultural Events',
                    'Sporting Events',
                    'Theater & Comedy Shows',
                    'Other Events',
                ],
            ],
            [
                'name' => 'For Sale',
                'icon' => 'for-sale',
                'color' => '#F39C12', // Orange
                'sort_order' => 4,
                'subcategories' => [
                    [
                        'name' => 'Baby & Kids',
                        'subcategories' => [],
                    ],
                    [
                        'name' => 'Fashion & Beauty',
                        'subcategories' => [
                            'Accessories & Jewellery',
                            'Baby & Kids Clothes',
                            'Health & Beauty Products',
                            "Men's Clothes",
                            "Women's Clothes",
                        ],
                    ],
                    [
                        'name' => 'Hobby & Leisure',
                        'subcategories' => [],
                    ],
                    [
                        'name' => 'Home & Garden',
                        'subcategories' => [],
                    ],
                    [
                        'name' => 'Multimedia & Electronics',
                        'subcategories' => [
                            'Laptops, Notebooks & Accessories',
                            'Mobile Phones & Accessories',
                            'Audio & Headphones',
                            'TV & Video',
                        ],
                    ],
                    [
                        'name' => 'Music, Movies & Books',
                        'subcategories' => [],
                    ],
                ],
            ],
            [
                'name' => 'Industrial',
                'icon' => 'industrial',
                'color' => '#8B4513', // Brown
                'sort_order' => 5,
                'subcategories' => [
                    'Construction Services',
                    'Construction Materials',
                    'Equipment for Businesses',
                    'Healthcare, Lab & Dental',
                    'Heavy Machinery',
                    'Light Machinery',
                    'Metalworking & Manufacturing',
                ],
            ],
            [
                'name' => 'Jobs',
                'icon' => 'jobs',
                'color' => '#3498DB', // Blue
                'sort_order' => 6,
                'subcategories' => [
                    'Accounting, Financing & Banking',
                    'Administrative & Support',
                    'Arts & Culture',
                    'BPO & KPO',
                    'Construction & Manufacturing',
                    'Design & Architecture',
                    'Education & Training',
                    'Engineering',
                    'Estate Agents & Property Brokers',
                    'Government & Public Service',
                    'Healthcare, Beauty & Wellness',
                    'Hospitality, Tourism & Travel',
                    'Information Technology',
                    'Labour',
                    'Legal & Consulting',
                    'Marketing, Advertising & PR',
                    'Multi Level Marketing',
                    'Recruitment & HR',
                    'Retail, Food & Wholesale',
                    'Sales & Distribution',
                    'Service',
                    'Social Work & Nonprofit',
                    'Technician Jobs',
                    'Transportation & Logistics',
                    'Other Jobs',
                    'Fresher',
                    'Part Time Jobs & Side Jobs',
                    'Traineeships',
                    'Internships',
                ],
            ],
            [
                'name' => 'Personals',
                'icon' => 'personals',
                'color' => '#E74C3C', // Red
                'sort_order' => 7,
                'subcategories' => [
                    'Matrimonials (marriage, brides, grooms)',
                    'Dating, Romance, Long Term Relationship (LTR)',
                    'Sex with No Strings Attached (NSA)',
                    'Erotic Services (massages, strippers, etc.)',
                ],
            ],
            [
                'name' => 'Real Estate',
                'icon' => 'real-estate',
                'color' => '#27AE60', // Green
                'sort_order' => 8,
                'subcategories' => [
                    'Flats for Rent',
                    'Flatmates',
                    'Rooms for Rent',
                    'Houses for Rent',
                    'Commercial Space for Rent',
                    'Parking',
                    'Holiday Rentals',
                    'Flats for Sale',
                    'Houses for Sale',
                    'Commercial Space for Sale',
                    'Land for Sale',
                    'International Property',
                    'Land for Rent',
                    'Garden for Rent',
                ],
            ],
            [
                'name' => 'Services',
                'icon' => 'services',
                'color' => '#9B59B6', // Purple
                'sort_order' => 9,
                'subcategories' => [
                    'Automotive Services',
                    'Cleaning Services',
                    'Computer & Tech Help',
                    'Construction Services',
                    'Creative & Design Services',
                    'Digital Marketing Services',
                    'Esoteric & Astrology',
                    'Event Services',
                    'Health & Beauty Services',
                    'Home Services',
                    'Insurance & Financial Services',
                    'Lawn & Garden Services',
                    'Legal Services',
                    'Moving & Storage Services',
                    'Office Services',
                    'Pet Services',
                    'Photo Services',
                    'Real Estate Services',
                    'Recruitment & HR Services',
                    'Translation Services',
                    'Travel Services',
                    'Tutoring & Learning Centres',
                    'Vehicle Rentals',
                    'Web Services',
                    'Other Services',
                ],
            ],
            [
                'name' => 'Vehicles',
                'icon' => 'vehicles',
                'color' => '#6C3483', // Dark Purple
                'sort_order' => 10,
                'subcategories' => [
                    'Cars',
                    'Auto Rickshaws',
                    'Cycles',
                    'Motorcycles & Motorbikes',
                    'Boats',
                    'RVs & Trailers',
                    'Trucks & Lorries',
                    'Car Parts & Accessories',
                    'Motorcycle Parts & Accessories',
                    'Heavy Machinery',
                ],
            ],
        ];
    }
}
