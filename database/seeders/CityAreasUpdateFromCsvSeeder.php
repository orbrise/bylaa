<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CityAreasUpdateFromCsvSeeder extends Seeder
{
    /**
     * Path to the areas CSV. Optional: set AREAS_CSV_PATH in .env.
     * If no file is present, embedded data is used (works on live without CSV).
     */
    protected string $csvPath;

    public function __construct()
    {
        $this->csvPath = env('AREAS_CSV_PATH')
            ?? database_path('seeders/data/areas.csv');
    }

    /**
     * Run the database seeds.
     * Updates/inserts city areas from CSV or embedded data. Run CitiesUpdateFromCsvSeeder first so city_id exists.
     */
    public function run(): void
    {
        $handle = $this->getCsvStream();
        if ($handle === null) {
            $this->command->error('Could not load areas data (no file and no embedded data).');
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $row = array_combine($header, $row);
            $id = (int) ($row['id'] ?? 0);
            $cityId = (int) ($row['city_id'] ?? 0);
            $name = trim($row['name'] ?? '');
            $slug = trim($row['slug'] ?? '');

            if ($id < 1 || $cityId < 1 || $name === '') {
                $skipped++;
                continue;
            }

            // Ensure city exists (from cities CSV seeder)
            $cityExists = DB::table('cities')->where('id', $cityId)->exists();
            if (! $cityExists) {
                $this->command->warn("City id {$cityId} not found. Skipping area id {$id}.");
                $skipped++;
                continue;
            }

            if ($slug === '') {
                $slug = \Illuminate\Support\Str::slug($name);
            }

            $data = [
                'city_id' => $cityId,
                'name' => $name,
                'slug' => $slug,
                'is_popular' => false,
                'sort_order' => 0,
            ];

            // Upsert by (city_id, slug) to respect unique constraint and avoid duplicate slug per city
            $existing = DB::table('city_areas')->where('city_id', $cityId)->where('slug', $slug)->first();
            if ($existing) {
                DB::table('city_areas')->where('id', $existing->id)->update($data);
                $updated++;
            } else {
                DB::table('city_areas')->insert($data);
                $created++;
            }
        }

        fclose($handle);

        $this->command->info("City areas: {$created} created, {$updated} updated, {$skipped} skipped.");
    }

    /**
     * Get CSV stream: from file if present, otherwise from embedded data (for live without CSV).
     */
    private function getCsvStream()
    {
        if (is_readable($this->csvPath)) {
            return fopen($this->csvPath, 'r');
        }
        $embeddedPath = database_path('seeders/data/areas_embedded.php');
        if (is_readable($embeddedPath)) {
            $csv = require $embeddedPath;
            $h = fopen('php://memory', 'r+');
            fwrite($h, $csv);
            rewind($h);
            return $h;
        }
        return null;
    }
}
