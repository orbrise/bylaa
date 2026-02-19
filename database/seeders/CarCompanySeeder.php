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
     * Imports from database/seeders/data/car_companies.csv if present (columns: name, slug, sort_order, status, is_popular).
     * Slug is optional (generated from name). sort_order, status, is_popular default to 1, 1, 0.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders/data/car_companies.csv');

        if (file_exists($csvPath)) {
            $this->seedFromCsv($csvPath);
            return;
        }

        $this->seedDefaultMakes();
    }

    /**
     * Import car companies (Make) from CSV.
     * Expected columns: name (required), slug (optional), sort_order (optional), status (optional), is_popular (optional).
     * Header row is required. Slug is auto-generated from name if empty.
     */
    protected function seedFromCsv(string $path): void
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->command?->warn("Could not open {$path}, falling back to default makes.");
            $this->seedDefaultMakes();
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            $this->seedDefaultMakes();
            return;
        }

        $header = array_map('trim', $header);
        $nameIndex = $this->findColumnIndex($header, ['name', 'make', 'make_company', 'company']);
        if ($nameIndex === null) {
            fclose($handle);
            $this->command?->warn('CSV must have a "name" (or make/make_company/company) column.');
            $this->seedDefaultMakes();
            return;
        }

        $slugIndex = $this->findColumnIndex($header, ['slug']);
        $sortOrderIndex = $this->findColumnIndex($header, ['sort_order']);
        $statusIndex = $this->findColumnIndex($header, ['status', 'active']);
        $popularIndex = $this->findColumnIndex($header, ['is_popular', 'popular']);

        $sortOrder = 0;
        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) <= $nameIndex) {
                continue;
            }
            $name = trim((string) $row[$nameIndex]);
            if ($name === '') {
                continue;
            }

            $slug = $slugIndex !== null && isset($row[$slugIndex]) && trim((string) $row[$slugIndex]) !== ''
                ? Str::slug(trim($row[$slugIndex]))
                : Str::slug($name);

            $sortOrder++;
            $sortOrderValue = $sortOrder;
            if ($sortOrderIndex !== null && isset($row[$sortOrderIndex]) && is_numeric(trim($row[$sortOrderIndex]))) {
                $sortOrderValue = (int) trim($row[$sortOrderIndex]);
            }

            $status = true;
            if ($statusIndex !== null && isset($row[$statusIndex])) {
                $v = strtolower(trim((string) $row[$statusIndex]));
                $status = in_array($v, ['1', 'true', 'yes', 'active'], true);
            }

            $isPopular = false;
            if ($popularIndex !== null && isset($row[$popularIndex])) {
                $v = strtolower(trim((string) $row[$popularIndex]));
                $isPopular = in_array($v, ['1', 'true', 'yes'], true);
            }

            CarCompany::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'sort_order' => $sortOrderValue,
                    'status' => $status,
                    'is_popular' => $isPopular,
                ]
            );
        }

        fclose($handle);
    }

    /**
     * @param array<int, string> $header
     * @param array<int, string> $possibleNames
     */
    private function findColumnIndex(array $header, array $possibleNames): ?int
    {
        foreach ($possibleNames as $name) {
            $i = array_search(strtolower($name), array_map('strtolower', $header), true);
            if ($i !== false) {
                return (int) $i;
            }
        }
        return null;
    }

    /**
     * Seed default list of car makes (used when no CSV or as fallback).
     */
    protected function seedDefaultMakes(): void
    {
        $companies = [
            'Toyota', 'Honda', 'Suzuki', 'Nissan', 'Adam', 'Audi', 'BAIC', 'Bentley', 'BMW', 'Buick',
            'Cadillac', 'Changan', 'Chery', 'Chevrolet', 'Chrysler', 'Classic & Antiques', 'Daewoo',
            'Daihatsu', 'Datsun', 'DFSK', 'Dodge', 'Dongfeng', 'FAW', 'Fiat', 'Ford', 'GMC', 'Haval',
            'Hino', 'Hummer', 'Hyundai', 'Isuzu', 'JAC', 'Jaguar', 'Jeep', 'JW Forland', 'KIA',
            'Land Rover', 'Lexus', 'Mazda', 'Mercedes', 'MG', 'Mitsubishi', 'Peugeot', 'Porsche',
            'Prince', 'Proton', 'Range Rover', 'Renault', 'Ssangyong', 'Subaru', 'Tesla', 'United',
            'Volkswagen',
        ];

        foreach ($companies as $index => $company) {
            CarCompany::updateOrCreate(
                ['slug' => Str::slug($company)],
                [
                    'name' => $company,
                    'sort_order' => $index + 1,
                    'status' => true,
                    'is_popular' => false,
                ]
            );
        }
    }
}
