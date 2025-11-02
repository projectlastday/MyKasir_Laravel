<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
</head>

<body>

    <div class="container mt-4">
        <h2 class="text-center">Data User</h2>

        <a href="/data/user/tambah">
            <button class="btn btn-primary">Tambah</button>
        </a>

        <table class="table table-striped table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID User</th>
                    <th>User Type</th>
                    <th>Username</th>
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
                <tr>
                    <td>{{ $u->id_user }}</td>
                    <td>
                        @if ($u->id_user_type == 1)
                        Customer
                        @elseif ($u->id_user_type == 2)
                        Karyawan
                        @endif
                    </td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->password }}</td>
                    <td>{{ $u->nama }}</td>
                    <td>{{ $u->jenis_kelamin }}</td>
                    <td>{{ $u->no_telp }}</td>
                    <td>{{ $u->alamat }}</td>
                    <td>{{ $u->tanggal_lahir }}</td>
                    <td>
                        @if ($u->jabatan)
                        {{ $u->jabatan }}
                        @else
                        NULL
                        @endif
                    <td>
                        <a href="/data/user/edit/{{ $u->id_user }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="/data/user/hapus/{{ $u->id_user }}" class="btn btn-sm btn-danger">Delete</a>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>

</html>