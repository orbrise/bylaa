<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoryAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedClassesAttributes();
        $this->seedCommunityAttributes();
        $this->seedVehiclesAttributes();
    }

    /**
     * Seed attributes for Classes category.
     */
    private function seedClassesAttributes(): void
    {
        $classesCategory = Category::where('slug', 'classes')->first();
        
        if (!$classesCategory) {
            return;
        }

        $attributes = [
            [
                'name' => 'Start Date',
                'slug' => 'start-date',
                'type' => 'date',
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 1,
                'help_text' => 'The start date of the class',
            ],
            [
                'name' => 'End Date',
                'slug' => 'end-date',
                'type' => 'date',
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 2,
                'help_text' => 'The end date of the class',
            ],
            [
                'name' => 'Day of the Week',
                'slug' => 'day-of-week',
                'type' => 'select',
                'options' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                    'Sunday',
                    'Multiple Days',
                ],
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 3,
                'help_text' => 'Select the day(s) when the class is held',
            ],
        ];

        foreach ($attributes as $attr) {
            CategoryAttribute::create(array_merge($attr, [
                'category_id' => $classesCategory->id,
            ]));
        }
    }

    /**
     * Seed attributes for Community category.
     */
    private function seedCommunityAttributes(): void
    {
        $communityCategory = Category::where('slug', 'community')->first();
        
        if (!$communityCategory) {
            return;
        }

        // Note: Phone number and Website are already in ads table
        // These are common fields shown for all categories
        // Community category might have additional specific attributes if needed
    }

    /**
     * Seed attributes for Vehicles category.
     */
    private function seedVehiclesAttributes(): void
    {
        $vehiclesCategory = Category::where('slug', 'vehicles')->first();
        
        if (!$vehiclesCategory) {
            return;
        }

        $attributes = [
            [
                'name' => 'Make',
                'slug' => 'make',
                'type' => 'text',
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 1,
                'help_text' => 'Vehicle manufacturer (e.g., Toyota, Honda)',
            ],
            [
                'name' => 'Model',
                'slug' => 'model',
                'type' => 'text',
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 2,
                'help_text' => 'Vehicle model name',
            ],
            [
                'name' => 'Year',
                'slug' => 'year',
                'type' => 'number',
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 3,
                'help_text' => 'Manufacturing year',
                'validation_rules' => [
                    'min' => 1900,
                    'max' => date('Y') + 1,
                ],
            ],
            [
                'name' => 'Mileage',
                'slug' => 'mileage',
                'type' => 'number',
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 4,
                'help_text' => 'Vehicle mileage in kilometers',
            ],
            [
                'name' => 'Fuel Type',
                'slug' => 'fuel-type',
                'type' => 'select',
                'options' => [
                    'Petrol',
                    'Diesel',
                    'Electric',
                    'Hybrid',
                    'CNG',
                    'LPG',
                ],
                'is_required' => true,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 5,
                'help_text' => 'Type of fuel the vehicle uses',
            ],
            [
                'name' => 'Transmission',
                'slug' => 'transmission',
                'type' => 'select',
                'options' => [
                    'Manual',
                    'Automatic',
                    'CVT',
                ],
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 6,
                'help_text' => 'Transmission type',
            ],
            [
                'name' => 'Body Type',
                'slug' => 'body-type',
                'type' => 'select',
                'options' => [
                    'Sedan',
                    'SUV',
                    'Hatchback',
                    'Coupe',
                    'Convertible',
                    'Wagon',
                    'Van',
                    'Truck',
                    'Motorcycle',
                    'Scooter',
                ],
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 7,
                'help_text' => 'Vehicle body type',
            ],
            [
                'name' => 'Color',
                'slug' => 'color',
                'type' => 'text',
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 8,
                'help_text' => 'Vehicle color',
            ],
            [
                'name' => 'Engine Capacity',
                'slug' => 'engine-capacity',
                'type' => 'number',
                'is_required' => false,
                'is_searchable' => true,
                'is_filterable' => true,
                'sort_order' => 9,
                'help_text' => 'Engine capacity in CC',
            ],
            [
                'name' => 'Number of Owners',
                'slug' => 'number-of-owners',
                'type' => 'number',
                'is_required' => false,
                'is_searchable' => false,
                'is_filterable' => true,
                'sort_order' => 10,
                'help_text' => 'Number of previous owners',
                'validation_rules' => [
                    'min' => 1,
                ],
            ],
        ];

        foreach ($attributes as $attr) {
            CategoryAttribute::create(array_merge($attr, [
                'category_id' => $vehiclesCategory->id,
            ]));
        }
    }
}
