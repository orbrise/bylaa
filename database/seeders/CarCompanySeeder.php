<?php

namespace Database\Seeders;

use App\Models\CarCompany;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CarCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            'Toyota', 'Honda', 'Suzuki', 'Nissan', 'Adam', 'Audi', 'BAIC', 'Bentley', 'BMW', 'Buick',
            'Cadilac', 'Changan', 'Chery', 'Chevrolet', 'Chrysler', 'Classic & Antiques', 'Daewoo',
            'Daihatsu', 'Datsun', 'DFSK', 'Dodge', 'Dongfeng', 'FAW', 'Fiat', 'Ford', 'GMC', 'Haval',
            'Hino', 'Hummer', 'Hyundai', 'Isuzu', 'JAC', 'Jaguar', 'Jeep', 'JW Forland', 'KIA',
            'Land Rover', 'Lexus', 'Mazda', 'Mercedes', 'MG', 'Mitsubishi', 'Peugeot', 'Porsche',
            'Prince', 'Proton', 'Range Rover', 'Renault', 'Ssangyong', 'Subaru', 'Tesla', 'United',
            'Volkswagen',
        ];

        foreach ($companies as $index => $company) {
            CarCompany::create([
                'name' => $company,
                'slug' => Str::slug($company),
                'sort_order' => $index + 1,
                'status' => true,
                'is_popular' => false,
            ]);
        }
    }
}
