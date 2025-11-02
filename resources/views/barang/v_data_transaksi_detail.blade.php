<div class="container mt-4">
    <h2 class="text-center mb-3">Detail Transaksi</h2>

    <table class="table table-bordered">
        <tr>
            <th>Kode Transaksi</th>
            <td>{{ $transaksi->kode_transaksi }}</td>
        </tr>
        <tr>
            <th>Tanggal</th>
            <td>{{ $transaksi->tanggal_transaksi }}</td>
        </tr>
        <tr>
            <th>Petugas</th>
            <td>{{ $transaksi->nama_petugas }}</td>
        </tr>
        <tr>
            <th>Customer</th>
            <td>{{ $transaksi->nama_customer }}</td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Metode Pembayaran</th>
            <td>{{ $transaksi->metode_pembayaran }}</td>
        </tr>
    </table>

    <h4 class="mt-4">Barang yang Dibeli</h4>
    <table class="table table-striped" style="border: 1px solid black;">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $index => $d)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $d->nama_barang }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ number_format($d->satuan_harga, 0, ',', '.') }}</td>
                <td>{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>