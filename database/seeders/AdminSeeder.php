<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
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
                'is_published' => true,
            ]
        );
    }
}
