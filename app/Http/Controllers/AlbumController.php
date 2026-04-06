<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\AlbumLog;
use App\Services\LastFmService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(): View
    {
        $albums = Album::query()
            ->latest()
            ->paginate(3);

        return view('albums.index', compact('albums'));
    }

    public function logs(): View
    {
        $logs = AlbumLog::query()
            ->with(['album', 'user'])
            ->latest()
            ->paginate(15);

        return view('albums.logs', compact('logs'));
    }

    public function create(): View
    {
        return view('albums.create');
    }

    public function fetchFromLastFm(Request $request, LastFmService $lastFmService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_url' => ['nullable', 'url', 'max:255'],
        ]);

        $albumData = $lastFmService->findAlbumByTitle(
            $validated['title'],
            $validated['artist'] ?? null,
        );

        if ($albumData === null) {
            return back()
                ->withErrors(['lastfm' => 'Last.fm не смог найти точный альбом. Попробуй дополнительно указать исполнителя.'])
                ->withInput($validated);
        }

        return back()
            ->withInput([
                'title' => $validated['title'],
                'artist' => $albumData['artist'] ?? ($validated['artist'] ?? null),
                'description' => $albumData['description'] ?? ($validated['description'] ?? null),
                'cover_url' => $albumData['cover_url'] ?? ($validated['cover_url'] ?? null),
            ])
            ->with('success', 'Данные из Last.fm подставлены.');
    }

    public function edit(Album $album): View
    {
        return view('albums.edit', compact('album'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_url' => ['nullable', 'url', 'max:255'],
        ]);

        $album = Album::create([
            'title' => $validated['title'],
            'artist' => $validated['artist'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_url' => $validated['cover_url'] ?? null,
        ]);

        AlbumLog::create([
            'album_id' => $album->id,
            'user_id' => $request->user()->id,
            'action' => 'created',
            'old_values' => null,
            'new_values' => $album->only(['title', 'artist', 'description', 'cover_url']),
        ]);

        return redirect()
            ->route('albums.index')
            ->with('success', 'Альбом сохранен в базу данных.');
    }

    public function update(Request $request, Album $album): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cover_url' => ['nullable', 'url', 'max:255'],
        ]);

        $oldValues = $album->only(['title', 'artist', 'description', 'cover_url']);

        $album->update([
            'title' => $validated['title'],
            'artist' => $validated['artist'] ?? null,
            'description' => $validated['description'] ?? null,
            'cover_url' => $validated['cover_url'] ?? null,
        ]);

        AlbumLog::create([
            'album_id' => $album->id,
            'user_id' => $request->user()->id,
            'action' => 'updated',
            'old_values' => $oldValues,
            'new_values' => $album->only(['title', 'artist', 'description', 'cover_url']),
        ]);

        return redirect()
            ->route('albums.index')
            ->with('success', 'Альбом обновлен.');
    }

    public function destroy(Request $request, Album $album): RedirectResponse
    {
        $oldValues = $album->only(['title', 'artist', 'description', 'cover_url']);

        AlbumLog::create([
            'album_id' => $album->id,
            'user_id' => $request->user()->id,
            'action' => 'deleted',
            'old_values' => $oldValues,
            'new_values' => null,
        ]);

        $album->delete();

        return redirect()
            ->route('albums.index')
            ->with('success', 'Альбом удален.');
    }
}
