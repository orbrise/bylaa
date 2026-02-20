<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesUpdateFromCsvSeeder extends Seeder
{
    /**
     * Path to the cities CSV. Optional: set CITIES_CSV_PATH in .env.
     * If no file is present, embedded data is used (works on live without CSV).
     */
    protected string $csvPath;

    public function __construct()
    {
        $this->csvPath = env('CITIES_CSV_PATH')
            ?? database_path('seeders/data/cities.csv');
    }

    /**
     * Run the database seeds.
     * Updates/inserts cities from CSV or embedded data. Skips language columns (uses "en" from name JSON only).
     */
    public function run(): void
    {
        $handle = $this->getCsvStream();
        if ($handle === null) {
            $this->command->error('Could not load cities data (no file and no embedded data).');
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return;
        }

        $countryCache = [];
        $updated = 0;
        $created = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $row = array_combine($header, $row);
            $id = (int) ($row['id'] ?? 0);
            if ($id < 1) {
                continue;
            }

            $countryCode = trim($row['country_code'] ?? '');
            if ($countryCode === '') {
                continue;
            }

            if (! isset($countryCache[$countryCode])) {
                $country = Country::where('iso_code', $countryCode)->first();
                if (! $country) {
                    $this->command->warn("Country not found for code: {$countryCode}. Skipping city id {$id}.");
                    continue;
                }
                $countryCache[$countryCode] = $country->id;
            }
            $countryId = $countryCache[$countryCode];

            // Name: CSV has JSON like {"en":"Chuhar Jamali"} — use "en" only (skip other languages)
            $nameRaw = $row['name'] ?? '';
            $name = $this->extractNameEn($nameRaw);
            if ($name === '') {
                continue;
            }

            $slug = trim($row['slug'] ?? '');
            if ($slug === '') {
                $slug = \Illuminate\Support\Str::slug($name);
            }

            $sortOrder = (int) ($row['sorting'] ?? 0);
            $active = (int) ($row['active'] ?? 0);

            $data = [
                'country_id' => $countryId,
                'state_id' => null,
                'name' => $name,
                'iso_code' => null,
                'slug' => $slug,
                'is_top' => false,
                'is_popular' => (bool) $active,
                'sort_order' => $sortOrder,
            ];

            $exists = DB::table('cities')->where('id', $id)->exists();
            if ($exists) {
                DB::table('cities')->where('id', $id)->update($data);
                $updated++;
            } else {
                DB::table('cities')->insert(array_merge($data, ['id' => $id]));
                $created++;
            }
        }

        fclose($handle);

        // Fix auto-increment if we inserted with explicit ids
        $maxId = DB::table('cities')->max('id');
        if ($maxId !== null) {
            DB::statement("ALTER TABLE cities AUTO_INCREMENT = " . ((int) $maxId + 1));
        }

        $this->command->info("Cities: {$created} created, {$updated} updated.");
    }

    /**
     * Extract English name from CSV "name" column (JSON or plain string).
     */
    private function extractNameEn(string $nameRaw): string
    {
        $nameRaw = trim($nameRaw);
        if ($nameRaw === '') {
            return '';
        }

        // Handle escaped JSON from CSV: {"en":"Chuhar Jamali"}
        $decoded = json_decode($nameRaw, true);
        if (is_array($decoded) && isset($decoded['en'])) {
            return trim((string) $decoded['en']);
        }

        return $nameRaw;
    }

    /**
     * Get CSV stream: from file if present, otherwise from embedded data (for live without CSV).
     */
    private function getCsvStream()
    {
        if (is_readable($this->csvPath)) {
            return fopen($this->csvPath, 'r');
        }
        $embeddedPath = database_path('seeders/data/cities_embedded.php');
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
