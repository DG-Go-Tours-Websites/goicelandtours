<?php

namespace App\Console\Commands;

use App\Services\Ghl\GhlClient;
use Illuminate\Console\Command;

class GhlTest extends Command
{
    protected $signature = 'ghl:test {--keep : Do not delete the test contact afterwards}';

    protected $description = 'Check the GoHighLevel token and location, and create/update a clearly labelled test contact';

    public function handle(GhlClient $ghl): int
    {
        if (! GhlClient::enabled()) {
            $this->error('GHL_API_TOKEN and GHL_LOCATION_ID must both be set in .env first.');

            return self::FAILURE;
        }

        try {
            $fields = $ghl->listFields();
            $this->info('Token and location OK: '.count($fields).' contact custom field(s) found.');

            $result = $ghl->upsertContact([
                'firstName' => 'TEST',
                'lastName' => 'Delete Me (website connection test)',
                'email' => 'ghl-test@example.com',
                'tags' => ['website-connection-test'],
            ]);
            $id = $result['contact']['id'] ?? null;
            $this->info('Test contact '.(($result['new'] ?? false) ? 'created' : 'updated').' (id '.$id.').');

            if ($id && ! $this->option('keep')) {
                try {
                    $ghl->deleteContact($id);
                    $this->info('Test contact removed again.');
                } catch (\Throwable $e) {
                    $this->warn('Could not remove the test contact (needs the contacts write scope): delete "TEST Delete Me" in GHL by hand.');
                }
            }
        } catch (\Throwable $e) {
            $this->error($ghl->redact($e->getMessage()));
            $this->line('Check the token, the location ID and that the Private Integration has the scopes listed in docs/reference/GHL_INTEGRATION.md.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
