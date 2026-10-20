<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Kemeja Linen Senja', 'description' => 'Kemeja linen ringan dengan potongan relaxed fit. Nyaman untuk hari yang hangat, mudah dipadukan dari suasana kasual hingga semi-formal.', 'price' => 289000, 'image' => 'kemeja linen senja.jpeg', 'category' => 'Kemeja'],
            ['name' => 'T-Shirt Essential', 'description' => 'Kaos katun combed premium dengan tekstur lembut dan siluet klasik. Basic andalan yang terasa nyaman sepanjang hari.', 'price' => 149000, 'image' => 't_shirt_ettential.jpeg', 'category' => 'Atasan'],
            ['name' => 'Outer Kanvas Kota', 'description' => 'Jaket kanvas ringan dengan detail saku fungsional dan warna netral. Lapisan praktis untuk melengkapi gaya harian.', 'price' => 379000, 'image' => 'outer kanvas kota.jpeg', 'category' => 'Outer'],
            ['name' => 'Celana Chino Rileks', 'description' => 'Celana chino dengan potongan tapered yang leluasa bergerak. Bahan twill lembut memberi tampilan rapi tanpa terasa kaku.', 'price' => 329000, 'image' => 'celana chino rileks.jpeg', 'category' => 'Celana'],
            ['name' => 'Blouse Pagi', 'description' => 'Blouse berpotongan flowy dengan kerah lembut dan bahan sejuk. Dirancang untuk tampilan effortless yang tetap anggun.', 'price' => 259000, 'image' => 'blous_pagi.jpeg', 'category' => 'Atasan'],
            ['name' => 'Denim Klasik', 'description' => 'Jeans denim berwarna indigo dengan potongan straight leg yang tak lekang waktu. Mudah dipakai dan mudah dipadukan.', 'price' => 399000, 'image' => 'denim_klasik.jpeg', 'category' => 'Celana'],
            ['name' => 'Knitwear Awan', 'description' => 'Sweater rajut ringan dengan sentuhan lembut dan bentuk yang santai. Pilihan nyaman untuk menemani hari yang lebih sejuk.', 'price' => 349000, 'image' => 'knitwear awan.jpeg', 'category' => 'Outer'],
            ['name' => 'Kemeja Garis Pesisir', 'description' => 'Kemeja bergaris dengan bahan katun breathable dan siluet modern. Detail sederhana untuk gaya yang terasa segar.', 'price' => 279000, 'image' => 'kemeja_garis_pesisir.jpeg', 'category' => 'Kemeja'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
