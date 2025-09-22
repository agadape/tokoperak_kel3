<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Produk extends Model
{
    protected $table = 'produk';
    protected $fillable = [
        'kode_produk',
        'kategori_produk_id',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($produk) {
            $slug = Str::slug($produk->nama_produk);
            $existingSlugCount = self::where('slug', $slug)->count();
            if ($existingSlugCount > 0) {
                $slug .= '-' . ($existingSlugCount + 1);
            }
            $produk->slug = $slug;
        });

        static::updating(function ($produk) {
            $produk->slug = Str::slug($produk->nama_produk);
        });
    }

    public function kategori_produk()
    {
        return $this->belongsTo(KategoriProduk::class, 'kategori_produk_id');
    }

    // Alias untuk backward compatibility
    public function kategoriProduk()
    {
        return $this->kategori_produk();
    }

    public function foto_produk()
    {
        return $this->hasMany(FotoProduk::class, 'produk_id');
    }

    // Alias untuk backward compatibility
    public function fotoProduk()
    {
        return $this->foto_produk();
    }
}
