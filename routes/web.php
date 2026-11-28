
<?php

use App\Http\Controllers\ProfileController;
use App\Models\Song;
use App\Models\Playlist;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SongController;
use App\Http\Controllers\Admin\PlaylistController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/listen', function () {
    return view('listen');
})->name('listen');


Route::get('/api/now-playing', function () {
    $path = config('radio.now_playing_path');

    if (!is_file($path) || !is_readable($path)) {
        return response()->json([
            'title' => null,
            'artist' => null,
            'status' => 'waiting',
        ])->header('Cache-Control', 'no-store');
    }

    $metadata = json_decode(file_get_contents($path), true);

    if (!is_array($metadata)) {
        return response()->json([
            'title' => null,
            'artist' => null,
            'status' => 'waiting',
        ])->header('Cache-Control', 'no-store');
    }

    return response()->json([
        'title' => is_string($metadata['title'] ?? null)
            ? $metadata['title'] : null,
        'artist' => is_string($metadata['artist'] ?? null)
            ? $metadata['artist'] : null,
        'status' => 'playing',
    ])->header('Cache-Control', 'no-store');
})->name('radio.now-playing');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {

            // Count all songs
            $totalSongs = Song::count();

            // Count all playlists
            $totalPlaylists = Playlist::count();

            // Get the active playlist
            $activePlaylist = Playlist::where('is_active', true)->first();

            return view('admin.dashboard', compact(
                'totalSongs',
                'totalPlaylists',
                'activePlaylist'
            ));
        })->name('dashboard');

        Route::resource('songs', SongController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->names('songs');

        Route::patch('songs/{song}/toggle-status', [SongController::class, 'toggleStatus'])
            ->name('songs.toggle-status');

        Route::resource('playlists', PlaylistController::class)
            ->except(['show'])
            ->names('playlists');

        Route::get('playlists/{playlist}/songs', [PlaylistController::class, 'manageSongs'])
            ->name('playlists.songs');

        Route::put('playlists/{playlist}/songs', [PlaylistController::class, 'updateSongs'])
            ->name('playlists.songs.update');

        Route::patch('playlists/{playlist}/songs/{song}/move', [PlaylistController::class, 'moveSong'])
            ->name('playlists.songs.move');
    }); // Close Admin Routes group

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
