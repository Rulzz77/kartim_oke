<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    public function test_all_public_pages_return_successful_responses(): void
    {
        $paths = [
            '/',
            '/profil',
            '/struktur-organisasi',
            '/layanan',
            '/infografis',
            '/kontak',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_existing_service_detail_page_is_displayed(): void
    {
        $this->get('/layanan/pengantar-nikah')
            ->assertOk()
            ->assertSee('Pengantar Nikah');
    }

    public function test_unknown_service_slug_returns_not_found(): void
    {
        $this->get('/layanan/slug-tidak-ada')
            ->assertStatus(404);
    }
}
