<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for hot queries that run on every cache miss (category tree builds,
 * listing page sorts, settings lookups). The cache layer absorbs most reads,
 * but cache misses on cold-start or after a deploy still need to be fast.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories')) {
            $this->addIndexIfMissing('categories', ['parent_id', 'is_active', 'sort_order'], 'categories_parent_active_sort_idx');
            $this->addIndexIfMissing('categories', ['slug', 'is_active'], 'categories_slug_active_idx');
        }

        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key')) {
            $this->addIndexIfMissing('settings', ['key'], 'settings_key_idx');
        }

        if (Schema::hasTable('cities')) {
            $this->addIndexIfMissing('cities', ['country_id', 'is_top', 'sort_order'], 'cities_country_top_sort_idx');
            $this->addIndexIfMissing('cities', ['state_id', 'sort_order'], 'cities_state_sort_idx');
        }

        if (Schema::hasTable('states')) {
            $this->addIndexIfMissing('states', ['country_id', 'is_top', 'sort_order'], 'states_country_top_sort_idx');
        }

        if (Schema::hasTable('city_areas')) {
            $this->addIndexIfMissing('city_areas', ['city_id', 'sort_order'], 'city_areas_city_sort_idx');
            $this->addIndexIfMissing('city_areas', ['is_popular', 'sort_order'], 'city_areas_popular_sort_idx');
        }
    }

    public function down(): void
    {
        $this->dropIndexIfExists('categories', 'categories_parent_active_sort_idx');
        $this->dropIndexIfExists('categories', 'categories_slug_active_idx');
        $this->dropIndexIfExists('settings', 'settings_key_idx');
        $this->dropIndexIfExists('cities', 'cities_country_top_sort_idx');
        $this->dropIndexIfExists('cities', 'cities_state_sort_idx');
        $this->dropIndexIfExists('states', 'states_country_top_sort_idx');
        $this->dropIndexIfExists('city_areas', 'city_areas_city_sort_idx');
        $this->dropIndexIfExists('city_areas', 'city_areas_popular_sort_idx');
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropIndex($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $connection = Schema::getConnection();
        $database = $connection->getDatabaseName();

        $rows = DB::select(
            'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
            [$database, $table, $indexName]
        );

        return ! empty($rows);
    }
};
