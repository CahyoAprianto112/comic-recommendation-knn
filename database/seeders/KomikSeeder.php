<?php

namespace Database\Seeders;

use App\Models\Komik;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KomikSeeder extends Seeder
{
    public function run() : void
    {
        Komik::create([
            'title' => 'Demonic Emperor',
            'author' => ['Wuer Manhua', 'Ye Xiao'],
            'artist' => ['Wuer Manhua'],
            'rating' => '8.6',
            'jenis' => 'Manhua',
            'penanda_buku' => 20949,
            'genre' => ['Action', 'Adventure','Fantasy'],
            'peringkat' => 1,
            'chapter' => 692,
            'pengunjung' => '33.6m',
            'img' => 'https://storage.shngm.id/thumbnail/cover/fe9a116ea2a2.jpeg',
            'url' => 'https://id.shinigami.asia/series/c0f1d049-ff7f-474d-8c6a-3a55e4c44147',
            'sinopsis' => 'Karena dia memiliki warisan Ancient Demonic emperor Demonic Emperor Zhuo Yifan menemui nasib sial karena dikhianati dan dibunuh oleh murid kepercayaannya Setelah terlahir kembali kultivasinya kembali ke nol dan dia terjebak oleh heart demon tidak diberi pilihan selain menjadi pengurus rumah tangga dari satusatunya nona tertua Keluarga Luo Dari menjadi Demonic Emperor menjadi pengurus rumah tangga yang tidak penting bagaimana dia bisa bergaul dengan eart demon eldest miss dan kekuatan apa yang akan dia peroleh untuk memimpin dirinya sendiri dan keluarga yang menurun untuk bangkit kembali ke puncak benua',
        ]);
        Komik::create([
            'title' => 'Nano Machine',
            'author' => ['Han-Joong-Wueol-Ya'],
            'artist' => ['Redice Studio', 'Gang-Bul-Gae'],
            'rating' => '9.2',
            'jenis' => 'Manhwa',
            'penanda_buku' => 34693,
            'genre' => ['Action', 'Adventure', 'Fantasy'],
            'peringkat' => 2,
            'chapter' => 257,
            'pengunjung' => '28.1m',
            'img' => 'https://storage.shngm.id/low/unsafe/filters:format(webp):quality(70)/thumbnail/image/27994c6a-415a-41cf-8569-de7e9b6ae7d9.jpg',
            'url' => 'https://id.shinigami.asia/series/d3b05787-4c8e-42bb-ba9a-6b2fafd92f3c',
            'sinopsis' => 'Setelah direndahkan dan menghabiskan hidupnya dalam bahaya seorang yatim piatu dari pemuja iblis YeoWoon mendapatkan kunjungan tak terduga dari keturunannya dari masa depan yang memasukkan sebuah mesin nano ke dalam tubuh CheonWoon yang mengubah hidup Cheon Yeo Woon setelah aktivasi Ikuti Cerita tentang perjalanan Cheon YeoWoon di reaperscansid melewati pemujaan setan dan naik menjadi yang ahli beladiri terbaik baru saja dimulai',
        ]);
        Komik::create([
            'title' => 'Swordmaster’s Youngest Son',
            'author' => ['Emperor Penguin', '황제펭귄'],
            'artist' => ['Lee Je-Won'],
            'rating' => '9.9',
            'jenis' => 'Manhwa',
            'penanda_buku' => 34816,
            'genre' => ['Action', 'Adventure', 'Fantasy', 'Martial Arts'],
            'peringkat' => 3,
            'chapter' => 157,
            'pengunjung' => '20.8m',
            'img' => 'https://storage.shngm.id/thumbnail/cover/198004f29782.jpeg',
            'url' => 'https://id.shinigami.asia/series/f70af567-5f45-4859-8222-e41eb10ac169',
            'sinopsis' => 'Jin Runcandel adalah putra bungsu dari Swordmaster terhebat Setelah dia ditendang keluar dari klan dia mengalami nasib yang tragis. Tapi sebelum dia mati seorang Dewa memberinya kesempatan kedua. Sekarang dia harus menggunakan kekuatan barunya untuk kebaikan. Akankah Jin menjadi Swordmaster terkuat di dunia dan memenuhi potensi terbesarnya'
        ]);
        Komik::create([
            'title' => 'Return Of The Mount Hua Sect',
            'author' => ['Biga'],
            'artist' => ['LICO'],
            'rating' => '9.9',
            'jenis' => 'Manhwa',
            'penanda_buku' => 22287,
            'genre' => ['Comedy', 'Action', 'Fantasy', 'Shounen'],
            'peringkat' => 4,
            'chapter' => 152,
            'pengunjung' => '17.8m',
            'img' => 'https://storage.shngm.id/thumbnail/cover/80f15c3b905b.jpeg',
            'url' => 'https://id.shinigami.asia/series/1aba726d-fb23-4e05-aafa-f6b5bb67c489',
            'sinopsis' => 'Chung Myung Murid ke- 13 dari Mount hua sect salah satu dari 3 swordsman terkuat Plum Blossom Sword Saint Mengalahkan Cheonn Ma yang membawa kehancuran pada dunia ini. Setelah pertarungan tersebut ia menghembuskan nafas terakhirnya di atas gunung tempat mount hua sect berada. Dia terlahir kembali 100 tahun kemudian di dalam tubuh seorang anak kecil'
        ]);
    }
}