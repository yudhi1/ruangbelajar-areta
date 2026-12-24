<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use UnexpectedValueException;

class QuranSourceCatalog
{
    public function get(): array
    {
        $errors = [];

        return [
            'translations' => $this->translations($errors),
            'reciters' => $this->reciters($errors),
            'errors' => $errors,
        ];
    }

    private function translations(array &$errors): array
    {
        try {
            return Cache::remember('quran-source-catalog.translations.id', now()->addDay(), function (): array {
                $payload = Http::acceptJson()
                    ->connectTimeout(3)
                    ->timeout(8)
                    ->get('https://quranenc.com/api/v1/translations/list/id?localization=id')
                    ->throw()
                    ->json();

                if (! is_array($payload) || ! is_array($payload['translations'] ?? null)) {
                    throw new UnexpectedValueException('Unexpected QuranEnc translation catalog response.');
                }

                $translations = collect($payload['translations'])
                    ->filter(fn ($item) => is_array($item)
                        && ($item['language_iso_code'] ?? null) === 'id'
                        && is_string($item['key'] ?? null)
                        && is_string($item['title'] ?? null)
                        && is_string($item['version'] ?? null))
                    ->map(fn (array $item) => [
                        'key' => $item['key'],
                        'title' => $item['title'],
                        'version' => $item['version'],
                    ])
                    ->values()
                    ->all();

                if ($translations === []) {
                    throw new UnexpectedValueException('QuranEnc returned no usable Indonesian translations.');
                }

                return $translations;
            });
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Could not load the QuranEnc translation catalog.', [
                'exception' => $exception::class,
            ]);
            $errors[] = 'Katalog terjemahan QuranEnc tidak tersedia saat ini.';

            return [];
        }
    }

    private function reciters(array &$errors): array
    {
        try {
            return Cache::remember('quran-source-catalog.reciters.arabic', now()->addDay(), function (): array {
                $payload = Http::acceptJson()
                    ->connectTimeout(3)
                    ->timeout(8)
                    ->get('https://api.alquran.cloud/v1/edition/format/audio')
                    ->throw()
                    ->json();

                if (! is_array($payload) || ! is_array($payload['data'] ?? null)) {
                    throw new UnexpectedValueException('Unexpected AlQuran Cloud audio catalog response.');
                }

                $reciters = collect($payload['data'])
                    ->filter(fn ($item) => is_array($item)
                        && ($item['language'] ?? null) === 'ar'
                        && ($item['type'] ?? null) === 'versebyverse'
                        && is_string($item['identifier'] ?? null)
                        && is_string($item['englishName'] ?? null)
                        && is_string($item['name'] ?? null))
                    ->map(fn (array $item) => [
                        'identifier' => $item['identifier'],
                        'englishName' => $item['englishName'],
                        'name' => $item['name'],
                    ])
                    ->sortBy('englishName')
                    ->values()
                    ->all();

                if ($reciters === []) {
                    throw new UnexpectedValueException('AlQuran Cloud returned no usable Arabic reciters.');
                }

                return $reciters;
            });
        } catch (ConnectionException|RequestException|UnexpectedValueException $exception) {
            Log::warning('Could not load the AlQuran Cloud audio catalog.', [
                'exception' => $exception::class,
            ]);
            $errors[] = 'Katalog qari AlQuran Cloud tidak tersedia saat ini.';

            return [];
        }
    }
}
