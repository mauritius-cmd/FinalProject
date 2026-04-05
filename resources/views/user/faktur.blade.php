<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faktur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Keranjang Belanja</h2>
            <a href="{{ route('user.home') }}" class="btn btn-secondary">Kembali</a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(empty($cart))
            <div class="alert alert-warning">Keranjang kosong, silakan tambah barang dulu!</div>
        @else
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($products as $product)
                        @php
                            $kuantitas = $cart[$product->id];
                            $subtotal = $product->harga * $kuantitas;
                            $total += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $product->nama_barang }}</td>
                            <td>{{ $product->category->nama_kategori }}</td>
                            <td>Rp. {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td>{{ $kuantitas }}</td>
                            <td>Rp. {{ number_format($subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Total:</td>
                        <td class="fw-bold">Rp. {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <form method="POST" action="{{ route('user.faktur.store') }}">
                @csrf
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="alamat_pengiriman" class="form-control" minlength="10" maxlength="100" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kode Pos</label>
                    <input type="text" name="kode_pos" class="form-control" maxlength="5" minlength="5" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
            </form>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>