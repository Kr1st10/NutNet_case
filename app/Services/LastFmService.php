<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LastFmService
{
    public function findAlbumByTitle(string $title, ?string $artist = null): ?array
    {
        $apiKey = config('services.lastfm.api_key');

        if (! $apiKey) {
            return null;
        }

        $searchResponse = Http::baseUrl(config('services.lastfm.base_url'))
            ->get('', [
                'method' => 'album.search',
                'album' => $title,
                'api_key' => $apiKey,
                'format' => 'json',
                'limit' => 10,
            ]);

        if (! $searchResponse->successful()) {
            return null;
        }

        $searchAlbums = data_get($searchResponse->json(), 'results.albummatches.album', []);

        if (! is_array($searchAlbums) || $searchAlbums === []) {
            return null;
        }

        $searchAlbum = $this->pickBestMatch($searchAlbums, $title, $artist);

        if (! is_array($searchAlbum)) {
            return null;
        }

        $albumName = $searchAlbum['name'] ?? null;
        $artistName = $searchAlbum['artist'] ?? null;

        if (! $albumName || ! $artistName) {
            return null;
        }

        $infoResponse = Http::baseUrl(config('services.lastfm.base_url'))
            ->get('', [
                'method' => 'album.getinfo',
                'artist' => $artistName,
                'album' => $albumName,
                'api_key' => $apiKey,
                'format' => 'json',
                'autocorrect' => 1,
                'lang' => 'ru',
            ]);

        if (! $infoResponse->successful()) {
            return null;
        }

        $album = data_get($infoResponse->json(), 'album');

        if (! is_array($album)) {
            return null;
        }

        return [
            'title' => $album['name'] ?? $albumName,
            'artist' => data_get($album, 'artist'),
            'description' => $this->normalizeDescription(data_get($album, 'wiki.summary')),
            'cover_url' => $this->extractImageUrl(data_get($album, 'image', [])),
        ];
    }

    private function pickBestMatch(array $searchAlbums, string $title, ?string $artist): ?array
    {
        $normalizedTitle = $this->normalizeText($title);
        $normalizedArtist = $this->normalizeText($artist);

        $albums = array_values(array_filter($searchAlbums, fn (mixed $album): bool => is_array($album)));

        if ($albums === []) {
            return null;
        }

        if ($normalizedArtist !== null) {
            foreach ($albums as $album) {
                $albumArtist = $this->normalizeText($album['artist'] ?? null);
                $albumTitle = $this->normalizeText($album['name'] ?? null);

                if ($albumArtist === null || $albumTitle === null) {
                    continue;
                }

                if ($albumArtist === $normalizedArtist && $albumTitle === $normalizedTitle) {
                    return $album;
                }
            }

            foreach ($albums as $album) {
                $albumArtist = $this->normalizeText($album['artist'] ?? null);

                if ($albumArtist !== null && str_contains($albumArtist, $normalizedArtist)) {
                    return $album;
                }
            }

            foreach ($albums as $album) {
                $albumArtist = $this->normalizeText($album['artist'] ?? null);

                if ($albumArtist !== null && str_contains($normalizedArtist, $albumArtist)) {
                    return $album;
                }
            }

            return null;
        }

        foreach ($albums as $album) {
            $albumTitle = $this->normalizeText($album['name'] ?? null);

            if ($albumTitle === $normalizedTitle) {
                return $album;
            }
        }

        return $albums[0] ?? null;
    }

    private function normalizeDescription(mixed $summary): ?string
    {
        if (! is_string($summary) || trim($summary) === '') {
            return null;
        }

        return trim(strip_tags($summary));
    }

    private function extractImageUrl(mixed $images): ?string
    {
        if (! is_array($images)) {
            return null;
        }

        foreach (['extralarge', 'large', 'medium', 'small'] as $size) {
            foreach ($images as $image) {
                if (($image['size'] ?? null) === $size && ! empty($image['#text'])) {
                    return $image['#text'];
                }
            }
        }

        return null;
    }

    private function normalizeText(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(mb_strtolower($value));

        if ($value === '') {
            return null;
        }

        return preg_replace('/\s+/u', ' ', $value);
    }
}
