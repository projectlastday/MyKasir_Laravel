<div class="container mt-4">
    <h1 class="text-center">Data Transaksi</h1>

    @if (session('id_jabatan') == '1' || session('id_jabatan') == '4' || session('id_jabatan') == '3')
    <a href="/data/transaksi/tambah">
        <button class="btn btn-primary">Lakukan Transaksi</button>
    </a>
    @endif

    <table class="table table-striped" style="border: 1px solid black; border-collapse: collapse;">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Petugas</th>
                <th>Customer</th>
                <th>Total Harga</th>
                <th>Met. Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-light">
            @foreach($data as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->kode_transaksi }}</td>
                <td>{{ $row->tanggal_transaksi }}</td>
                <td>{{ $row->nama_petugas }}</td>
                <td>{{ $row->nama_customer }}</td>
                <td>{{ $row->total_harga }}</td>
                <td>{{ $row->metode_pembayaran }}</td>

                <td>
                    <!-- Tombol Detail -->
                    <button type="button" class="btn btn-sm btn-info showDetail" data-id="{{ $row->id_transaksi }}">
                        Detail
                    </button>
                    @if (session('id_jabatan') == '1' || session('id_jabatan') == '3')

                    <!-- Tombol Edit -->
                    <a href="/data/transaksi/edit/{{ $row->id_transaksi }}" class="btn btn-sm btn-warning">
                        Edit
                    </a>
                    <a href="/data/transaksi/hapus/{{ $row->id_transaksi }}" class="btn btn-sm btn-danger"
                        onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</a>


                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ===== Modal for Detail Transaksi ===== --}}
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detailModalBody">
                    <p class="text-center">Loading...</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Script for AJAX Detail ===== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.showDetail');

            buttons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const modalBody = document.getElementById('detailModalBody');
                    modalBody.innerHTML = '<p class="text-center">Loading...</p>';

                    fetch(`/data/transaksi/detail/${id}`)
                        .then(response => response.text())
                        .then(html => {
                            modalBody.innerHTML = html;
                            const modal = new bootstrap.Modal(document.getElementById('detailModal'));
                            modal.show();
                        })
                        .catch(err => {
                            modalBody.innerHTML = '<p class="text-danger text-center">Gagal memuat data.</p>';
                            console.error(err);
                        });
                });
            });
        });
    </script>

</div>