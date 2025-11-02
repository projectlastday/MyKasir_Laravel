<div class="container mt-4">
    <h3>Laporan Barang</h3>
    <form action="/laporan/barang/print" method="POST" target="_blank">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tglmasuk" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="tglmasuk" name="tglmasuk" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="tglklr" class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="tglklr" name="tglklr" required>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button type="submit" formaction="/laporan/barang/print" class="btn btn-primary" target="_blank">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>

                <button type="submit" formaction="/laporan/barang/pdf" class="btn btn-danger" target="_blank">
                    <i class="bi bi-file-earmark-pdf"></i> PDF Laporan
                </button>

                <button type="submit" formaction="/laporan/barang/excel" class="btn btn-success" target="_blank">
                    <i class="bi bi-file-earmark-excel"></i> Excel Laporan
                </button>
            </div>
        </div>

    </form>
</div>