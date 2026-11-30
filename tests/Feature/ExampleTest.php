<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test halaman utama mengembalikan status 200 dan memuat konten YMW.
     */
    public function test_homepage_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Elevate Your Style');
        $response->assertSee('What to Wear Now');
        $response->assertSee('Blus Peplum Ruffle Aurelia');
        $this->assertCount(6, $response->viewData('editorPicks'));
    }

    /**
     * Test halaman login mengembalikan status 200.
     */
    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk');
        $response->assertSee('Selamat datang kembali di YMW Wardrobe.');
    }

    /**
     * Test halaman register mengembalikan status 200.
     */
    public function test_register_page_returns_successful_response(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee('Daftar');
        $response->assertSee('Buat akun YMW untuk menyimpan wishlist');
    }

    /**
     * Test halaman shop mengembalikan status 200 dan memuat filter kategori.
     */
    public function test_shop_page_returns_successful_response(): void
    {
        $response = $this->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('Explore All Pieces');
        $response->assertSee('Baju');
        $response->assertSee('Outerwear');
        $response->assertSee('Dress');
        $response->assertSee('Celana');
    }

    /**
     * Test halaman new arrivals mengembalikan status 200.
     */
    public function test_new_arrivals_page_returns_successful_response(): void
    {
        $response = $this->get('/new-arrivals');

        $response->assertStatus(200);
        $response->assertSee('New Arrivals');
        $response->assertSee('Semua Rilisan');
    }

    /**
     * Test halaman sales mengembalikan status 200 dan memuat produk diskon.
     */
    public function test_sales_page_returns_successful_response(): void
    {
        $response = $this->get('/sales');

        $response->assertStatus(200);
        $response->assertSee('Seasonal Sale');
        $response->assertSee('PENAWARAN SPESIAL');
    }

    /**
     * Test halaman journey mengembalikan status 200 dan memuat narasi brand.
     */
    public function test_journey_page_returns_successful_response(): void
    {
        $response = $this->get('/journey');

        $response->assertStatus(200);
        $response->assertSee('Our Journey');
        $response->assertSee('Dedikasi pada Kualitas');
        $response->assertSee('YMW Collection');
    }
}
