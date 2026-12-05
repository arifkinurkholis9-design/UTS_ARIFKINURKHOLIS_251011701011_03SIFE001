<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_require_manual_session_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_manual_login_dashboard_logout_and_pdf_work(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->get(route('login'))->assertOk();
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kelola Sistem');

        Article::create([
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'excerpt' => 'Ringkasan uji',
            'content' => 'Isi artikel uji',
            'is_published' => true,
        ]);

        $this->get(route('admin.articles.report'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_article_product_and_gallery_crud_validate_and_upload(): void
    {
        Storage::fake('public');
        $this->withSession([
            'admin_logged_in' => true,
            'admin_name' => 'Administrator',
        ]);

        $this->post(route('admin.articles.store'), [
            'title' => '',
            'excerpt' => '',
            'content' => '',
        ])->assertSessionHasErrors(['title', 'excerpt', 'content']);

        $this->post(route('admin.articles.store'), [
            'title' => 'Artikel Baru',
            'excerpt' => 'Ringkasan artikel baru',
            'content' => 'Isi artikel baru',
            'is_published' => true,
            'image' => UploadedFile::fake()->image('artikel.jpg'),
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Artikel Baru')->firstOrFail();
        Storage::disk('public')->assertExists($article->image);

        $this->put(route('admin.articles.update', $article), [
            'title' => 'Artikel Diubah',
            'excerpt' => 'Ringkasan diubah',
            'content' => 'Isi diubah',
            'is_published' => true,
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertSame('Artikel Diubah', $article->fresh()->title);

        $this->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertModelMissing($article);

        $this->post(route('admin.products.store'), [
            'name' => 'Produk Uji',
            'description' => 'Deskripsi produk uji',
            'price' => 150000,
            'category' => 'Atasan',
            'image' => UploadedFile::fake()->image('produk.jpg'),
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Produk Uji')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);
        $this->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertModelMissing($product);

        $this->post(route('admin.galleries.store'), [
            'title' => 'Galeri Uji',
            'description' => 'Deskripsi galeri',
            'image' => UploadedFile::fake()->image('galeri.jpg'),
        ])->assertRedirect(route('admin.galleries.index'));

        $gallery = Gallery::where('title', 'Galeri Uji')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);
        $this->delete(route('admin.galleries.destroy', $gallery))
            ->assertRedirect(route('admin.galleries.index'));
        $this->assertModelMissing($gallery);
    }
}
