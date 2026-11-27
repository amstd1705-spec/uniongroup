<?php

namespace Tests\Feature;

use App\Support\Site;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_every_content_page_renders(): void
    {
        foreach (array_keys(Site::pages()) as $path) {
            $this->get('/' . $path)->assertOk();
        }
    }

    public function test_every_menu_link_points_to_an_existing_page(): void
    {
        $walk = function (array $nodes) use (&$walk) {
            foreach ($nodes as $node) {
                if (! empty($node['children'])) {
                    $walk($node['children']);
                    continue;
                }

                $path = trim($node['path'], '/');
                $this->assertTrue($path === '' || Site::page($path) !== null, "Menu path [{$node['path']}] has no page.");
            }
        };

        $walk(Site::menu());
    }

    public function test_navigation_contains_the_requested_top_level_items(): void
    {
        $this->get('/')
            ->assertSeeInOrder(['Beranda', 'Info Konferensi', 'Ikuti Konferensi', 'Tuan Rumah & Co-Host', 'Berita', 'Program Tambahan', 'Kontak']);
    }

    public function test_old_participation_urls_redirect(): void
    {
        $this->get('/participate/presenter')->assertRedirect(url('join/presenter/call-for-papers'));
    }

    public function test_unknown_page_returns_404(): void
    {
        $this->get('/conference/does-not-exist')->assertNotFound();
    }
}
