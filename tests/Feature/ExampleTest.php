<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_redirects_to_the_product_catalog(): void
    {
        $this->get('/')->assertRedirect(route('products.index'));
    }

    public function test_public_pages_do_not_expose_admin_mutation_controls(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('Tambah Produk')
            ->assertDontSee('Hapus');
    }

    public function test_about_page_displays_static_information_without_product_data(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Tentang Arifki Fashion')
            ->assertSee('Dibuat untuk keseharian')
            ->assertSee('Ada yang ingin ditanyakan?')
            ->assertSee('https://wa.me/6283835302610');
    }

    public function test_catalog_displays_seeded_products_and_can_be_filtered(): void
    {
        $this->seed();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Koleksi terbaru')
            ->assertSee('Kemeja Linen Senja')
            ->assertSee('kemeja linen senja.jpeg')
            ->assertSee('Chat via WhatsApp')
            ->assertSee('https://wa.me/6283835302610')
            ->assertDontSee('data-add-to-cart')
            ->assertDontSee('localStorage');

        $this->assertSame(
            't_shirt_ettential.jpeg',
            Product::query()->where('name', 'T-Shirt Essential')->value('image')
        );

        $this->get(route('products.index', ['category' => 'Celana']))
            ->assertOk()
            ->assertSee('Celana Chino Rileks')
            ->assertDontSee('Kemeja Linen Senja');

        $this->get(route('products.index', ['sort' => 'price_asc']))
            ->assertOk()
            ->assertSeeInOrder(['T-Shirt Essential', 'Blouse Pagi']);
    }

    public function test_product_detail_displays_product_information(): void
    {
        $this->seed();
        $product = Product::query()->where('name', 'T-Shirt Essential')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('T-Shirt Essential')
            ->assertSee('Kaos katun combed premium')
            ->assertSee('Rp149.000')
            ->assertDontSee('data-add-to-cart')
            ->assertDontSee('localStorage');
    }
}
