<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CitiesUpdateFromCsvSeeder extends Seeder
{
    /**
     * Map subadmin1_code (from CSV) to state name. If state does not exist it will be created.
     */
    private const SUBADMIN1_TO_STATE_NAME = [
        'PK.01' => 'Islamabad Capital Territory',
        'PK.02' => 'Balochistan',
        'PK.03' => 'Khyber Pakhtunkhwa',
        'PK.04' => 'Punjab',
        'PK.05' => 'Sindh',
        'PK.06' => 'Azad Jammu and Kashmir',
        'PK.07' => 'Gilgit-Baltistan',
        'PK.08' => 'Islamabad Capital Territory', // alternate code for ICT in CSV
    ];

    /**
     * Path to the cities CSV. Optional: set CITIES_CSV_PATH in .env.
     * If no file is present, embedded data is used (works on live without CSV).
     */
    protected string $csvPath;

    /** @var array<string, int> Cache: "countryId_stateName" => state_id */
    private array $stateCache = [];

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

            // Resolve state_id from subadmin1_code (create state if it does not exist)
            $subadmin1Code = trim($row['subadmin1_code'] ?? '');
            $stateId = null;
            if ($subadmin1Code !== '') {
                $stateName = self::SUBADMIN1_TO_STATE_NAME[$subadmin1Code] ?? 'Unknown';
                $stateId = $this->getOrCreateStateId($countryId, $stateName);
            }

            // Name: CSV has JSON like {"en":"Chuhar Jamali"} — use "en" only (skip other languages)
            $nameRaw = $row['name'] ?? '';
            $name = $this->extractNameEn($nameRaw);
            if ($name === '') {
                continue;
            }

            $slug = trim($row['slug'] ?? '');
            if ($slug === '') {
                $slug = Str::slug($name);
            }

            // Ensure unique (country_id, state_id, slug): if taken by another city, append id to slug
            $slug = $this->ensureUniqueCitySlug($countryId, $stateId, $slug, $id);

            $sortOrder = (int) ($row['sorting'] ?? 0);
            $active = (int) ($row['active'] ?? 0);

            $data = [
                'country_id' => $countryId,
                'state_id' => $stateId,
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
     * Ensure slug is unique for (country_id, state_id). If another city has it, append -{id}.
     */
    private function ensureUniqueCitySlug(int $countryId, ?int $stateId, string $slug, int $currentCityId): string
    {
        $query = DB::table('cities')
            ->where('country_id', $countryId)
            ->where('slug', $slug)
            ->where('id', '!=', $currentCityId);

        if ($stateId === null) {
            $query->whereNull('state_id');
        } else {
            $query->where('state_id', $stateId);
        }

        if ($query->exists()) {
            return $slug . '-' . $currentCityId;
        }

        return $slug;
    }

    /**
     * Get or create state by country and name; returns state id or null.
     */
    private function getOrCreateStateId(int $countryId, string $stateName): ?int
    {
        $cacheKey = $countryId . '_' . $stateName;
        if (isset($this->stateCache[$cacheKey])) {
            return $this->stateCache[$cacheKey];
        }

        $slug = Str::slug($stateName);
        $state = State::firstOrCreate(
            [
                'country_id' => $countryId,
                'slug' => $slug,
            ],
            [
                'name' => $stateName,
                'iso_code' => null,
                'is_top' => false,
                'sort_order' => 0,
            ]
        );

        $this->stateCache[$cacheKey] = $state->id;

        return $state->id;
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
