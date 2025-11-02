<div class="container mt-4">
    <h1 class="text-center">Data Barang</h1>

    @if (session('id_jabatan') == '1' || session('id_jabatan') == '3')
    <a href="/data/barang/tambah">
        <button class="btn btn-primary">Tambah</button>
    </a>
    @endif

    <table class="table table-striped " style="border: 1px solid black; border-collapse: collapse;">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Kategori</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Tanggal Input</th>
                <th>Petugas</th>
                @if (session('id_jabatan') == '1' || session('id_jabatan') == '3')
                <th>Actions</th>
                @endif
            </tr>
        </thead>
        <tbody class="bg-light">
            <?php
            $no = 1;
            foreach ($data as $row) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->kode_barang ?></td>
                    <td>
                        @if ($row->id_kategori == 1)
                        Makanan
                        @elseif ($row->id_kategori == 2)
                        Minuman
                        @endif
                    </td>
                    <td><?= $row->nama_barang ?></td>
                    <td><?= $row->harga_barang ?></td>
                    <td><?= $row->stok_barang ?></td>
                    <td><?= $row->tanggal_input ?></td>
                    <td><?= $row->nama ?></td>
                    @if (session('id_jabatan') == '1' || session('id_jabatan') == '3')
                    <td>
                        <a href="/data/barang/edit/<?= $row->id_barang ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/data/barang/hapus/<?= $row->id_barang ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                    @endif

                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>