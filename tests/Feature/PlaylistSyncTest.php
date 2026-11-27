<?php

namespace Tests\Feature;

use App\Models\Playlist;
use App\Models\Song;
use App\Models\User;
use App\Services\PlaylistSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PlaylistSyncTest extends TestCase
{
    use RefreshDatabase;

    private string $base;

    private string $musicDir;

    private string $playlistPath;

    private string $versionPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->base = storage_path('framework/testing/radio-' . Str::random(8));
        $this->musicDir = $this->base . '/music';
        $this->playlistPath = $this->base . '/playlist/active.m3u';
        $this->versionPath = $this->base . '/playlist/active.version';

        File::ensureDirectoryExists($this->musicDir);

        config([
            'filesystems.disks.radio_music.root' => $this->musicDir,
            'radio.playlist_path' => $this->playlistPath,
            'radio.version_path' => $this->versionPath,
        ]);

        Storage::forgetDisk('radio_music');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->base);

        parent::tearDown();
    }

    private function song(string $file, bool $active = true, bool $createFile = true): Song
    {
        if ($createFile) {
            File::put($this->musicDir . '/' . $file, 'audio');
        }

        return Song::create([
            'title' => 'Song ' . $file,
            'file_path' => $file,
            'checksum_sha256' => hash('sha256', $file . Str::random()),
            'is_active' => $active,
        ]);
    }

    private function realMusicPath(string $file): string
    {
        return realpath($this->musicDir . '/' . $file);
    }

    /** @return list<string> */
    private function m3uTracks(): array
    {
        $lines = explode("\n", trim(File::get($this->playlistPath)));

        $this->assertSame('#EXTM3U', array_shift($lines));

        return array_values(array_map(function (string $line): string {
            $matched = preg_match(
                '/^annotate:title="(?:\\\\.|[^"\\\\])*",artist="(?:\\\\.|[^"\\\\])*",song="(?:\\\\.|[^"\\\\])*":(.*)$/',
                $line,
                $matches
            );

            $this->assertSame(1, $matched, 'Invalid M3U metadata line.');

            return $matches[1];
        }, array_filter($lines)));
    }

    private function sync(): array
    {
        return app(PlaylistSyncService::class)->sync();
    }

    public function test_writes_only_active_songs_of_the_active_playlist_in_position_order(): void
    {
        $a = $this->song('a.mp3');
        $b = $this->song('b.mp3');
        $c = $this->song('c.mp3');
        $inactive = $this->song('inactive.mp3', active: false);
        $other = $this->song('other.mp3');

        $active = Playlist::create(['name' => 'Active', 'is_active' => true]);
        $active->songs()->attach([
            $c->id => ['position' => 1],
            $inactive->id => ['position' => 2],
            $a->id => ['position' => 3],
            $b->id => ['position' => 4],
        ]);

        $otherPlaylist = Playlist::create(['name' => 'Other', 'is_active' => false]);
        $otherPlaylist->songs()->attach([$other->id => ['position' => 1]]);

        $result = $this->sync();

        $this->assertSame(PlaylistSyncService::STATUS_WRITTEN, $result['status']);
        $this->assertSame(3, $result['track_count']);
        $this->assertSame([
            $this->realMusicPath('c.mp3'),
            $this->realMusicPath('a.mp3'),
            $this->realMusicPath('b.mp3'),
        ], $this->m3uTracks());

        $this->assertFileExists($this->versionPath);
        $this->assertStringContainsString(
            hash_file('sha256', $this->playlistPath),
            File::get($this->versionPath)
        );
        $this->assertSame($result, Cache::get(PlaylistSyncService::CACHE_KEY));
    }

    public function test_writes_an_empty_playlist_when_nothing_is_active(): void
    {
        $this->song('a.mp3');

        $result = $this->sync();

        $this->assertSame(0, $result['track_count']);
        $this->assertNull($result['playlist_id']);
        $this->assertSame("#EXTM3U\n", File::get($this->playlistPath));
    }

    public function test_writes_an_empty_playlist_when_the_active_playlist_has_no_active_songs(): void
    {
        $inactive = $this->song('inactive.mp3', active: false);
        $playlist = Playlist::create(['name' => 'P', 'is_active' => true]);
        $playlist->songs()->attach([$inactive->id => ['position' => 1]]);

        $result = $this->sync();

        $this->assertSame(PlaylistSyncService::STATUS_WRITTEN, $result['status']);
        $this->assertSame(0, $result['track_count']);
        $this->assertSame($playlist->id, $result['playlist_id']);
        $this->assertSame("#EXTM3U\n", File::get($this->playlistPath));
        $this->assertFileExists($this->versionPath);
    }

    public function test_sync_does_not_write_while_another_sync_holds_the_lock(): void
    {
        config(['radio.lock_wait_seconds' => 0]);

        $lock = Cache::lock('radio:playlist-sync', 30);
        $this->assertTrue($lock->get());

        try {
            $this->expectException(\Illuminate\Contracts\Cache\LockTimeoutException::class);
            $this->sync();
        } finally {
            $lock->release();
            $this->assertFileDoesNotExist($this->playlistPath);
        }
    }

    public function test_skips_unsafe_and_missing_paths(): void
    {
        $good = $this->song('good.mp3');
        $traversal = $this->song('../outside.mp3', createFile: false);
        $absolute = $this->song('/etc/passwd', createFile: false);
        $newline = $this->song("evil\n/etc/passwd", createFile: false);
        $missing = $this->song('missing.mp3', createFile: false);

        File::put($this->base . '/outside.mp3', 'audio');

        $playlist = Playlist::create(['name' => 'P', 'is_active' => true]);
        $playlist->songs()->attach([
            $traversal->id => ['position' => 1],
            $absolute->id => ['position' => 2],
            $newline->id => ['position' => 3],
            $missing->id => ['position' => 4],
            $good->id => ['position' => 5],
        ]);

        $result = $this->sync();

        $this->assertSame(1, $result['track_count']);
        $this->assertSame(4, $result['skipped']);
        $this->assertSame([$this->realMusicPath('good.mp3')], $this->m3uTracks());
        $this->assertStringNotContainsString('passwd', File::get($this->playlistPath));
        $this->assertStringNotContainsString('outside', File::get($this->playlistPath));
    }

    public function test_unchanged_content_is_not_rewritten_and_no_temp_files_remain(): void
    {
        $song = $this->song('a.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$song->id => ['position' => 1]]);

        $this->assertSame(PlaylistSyncService::STATUS_WRITTEN, $this->sync()['status']);
        $version = File::get($this->versionPath);

        $this->assertSame(PlaylistSyncService::STATUS_UNCHANGED, $this->sync()['status']);
        $this->assertSame($version, File::get($this->versionPath));

        $this->assertSame(
            ['active.m3u', 'active.version'],
            collect(File::files(dirname($this->playlistPath)))->map->getFilename()->sort()->values()->all()
        );
    }

    public function test_stale_or_missing_version_marker_is_repaired_when_m3u_is_unchanged(): void
    {
        $song = $this->song('a.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$song->id => ['position' => 1]]);

        $this->sync();
        $m3u = File::get($this->playlistPath);
        $hash = hash('sha256', $m3u);

        // A previous version write failed after the M3U was replaced:
        // the marker still holds the old hash.
        File::put($this->versionPath, "2026-01-01T00:00:00.000000+00:00 " . str_repeat('0', 64) . "\n");

        $this->assertSame(PlaylistSyncService::STATUS_UNCHANGED, $this->sync()['status']);
        $this->assertSame($m3u, File::get($this->playlistPath));
        $this->assertStringEndsWith(' ' . $hash, rtrim(File::get($this->versionPath)));

        // Missing marker is recreated too.
        File::delete($this->versionPath);
        $this->sync();
        $this->assertStringEndsWith(' ' . $hash, rtrim(File::get($this->versionPath)));
    }

    public function test_radio_sync_command_regenerates_the_playlist(): void
    {
        $song = $this->song('a.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$song->id => ['position' => 1]]);

        $this->artisan('radio:sync')
            ->expectsOutputToContain('1 track(s)')
            ->assertSuccessful();

        $this->assertSame([$this->realMusicPath('a.mp3')], $this->m3uTracks());
    }

    public function test_radio_sync_command_fails_when_the_playlist_cannot_be_written(): void
    {
        File::ensureDirectoryExists($this->base);
        File::put($this->base . '/blocker', 'x');
        config(['radio.playlist_path' => $this->base . '/blocker/active.m3u']);

        $this->artisan('radio:sync')->assertFailed();
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_activating_a_playlist_regenerates_the_m3u(): void
    {
        $song = $this->song('a.mp3');
        $playlist = Playlist::create(['name' => 'P', 'is_active' => false]);
        $playlist->songs()->attach([$song->id => ['position' => 1]]);

        $this->actingAs($this->admin())
            ->put(route('admin.playlists.update', $playlist), ['name' => 'P', 'is_active' => '1'])
            ->assertRedirect(route('admin.playlists.index'))
            ->assertSessionMissing('error');

        $this->assertSame([$this->realMusicPath('a.mp3')], $this->m3uTracks());
    }

    public function test_updating_and_reordering_songs_regenerates_the_m3u(): void
    {
        $a = $this->song('a.mp3');
        $b = $this->song('b.mp3');
        $playlist = Playlist::create(['name' => 'P', 'is_active' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put(route('admin.playlists.songs.update', $playlist), ['songs' => [$a->id, $b->id]]);

        $this->assertSame([$this->realMusicPath('a.mp3'), $this->realMusicPath('b.mp3')], $this->m3uTracks());

        $this->actingAs($admin)
            ->patch(route('admin.playlists.songs.move', [$playlist, $b]), ['direction' => 'up']);

        $this->assertSame([$this->realMusicPath('b.mp3'), $this->realMusicPath('a.mp3')], $this->m3uTracks());
    }

    public function test_deactivating_a_song_removes_it_from_the_m3u(): void
    {
        $a = $this->song('a.mp3');
        $b = $this->song('b.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$a->id => ['position' => 1], $b->id => ['position' => 2]]);

        $this->actingAs($this->admin())
            ->patch(route('admin.songs.toggle-status', $a));

        $this->assertSame([$this->realMusicPath('b.mp3')], $this->m3uTracks());
    }

    public function test_deleting_a_song_syncs_before_removing_the_file(): void
    {
        $a = $this->song('a.mp3');
        $b = $this->song('b.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$a->id => ['position' => 1], $b->id => ['position' => 2]]);

        $this->actingAs($this->admin())
            ->delete(route('admin.songs.destroy', $a))
            ->assertSessionMissing('error');

        $this->assertSame([$this->realMusicPath('b.mp3')], $this->m3uTracks());
        $this->assertFileDoesNotExist($this->musicDir . '/a.mp3');
        $this->assertDatabaseMissing('songs', ['id' => $a->id]);
    }

    public function test_failed_sync_keeps_the_change_warns_and_keeps_the_deleted_songs_file(): void
    {
        $a = $this->song('a.mp3');
        Playlist::create(['name' => 'P', 'is_active' => true])
            ->songs()->attach([$a->id => ['position' => 1]]);

        File::put($this->base . '/blocker', 'x');
        config(['radio.playlist_path' => $this->base . '/blocker/active.m3u']);

        $this->actingAs($this->admin())
            ->delete(route('admin.songs.destroy', $a))
            ->assertSessionHas('success')
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('songs', ['id' => $a->id]);
        $this->assertFileExists($this->musicDir . '/a.mp3');
    }

    public function test_sync_safely_reports_failure_without_throwing(): void
    {
        // Parent of the playlist path is a file, so the directory cannot be created.
        File::ensureDirectoryExists($this->base);
        File::put($this->base . '/blocker', 'x');
        config(['radio.playlist_path' => $this->base . '/blocker/active.m3u']);

        $result = app(PlaylistSyncService::class)->syncSafely();

        $this->assertSame(PlaylistSyncService::STATUS_FAILED, $result['status']);
        $this->assertSame(PlaylistSyncService::STATUS_FAILED, Cache::get(PlaylistSyncService::CACHE_KEY)['status']);
    }

    public function test_writes_song_metadata_to_m3u_with_proper_escaping(): void
    {
        $song = $this->song('metadata.mp3');

        $song->update([
            'title' => 'Song ": Live',
            'artist' => 'Artist, Name',
        ]);

        $playlist = Playlist::create([
            'name' => 'Metadata Playlist',
            'is_active' => true,
        ]);

        $playlist->songs()->attach([
            $song->id => ['position' => 1],
        ]);

        $this->sync();

        $content = File::get($this->playlistPath);

        $this->assertStringContainsString(
            'annotate:title="Song \\": Live",artist="Artist, Name",song="Artist, Name - Song \\": Live":',
            $content
        );

        $this->assertStringContainsString(
            $this->realMusicPath('metadata.mp3'),
            $content
        );
    }
}
