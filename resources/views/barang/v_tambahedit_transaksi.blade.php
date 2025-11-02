@if(empty($isi))
<h1 class="text-center mt-3">Form Tambah Transaksi</h1>
<form action="/data/transaksi/tambah" method="POST" style="padding: 20px;">
    @csrf

    {{-- ====== Header ====== --}}
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Kode Transaksi</span>
        <input type="text" class="form-control" name="kode_transaksi" value="{{ $kodeBaru }}" readonly required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Tanggal Transaksi</span>
        <input type="datetime-local" class="form-control" name="tanggal_transaksi" value="{{ date('Y-m-d\TH:i') }}" required>
    </div>

    <label style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;Petugas: {{ session('nama') }}</label>
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">ID Petugas</span>
        <input type="text" class="form-control" name="id_pengguna_petugas" value="{{ session('id_pengguna') }}" readonly>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Customer</span>
        <select class="form-select" name="id_pengguna_customer" required>
            <option value="" disabled selected hidden>Pilih customer...</option>
            @foreach($customer as $cust)
            <option value="{{ $cust->id_pengguna }}">{{ $cust->nama }}</option>
            @endforeach
        </select>
    </div>

    {{-- ====== Detail Barang ====== --}}
    <div id="barang-container">
        <div class="row mb-2 barang-item">
            <div class="col-md-4">
                <select class="form-select" name="id_barang[]" required>
                    <option value="" disabled selected hidden>Pilih barang...</option>
                    @foreach($barang as $b)
                    <option value="{{ $b->id_barang }}" data-harga="{{ $b->harga_barang }}">
                        {{ $b->nama_barang }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" min="1" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="satuan_harga[]" class="form-control" placeholder="Harga Satuan" min="0" readonly required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm removeBarang">X</button>
            </div>
        </div>
    </div>
    <button type="button" id="addBarang" class="btn btn-sm btn-secondary mb-3">+ Tambah Barang</button>

    {{-- ====== Total & Pembayaran ====== --}}
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Total Harga</span>
        <input type="number" class="form-control" id="totalHarga" name="total_harga" readonly required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Metode Pembayaran</span>
        <select class="form-select" name="metode_pembayaran" required>
            <option value="" disabled selected hidden>Pilih metode...</option>
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="QRIS">QRIS</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Tambah</button>
    <a href="/data/transaksi" class="btn btn-danger">Batal</a>
</form>

@else
{{-- ====== Edit Transaksi ====== --}}
<h1 class="text-center mt-3">Form Edit Transaksi</h1>
<form action="/data/transaksi/edit/{{ $isi->id_transaksi }}" method="POST" style="padding: 20px;">
    @csrf

    {{-- ====== Header ====== --}}
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Kode Transaksi</span>
        <input type="text" class="form-control" name="kode_transaksi"
            value="{{ $isi->kode_transaksi }}" readonly required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Tanggal Transaksi</span>
        <input type="datetime-local" class="form-control" name="tanggal_transaksi"
            value="{{ date('Y-m-d\TH:i', strtotime($isi->tanggal_transaksi)) }}" required>
    </div>

    <label style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;Petugas: {{ session('nama') }}</label>
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">ID Petugas</span>
        <input type="text" class="form-control" name="id_pengguna_petugas"
            value="{{ $isi->id_pengguna_petugas }}" readonly>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Customer</span>
        <select class="form-select" name="id_pengguna_customer" required>
            @foreach($customer as $cust)
            <option value="{{ $cust->id_pengguna }}"
                {{ $isi->id_pengguna_customer == $cust->id_pengguna ? 'selected' : '' }}>
                {{ $cust->nama }}
            </option>
            @endforeach
        </select>
    </div>

    {{-- ====== Detail Barang ====== --}}
    <div id="barang-container">
        @foreach($detail as $d)
        <div class="row mb-2 barang-item">
            <div class="col-md-4">
                <select class="form-select" name="id_barang[]" required>
                    @foreach($barang as $b)
                    <option value="{{ $b->id_barang }}"
                        data-harga="{{ $b->harga_barang }}"
                        {{ $b->id_barang == $d->id_barang ? 'selected' : '' }}>
                        {{ $b->nama_barang }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="jumlah[]" class="form-control"
                    value="{{ $d->jumlah }}" min="1" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="satuan_harga[]" class="form-control"
                    value="{{ $d->satuan_harga }}" min="0" readonly required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm removeBarang">X</button>
            </div>
        </div>
        @endforeach
    </div>
    <button type="button" id="addBarang" class="btn btn-sm btn-secondary mb-3">+ Tambah Barang</button>

    {{-- ====== Total & Pembayaran ====== --}}
    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Total Harga</span>
        <input type="number" class="form-control" id="totalHarga" name="total_harga"
            value="{{ $isi->total_harga }}" readonly required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Metode Pembayaran</span>
        <select class="form-select" name="metode_pembayaran" required>
            <option value="Cash" {{ $isi->metode_pembayaran == 'Cash' ? 'selected' : '' }}>Cash</option>
            <option value="Card" {{ $isi->metode_pembayaran == 'Card' ? 'selected' : '' }}>Card</option>
            <option value="QRIS" {{ $isi->metode_pembayaran == 'QRIS' ? 'selected' : '' }}>QRIS</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/data/transaksi" class="btn btn-danger">Batal</a>
</form>
@endif

{{-- ====== SCRIPT (works for both tambah & edit) ====== --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('barang-container');
        const addButton = document.getElementById('addBarang');

        if (addButton) {
            addButton.addEventListener('click', function() {
                const newItem = container.firstElementChild.cloneNode(true);
                newItem.querySelectorAll('input').forEach(i => i.value = '');
                newItem.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
                container.appendChild(newItem);
                updateTotal();
            });
        }

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeBarang')) {
                const rows = document.querySelectorAll('.barang-item');
                if (rows.length > 1) {
                    e.target.closest('.barang-item').remove();
                    updateTotal();
                }
            }
        });

        document.addEventListener('change', function(e) {
            if (e.target.name === 'id_barang[]') {
                const selected = e.target.options[e.target.selectedIndex];
                const harga = selected.getAttribute('data-harga') || 0;
                const hargaInput = e.target.closest('.barang-item').querySelector('input[name="satuan_harga[]"]');
                if (hargaInput) hargaInput.value = harga;
                updateTotal();
            }
        });

        document.addEventListener('input', function(e) {
            if (e.target.name === 'jumlah[]' || e.target.name === 'satuan_harga[]') {
                updateTotal();
            }
        });

        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.barang-item').forEach(item => {
                const jumlah = parseFloat(item.querySelector('input[name="jumlah[]"]').value) || 0;
                const harga = parseFloat(item.querySelector('input[name="satuan_harga[]"]').value) || 0;
                total += jumlah * harga;
            });
            const totalInput = document.getElementById('totalHarga') || document.querySelector('input[name="total_harga"]');
            if (totalInput) totalInput.value = total;
        }

        updateTotal();
    });
</script>