<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Promo;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            [
                'slug' => 'kolam-renang-alami',
                'name' => 'Kolam Renang Alami',
                'description' => 'Kolam air jernih pegunungan yang cocok untuk anak-anak maupun dewasa.',
                'icon' => 'Kolam',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'pondok-anggrek',
                'name' => 'Pondok Anggrek',
                'description' => 'Penginapan nyaman bernuansa alam untuk keluarga kecil hingga rombongan.',
                'icon' => 'Homestay',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'pondok-cempaka',
                'name' => 'Pondok Cempaka',
                'description' => 'Homestay luas dengan pemandangan hijau dan suasana tenang.',
                'icon' => 'Homestay',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'slug' => 'gazebo-dan-taman',
                'name' => 'Gazebo & Taman Bersantai',
                'description' => 'Area duduk teduh di sekitar kolam untuk berkumpul bersama keluarga.',
                'icon' => 'Gazebo',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $promos = [
            [
                'title' => 'Promo Liburan Keluarga',
                'subtitle' => 'Hemat untuk kunjungan rombongan',
                'description' => 'Dapatkan penawaran menarik untuk rombongan keluarga yang berkunjung di akhir pekan.',
                'badge' => 'Populer',
                'starts_at' => now()->subDays(3)->toDateString(),
                'ends_at' => now()->addDays(30)->toDateString(),
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Paket Menginap Nyaman',
                'subtitle' => 'Homestay + suasana alam Bukit Buken',
                'description' => 'Nikmati pengalaman menginap di Pondok Anggrek, Cempaka, atau Mawar dengan harga spesial.',
                'badge' => 'Terbaru',
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addDays(45)->toDateString(),
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($promos as $item) {
            Promo::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
