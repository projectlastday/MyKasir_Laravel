<h1>
    Selamat Datang
    @if (session('id_jabatan') == 1)
    Admin {{ session('username') }}
    @elseif (session('id_jabatan') == 2)
    Manager {{ session('username') }}
    @elseif (session('id_jabatan') == 3)
    Leader Kasir {{ session('username') }}
    @elseif (session('id_jabatan') == 4)
    Kasir {{ session('username') }}
    @endif
</h1>

<div class="text-muted">
    <h3>Informasi Akun</h3>
    ID Pengguna: {{ session('id_pengguna') }} <br>
    ID User: {{ session('id_user') }} <br>
    Username: {{ session('username') }} <br>
    Nama: {{ session('nama') }} <br>
    Jenis Kelamin: {{ session('jenis_kelamin') }} <br>
    No. Telp: {{ session('no_telp') }} <br>
    Alamat: {{ session('alamat') }} <br>
    Tanggal Lahir: {{ session('tanggal_lahir') }} <br>

    Jabatan: {{ session('id_jabatan') }}
    @if (session('id_jabatan') == 1)
    (Admin)
    @elseif (session('id_jabatan') == 2)
    (Manager)
    @elseif (session('id_jabatan') == 3)
    (Leader Kasir)
    @elseif (session('id_jabatan') == 4)
    (Kasir)
    @endif
</div>
</body>