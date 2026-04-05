<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cetak Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ route('user.home') }}" class="btn btn-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-primary">🖨️ Cetak Faktur</button>
        </div>

        <div class="card p-4">
            <h3 class="text-center mb-4">FAKTUR PEMBELIAN</h3>
            <p><strong>Nomor Invoice:</strong> {{ $faktur->nomor_invoice }}</p>
            <p><strong>Tanggal:</strong> {{ $faktur->created_at->format('d-m-Y H:i') }}</p>
            <p><strong>Nama:</strong> {{ $faktur->user->nama_lengkap }}</p>
            <p><strong>Alamat Pengiriman:</strong> {{ $faktur->alamat_pengiriman }}</p>
            <p><strong>Kode Pos:</strong> {{ $faktur->kode_pos }}</p>

            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($faktur->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->product->nama_barang }}</td>
                        <td>{{ $item->product->category->nama_kategori }}</td>
                        <td>Rp. {{ number_format($item->product->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->kuantitas }}</td>
                        <td>Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Total:</td>
                        <td class="fw-bold">Rp. {{ number_format($faktur->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>