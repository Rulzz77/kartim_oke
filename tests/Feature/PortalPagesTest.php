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
        $this->assertSame(17817, $statistics['jumlah_penduduk']);
        $this->assertSame(8807, $statistics['laki_laki']);
        $this->assertSame(9010, $statistics['perempuan']);
        $this->assertSame(
            $statistics['jumlah_penduduk'],
            $statistics['laki_laki'] + $statistics['perempuan']
        );
        $this->assertSame(44, $statistics['jumlah_rt']);
        $this->assertSame(14, $statistics['jumlah_rw']);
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
