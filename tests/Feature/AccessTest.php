<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Pengujian akses halaman. Tidak menyentuh database sehingga dapat dijalankan
 * tanpa MySQL (phpunit.xml memakai SQLite in-memory).
 */
class AccessTest extends TestCase
{
    public function test_halaman_publik_dapat_dibuka(): void
    {
        foreach (['/', '/information', '/contact', '/login', '/signup'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_area_admin(): void
    {
        $uris = [
            '/dashboard',
            '/form-alternatif',
            '/form-kriteria',
            '/form-mkeputusan',
            '/form-matriks-massal',
            '/tabel-alternatif',
            '/tabel-kriteria',
            '/tabel-mkeputusan',
            '/tabel-normalisasi',
            '/tabel-optimasi',
            '/tabel-rangking',
        ];

        foreach ($uris as $uri) {
            $this->get($uri)->assertRedirect('/login');
        }
    }

    public function test_tamu_tidak_dapat_mengubah_data(): void
    {
        $this->post('/storekriteria', [])->assertRedirect('/login');
        $this->post('/storealternatif', [])->assertRedirect('/login');
        $this->post('/storematriksmassal', [])->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_pendaftaran_dapat_dimatikan_lewat_konfigurasi(): void
    {
        config(['esekolahku.registration' => false]);

        $this->get('/signup')->assertNotFound();
        $this->post('/signup', [])->assertNotFound();
    }
}
