@if(empty($isi))
<h1 class="text-center mt-3">Form Tambah</h1>
<form action="/data/barang/tambah" method="POST" style="padding: 20px;">
  @csrf

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kode Barang</span>
    <input type="text" class="form-control" name="kode_barang" value="BRG" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kategori</span>
    <select class="form-select" name="id_kategori" required>
      <option value="" disabled selected hidden>Pilih kategori...</option>
      <option value="1">Makanan</option>
      <option value="2">Minuman</option>
    </select>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Nama Barang</span>
    <input type="text" class="form-control" name="nama_barang" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Harga</span>
    <input type="number" class="form-control" name="harga_barang" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Stok</span>
    <input type="number" class="form-control" name="stok_barang" required>
  </div>

  <label
    style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;MM/DD/YY</label>
  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Tanggal Input</span>
    <input type="date" class="form-control" name="tanggal_input" value="{{ date('Y-m-d') }}" required>
  </div>

  <label
    style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    {{ session('nama') }}
  </label>
  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Petugas</span>
    <input type="text" class="form-control" name="id_pengguna_petugas" value="{{ session('id_pengguna') }}" required>
  </div>

  <button type="submit" class="btn btn-primary">Tambah</button>
  <a href="/data/barang" class="btn btn-danger">Batal</a>
</form>



@else
<h1 class="text-center mt-3">Form Edit</h1>
<form action="/data/barang/edit/{{ $isi->id_barang }}" method="POST" style="padding: 20px;">
  @csrf

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kode Barang</span>
    <input type="text" class="form-control" name="kode_barang" value="{{$isi->kode_barang}}" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kategori</span>
    <select class="form-select" name="id_kategori" required>
      <option value="" disabled hidden>Pilih kategori...</option>
      <option value="1" {{ $isi->id_kategori == 1 ? 'selected' : '' }}>Makanan</option>
      <option value="2" {{ $isi->id_kategori == 2 ? 'selected' : '' }}>Minuman</option>
    </select>

  </div>



  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Nama Barang</span>
    <input type="text" class="form-control" name="nama_barang" value="{{ $isi->nama_barang }}" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Harga</span>
    <input type="number" class="form-control" name="harga_barang" value="{{ $isi->harga_barang }}" required>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Stok</span>
    <input type="number" class="form-control" name="stok_barang" value="{{ $isi->stok_barang }}" required>
  </div>

  <label
    style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbspMM/DD/YY</label>
  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Tanggal Input</span>
    <input type="date" class="form-control" name="tanggal_input" value="{{ $isi->tanggal_input }}" required>
  </div>

  <label
    style="font-size: 13px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    {{ session('nama') }}
  </label>
  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Petugas</span>
    <input type="text" class="form-control" name="id_pengguna_petugas" value="{{ session('id_pengguna') }}" required>
  </div>

  <button type="submit" class="btn btn-primary">Update</button>
  <a href="/data/barang" class="btn btn-danger">Batal</a>
</form>
@endif