<!-- <form action="/data/user/tambah" method="POST" style="padding: 20px;">
    @csrf

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Username</span>
        <input type="text" class="form-control" name="username" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Nama</span>
        <input type="text" class="form-control" name="nama" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Jenis Kelamin</span>
        <select class="form-select" name="jenis_kelamin" required>
            <option value="" disabled selected hidden>Pilih jenis kelamin...</option>
            <option value="laki-laki">Laki-laki</option>
            <option value="perempuan">Perempuan</option>
        </select>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">No. Telp</span>
        <input type="text" class="form-control" name="no_telp" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Alamat</span>
        <input type="text" class="form-control" name="alamat" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Tanggal Lahir</span>
        <input type="date" class="form-control" name="tanggal_lahir" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Jabatan</span>
        <select class="form-select" name="jabatan" required>
            <option value="" disabled selected hidden>Pilih jabatan...</option>
            @foreach($jabatan as $j)
                <option value="{{ $j->jabatan }}">{{ $j->jabatan }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Tambah</button>
    <a href="/data/user" class="btn btn-danger">Batal</a>
</form> -->