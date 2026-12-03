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
            $this->get('/layanan/'.$slug)
                ->assertOk()
                ->assertSee($service['judul'])
                ->assertSee('Dokumen yang Perlu Dibawa')
                ->assertDontSee('requirement-check', false)
                ->assertDontSee('progressText', false)
                ->assertDontSee('type="checkbox"', false);
        }
    }

    public function test_unknown_service_slug_returns_not_found(): void
    {
        $this->get('/layanan/slug-tidak-ada')
            ->assertStatus(404);
    }

    public function test_service_slug_with_unsupported_characters_returns_not_found(): void
    {
        $this->get('/layanan/nama.layanan')
            ->assertNotFound();
    }

    public function test_official_population_statistics_are_consistent(): void
    {
        $statistics = (array) config('kelurahan.statistik', []);

        $this->assertSame(2026, $statistics['tahun_data']);
        $this->assertSame(19672, $statistics['jumlah_penduduk']);
        $this->assertSame(9849, $statistics['laki_laki']);
        $this->assertSame(9823, $statistics['perempuan']);
        $this->assertSame(
            $statistics['jumlah_penduduk'],
            $statistics['laki_laki'] + $statistics['perempuan']
        );
        $this->assertSame(44, $statistics['jumlah_rt']);
        $this->assertSame(14, $statistics['jumlah_rw']);
    }

    public function test_layout_has_one_robots_directive_and_uses_the_svg_favicon(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('name="robots" content="index, follow, max-image-preview:large"', false)
            ->assertSee('rel="icon" type="image/svg+xml" href="'.asset('favicon.svg').'"', false);

        $this->assertSame(1, substr_count($response->getContent(), '<meta name="robots"'));
        $this->assertFileExists(public_path('favicon.svg'));
        $this->assertGreaterThan(0, filesize(public_path('favicon.svg')));
    }

    public function test_layout_provides_keyboard_navigation_and_back_to_top_control(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('Lewati ke konten utama', false)
            ->assertSee('href="#main-content"', false)
            ->assertSee('id="main-content"', false)
            ->assertSee('id="backToTop"', false)
            ->assertSee('aria-label="Kembali ke atas"', false);
    }

    public function test_service_search_has_accessible_live_status_and_clear_action(): void
    {
        $response = $this->get('/layanan')->assertOk();

        $response->assertSee('id="serviceSearch"', false)
            ->assertSee('type="search"', false)
            ->assertSee('id="serviceSearchStatus"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('id="clearServiceSearch"', false)
            ->assertSee('Bersihkan pencarian', false);
    }

    public function test_public_styles_and_scripts_use_the_current_cache_version(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('20261204-redesign-v2', false)
            ->assertSee('css/redesign.css', false)
            ->assertSee('id="scrollProgress"', false);
        $this->assertFileExists(public_path('css/style.css'));
        $this->assertFileExists(public_path('css/redesign.css'));
        $this->assertFileExists(public_path('js/app.js'));
        $this->assertStringContainsString('prefers-reduced-motion', file_get_contents(public_path('css/redesign.css')));
    }

    public function test_api_user_endpoint_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_cors_does_not_allow_an_unconfigured_origin(): void
    {
        $response = $this->withHeader('Origin', 'https://untrusted.example')
            ->getJson('/api/user');

        $response->assertUnauthorized();

        $this->assertNotSame(
            'https://untrusted.example',
            $response->headers->get('Access-Control-Allow-Origin')
        );
        $this->assertNotContains('*', config('cors.allowed_origins'));
    }

    public function test_trusted_hosts_exclude_arbitrary_external_hosts(): void
    {
        $trustedHosts = app(\App\Http\Middleware\TrustHosts::class)->hosts();

        $this->assertContains('^localhost$', $trustedHosts);
        $this->assertNotContains('^untrusted.example$', $trustedHosts);
    }

    public function test_organization_chart_renders_current_official_structure_and_staff(): void
    {
        $this->get('/struktur-organisasi')
            ->assertOk()
            ->assertSee('BOBY HERTANTO, S.E.')
            ->assertSee('197704122008011008')
            ->assertSee('H. MUCHLIS LAHUDIN, S.IP., M.IP.')
            ->assertSee('Staf Sekretariat')
            ->assertSee('Tuti')
            ->assertSee('Maswiyah')
            ->assertSee('Bhayu Setiaji, S.E.')
            ->assertSee('Rizky Mubarak')
            ->assertSee('Echa Firmansyah')
            ->assertSee('Kasi Tata')
            ->assertSee('ririn-wahyu.webp')
            ->assertSee('muchlis-lahudin.webp')
            ->assertSee('Marsan')
            ->assertSee('Kasi Kesejahteraan Masyarakat')
            ->assertSee('PLT Kasi Ekonomi dan Pembangunan')
            ->assertDontSee('Nama Pejabat');
    }
}
