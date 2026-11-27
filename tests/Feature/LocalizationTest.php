<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_all_language_json_files_are_valid(): void
    {
        $locales = array_keys(config('localization.supported'));

        $this->assertSame(['id', 'en', 'zh', 'ja', 'ko', 'ar', 'fr', 'es', 'de'], $locales);

        foreach ($locales as $locale) {
            $path = lang_path("{$locale}.json");
            $this->assertFileExists($path);
            $decoded = json_decode(file_get_contents($path), true);
            $this->assertIsArray($decoded, "Invalid JSON in lang/{$locale}.json");
            $this->assertNotEmpty($decoded);
        }
    }

    public function test_default_locale_is_indonesian_and_supported_languages_appear_in_switcher(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<html lang="id" dir="ltr">', false)
            ->assertSee('Bahasa Indonesia')
            ->assertSee('English')
            ->assertSee('Chinese Simplified')
            ->assertSee('Japanese')
            ->assertSee('Korean')
            ->assertSee('Arabic')
            ->assertSee('French')
            ->assertSee('Spanish')
            ->assertSee('German');
    }

    public function test_switching_to_english_locale_renders_english_content(): void
    {
        $response = $this->from('/join/presenter/call-for-papers')
            ->get('/locale/en?redirect=' . urlencode('/join/presenter/call-for-papers'));

        $response->assertRedirect('/join/presenter/call-for-papers');
        $response->assertSessionHas('locale', 'en');
        $response->assertCookie(config('localization.cookie'), 'en');

        $page = $this->withSession(['locale' => 'en'])->get('/join/presenter/call-for-papers');
        $page->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Conference tracks')
            ->assertSee('Submit abstract');
    }

    public function test_switching_locale_preserves_page_and_translates_content(): void
    {
        $response = $this->from('/join/presenter/call-for-papers')
            ->get('/locale/ja?redirect=' . urlencode('/join/presenter/call-for-papers'));

        $response->assertRedirect('/join/presenter/call-for-papers');
        $response->assertSessionHas('locale', 'ja');
        $response->assertCookie(config('localization.cookie'), 'ja');

        $page = $this->withSession(['locale' => 'ja'])->get('/join/presenter/call-for-papers');
        $page->assertOk()
            ->assertSee('<html lang="ja" dir="ltr">', false)
            ->assertSee('会議トラック')
            ->assertSee('要旨提出');
    }

    public function test_arabic_locale_enables_rtl_direction(): void
    {
        $response = $this->withSession(['locale' => 'ar'])->get('/');

        $response->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('تقديم الملخص')
            ->assertSee('معلومات المؤتمر');
    }

    public function test_unknown_locale_cannot_be_selected(): void
    {
        $this->get('/locale/zz')->assertNotFound();
    }

    public function test_key_pages_render_across_all_supported_locales(): void
    {
        $routes = [
            '/',
            '/join/presenter/call-for-papers',
            '/abstract-submission',
            '/registration',
            '/contact',
            '/news',
            '/conference/tentative-program',
        ];

        foreach (array_keys(config('localization.supported')) as $locale) {
            $expectedDir = $locale === 'ar' ? 'rtl' : 'ltr';

            foreach ($routes as $route) {
                $this->withSession(['locale' => $locale])
                    ->get($route)
                    ->assertOk()
                    ->assertSee("<html lang=\"{$locale}\" dir=\"{$expectedDir}\">", false);
            }
        }
    }
}
