@extends('guest.layouts.main')
@section('title', 'Katalog Produk')

@section('content')
<style>
    /* Custom CSS for minimalist design */
    .catalog-container {
        margin-top: 100px;
        margin-bottom: 50px;
    }

    .page-title {
        text-align: center;
        margin-bottom: 50px;
        font-weight: 300;
        color: #333;
        font-size: 2.5rem;
    }

    .product-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 30px;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .product-card .card-img-top {
        height: 250px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover .card-img-top {
        transform: scale(1.05);
    }

    .product-name {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: #e74c3c;
        margin-bottom: 0;
    }

    .product-category {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 8px;
    }

    .card-body {
        padding: 20px;
    }

    /* Modal Styles */
    .modal-dialog {
        max-width: 900px;
    }

    .modal-header {
        border-bottom: 1px solid #f1f1f1;
        padding: 20px 30px;
    }

    .modal-body {
        padding: 30px;
    }

    .modal-product-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 12px;
    }

    .modal-product-title {
        font-size: 2rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .modal-product-category {
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .modal-product-price {
        font-size: 2.2rem;
        font-weight: 700;
        color: #e74c3c;
        margin-bottom: 20px;
    }

    .modal-product-description {
        font-size: 1rem;
        line-height: 1.6;
        color: #555;
        margin-bottom: 20px;
    }

    .modal-product-stock {
        font-size: 1rem;
        color: #28a745;
        margin-bottom: 25px;
        font-weight: 500;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        margin-bottom: 25px;
    }

    .quantity-btn {
        width: 40px;
        height: 40px;
        border: 1px solid #ddd;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: 600;
    }

    .quantity-input {
        width: 80px;
        height: 40px;
        text-align: center;
        border: 1px solid #ddd;
        border-left: none;
        border-right: none;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .btn-add-cart {
        flex: 1;
        padding: 12px 24px;
        font-weight: 600;
    }

    .btn-buy-now {
        flex: 1;
        padding: 12px 24px;
        font-weight: 600;
    }

    .review-section {
        border-top: 1px solid #f1f1f1;
        padding-top: 25px;
    }

    .review-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .review-stars {
        color: #ffc107;
        margin-bottom: 10px;
    }

    .review-text {
        color: #6c757d;
        font-style: italic;
    }

    /* Loading and empty states */
    .loading-state, .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 20px;
        color: #ddd;
    }
</style>

<div class="container catalog-container">
    <h1 class="page-title">Katalog Produk Kami</h1>

    <div class="row" id="product-grid">
        {{-- Loop untuk menampilkan produk dari database --}}
        @forelse($products ?? [] as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card"
                     data-id="{{ $product->id }}"
                     data-name="{{ $product->nama_produk }}"
                     data-description="{{ $product->deskripsi }}"
                     data-price="{{ $product->harga }}"
                     data-stock="{{ $product->stok }}"
                     data-category="{{ $product->kategori_produk->nama_kategori_produk ?? 'Tidak Berkategori' }}"
                     data-image="{{ $product->foto_produk->first() ? asset('storage/' . $product->foto_produk->first()->file_foto_produk) : 'https://images.unsplash.com/photo-1611314223637-a29205a2e5b7?q=80&w=2070&auto=format&fit=crop' }}">

                    <img src="{{ $product->foto_produk->first() ? asset('storage/' . $product->foto_produk->first()->file_foto_produk) : 'https://images.unsplash.com/photo-1611314223637-a29205a2e5b7?q=80&w=2070&auto=format&fit=crop' }}"
                         class="card-img-top"
                         alt="{{ $product->nama_produk }}">

                    <div class="card-body">
                        <p class="product-category">{{ $product->kategori_produk->nama_kategori_produk ?? 'Tidak Berkategori' }}</p>
                        <h5 class="product-name">{{ $product->nama_produk }}</h5>
                        <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @empty
            {{-- Tampilkan data contoh jika tidak ada data dari database --}}
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card"
                     data-id="5"
                     data-name="Cincin Kawin Berlian"
                     data-description="Terbuat dari berlian murni"
                     data-price="20000000"
                     data-stock="2"
                     data-category="Wedding Ring"
                     data-image="https://images.unsplash.com/photo-1611314223637-a29205a2e5b7?q=80&w=2070&auto=format&fit=crop">

                    <img src="https://images.unsplash.com/photo-1611314223637-a29205a2e5b7?q=80&w=2070&auto=format&fit=crop"
                         class="card-img-top"
                         alt="Cincin Kawin Berlian">

                    <div class="card-body">
                        <p class="product-category">Wedding Ring</p>
                        <h5 class="product-name">Cincin Kawin Berlian</h5>
                        <p class="product-price">Rp 20.000.000</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card"
                     data-id="6"
                     data-name="Kalung Emas"
                     data-description="Terbuat dari 10 gram emas 24 karat"
                     data-price="25000000"
                     data-stock="2"
                     data-category="Aksesoris Manten"
                     data-image="https://images.unsplash.com/photo-1611652022417-a5734a7e35b2?q=80&w=1974&auto=format&fit=crop">

                    <img src="https://images.unsplash.com/photo-1611652022417-a5734a7e35b2?q=80&w=1974&auto=format&fit=crop"
                         class="card-img-top"
                         alt="Kalung Emas">

                    <div class="card-body">
                        <p class="product-category">Aksesoris Manten</p>
                        <h5 class="product-name">Kalung Emas</h5>
                        <p class="product-price">Rp 25.000.000</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card"
                     data-id="7"
                     data-name="Cincin Berlian"
                     data-description="Terbuat dari berlian murni"
                     data-price="90000000"
                     data-stock="1"
                     data-category="Wedding Ring"
                     data-image="https://images.unsplash.com/photo-1593431684949-c16c6418c0ce?q=80&w=1964&auto=format&fit=crop">

                    <img src="https://images.unsplash.com/photo-1593431684949-c16c6418c0ce?q=80&w=1964&auto=format&fit=crop"
                         class="card-img-top"
                         alt="Cincin Berlian">

                    <div class="card-body">
                        <p class="product-category">Wedding Ring</p>
                        <h5 class="product-name">Cincin Berlian</h5>
                        <p class="product-price">Rp 90.000.000</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>

{{-- Modal untuk detail produk --}}
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <img id="modal-product-image" src="" alt="" class="modal-product-image">
                    </div>
                    <div class="col-md-6">
                        <h2 id="modal-product-name" class="modal-product-title"></h2>
                        <p id="modal-product-category" class="modal-product-category"></p>
                        <h3 id="modal-product-price" class="modal-product-price"></h3>
                        <p id="modal-product-description" class="modal-product-description"></p>
                        <p id="modal-product-stock" class="modal-product-stock"></p>

                        <div class="quantity-selector">
                            <div class="quantity-btn" id="qty-minus">-</div>
                            <input type="number" id="quantity-input" class="quantity-input" value="1" min="1">
                            <div class="quantity-btn" id="qty-plus">+</div>
                        </div>

                        <div class="action-buttons">
                            <button class="btn btn-outline-primary btn-add-cart" id="add-to-cart-btn">
                                <i class="fa fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                            <button class="btn btn-primary btn-buy-now" id="buy-now-btn">
                                <i class="fa fa-bolt"></i> Beli Sekarang
                            </button>
                        </div>

                        <div class="review-section">
                            <h4 class="review-title">Ulasan Produk</h4>
                            <div class="review-stars">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <span class="ms-2">(5.0)</span>
                            </div>
                            <p class="review-text">"Produk berkualitas tinggi dengan pelayanan yang memuaskan. Sangat direkomendasikan untuk pembelian perhiasan perak."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Event delegation untuk product cards
    const productGrid = document.getElementById('product-grid');
    const modal = new bootstrap.Modal(document.getElementById('productModal'));

    // Menangani klik pada product card
    productGrid.addEventListener('click', function(e) {
        const productCard = e.target.closest('.product-card');
        if (productCard) {
            // Ambil data dari atribut data-*
            const productData = {
                id: productCard.dataset.id,
                name: productCard.dataset.name,
                description: productCard.dataset.description,
                price: parseInt(productCard.dataset.price),
                stock: parseInt(productCard.dataset.stock),
                category: productCard.dataset.category,
                image: productCard.dataset.image
            };

            // Populate modal dengan data produk
            populateModal(productData);

            // Tampilkan modal
            modal.show();
        }
    });

    // Fungsi untuk mengisi modal dengan data produk
    function populateModal(product) {
        document.getElementById('modal-product-name').textContent = product.name;
        document.getElementById('modal-product-category').textContent = product.category;
        document.getElementById('modal-product-price').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(product.price);
        document.getElementById('modal-product-description').textContent = product.description;
        document.getElementById('modal-product-stock').textContent = 'Stok: ' + product.stock + ' tersedia';
        document.getElementById('modal-product-image').src = product.image;
        document.getElementById('modal-product-image').alt = product.name;

        // Reset quantity
        document.getElementById('quantity-input').value = 1;
        document.getElementById('quantity-input').max = product.stock;

        // Update tombol berdasarkan stok
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        const buyNowBtn = document.getElementById('buy-now-btn');

        if (product.stock <= 0) {
            addToCartBtn.disabled = true;
            buyNowBtn.disabled = true;
            addToCartBtn.textContent = 'Stok Habis';
            buyNowBtn.textContent = 'Stok Habis';
        } else {
            addToCartBtn.disabled = false;
            buyNowBtn.disabled = false;
            addToCartBtn.innerHTML = '<i class="fa fa-shopping-cart"></i> Tambah ke Keranjang';
            buyNowBtn.innerHTML = '<i class="fa fa-bolt"></i> Beli Sekarang';
        }
    }

    // Quantity selector handlers
    document.getElementById('qty-minus').addEventListener('click', function() {
        const input = document.getElementById('quantity-input');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
        }
    });

    document.getElementById('qty-plus').addEventListener('click', function() {
        const input = document.getElementById('quantity-input');
        const currentValue = parseInt(input.value);
        const maxValue = parseInt(input.max);
        if (currentValue < maxValue) {
            input.value = currentValue + 1;
        }
    });

    // Add to cart button handler
    document.getElementById('add-to-cart-btn').addEventListener('click', function() {
        const productName = document.getElementById('modal-product-name').textContent;
        const quantity = document.getElementById('quantity-input').value;

        console.log(`Menambahkan ke keranjang: ${productName} (Jumlah: ${quantity})`);

        // Tampilkan notifikasi (bisa diganti dengan toast notification)
        alert(`${productName} berhasil ditambahkan ke keranjang! (Jumlah: ${quantity})`);
    });

    // Buy now button handler
    document.getElementById('buy-now-btn').addEventListener('click', function() {
        const productName = document.getElementById('modal-product-name').textContent;
        const quantity = document.getElementById('quantity-input').value;

        console.log(`Beli sekarang: ${productName} (Jumlah: ${quantity})`);

        // Tampilkan notifikasi (bisa diganti dengan redirect ke halaman checkout)
        alert(`Proceeding to checkout untuk ${productName} (Jumlah: ${quantity})`);
    });
});
</script>

@endsection

