<?php

namespace Database\Seeders;

use App\Models\Rekomendasi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RekomendasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rekomendasi::create([
            'title' => 'Demonic Emperor',
            'rating' => '8.6',
            'jenis' => 'Manhua',
            'genre' => ["Action", "Adventure", "Fantasy"],
            'chapter' => '692',
            'img' => 'https://storage.shngm.id/thumbnail/cover/fe9a116ea2a2.jpeg',
        ]);
        Rekomendasi::create([
            'title' => 'Nano Machine',
            'rating' => '9.2',
            'jenis' => 'Manhwa',
            'genre' => ["Action", "Adventure", "Fantasy"],
            'chapter' => '257',
            'img' => 'https://storage.shngm.id/low/unsafe/filters:format(webp):quality(70)/thumbnail/image/27994c6a-415a-41cf-8569-de7e9b6ae7d9.jpg',
        ]);
        Rekomendasi::create([
            'title' => 'Swordmaster’s Youngest Son',
            'rating' => '9.9',
            'jenis' => 'Manhwa',
            'genre' => ["Action", "Adventure", "Fantasy", "Martial Arts"],
            'chapter' => '157',
            'img' => 'https://storage.shngm.id/thumbnail/cover/198004f29782.jpeg',
        ]);
        Rekomendasi::create([
            'title' => 'Return Of The Mount Hua Sect',
            'rating' => '9.9',
            'jenis' => 'Manhwa',
            'genre' => ["Comedy", "Action", "Fantasy", "Shounen"],
            'chapter' => '152',
            'img' => 'https://storage.shngm.id/thumbnail/cover/80f15c3b905b.jpeg',
        ]);
    }
}