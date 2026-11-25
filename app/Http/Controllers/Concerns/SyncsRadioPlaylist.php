<?php

namespace App\Http\Controllers\Concerns;

use App\Services\PlaylistSyncService;
use Illuminate\Http\RedirectResponse;

trait SyncsRadioPlaylist
{
    /**
     * Regenerate the radio M3U. Call only after the database change has been
     * committed. Never throws; failures are logged and cached by the service.
     */
    protected function syncRadioPlaylist(): bool
    {
        $result = app(PlaylistSyncService::class)->syncSafely();

        return $result['status'] !== PlaylistSyncService::STATUS_FAILED;
    }

    /**
     * Add a warning to the redirect when the radio sync failed.
     */
    protected function withRadioSyncWarning(RedirectResponse $response, bool $synced): RedirectResponse
    {
        if ($synced) {
            return $response;
        }

        return $response->with(
            'error',
            'Changes were saved, but the radio playlist could not be updated. Run "php artisan radio:sync" or check the logs.'
        );
    }
}
