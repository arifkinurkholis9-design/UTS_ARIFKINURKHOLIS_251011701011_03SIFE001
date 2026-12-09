<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->get('sort', 'newest');

        $productsQuery = Product::query()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'));

        switch ($sort) {
            case 'price_asc':
                $productsQuery->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $productsQuery->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $productsQuery->orderBy('name', 'asc');
                break;
            default:
                $productsQuery->latest();
                break;
        }

        $products = $productsQuery
            ->paginate(8)
            ->withQueryString();

        $articles = Article::query()->where('is_published', true)->latest()->limit(3)->get();

        if ($articles->isEmpty()) {
            $articles = collect([
                (object) [
                    'title' => 'Gaya Skena Keren yang Tetap Nyaman',
                    'excerpt' => 'Mix outer, denim, kaos essential, dan warna gelap untuk look skena yang confident dan tetap nyaman.',
                    'image' => 'assets/images/outer kanvas kota.jpeg',
                ],
                (object) [
                    'title' => 'Pakaian Esensial untuk Aktivitas Harian',
                    'excerpt' => 'Pilihan pakaian sederhana yang nyaman, mudah dipadukan, dan cocok untuk berbagai kegiatan.',
                    'image' => 'assets/images/metal.jpeg',
                ],
            ]);
        }

        $galleries = Gallery::query()->latest()->limit(8)->get();

        if ($galleries->isEmpty()) {
            $galleries = collect([
                (object) ['title' => 'Outer Kanvas Kota', 'description' => 'Layer skena hitam untuk gaya kasual berkarakter.', 'image' => 'assets/images/outer kanvas kota.jpeg'],
                (object) ['title' => 'Denim Klasik', 'description' => 'Denim bold yang mudah dipadukan untuk look harian.', 'image' => 'assets/images/denim_klasik.jpeg'],
                (object) ['title' => 'Knitwear Awan', 'description' => 'Sweater hangat dengan vibe streetwear yang nyaman.', 'image' => 'assets/images/knitwear awan.jpeg'],
                (object) ['title' => 'T-Shirt Essential', 'description' => 'Kaos dasar yang jadi fondasi outfit skena modern.', 'image' => 'assets/images/t_shirt_ettential.jpeg'],
            ]);
        }

        return view('products.index', [
            'products' => $products,
            'categories' => Product::query()->select('category')->distinct()->orderBy('category')->pluck('category'),
            'selectedCategory' => $request->string('category')->toString(),
            'search' => $request->string('search')->toString(),
            'sort' => $sort,
            'articles' => $articles,
            'galleries' => $galleries,
        ]);
    }

    public function show(Product $product): View
    {
        $relatedProducts = Product::query()
            ->where('category', $product->category)
            ->whereKeyNot($product->getKey())
            ->orderByDesc('updated_at')
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
