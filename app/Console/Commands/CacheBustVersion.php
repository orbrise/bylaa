<?php

namespace App\Console\Commands;

use App\Services\VersionedCache;
use Illuminate\Console\Command;

/**
 * Run on every deploy to invalidate every VersionedCache entry in O(1).
 * Run with `--domain=ads` to flush a single domain.
 */
class CacheBustVersion extends Command
{
    protected $signature = 'cache:bust-version {--domain= : Bump a single domain instead of master (e.g. ads, locations)}';

    protected $description = 'Bump the master cache version (or a single domain) — O(1) invalidation for VersionedCache.';

    public function handle(VersionedCache $cache): int
    {
        $domain = $this->option('domain');

        if ($domain !== null && $domain !== '') {
            $cache->bump($domain);
            $this->info("Bumped cache version for domain: {$domain}");

            return self::SUCCESS;
        }

        $cache->bumpAll();
        $this->info('Bumped master cache version. All VersionedCache entries are now invalidated.');

        return self::SUCCESS;
    }
}
