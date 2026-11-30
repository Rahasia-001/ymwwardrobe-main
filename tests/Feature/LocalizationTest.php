<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test bahwa default locale adalah 'id' dan teks bahasa Indonesia muncul.
     */
    public function test_default_locale_is_indonesian(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Jelajahi Koleksi');
        $response->assertSee('PILIHAN EDITOR');
        $response->assertSee('FILOSOFI KAMI');
    }

    /**
     * Test endpoint pengubah bahasa /locale/en menyimpan session dan redirect.
     */
    public function test_switching_locale_to_english(): void
    {
        $response = $this->get('/locale/en');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
    }

    /**
     * Test endpoint pengubah bahasa dengan locale tidak valid default ke 'id'.
     */
    public function test_switching_locale_with_invalid_lang_defaults_to_id(): void
    {
        $response = $this->get('/locale/fr');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'id');
    }

    /**
     * Test bahwa halaman beranda merender bahasa Inggris saat session locale 'en'.
     */
    public function test_home_page_renders_english_when_en_locale_active(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/');

        $response->assertStatus(200);
        $response->assertSee('Explore Collection');
        $response->assertSee('EDITOR&#039;S PICKS', false);
        $response->assertSee('OUR PHILOSOPHY');
    }

    /**
     * Test bahwa halaman shop merender bahasa Inggris saat session locale 'en'.
     */
    public function test_shop_page_renders_english_when_en_locale_active(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/shop');

        $response->assertStatus(200);
        $response->assertSee('Product Catalog');
        $response->assertSee('All Categories');
        $response->assertSee('Fabrics &amp; Materials', false);
        $response->assertSee('Cotton');
        $response->assertSee('Cashmere Wool');
        $response->assertSee('Silk &amp; Voile', false);
        $response->assertDontSee('Katun');
        $response->assertDontSee('Wol Kasmir');
    }

    /**
     * Test bahwa halaman checkout merender bahasa Inggris saat session locale 'en'.
     */
    public function test_checkout_page_renders_english_when_en_locale_active(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/checkout');

        $response->assertStatus(200);
        $response->assertSee('Complete Your Order');
        $response->assertSee('Customer Information');
        $response->assertSee('Order Summary');
    }

    /**
     * Test bahwa halaman journey merender bahasa Inggris saat session locale 'en'.
     */
    public function test_journey_page_renders_english_when_en_locale_active(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/journey');

        $response->assertStatus(200);
        $response->assertSee('Our Journey');
        $response->assertSee('OUR QUALITY STANDARDS');
        $response->assertSee('Curated Imported Apparel');
    }

    /**
     * Test bahwa pengguna dapat beralih kembali dari 'en' ke 'id'.
     */
    public function test_switching_back_from_en_to_id(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get('/locale/id');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'id');

        $homeResponse = $this->withSession(['locale' => 'id'])->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Jelajahi Koleksi');
        $homeResponse->assertSee('PILIHAN EDITOR');
    }

    /**
     * Test bahwa nama dan deskripsi produk mengikuti bahasa Indonesia dan Inggris sesuai locale.
     */
    public function test_product_names_and_descriptions_localize_based_on_selected_locale(): void
    {
        // Locale Bahasa Indonesia
        $idHome = $this->withSession(['locale' => 'id'])->get('/');
        $idHome->assertStatus(200);
        $idHome->assertSee('Blus Peplum Ruffle Aurelia');
        $idHome->assertDontSee('Aurelia Ruffle Peplum Blouse');

        $idDetail = $this->withSession(['locale' => 'id'])->get('/product/aurelia-ruffle-peplum-blouse');
        $idDetail->assertStatus(200);
        $idDetail->assertSee('Blus Peplum Ruffle Aurelia');
        $idDetail->assertSee('Lingkar Dada (LD): 110 cm');

        // Locale Bahasa Inggris
        $enHome = $this->withSession(['locale' => 'en'])->get('/');
        $enHome->assertStatus(200);
        $enHome->assertSee('Aurelia Ruffle Peplum Blouse');
        $enHome->assertDontSee('Blus Peplum Ruffle Aurelia');

        $enDetail = $this->withSession(['locale' => 'en'])->get('/product/aurelia-ruffle-peplum-blouse');
        $enDetail->assertStatus(200);
        $enDetail->assertSee('Aurelia Ruffle Peplum Blouse');
        $enDetail->assertSee('Bust (LD): 110 cm');
    }

    /**
     * Test bahwa pencarian di katalog mendukung kata kunci nama produk bahasa Indonesia dan Inggris.
     */
    public function test_shop_search_supports_both_indonesian_and_english_product_names(): void
    {
        $idSearch = $this->withSession(['locale' => 'id'])->get('/shop?q=Celana+Cargo');
        $idSearch->assertStatus(200);
        $idSearch->assertSee('Celana Cargo Utilitas Hijau Zaitun');

        $enSearch = $this->withSession(['locale' => 'en'])->get('/shop?q=Cargo+Pants');
        $enSearch->assertStatus(200);
        $enSearch->assertSee('Olive Utility Cargo Pants');
    }
}
