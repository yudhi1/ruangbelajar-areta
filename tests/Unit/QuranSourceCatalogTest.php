<?php

namespace Tests\Unit;

use App\Services\QuranSourceCatalog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class QuranSourceCatalogTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('quran-source-catalog.translations.id');
        Cache::forget('quran-source-catalog.reciters.arabic');
    }

    protected function tearDown(): void
    {
        Cache::forget('quran-source-catalog.translations.id');
        Cache::forget('quran-source-catalog.reciters.arabic');

        parent::tearDown();
    }

    public function test_catalog_contains_indonesian_translations_and_arabic_verse_by_verse_reciters(): void
    {
        Http::fake([
            'quranenc.com/*' => Http::response([
                'translations' => [
                    [
                        'key' => 'indonesian_example',
                        'language_iso_code' => 'id',
                        'title' => 'Terjemahan Indonesia',
                        'version' => '1.0',
                    ],
                    [
                        'key' => 'english_example',
                        'language_iso_code' => 'en',
                        'title' => 'English translation',
                        'version' => '1.0',
                    ],
                ],
            ]),
            'api.alquran.cloud/*' => Http::response([
                'data' => [
                    [
                        'identifier' => 'ar.example',
                        'language' => 'ar',
                        'type' => 'versebyverse',
                        'englishName' => 'Example Reciter',
                        'name' => 'قارئ',
                    ],
                    [
                        'identifier' => 'ar.translation',
                        'language' => 'ar',
                        'type' => 'translation',
                        'englishName' => 'Audio translation',
                        'name' => 'ترجمة',
                    ],
                    [
                        'identifier' => 'ur.example',
                        'language' => 'ur',
                        'type' => 'versebyverse',
                        'englishName' => 'Urdu Reciter',
                        'name' => 'قاری',
                    ],
                ],
            ]),
        ]);

        $catalog = (new QuranSourceCatalog)->get();

        $this->assertSame([[
            'key' => 'indonesian_example',
            'title' => 'Terjemahan Indonesia',
            'version' => '1.0',
        ]], $catalog['translations']);
        $this->assertSame([[
            'identifier' => 'ar.example',
            'englishName' => 'Example Reciter',
            'name' => 'قارئ',
        ]], $catalog['reciters']);
        $this->assertSame([], $catalog['errors']);
        Http::assertSentCount(2);
    }

    public function test_catalog_reports_provider_failure_and_keeps_available_metadata(): void
    {
        Http::fake([
            'quranenc.com/*' => Http::response([], 503),
            'api.alquran.cloud/*' => Http::response([
                'data' => [[
                    'identifier' => 'ar.example',
                    'language' => 'ar',
                    'type' => 'versebyverse',
                    'englishName' => 'Example Reciter',
                    'name' => 'قارئ',
                ]],
            ]),
        ]);

        $catalog = (new QuranSourceCatalog)->get();

        $this->assertSame([], $catalog['translations']);
        $this->assertCount(1, $catalog['reciters']);
        $this->assertCount(1, $catalog['errors']);
        $this->assertStringContainsString('QuranEnc', $catalog['errors'][0]);
    }
}
