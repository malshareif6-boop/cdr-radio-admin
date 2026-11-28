<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Radio playlist files (Laravel -> Liquidsoap contract)
    |--------------------------------------------------------------------------
    |
    | Laravel writes the active playlist as an M3U file and bumps a version
    | marker; Liquidsoap only reads them. Both files must live in a directory
    | that is writable by the web user (for the atomic temp-file + rename)
    | and separate from the Liquidsoap configuration.
    |
    | The music directory itself is configured by RADIO_MUSIC_PATH on the
    | "radio_music" disk (config/filesystems.php).
    |
    | Production (VPS):
    |   RADIO_MUSIC_PATH=/opt/radio/music
    |   RADIO_PLAYLIST_PATH=/opt/radio/playlist/active.m3u
    |   RADIO_VERSION_PATH=/opt/radio/playlist/active.version
    |
    */

    'playlist_path' => env('RADIO_PLAYLIST_PATH')
        ?: storage_path('app/private/radio/playlist/active.m3u'),

    'version_path' => env('RADIO_VERSION_PATH')
        ?: storage_path('app/private/radio/playlist/active.version'),

    // Current track metadata written by Liquidsoap.
    'now_playing_path' => env('RADIO_NOW_PLAYING_PATH')
        ?: dirname(env('RADIO_PLAYLIST_PATH')
            ?: storage_path('app/private/radio/playlist/active.m3u'))
            . '/now-playing.json',

    // Permissions applied to the written M3U (readable by the Liquidsoap user).
    'file_mode' => 0644,

    // Seconds to wait for another sync to finish before giving up.
    'lock_wait_seconds' => 10,

];
