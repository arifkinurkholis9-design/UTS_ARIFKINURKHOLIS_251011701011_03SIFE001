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
                'image' => 'assets/images/metal.jpeg',
                'is_published' => true,
            ]
        );

        Article::updateOrCreate(
            ['slug' => 'gaya-skena-keren-yang-nyaman'],
            [
                'title' => 'Gaya Skena Keren yang Tetap Nyaman',
                'excerpt' => 'Mix outer, denim, kaos grafis, dan aksesori gelap untuk look skena yang confident dan tetap nyaman.',
                'content' => 'Sentuhan skena hadir lewat outer tebal, denim klasik, kaos essential, dan warna gelap yang berkarakter. Padukan oversized tee dengan celana chino atau denim, tambahkan outer kanvas sebagai finishing, lalu pilih sepatu favorit untuk tampil santai tapi tetap keren.',
                'image' => 'assets/images/outer kanvas kota.jpeg',
                'is_published' => true,
            ]
        );

        $galleries = [
            ['title' => 'Outer Kanvas Kota', 'description' => 'Layer skena hitam untuk gaya kasual berkarakter.', 'image' => 'assets/images/outer kanvas kota.jpeg'],
            ['title' => 'Denim Klasik', 'description' => 'Denim bold yang mudah dipadukan untuk look harian.', 'image' => 'assets/images/denim_klasik.jpeg'],
            ['title' => 'Knitwear Awan', 'description' => 'Sweater hangat dengan vibe streetwear yang nyaman.', 'image' => 'assets/images/knitwear awan.jpeg'],
            ['title' => 'T-Shirt Essential', 'description' => 'Kaos dasar yang jadi fondasi outfit skena modern.', 'image' => 'assets/images/t_shirt_ettential.jpeg'],
        ];

        foreach ($galleries as $gallery) {
            Gallery::updateOrCreate(['title' => $gallery['title']], $gallery);
        }
    }
}
