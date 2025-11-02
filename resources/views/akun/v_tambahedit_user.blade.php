@if(empty($isi))
<h1 class="text-center mt-3">Form Tambah User</h1>

<form action="/data/user/tambah" method="POST" style="padding: 20px;">
    @csrf

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Username</span>
        <input type="text" class="form-control" name="username" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Password</span>
        <input type="text" class="form-control" name="password" required>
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
        <input type="number" class="form-control" name="no_telp" required>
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
        <select class="form-select" name="jabatan">
            <option value="" disabled selected hidden>Pilih jabatan...</option>
            @foreach($jabatan as $j)
            <option value="{{ $j->jabatan }}">{{ $j->jabatan }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Tambah</button>
    <a href="/data/user" class="btn btn-danger">Batal</a>
</form>

@else
<h1 class="text-center mt-3">Form Edit User</h1>

<form action="/data/user/edit/{{ $isi->id_user }}" method="POST" style="padding: 20px;">
    @csrf

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Username</span>
        <input type="text" class="form-control" name="username" value="{{ $isi->username }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Password</span>
        <input type="text" class="form-control" name="password" value="{{ $isi->password }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Nama</span>
        <input type="text" class="form-control" name="nama" value="{{ $isi->nama }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Jenis Kelamin</span>
        <select class="form-select" name="jenis_kelamin" required>
            <option value="laki-laki" {{ $isi->jenis_kelamin == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="perempuan" {{ $isi->jenis_kelamin == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">No. Telp</span>
        <input type="text" class="form-control" name="no_telp" value="{{ $isi->no_telp }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Alamat</span>
        <input type="text" class="form-control" name="alamat" value="{{ $isi->alamat }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Tanggal Lahir</span>
        <input type="date" class="form-control" name="tanggal_lahir" value="{{ $isi->tanggal_lahir }}" required>
    </div>

    <div class="input-group mb-3 input-group-sm" style="border: 1px solid black;">
        <span class="input-group-text">Jabatan</span>
        <select class="form-select" name="id_jabatan">

            @if (is_null($isi->id_jabatan))
            <option value="" disabled selected hidden>Pilih jabatan...</option>
            @endif

            @foreach($jabatan as $j)>
            <option value="{{ $j->id_jabatan }}" {{ $isi->id_jabatan == $j->id_jabatan ? 'selected' : '' }}>
                {{ $j->jabatan }}
            </option>
            @endforeach
        </select>

    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/data/user" class="btn btn-danger">Batal</a>
</form>
@endif