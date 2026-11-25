<?php

namespace App\Console\Commands;

use App\Services\PlaylistSyncService;
use Illuminate\Console\Command;
use Throwable;

class RadioSync extends Command
{
    protected $signature = 'radio:sync';

    protected $description = 'Regenerate the radio M3U playlist from the active playlist';

    public function handle(PlaylistSyncService $sync): int
    {
        try {
            $result = $sync->sync();
        } catch (Throwable $e) {
            $this->error('Radio sync failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Radio sync %s: %d track(s), %d skipped.',
            $result['status'],
            $result['track_count'],
            $result['skipped'],
        ));

        if ($result['skipped'] > 0) {
            $this->warn('Some songs were skipped (unsafe or missing files). See the application log.');
        }

        return self::SUCCESS;
    }
}
