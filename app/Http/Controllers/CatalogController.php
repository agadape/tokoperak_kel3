<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\KategoriProduk;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Menampilkan halaman katalog produk dengan semua produk
     */
    public function index()
    {
        // Ambil semua produk dengan relasi kategori dan foto
        $products = Produk::with(['kategori_produk', 'foto_produk'])
                          ->where('stok', '>', 0) // Hanya produk yang masih tersedia
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Ambil semua kategori untuk navigasi
        $kategoris = KategoriProduk::orderBy('nama_kategori_produk', 'asc')->get();

        // Ambil kategori random untuk footer
        $randomKategoris = KategoriProduk::inRandomOrder()->limit(4)->get();

        return view('users.pages.catalog', compact('products', 'kategoris', 'randomKategoris'));
    }

    /**
     * Menampilkan produk berdasarkan kategori
     */
    public function productsByCategory($slug)
    {
        // Cari kategori berdasarkan slug
        $kategori = KategoriProduk::where('slug', $slug)->firstOrFail();

        // Ambil produk berdasarkan kategori
        $products = Produk::with(['kategori_produk', 'foto_produk'])
                          ->where('kategori_produk_id', $kategori->id)
                          ->where('stok', '>', 0)
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Ambil semua kategori untuk navigasi
        $kategoris = KategoriProduk::orderBy('nama_kategori_produk', 'asc')->get();

        // Ambil kategori random untuk footer
        $randomKategoris = KategoriProduk::inRandomOrder()->limit(4)->get();

        return view('users.pages.catalog', compact('products', 'kategoris', 'randomKategoris', 'kategori'));
    }

    /**
     * Mencari produk berdasarkan keyword
     */
    public function search(Request $request)
    {
        $keyword = $request->get('q');

        if (empty($keyword)) {
            return redirect()->route('catalog.index');
        }

        // Cari produk berdasarkan nama atau deskripsi
        $products = Produk::with(['kategori_produk', 'foto_produk'])
                          ->where(function($query) use ($keyword) {
                              $query->where('nama_produk', 'like', '%' . $keyword . '%')
                                    ->orWhere('deskripsi', 'like', '%' . $keyword . '%');
                          })
                          ->where('stok', '>', 0)
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Ambil semua kategori untuk navigasi
        $kategoris = KategoriProduk::orderBy('nama_kategori_produk', 'asc')->get();

        // Ambil kategori random untuk footer
        $randomKategoris = KategoriProduk::inRandomOrder()->limit(4)->get();

        return view('users.pages.catalog', compact('products', 'kategoris', 'randomKategoris', 'keyword'));
    }

    /**
     * Menampilkan detail produk (API untuk AJAX)
     */
    public function getProductDetail($id)
    {
        $product = Produk::with(['kategori_produk', 'foto_produk'])
                         ->findOrFail($id);

        return response()->json([
            'id' => $product->id,
            'nama_produk' => $product->nama_produk,
            'deskripsi' => $product->deskripsi,
            'harga' => $product->harga,
            'stok' => $product->stok,
            'kategori' => $product->kategori_produk->nama_kategori_produk ?? 'Tidak Berkategori',
            'images' => $product->foto_produk->map(function($foto) {
                return asset('storage/' . $foto->file_foto_produk);
            }),
            'formatted_price' => 'Rp ' . number_format($product->harga, 0, ',', '.')
        ]);
    }

    /**
     * Filter produk berdasarkan range harga
     */
    public function filterByPrice(Request $request)
    {
        $minPrice = $request->get('min_price', 0);
        $maxPrice = $request->get('max_price', 999999999);

        $products = Produk::with(['kategori_produk', 'foto_produk'])
                          ->whereBetween('harga', [$minPrice, $maxPrice])
                          ->where('stok', '>', 0)
                          ->orderBy('created_at', 'desc')
                          ->get();

        // Ambil semua kategori untuk navigasi
        $kategoris = KategoriProduk::orderBy('nama_kategori_produk', 'asc')->get();

        // Ambil kategori random untuk footer
        $randomKategoris = KategoriProduk::inRandomOrder()->limit(4)->get();

        return view('users.pages.catalog', compact('products', 'kategoris', 'randomKategoris', 'minPrice', 'maxPrice'));
    }
}
