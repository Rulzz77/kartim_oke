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

    public function test_every_configured_service_has_a_working_detail_page(): void
    {
        $services = (array) config('kelurahan.services', []);

        $this->assertNotEmpty($services);

        foreach ($services as $slug => $service) {
            $this->get('/layanan/' . $slug)
                ->assertOk()
                ->assertSee($service['judul']);
        }
    }

    public function test_unknown_service_slug_returns_not_found(): void
    {
        $this->get('/layanan/slug-tidak-ada')
            ->assertStatus(404);
    }
}
