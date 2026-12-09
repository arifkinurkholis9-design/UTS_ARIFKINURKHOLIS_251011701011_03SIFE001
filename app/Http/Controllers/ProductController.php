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
                    'image' => 'assets/images/zingj.jfif',
                ],
                (object) [
                    'title' => 'Pakaian Esensial untuk Aktivitas Harian',
                    'excerpt' => 'Pilihan pakaian sederhana yang nyaman, mudah dipadukan, dan cocok untuk berbagai kegiatan.',
                    'image' => 'assets/images/Pink Graphic T-shirt.jfif',
                ],
            ]);
        }

        $galleries = Gallery::query()
            ->where('image', 'like', 'assets/images/%')
            ->latest()
            ->limit(7)
            ->get();

        if ($galleries->isEmpty()) {
            $galleries = collect([
                (object) ['title' => 'T-Shirt Skena', 'description' => 'Kaos round neck bergaya streetwear.', 'image' => 'assets/images/zingj.jfif'],
                (object) ['title' => 'Pink Graphic Tee', 'description' => 'Graphic tee warna cerah untuk look kasual.', 'image' => 'assets/images/Pink Graphic T-shirt.jfif'],
                (object) ['title' => 'Slogan Tee', 'description' => 'Kaos lengan pendek dengan detail slogan.', 'image' => 'assets/images/Men\'s Slogan Print Round Neck Short Sleeve T-ShirtI discovered amazing products on SHEIN_com, come check them out!.jfif'],
                (object) ['title' => 'Streetwear Pick 1', 'description' => 'Pilihan tee skena yang mudah dipadukan.', 'image' => 'assets/images/download (1).jfif'],
                (object) ['title' => 'Streetwear Pick 2', 'description' => 'Gaya santai dengan sentuhan urban.', 'image' => 'assets/images/download (2).jfif'],
                (object) ['title' => 'Streetwear Pick 3', 'description' => 'Tampilan kasual untuk aktivitas harian.', 'image' => 'assets/images/download (3).jfif'],
                (object) ['title' => 'Streetwear Pick 4', 'description' => 'Outfit skena favorit yang tetap nyaman.', 'image' => 'assets/images/download (4).jfif'],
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
