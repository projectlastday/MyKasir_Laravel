<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Barang</title>
    <style>
        table,
        th,
        td {

            border: 1px solid black;
            border-collapse: collapse;
        }

        th {
            background-color: rgba(229, 229, 229, 3);
            text-align: center;
            padding: 3px;
        }

        td {
            text-align: center;
        }

        @media print {
            body {
                margin: 10mm;
            }
        }
    </style>
</head>

<body onload="window.print()" style="font-family: 'Times New Roman', Times, serif">
    <h2 style="text-align: center">Laporan Barang</h2>
    <h5 style="text-align: center">Periode: {{ date('d-m-Y', strtotime($tglmasuk)) }} s/d {{ date('d-m-Y', strtotime($tglklr)) }}</h5>

    <table style="width: 100%; margin-top: 20px; margin: auto;">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Kategori</th>
            <th>Nama Barang</th>
            <th width="15%">Harga</th>
            <th>Stok</th>
            <th>Tanggal Input</th>
            <th width="20%">Petugas</th>
        </tr>

        @if($barang == null)
        <tr>
            <td colspan="8">Tidak ada data untuk periode ini.</td>
        </tr>
        @else
        @php $no = 1; @endphp
        @foreach($barang as $item)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $item->kode_barang }}</td>
            <td>{{ $item->kategori }}</td>
            <td>{{ $item->nama_barang }}</td>
            <td>Rp. {{ $item->harga_barang }} </td>
            <td>{{ $item->stok_barang }}</td>
            <td>{{ date('d-m-Y', strtotime($item->tanggal_input)) }}</td>
            <td>{{ $item->nama }}</td>
        </tr>
        @endforeach
        @endif
    </table>
</body>

</html>