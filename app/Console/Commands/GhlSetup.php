<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use App\Services\Ghl\GhlFields;
use Illuminate\Console\Command;

class GhlSetup extends Command
{
    protected $signature = 'ghl:setup';

    protected $description = 'Create any missing GoHighLevel custom fields (safe to re-run)';

    public function handle(GhlClient $ghl): int
    {
        if (! GhlClient::enabled()) {
            $this->error('GHL_API_TOKEN and GHL_LOCATION_ID must both be set in .env first.');

            return self::FAILURE;
        }

        try {
            $existing = collect($ghl->listFields())->pluck('name')->map(fn ($n) => trim($n))->all();
            $created = [];
            $skipped = [];

            foreach (GhlFields::all() as $name => $type) {
                if (in_array($name, $existing, true)) {
                    $skipped[] = $name;

                    continue;
                }
                $ghl->createField($name, $type);
                $created[] = $name;
                $this->line("  created: {$name}");
            }
            $ghl->forgetFieldCache();
        } catch (\Throwable $e) {
            $this->error($ghl->redact($e->getMessage()));

            return self::FAILURE;
        }

        $this->info(count($created).' field(s) created, '.count($skipped).' already existed.');
        if ($created) {
            $this->line('Tip: in GHL (Settings > Custom Fields) you may move these into a folder, but do NOT rename them.');
        }

        return self::SUCCESS;
    }
}
