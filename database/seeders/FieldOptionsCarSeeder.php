<?php

namespace Database\Seeders;

use App\Models\CarCompany;
use App\Models\CarModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Import Car Makes (CarCompany) and Car Models (CarModel) from the legacy
 * "field options" CSV format:
 *
 *   id, field_id, value, parent_id, lft, rgt, depth
 *
 * - field_id 39 = Make Company. Rows with field_id=39 and parent_id 0/NULL = car makes.
 * - Car models: rows where field_id = <id of a make row> (e.g. field_id=318 for Toyota models),
 *   or where parent_id = <id of a make row>. value is JSON like {"en":"Toyota"}; we use "en" for the name.
 *
 * Place your CSV at: database/seeders/data/field_options_car.csv
 * Run: php artisan db:seed --class=FieldOptionsCarSeeder
 */
class FieldOptionsCarSeeder extends Seeder
{
    private const FIELD_ID_MAKE = 39;

    /** @var array<int, string> source option id => make name */
    private array $makeIdToName = [];

    /** @var array<int, array<int, string>> source make option id => [option id => model name] */
    private array $modelsByMakeId = [];

    public function run(): void
    {
        $path = database_path('seeders/data/field_options_car.csv');
        if (!file_exists($path)) {
            $this->command?->warn('File not found: ' . $path);
            $this->command?->info('Create it with columns: id,field_id,value,parent_id (and optionally lft,rgt,depth).');
            return;
        }

        $this->parseCsv($path);
        $this->seedCarCompanies();
        $this->seedCarModels();
    }

    private function parseCsv(string $path): void
    {
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return;
        }
        $header = array_map('trim', $header);
        $idIdx = $this->columnIndex($header, 'id');
        $fieldIdIdx = $this->columnIndex($header, 'field_id');
        $valueIdx = $this->columnIndex($header, 'value');
        $parentIdIdx = $this->columnIndex($header, 'parent_id');

        if ($idIdx === null || $fieldIdIdx === null || $valueIdx === null || $parentIdIdx === null) {
            $this->command?->warn('CSV must have columns: id, field_id, value, parent_id');
            fclose($handle);
            return;
        }

        $allRows = [];
        while (($row = fgetcsv($handle)) !== false) {
            $allRows[] = $row;
        }
        fclose($handle);

        // First pass: collect Make companies (field_id=39, parent_id 0/NULL)
        foreach ($allRows as $row) {
            if (count($row) <= max($idIdx, $fieldIdIdx, $valueIdx, $parentIdIdx)) {
                continue;
            }
            $id = (int) trim($row[$idIdx]);
            $fieldId = (int) trim($row[$fieldIdIdx]);
            $value = trim($row[$valueIdx] ?? '');
            $parentIdRaw = isset($row[$parentIdIdx]) ? trim($row[$parentIdIdx]) : '';

            if ($fieldId !== self::FIELD_ID_MAKE) {
                continue;
            }
            if ($parentIdRaw !== '' && $parentIdRaw !== '0' && $parentIdRaw !== 'NULL') {
                continue;
            }
            $name = $this->extractEnValue($value);
            if ($name !== null && $name !== '') {
                $this->makeIdToName[$id] = $name;
            }
        }

        // Second pass: collect Models. In your export, model rows have field_id = parent make's id
        // (e.g. field_id=318 for Toyota models). Also accept parent_id = make id for alternate format.
        foreach ($allRows as $row) {
            if (count($row) <= max($idIdx, $fieldIdIdx, $valueIdx, $parentIdIdx)) {
                continue;
            }
            $id = (int) trim($row[$idIdx]);
            $fieldId = trim($row[$fieldIdIdx]);
            $value = trim($row[$valueIdx] ?? '');
            $parentIdRaw = isset($row[$parentIdIdx]) ? trim($row[$parentIdIdx]) : '';

            $makeId = null;
            if (isset($this->makeIdToName[(int) $fieldId])) {
                $makeId = (int) $fieldId;
            } elseif ($parentIdRaw !== '' && $parentIdRaw !== 'NULL') {
                $pid = (int) $parentIdRaw;
                if (isset($this->makeIdToName[$pid])) {
                    $makeId = $pid;
                }
            }
            if ($makeId === null) {
                continue;
            }
            $name = $this->extractEnValue($value);
            if ($name !== null && $name !== '') {
                if (!isset($this->modelsByMakeId[$makeId])) {
                    $this->modelsByMakeId[$makeId] = [];
                }
                $this->modelsByMakeId[$makeId][$id] = $name;
            }
        }
    }

    private function extractEnValue(string $value): ?string
    {
        $decoded = json_decode($value, true);
        if (!is_array($decoded)) {
            return null;
        }
        $en = $decoded['en'] ?? null;
        return $en === null ? null : trim((string) $en);
    }

    private function columnIndex(array $header, string $name): ?int
    {
        $lower = strtolower($name);
        foreach ($header as $i => $col) {
            if (strtolower(trim($col)) === $lower) {
                return $i;
            }
        }
        return null;
    }

    private function seedCarCompanies(): void
    {
        $sortOrder = 0;
        foreach ($this->makeIdToName as $name) {
            $sortOrder++;
            CarCompany::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'sort_order' => $sortOrder,
                    'status' => true,
                    'is_popular' => false,
                ]
            );
        }
    }

    private function seedCarModels(): void
    {
        foreach ($this->modelsByMakeId as $sourceMakeId => $models) {
            $makeName = $this->makeIdToName[$sourceMakeId] ?? null;
            if ($makeName === null) {
                continue;
            }
            $company = CarCompany::where('name', $makeName)->first();
            if (!$company) {
                continue;
            }

            $usedSlugs = [];
            foreach ($models as $modelName) {
                if ($modelName === '') {
                    continue;
                }
                $baseSlug = Str::slug($company->slug . '-' . $modelName);
                $slug = $baseSlug;
                $counter = 0;
                while (isset($usedSlugs[$slug])) {
                    $counter++;
                    $slug = $baseSlug . '-' . $counter;
                }
                $usedSlugs[$slug] = true;

                CarModel::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'car_company_id' => $company->id,
                        'name' => $modelName,
                        'status' => true,
                    ]
                );
            }
        }
    }
}
