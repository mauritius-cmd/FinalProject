<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Katalog Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Katalog Barang</h2>
            <div>
                <a href="{{ route('user.faktur') }}" class="btn btn-primary">🧾 Lihat Faktur</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            @foreach($products as $product)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    @if($product->foto)
                        <img src="{{ asset('storage/' . $product->foto) }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->nama_barang }}</h5>
                        <p class="card-text">Kategori: {{ $product->category->nama_kategori }}</p>
                        <p class="card-text">Harga: Rp. {{ number_format($product->harga, 0, ',', '.') }}</p>
                        <p class="card-text">Stok: {{ $product->jumlah }}</p>

                        @if($product->jumlah <= 0)
                            <div class="alert alert-warning">Barang sudah habis, silakan tunggu hingga barang di-restock ulang.</div>
                        @else
                            <form method="POST" action="{{ route('user.cart.add') }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <div class="mb-2">
                                    <input type="number" name="kuantitas" class="form-control" value="1" min="1" max="{{ $product->jumlah }}">
                                </div>
                                <button type="submit" class="btn btn-success w-100">+ Tambah ke Keranjang</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>