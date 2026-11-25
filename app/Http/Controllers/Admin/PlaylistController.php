<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\SyncsRadioPlaylist;
use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Song;

class PlaylistController extends Controller
{
    use SyncsRadioPlaylist;

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $playlists = Playlist::withCount('songs')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . addcslashes($search, '\\%_') . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.playlists.index', compact('playlists', 'search'));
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

        // After commit: the active playlist may have changed.
        $synced = $this->syncRadioPlaylist();

        return $this->withRadioSyncWarning(redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist created successfully.'), $synced);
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

        // After commit: activation state may have changed.
        $synced = $this->syncRadioPlaylist();

        return $this->withRadioSyncWarning(redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist updated successfully.'), $synced);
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

        $synced = $this->syncRadioPlaylist();

        return $this->withRadioSyncWarning(redirect()
            ->route('admin.playlists.index')
            ->with('success', 'Playlist songs updated successfully.'), $synced);
    }

    public function moveSong(Request $request, Playlist $playlist, Song $song)
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ]);

        $moved = DB::transaction(function () use ($playlist, $song, $validated) {

            // Attached song IDs in current position order (locked for update).
            $ids = $playlist->songs()
                ->lockForUpdate()
                ->pluck('songs.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $index = array_search($song->id, $ids, true);

            // The song must belong to this playlist.
            abort_if($index === false, 404);

            $target = $validated['direction'] === 'up' ? $index - 1 : $index + 1;

            // First song cannot move up, last song cannot move down.
            if (! isset($ids[$target])) {
                return false;
            }

            [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];

            // Rewrite sequential positions starting at 1.
            foreach ($ids as $position => $id) {
                $playlist->songs()->updateExistingPivot($id, ['position' => $position + 1]);
            }

            return true;
        });

        if (! $moved) {
            return redirect()
                ->route('admin.playlists.songs', $playlist)
                ->withErrors(['direction' => 'This song cannot be moved further in that direction.']);
        }

        // After commit: the order of the active playlist may have changed.
        $synced = $this->syncRadioPlaylist();

        return $this->withRadioSyncWarning(redirect()
            ->route('admin.playlists.songs', $playlist)
            ->with('success', 'Song order updated successfully.'), $synced);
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
