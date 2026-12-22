<?php

namespace Tests\Feature;

use App\Http\Middleware\TrustHosts;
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
        $this->get('/layanan/slug-tidak-ada')->assertStatus(404);
    }

    public function test_service_slug_with_unsupported_characters_returns_not_found(): void
    {
        $this->get('/layanan/nama.layanan')->assertNotFound();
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

    public function test_layout_preserves_accessibility_and_core_site_identity(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('Lewati ke konten utama', false)
            ->assertSee('href="#main-content"', false)
            ->assertSee('id="main-content"', false)
            ->assertSee('id="backToTop"', false)
            ->assertSee('id="menuToggle"', false)
            ->assertSee('id="primaryNavigation"', false)
            ->assertSee('rel="icon" type="image/svg+xml"', false)
            ->assertSee('name="robots" content="index, follow, max-image-preview:large"', false);

        $this->assertSame(1, substr_count($response->getContent(), '<meta name="robots"'));
    }

    public function test_service_search_and_category_filters_are_accessible(): void
    {
        $response = $this->get('/layanan')->assertOk();

        $response->assertSee('id="serviceSearch"', false)
            ->assertSee('type="search"', false)
            ->assertSee('id="serviceSearchStatus"', false)
            ->assertSee('aria-live="polite"', false)
            ->assertSee('id="clearServiceSearch"', false)
            ->assertSee('data-category-filter="all"', false)
            ->assertSee('data-service-card', false)
            ->assertSee('Bersihkan pencarian', false);
    }

    public function test_total_redesign_assets_are_loaded_and_motion_respects_user_preferences(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertSee('20261204-total-v1', false)
            ->assertSee('css/total-redesign.css', false)
            ->assertSee('js/total-redesign.js', false)
            ->assertSee('kt-home-hero', false);

        $this->assertFileExists(public_path('css/total-redesign.css'));
        $this->assertFileExists(public_path('js/total-redesign.js'));
        $this->assertStringContainsString('prefers-reduced-motion', file_get_contents(public_path('css/total-redesign.css')));
    }

    public function test_inner_pages_use_the_new_page_layout(): void
    {
        $pages = [
            '/profil' => 'kt-profile-story',
            '/struktur-organisasi' => 'kt-org-tree',
            '/layanan' => 'kt-service-directory-grid',
            '/infografis' => 'kt-statistics-grid',
            '/kontak' => 'kt-contact-layout',
        ];

        foreach ($pages as $path => $marker) {
            $this->get($path)->assertOk()->assertSee($marker, false);
        }
    }

    public function test_api_user_endpoint_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_cors_does_not_allow_an_unconfigured_origin(): void
    {
        $response = $this->withHeader('Origin', 'https://untrusted.example')->getJson('/api/user');

        $response->assertUnauthorized();

        $this->assertNotSame(
            'https://untrusted.example',
            $response->headers->get('Access-Control-Allow-Origin')
        );
        $this->assertNotContains('*', config('cors.allowed_origins'));
    }

    public function test_trusted_hosts_exclude_arbitrary_external_hosts(): void
    {
        $trustedHosts = app(TrustHosts::class)->hosts();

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
            ->assertSee('Staf sekretariat')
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
