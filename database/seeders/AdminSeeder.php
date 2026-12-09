<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = config('admin.email');
        $adminPassword = config('admin.password');

        if (is_string($adminEmail) && $adminEmail !== '' && is_string($adminPassword) && $adminPassword !== '') {
            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Administrator',
                    'password' => $adminPassword,
                ]
            );
        }

        CompanyProfile::updateOrCreate(
            ['email' => 'hello@arifikifashion.com'],
            [
                'name' => 'Arifki Fashion',
                'description' => 'Arifki Fashion menghadirkan pilihan pakaian yang nyaman dan mudah dipakai untuk menemani aktivitas sehari-hari.',
                'address' => 'Indonesia',
                'phone' => '083835302610',
                'email' => 'hello@arifikifashion.com',
                'whatsapp' => '6283835302610',
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'pakaian-esensial-untuk-harian'],
            [
                'title' => 'Pakaian Esensial untuk Aktivitas Harian',
                'excerpt' => 'Pilihan pakaian sederhana yang nyaman, mudah dipadukan, dan cocok untuk berbagai kegiatan.',
                'content' => 'Arifki Fashion menghadirkan koleksi pakaian esensial dengan potongan nyaman dan desain sederhana. Setiap produk dipilih agar mudah dipadukan dan dapat digunakan berulang kali.',
                'image' => 'assets/images/Pink Graphic T-shirt.jfif',
                'is_published' => true,
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'gaya-skena-keren-yang-nyaman'],
            [
                'title' => 'Gaya Skena Keren yang Tetap Nyaman',
                'excerpt' => 'Mix outer, denim, kaos grafis, dan aksesori gelap untuk look skena yang confident dan tetap nyaman.',
                'content' => 'Sentuhan skena hadir lewat outer tebal, denim klasik, kaos essential, dan warna gelap yang berkarakter. Padukan oversized tee dengan celana chino atau denim, tambahkan outer kanvas sebagai finishing, lalu pilih sepatu favorit untuk tampil santai tapi tetap keren.',
                'image' => 'assets/images/zingj.jfif',
                'is_published' => true,
            ]
        );

        $galleries = [
            ['title' => 'T-Shirt Skena', 'description' => 'Kaos round neck bergaya streetwear.', 'image' => 'assets/images/zingj.jfif'],
            ['title' => 'Pink Graphic Tee', 'description' => 'Graphic tee warna cerah untuk look kasual.', 'image' => 'assets/images/Pink Graphic T-shirt.jfif'],
            ['title' => 'Slogan Tee', 'description' => 'Kaos lengan pendek dengan detail slogan.', 'image' => 'assets/images/Men\'s Slogan Print Round Neck Short Sleeve T-ShirtI discovered amazing products on SHEIN_com, come check them out!.jfif'],
            ['title' => 'Streetwear Pick 1', 'description' => 'Pilihan tee skena yang mudah dipadukan.', 'image' => 'assets/images/download (1).jfif'],
            ['title' => 'Streetwear Pick 2', 'description' => 'Gaya santai dengan sentuhan urban.', 'image' => 'assets/images/download (2).jfif'],
            ['title' => 'Streetwear Pick 3', 'description' => 'Tampilan kasual untuk aktivitas harian.', 'image' => 'assets/images/download (3).jfif'],
            ['title' => 'Streetwear Pick 4', 'description' => 'Outfit skena favorit yang tetap nyaman.', 'image' => 'assets/images/download (4).jfif'],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(['title' => $gallery['title']], $gallery);
        }
    }
}
