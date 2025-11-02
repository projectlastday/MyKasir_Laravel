<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan</title>
</head>

<body>

    <div class="container mt-4">
        <h2 class="text-center">Data Karyawan</h2>

        <a href="/data/karyawan/tambah">
            <button class="btn btn-primary">Tambah</button>
        </a>

        <table class="table table-striped table-bordered table-hover align-middle" style="border: 1px solid black;">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID User</th>
                    <th>Username</th>
                    <th>Karyawan</th>
                    <th>Password</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>No. Telp</th>
                    <th>Alamat</th>
                    <th>Tanggal Lahir</th>
                    <th>Jabatan</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($join as $u)
                @if ($u->id_user_type == 2)
                <tr>
                    <td>{{ $u->id_user }}</td>
                    <td>{{ $u->username }}</td>
                    <td>
                        @if ($u->id_user_type == 2)
                        Karyawan
                        @endif
                    </td>
                    <td>{{ $u->password }}</td>
                    <td>{{ $u->nama }}</td>
                    <td>{{ $u->jenis_kelamin }}</td>
                    <td>{{ $u->no_telp }}</td>
                    <td>{{ $u->alamat }}</td>
                    <td>{{ $u->tanggal_lahir }}</td>
                    <td>{{ $u->jabatan }}</td>
                    <td>
                        <a href="/data/user/edit/{{ $u->id_user }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/data/user/hapus/{{ $u->id_user }}" class="btn btn-sm btn-danger">Delete</a>

                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>