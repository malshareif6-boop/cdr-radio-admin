<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

class AudioProbeService
{
    public function getDuration(string $filePath): ?int
    {
        $ffprobe = config('services.ffprobe.path');

        if (! $ffprobe || ! is_file($ffprobe)) {
            return null;
        }

        try {
            $result = Process::timeout(15)->run([
                $ffprobe,
                '-v',
                'error',
                '-show_entries',
                'format=duration',
                '-of',
                'default=noprint_wrappers=1:nokey=1',
                $filePath,
            ]);

            if (! $result->successful()) {
                return null;
            }

            $duration = trim($result->output());

            if (! is_numeric($duration) || (float) $duration <= 0) {
                return null;
            }

            return (int) round((float) $duration);
        } catch (\Throwable $e) {
            Log::warning('Audio probing failed.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
