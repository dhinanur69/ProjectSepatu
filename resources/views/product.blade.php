<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Sepatu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">CIBADUYUT SHOES</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-flex align-items-center ms-auto gap-2 py-2 py-lg-0">
                    <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#wishlistModal">
                        ⭐ Wishlist (<span id="wishlist-count">0</span>)
                    </button>
                    <button id="btn-theme" class="btn btn-outline-light btn-sm">
                        Mode Gelap
                    </button>
                    
                    @if(session()->has('user'))
                        <span class="text-white mx-2 small">{{ session('user') }}</span>
                        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="hero text-center text-white d-flex align-items-center" style="background-color: #222; height: 250px;">
        <div class="container">
            <h1>Sistem Manajemen Sepatu</h1>
            <p>Kelola Data Sepatu Dengan Mudah</p>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="text-muted">Total Produk</h5>
                        <h2 class="fw-bold">12</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="text-muted">Stok Tersedia</h5>
                        <h2 class="fw-bold">85</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="text-muted">Kategori</h5>
                        <h2 class="fw-bold">3</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h3 class="mb-4 fw-bold">Daftar Sepatu</h3>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahProdukModal">Tambah Produk</button>
        </div>    

        <div class="row" id="container-barang">
            @foreach ($products as $p)
            <div class="col-md-4" mb-4>
                <div class="card-body">
                    <h5 class="card-title mt-2">{{ $p->product_name}}</h5>
                    <span>{{$p->category->category_name}}</span>
                </div>
            </div>
            @endforeach
        </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/NIKE_P_6000.jpg') }}" class="card-img-top" alt="Nike P-6000">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Nike P-6000</h5>
                        <p class="card-text text-primary fw-semibold">Harga: Rp 1.429.000</p>
                        <p class="card-text small text-muted">Stok: 10</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger w-50">❤️ Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/AIR_FORCE_1.jpg') }}" class="card-img-top" alt="Nike Air Force 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Nike Air Force 1</h5>
                        <p class="card-text text-primary fw-semibold">Harga: Rp 1.259.000</p>
                        <p class="card-text small text-muted">Stok: 7</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger w-50">❤️ Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/AIR_JORDAN_1_LOW.jpg') }}" class="card-img-top" alt="Nike Air Jordan 1">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Nike Air Jordan 1 Low</h5>
                        <p class="card-text text-primary fw-semibold">Harga: Rp 1.729.000</p>
                        <p class="card-text small text-muted">Stok: 10</p>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary w-50 me-2">Beli</button>
                            <button class="btn btn-outline-danger w-50">❤️ Wishlist</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="wishlistModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">⭐ Daftar Wishlist Saya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group" id="daftar-wishlist"></ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-danger" onclick="hapusWishlist()">Kosongkan</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="tambahProdukModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="tambahProdukModalLabel">Tambah Produk</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="product_name" name="product_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-control" id="category_id" name="category_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($category as $cat)
                                <option value="{{ $cat->category_id }}">
                                    {{ $cat->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="product_price" class="form-label">Harga Produk</label>
                        <input type="number" class="form-control" id="product_price" name="product_price" required>
                    </div>

                    <div class="mb-3">
                        <label for="product_stock" class="form-label">Stok Produk</label>
                        <input type="number" class="form-control" id="product_stock" name="product_stock" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

    <footer class="bg-dark text-white text-center p-3 mt-auto">
        &copy; 2026 Cibaduyut Shoes - Sistem Manajemen Sepatu.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>