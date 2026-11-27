<?php

namespace App\Services;

use App\Models\Playlist;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * The only code that writes the radio playlist files.
 *
 * Active playlist -> active songs in pivot position order -> M3U written
 * atomically (temp file in the same directory + rename) -> version marker
 * bumped in place -> last result cached for the dashboard.
 *
 * Output is fully rebuilt from the database on every call, so it is safe to
 * call repeatedly; identical content is not rewritten.
 */
class PlaylistSyncService
{
    public const CACHE_KEY = 'radio:last_sync';

    private const LOCK_KEY = 'radio:playlist-sync';

    public const STATUS_WRITTEN = 'written';

    public const STATUS_UNCHANGED = 'unchanged';

    public const STATUS_FAILED = 'failed';

    /**
     * Regenerate the M3U. Throws on failure.
     *
     * @return array{status: string, track_count: int, skipped: int, playlist_id: int|null, synced_at: string}
     */
    public function sync(): array
    {
        $wait = (int) config('radio.lock_wait_seconds', 10);

        return Cache::lock(self::LOCK_KEY, $wait + 30)->block($wait, function () {
            $result = $this->write();

            Cache::forever(self::CACHE_KEY, $result);

            return $result;
        });
    }

    /**
     * Regenerate the M3U without throwing (for use after user actions).
     * Failures are logged and cached so the admin change itself still succeeds.
     *
     * @return array<string, mixed>
     */
    public function syncSafely(): array
    {
        try {
            return $this->sync();
        } catch (Throwable $e) {
            Log::error('Radio playlist sync failed.', [
                'exception' => $e::class,
                'message' => $e->getMessage(),
            ]);

            $result = [
                'status' => self::STATUS_FAILED,
                'track_count' => 0,
                'skipped' => 0,
                'playlist_id' => null,
                'synced_at' => now()->toIso8601String(),
                'error' => $e->getMessage(),
            ];

            try {
                Cache::forever(self::CACHE_KEY, $result);
            } catch (Throwable) {
                // Cache unavailable; the log entry above is enough.
            }

            return $result;
        }
    }

    /**
     * @return array{status: string, track_count: int, skipped: int, playlist_id: int|null, synced_at: string}
     */
    private function write(): array
    {
        [$playlistId, $tracks, $skipped] = $this->collectTrackPaths();

        $content = $this->buildM3u($tracks);

        $playlistPath = (string) config('radio.playlist_path');
        $versionPath = (string) config('radio.version_path');

        $this->ensureDirectory(dirname($playlistPath));
        $this->ensureDirectory(dirname($versionPath));

        $hash = hash('sha256', $content);

        $unchanged = is_file($playlistPath)
            && hash_equals((string) hash_file('sha256', $playlistPath), $hash);

        if (! $unchanged) {
            $this->atomicWrite($playlistPath, $content);
        }

        // Also repairs a missing or stale marker (e.g. a previous version
        // write failed after the M3U had already been replaced).
        if (! $unchanged || ! $this->versionIsCurrent($versionPath, $hash)) {
            $this->writeVersion($versionPath, $hash);
        }

        return [
            'status' => $unchanged ? self::STATUS_UNCHANGED : self::STATUS_WRITTEN,
            'track_count' => count($tracks),
            'skipped' => $skipped,
            'playlist_id' => $playlistId,
            'synced_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Validated active tracks with their display metadata.
     *
     * @return array{0: int|null, 1: list<array{path: string, title: string, artist: string}>, 2: int}
     */
    private function collectTrackPaths(): array
    {
        // Only one playlist should be active; pick deterministically if not.
        $playlist = Playlist::where('is_active', true)->orderBy('id')->first();

        if (! $playlist) {
            return [null, [], 0];
        }

        $songs = $playlist->songs()
            ->where('songs.is_active', true)
            ->orderBy('songs.id') // tie-breaker after pivot position
            ->get(['songs.id', 'songs.file_path', 'songs.title', 'songs.artist']);

        $root = $this->musicRoot();
        $tracks = [];
        $skipped = 0;

        foreach ($songs as $song) {
            $path = $this->resolveSongPath($root, (string) $song->file_path);

            if ($path === null) {
                $skipped++;
                Log::warning('Radio sync skipped a song with an unsafe or missing file.', [
                    'song_id' => $song->id,
                ]);

                continue;
            }

            $tracks[] = [
                'path' => $path,
                'title' => trim((string) $song->title) !== ''
                    ? trim((string) $song->title)
                    : 'Unknown Title',
                'artist' => trim((string) $song->artist) !== ''
                    ? trim((string) $song->artist)
                    : 'Unknown Artist',
            ];
        }

        return [$playlist->id, $tracks, $skipped];
    }

    private function musicRoot(): string
    {
        $root = realpath(Storage::disk('radio_music')->path(''));

        if ($root === false || ! is_dir($root)) {
            throw new RuntimeException('Radio music directory does not exist.');
        }

        return rtrim($root, '/\\');
    }

    /**
     * Turn a stored relative file path into a safe absolute path, or null.
     */
    private function resolveSongPath(string $root, string $relative): ?string
    {
        // Relative path made of safe segments only: no absolute paths,
        // no "..", no control characters or whitespace.
        if (! preg_match('#^[A-Za-z0-9_-][A-Za-z0-9._-]*(/[A-Za-z0-9_-][A-Za-z0-9._-]*)*$#', $relative)) {
            return null;
        }

        $real = realpath($root . DIRECTORY_SEPARATOR . $relative);


        // Must exist, be a regular file, and stay inside the music root
        // (rejects symlinks pointing elsewhere).
        if ($real === false || ! is_file($real) || ! str_starts_with($real, $root . DIRECTORY_SEPARATOR)) {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $real)) {
            return null;
        }

        return $real;
    }


    /**
     * Escape a value for Liquidsoap's quoted annotate metadata.
     */
    private function escapeLiquidsoapMetadata(string $value): string
    {
        $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', trim($value)) ?? '';

        return str_replace(['\\', '"'], ['\\\\', '\\"'], $value);
    }

    /**
     * @param list<array{path: string, title: string, artist: string}> $tracks
     */
    private function buildM3u(array $tracks): string
    {
        $lines = ['#EXTM3U'];

        foreach ($tracks as $track) {
            $title = $this->escapeLiquidsoapMetadata($track['title']);
            $artist = $this->escapeLiquidsoapMetadata($track['artist']);
            $song = $this->escapeLiquidsoapMetadata(
                $track['artist'] . ' - ' . $track['title']
            );

            $lines[] = 'annotate:title="' . $title . '",artist="' . $artist . '",song="' . $song . '":' . $track['path'];
        }

        return implode("\n", $lines) . "\n";
    }

    private function ensureDirectory(string $directory): void
    {
        if (is_dir($directory)) {
            return;
        }

        if (! @mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Radio playlist directory does not exist and could not be created.');
        }
    }

    /**
     * Write to a temp file in the same directory, flush to disk, then rename
     * over the target so readers only ever see a complete file.
     */
    private function atomicWrite(string $target, string $content): void
    {
        $directory = dirname($target);
        $temp = $directory . DIRECTORY_SEPARATOR . '.' . basename($target) . '.' . bin2hex(random_bytes(8)) . '.tmp';

        $handle = @fopen($temp, 'x');

        if ($handle === false) {
            throw new RuntimeException('Could not create a temporary playlist file.');
        }

        try {
            if (fwrite($handle, $content) !== strlen($content)) {
                throw new RuntimeException('Could not write the temporary playlist file.');
            }

            fflush($handle);
            fsync($handle);
            fclose($handle);
            $handle = null;

            @chmod($temp, (int) config('radio.file_mode', 0644));

            if (! @rename($temp, $target)) {
                throw new RuntimeException('Could not replace the playlist file.');
            }
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }

            if (is_file($temp)) {
                @unlink($temp);
            }
        }
    }

    /**
     * True when the marker exists and records the given content hash.
     */
    private function versionIsCurrent(string $path, string $hash): bool
    {
        $line = is_file($path) ? @file_get_contents($path) : false;

        return is_string($line) && str_ends_with(rtrim($line), ' ' . $hash);
    }

    /**
     * Written in place (not renamed) so a file/inode watcher keeps working.
     */
    private function writeVersion(string $path, string $hash): void
    {
        $line = now()->format('Y-m-d\TH:i:s.uP') . ' ' . $hash . "\n";

        if (@file_put_contents($path, $line, LOCK_EX) === false) {
            throw new RuntimeException('Could not write the playlist version marker.');
        }
    }
}
