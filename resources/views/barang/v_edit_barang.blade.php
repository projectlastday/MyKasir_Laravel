<!-- <form action="/data/barang/edit" method="POST" style="padding: 20px;">
  @csrf

  <input type="hidden" name="id_barang" value="{{ $data->id_barang }}">

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kode Barang</span>
    <input type="text" class="form-control" name="kode_barang" value="{{ old('kode_barang', $data->kode_barang) }}">
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Kategori</span>
    <select class="form-select" name="kategori_barang">
      <option disabled>Pilih kategori...</option>
      <option value="Makanan" {{ ($data->kategori_barang == 'Makanan') ? 'selected' : '' }}>Makanan</option>
      <option value="Minuman" {{ ($data->kategori_barang == 'Minuman') ? 'selected' : '' }}>Minuman</option>
    </select>
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Nama Barang</span>
    <input type="text" class="form-control" name="nama_barang" value="{{ old('nama_barang', $data->nama_barang) }}" placeholder="...">
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Harga</span>
    <input type="number" class="form-control" name="harga_barang" value="{{ old('harga_barang', $data->harga_barang) }}" placeholder="...">
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Stok</span>
    <input type="number" class="form-control" name="stok_barang" value="{{ old('stok_barang', $data->stok_barang) }}" placeholder="...">
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Tanggal Input</span>
    <input type="date" class="form-control" name="tanggal_input" value="{{ old('tanggal_input', $data->tanggal_input) }}">
  </div>

  <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
    <span class="input-group-text">Nama Petugas</span>
    <input type="text" class="form-control" name="nama_petugas" value="{{ old('nama_petugas', $data->nama_petugas) }}">
  </div>

  <button type="submit" class="btn btn-primary">Update</button>
  <a href="/data/barang" class="btn btn-danger">Batal</a>
</form> -->