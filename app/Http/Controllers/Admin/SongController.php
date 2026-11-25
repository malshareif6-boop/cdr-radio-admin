<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSongRequest;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Services\AudioProbeService;
use Illuminate\Support\Facades\Log;

class SongController extends Controller
{
    /**
     * Display a listing of the songs.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $songs = Song::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%' . addcslashes($search, '\\%_') . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('artist', 'like', $term);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.songs.index', compact('songs', 'search'));
    }

    public function create()
    {
        return view('admin.songs.create');
    }

    public function store(StoreSongRequest $request, AudioProbeService $audioProbe)
    {
        $file = $request->file('audio_file');

        // Generate SHA-256 checksum
        $checksum = hash_file('sha256', $file->getRealPath());

        // Prevent duplicate audio files
        if (Song::where('checksum_sha256', $checksum)->exists()) {
            throw ValidationException::withMessages([
                'audio_file' => 'This audio file already exists.',
            ]);
        }

        // Store the uploaded file
        $filePath = $file->store('', 'radio_music');

        $duration = $audioProbe->getDuration(
            Storage::disk('radio_music')->path($filePath)
        );

        Log::info('Audio duration detected', [
            'file_path' => $filePath,
            'duration' => $duration,
        ]);

        try {
            Song::create([
                'title' => $request->validated('title'),
                'artist' => $request->validated('artist'),
                'file_path' => $filePath,
                'checksum_sha256' => $checksum,
                'duration_seconds' => $duration,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'is_active' => true,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('radio_music')->delete($filePath);

            throw $e;
        }

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Song uploaded successfully.');
    }

    public function show(string $id)
    {
        //
    }
    //Implicit Route Model Binding
    public function edit(Song $song)
    {
        return view('admin.songs.edit', compact('song'));
    }

    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
        ]);

        $song->update($validated);

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Song updated successfully.');
    }

    public function toggleStatus(Song $song)
    {
        $song->update([
            'is_active' => ! $song->is_active,
        ]);

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Song status updated successfully.');
    }

    public function destroy(Song $song)
    {
        // Store the file path before deleting the database record
        $filePath = $song->file_path;

        // Delete the song and its playlist relationships
        $song->delete();

        // Delete the physical audio file
        if ($filePath) {
            try {
                Storage::disk('radio_music')->delete($filePath);
            } catch (\Throwable $e) {
                Log::warning('Failed to delete audio file.', [
                    'file_path' => $filePath,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.songs.index')
            ->with('success', 'Song deleted successfully.');
    }
}
