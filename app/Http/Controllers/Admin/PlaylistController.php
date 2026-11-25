<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Song;

class PlaylistController extends Controller
{
    public function index()
    {
        $playlists = Playlist::withCount('songs')
            ->latest()
            ->paginate(10);

        return view('admin.playlists.index', compact('playlists'));
    }

    public function create()
    {
        return view('admin.playlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:playlists,name'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {

            $isActive = (bool) ($validated['is_active'] ?? false);

            // Deactivate the previous active playlist.
            if ($isActive) {
                Playlist::where('is_active', true)
                    ->update(['is_active' => false]);
            }

            Playlist::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist created successfully.');
    }

    public function edit(Playlist $playlist)
    {
        return view('admin.playlists.edit', compact('playlist'));
    }


    public function update(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('playlists', 'name')->ignore($playlist->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $playlist) {

            $isActive = (bool) ($validated['is_active'] ?? false);

            if ($isActive) {
                Playlist::where('id', '!=', $playlist->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $playlist->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist updated successfully.');
    }

    public function manageSongs(Playlist $playlist)
    {
        // Load the pivot relationship once.
        $playlist->load('songs');

        // Attached songs, in stored pivot position order.
        // Inactive songs stay attached on purpose.
        $attached = $playlist->songs;

        // Only active songs that are not attached yet.
        $available = Song::where('is_active', true)
            ->whereNotIn('id', $attached->pluck('id'))
            ->orderBy('title')
            ->get();

        // Attached first, then available alphabetically.
        $songs = $attached->concat($available);

        return view('admin.playlists.songs', compact('playlist', 'songs'));
    }

    public function updateSongs(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'songs' => ['nullable', 'array'],
            'songs.*' => ['required', 'integer', 'distinct', 'exists:songs,id'],
        ]);

        $songIds = $validated['songs'] ?? [];

        $syncData = [];

        foreach ($songIds as $index => $songId) {
            $syncData[$songId] = ['position' => $index + 1];
        }

        $playlist->songs()->sync($syncData);

        return redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist songs updated successfully.');
    }


    public function destroy(Playlist $playlist)
    {
        if ($playlist->is_active) {
            return redirect()
                ->route('admin.playlists.index')
                ->with('error', 'Cannot delete the active playlist. Activate another playlist first.');
        }

        $playlist->delete();

        return redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist deleted successfully.');
    }
}
