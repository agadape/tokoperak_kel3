<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;
use App\Models\FotoProduk;

class ExtraProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produkData = [
            // Wedding Ring Collection
            [
                'kode_produk' => 'PRD100',
                'kategori_produk_id' => 3, // Wedding Ring
                'nama_produk' => 'Cincin Kawin Klasik Perak',
                'deskripsi' => 'Cincin kawin dengan desain klasik terbuat dari perak murni 925. Cocok untuk pasangan yang menyukai kesederhanaan.',
                'harga' => 850000,
                'stok' => 5,
                'slug' => 'cincin-kawin-klasik-perak'
            ],
            [
                'kode_produk' => 'PRD101',
                'kategori_produk_id' => 3,
                'nama_produk' => 'Cincin Kawin Ukir Tradisional',
                'deskripsi' => 'Cincin kawin dengan ukiran motif tradisional Yogyakarta, dikerjakan dengan teknik tatah.',
                'harga' => 1200000,
                'stok' => 3,
                'slug' => 'cincin-kawin-ukir-tradisional'
            ],
            [
                'kode_produk' => 'PRD102',
                'kategori_produk_id' => 3,
                'nama_produk' => 'Cincin Kawin Berlian Premium',
                'deskripsi' => 'Cincin kawin mewah dengan inlay berlian dan perak 925. Untuk momen istimewa Anda.',
                'harga' => 45000000,
                'stok' => 2,
                'slug' => 'cincin-kawin-berlian-premium'
            ],

            // Tatah Collection
            [
                'kode_produk' => 'PRD103',
                'kategori_produk_id' => 1, // Tatah
                'nama_produk' => 'Vas Bunga Tatah Motif Klasik',
                'deskripsi' => 'Vas bunga dengan teknik tatah khas Kotagede. Motif ukiran yang indah untuk dekorasi rumah.',
                'harga' => 2500000,
                'stok' => 4,
                'slug' => 'vas-bunga-tatah-motif-klasik'
            ],
            [
                'kode_produk' => 'PRD104',
                'kategori_produk_id' => 1,
                'nama_produk' => 'Tempat Sirih Tatah Antik',
                'deskripsi' => 'Tempat sirih tradisional dengan teknik tatah perak. Warisan budaya yang tetap terjaga.',
                'harga' => 3200000,
                'stok' => 2,
                'slug' => 'tempat-sirih-tatah-antik'
            ],
            [
                'kode_produk' => 'PRD105',
                'kategori_produk_id' => 1,
                'nama_produk' => 'Piring Hias Tatah Jumbo',
                'deskripsi' => 'Piring hias ukuran besar dengan ukiran tatah detail. Cocok untuk pajangan atau hadiah.',
                'harga' => 4500000,
                'stok' => 3,
                'slug' => 'piring-hias-tatah-jumbo'
            ],

            // Filigeri Collection
            [
                'kode_produk' => 'PRD106',
                'kategori_produk_id' => 2, // Filigeri
                'nama_produk' => 'Bros Filigeri Bunga Sakura',
                'deskripsi' => 'Bros dengan teknik filigeri motif bunga sakura. Handmade dengan detail yang sangat halus.',
                'harga' => 750000,
                'stok' => 8,
                'slug' => 'bros-filigeri-bunga-sakura'
            ],
            [
                'kode_produk' => 'PRD107',
                'kategori_produk_id' => 2,
                'nama_produk' => 'Anting Filigeri Klasik',
                'deskripsi' => 'Anting dengan teknik filigeri tradisional. Ringan dan nyaman dipakai sehari-hari.',
                'harga' => 650000,
                'stok' => 6,
                'slug' => 'anting-filigeri-klasik'
            ],

            // Cincin Akik Collection
            [
                'kode_produk' => 'PRD108',
                'kategori_produk_id' => 4, // Cincin Akik
                'nama_produk' => 'Cincin Akik Badar Asli',
                'deskripsi' => 'Cincin akik badar asli dengan setting perak 925. Batu natural tanpa treatment.',
                'harga' => 1800000,
                'stok' => 4,
                'slug' => 'cincin-akik-badar-asli'
            ],
            [
                'kode_produk' => 'PRD109',
                'kategori_produk_id' => 4,
                'nama_produk' => 'Cincin Akik Moss Agate',
                'deskripsi' => 'Cincin dengan batu akik moss agate dan setting perak ukiran. Untuk pria dewasa.',
                'harga' => 950000,
                'stok' => 7,
                'slug' => 'cincin-akik-moss-agate'
            ],

            // Aksesoris Manten Collection
            [
                'kode_produk' => 'PRD110',
                'kategori_produk_id' => 5, // Aksesoris Manten
                'nama_produk' => 'Set Perhiasan Manten Lengkap',
                'deskripsi' => 'Set lengkap perhiasan manten: kalung, gelang, anting, dan cincin. Perak 925 dengan ukiran detail.',
                'harga' => 15000000,
                'stok' => 2,
                'slug' => 'set-perhiasan-manten-lengkap'
            ],
            [
                'kode_produk' => 'PRD111',
                'kategori_produk_id' => 5,
                'nama_produk' => 'Gelang Manten Emas Putih',
                'deskripsi' => 'Gelang manten dengan finishing emas putih. Elegan dan mewah untuk hari bahagia.',
                'harga' => 3500000,
                'stok' => 5,
                'slug' => 'gelang-manten-emas-putih'
            ],

            // Souvenir Collection
            [
                'kode_produk' => 'PRD112',
                'kategori_produk_id' => 6, // Souvenir
                'nama_produk' => 'Miniatur Gong Perak',
                'deskripsi' => 'Miniatur gong dari perak untuk souvenir atau pajangan. Unik dan berkarakter Jogja.',
                'harga' => 450000,
                'stok' => 10,
                'slug' => 'miniatur-gong-perak'
            ],
            [
                'kode_produk' => 'PRD113',
                'kategori_produk_id' => 6,
                'nama_produk' => 'Gantungan Kunci Wayang',
                'deskripsi' => 'Gantungan kunci berbentuk wayang dari perak mini. Souvenir khas Yogyakarta.',
                'harga' => 125000,
                'stok' => 15,
                'slug' => 'gantungan-kunci-wayang'
            ],
            [
                'kode_produk' => 'PRD114',
                'kategori_produk_id' => 6,
                'nama_produk' => 'Replika Keris Mini Perak',
                'deskripsi' => 'Replika keris mini dari perak dengan detail yang memukau. Cocok untuk koleksi.',
                'harga' => 850000,
                'stok' => 8,
                'slug' => 'replika-keris-mini-perak'
            ],

            // Extra Items untuk variasi
            [
                'kode_produk' => 'PRD115',
                'kategori_produk_id' => 1,
                'nama_produk' => 'Celengan Tatah Tradisional',
                'deskripsi' => 'Celengan dengan ukiran tatah untuk mengajarkan anak menabung dengan cara tradisional.',
                'harga' => 680000,
                'stok' => 6,
                'slug' => 'celengan-tatah-tradisional'
            ],
            [
                'kode_produk' => 'PRD116',
                'kategori_produk_id' => 2,
                'nama_produk' => 'Liontin Filigeri Hati',
                'deskripsi' => 'Liontin berbentuk hati dengan teknik filigeri. Hadiah romantis untuk orang tersayang.',
                'harga' => 420000,
                'stok' => 12,
                'slug' => 'liontin-filigeri-hati'
            ],
            [
                'kode_produk' => 'PRD117',
                'kategori_produk_id' => 3,
                'nama_produk' => 'Cincin Couple Minimalis',
                'deskripsi' => 'Cincin couple dengan desain minimalis modern. Cocok untuk pasangan muda masa kini.',
                'harga' => 750000,
                'stok' => 8,
                'slug' => 'cincin-couple-minimalis'
            ],
            [
                'kode_produk' => 'PRD118',
                'kategori_produk_id' => 4,
                'nama_produk' => 'Cincin Akik Sulaiman',
                'deskripsi' => 'Cincin akik sulaiman dengan khasiat spiritual. Setting perak dengan ukiran kaligrafi.',
                'harga' => 2200000,
                'stok' => 3,
                'slug' => 'cincin-akik-sulaiman'
            ]
        ];

        // Insert produk baru
        foreach ($produkData as $index => $produk) {
            $newProduk = Produk::create($produk);

            // Tambahkan foto untuk setiap produk (menggunakan foto yang sudah ada)
            $photos = ['wedding-ring1.jpg', 'cincin1.jpg', 'kalung1.jpg', 'kalung2.jpg'];
            $randomPhoto = $photos[array_rand($photos)];

            // Buat kode foto yang unik mulai dari 200
            $photoCode = 'FT' . str_pad((200 + $index), 4, '0', STR_PAD_LEFT);

            FotoProduk::create([
                'kode_foto_produk' => $photoCode,
                'produk_id' => $newProduk->id,
                'file_foto_produk' => 'foto_produk/' . $randomPhoto
            ]);
        }

        echo "Berhasil menambahkan " . count($produkData) . " produk baru!\n";
    }
}
