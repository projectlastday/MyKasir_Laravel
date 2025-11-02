<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainModel;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Rap2hpoutre\FastExcel\FastExcel;



class BarangController extends Controller
{
    public function data_barang()
    {
        if (session('id_user') > 0) {
            $data = DB::table('barang')
                ->join('pengguna', 'barang.id_pengguna_petugas', '=', 'pengguna.id_pengguna')
                ->join('kategori', 'barang.id_kategori', '=', 'kategori.id_kategori')
                ->select('barang.*', 'pengguna.nama')
                ->get();

            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('barang.v_data_barang', ['data' => $data]);
        } else {
            return redirect('home');
        }
    }

    public function tambah_barang()
    {
        if (session('id_user') > 0) {
            if (session('id_jabatan') == '1' || session('id_jabatan') == '3') {
                echo view('bootstrap.header');
                echo view('bootstrap.footer');
                echo view('bootstrap.menu');
                echo view('barang.v_tambahedit_barang');
            } else {
                return redirect('home');
            }
        } else {
            return redirect('login');
        }
    }
    public function aksi_tambah_barang(Request $request)
    {
        $data = array(
            'kode_barang' => $request->input('kode_barang'),
            'id_kategori' => $request->input('id_kategori'),
            'nama_barang' => $request->input('nama_barang'),
            'harga_barang' => $request->input('harga_barang'),
            'stok_barang' => $request->input('stok_barang'),
            'tanggal_input' => $request->input('tanggal_input'),
            'id_pengguna_petugas' => $request->input('id_pengguna_petugas'),
        );
        $model = new MainModel();
        $model->simpan('barang', $data);
        return redirect('/data/barang');
    }
    public function edit_barang($id_barang)
    {
        if (session('id_jabatan') == 1 || session('id_jabatan') == 3) {
            $model = new MainModel();
            $data = $model->edit('barang', ['id_barang' => $id_barang]);

            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('barang.v_tambahedit_barang', ['isi' => $data]);
        } else {
            return redirect('home');
        }
    }
    public function aksi_edit_barang(Request $request, $id_barang)
    {
        $data = array(
            'kode_barang' => $request->input('kode_barang'),
            'id_kategori' => $request->input('id_kategori'),
            'nama_barang' => $request->input('nama_barang'),
            'harga_barang' => $request->input('harga_barang'),
            'stok_barang' => $request->input('stok_barang'),
            'tanggal_input' => $request->input('tanggal_input'),
            'id_pengguna_petugas' => $request->input('id_pengguna_petugas'),
        );

        $model = new MainModel();
        $model->updateData('barang', ['id_barang' => $id_barang], $data);


        return redirect('/data/barang');
    }

    public function aksi_hapus_barang($id_barang)
    {
        if (session('id_user') == 1 || session('id_user') == 3) {
            $model = new MainModel();
            $model->hapus('barang', ['id_barang' => $id_barang]);
            return redirect('/data/barang');
        } else {
            return redirect('home');
        }
    }
    public function laporanbarang()
    {
        if (session('id_jabatan') == 1 || session('id_jabatan') == 2) {
            $model = new MainModel();
            $data['barang'] = $model->tampil('barang');
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('barang.v_laporan_barang', $data);
        } else {
            return redirect('home');
        }
    }

    public function print_laporan_barang(Request $request)
    {
        if (session('id_jabatan') == 1 || session('id_jabatan') == 2) {
            $tglmasuk = $request->input('tglmasuk');
            $tglklr = $request->input('tglklr');

            $data['barang'] = DB::table('barang')
                ->join('pengguna', 'barang.id_pengguna_petugas', '=', 'pengguna.id_pengguna')
                ->join('kategori', 'barang.id_kategori', '=', 'kategori.id_kategori')
                ->whereBetween('tanggal_input', [$tglmasuk, $tglklr])
                ->select(
                    'barang.*',
                    'pengguna.nama',
                    'kategori.kategori'
                )
                ->orderBy('barang.tanggal_input', 'asc')
                ->get();

            $data['tglmasuk'] = $tglmasuk;
            $data['tglklr'] = $tglklr;

            echo view('bootstrap.header');
            echo view('barang.v_laporan_barang_cetak', $data);
        } else {
            return redirect('home');
        }
    }

    public function pdf_laporan_barang(Request $request)
    {
        if (session('id_jabatan') == 1 || session('id_jabatan') == 2) {
            $tglmasuk = $request->input('tglmasuk');
            $tglklr = $request->input('tglklr');

            $barang = DB::table('barang')
                ->join('pengguna', 'barang.id_pengguna_petugas', '=', 'pengguna.id_pengguna')
                ->join('kategori', 'barang.id_kategori', '=', 'kategori.id_kategori')
                ->whereBetween('tanggal_input', [$tglmasuk, $tglklr])
                ->select('barang.*', 'pengguna.nama', 'kategori.kategori')
                ->orderBy('barang.tanggal_input', 'asc')
                ->get();

            $data = [
                'barang' => $barang,
                'tglmasuk' => $tglmasuk,
                'tglklr' => $tglklr
            ];

            $pdf = Pdf::loadView('barang.v_laporan_barang_cetak', $data)
                ->setPaper('a4', 'portrait');

            // Return the generated PDF to the browser
            return $pdf->stream('laporan_barang_' . date('Ymd') . '.pdf');
        } else {
            return redirect('home');
        }
    }

    public function excel_laporan_barang(Request $request)
    {
        $tglmasuk = $request->input('tglmasuk');
        $tglklr = $request->input('tglklr');

        $barang = DB::table('barang')
            ->join('pengguna', 'barang.id_pengguna_petugas', '=', 'pengguna.id_pengguna')
            ->join('kategori', 'barang.id_kategori', '=', 'kategori.id_kategori')
            ->whereBetween('tanggal_input', [$tglmasuk, $tglklr])
            ->select('barang.*', 'pengguna.nama', 'kategori.kategori')
            ->orderBy('barang.tanggal_input', 'asc')
            ->get();

        $exportData = $barang->map(function ($b) {
            return [
                'Kode Barang' => $b->kode_barang,
                'Kategori' => $b->kategori,
                'Nama Barang' => $b->nama_barang,
                'Harga' => $b->harga_barang,
                'Stok' => $b->stok_barang,
                'Tanggal Input' => $b->tanggal_input,
                'Petugas' => $b->nama,
            ];
        });

        return (new FastExcel($exportData))->download('laporan_barang.xlsx');
    }




    public function transaksi_barang()
    {
        if (session('id_user') > 0) {
            $data = DB::table('transaksi')
                ->join('pengguna as petugas', 'transaksi.id_pengguna_petugas', '=', 'petugas.id_pengguna')
                ->join('pengguna as customer', 'transaksi.id_pengguna_customer', '=', 'customer.id_pengguna')
                ->select(
                    'transaksi.*',
                    'petugas.nama as nama_petugas',
                    'customer.nama as nama_customer'
                )
                ->get();

            echo view('bootstrap.header');
            echo view('bootstrap.menu');
            echo view('barang.v_transaksi_barang', ['data' => $data]);
            echo view('bootstrap.footer');
        } else {
            return redirect('home');
        }
    }


    public function tambah_transaksi()
    {
        // Cek apakah user sudah login
        if (session('id_user') > 0) {
            // Hanya admin dan kasir yang bisa tambah transaksi
            if (session('id_jabatan') == '1' || session('id_jabatan') == '4' || session('id_jabatan') == '3') {

                // Ambil semua customer
                $customer = DB::table('pengguna')->where('id_user_type', 1)->get();

                // Ambil semua barang
                $barang = DB::table('barang')->get();

                // ====== Generate kode transaksi baru ======
                // Ambil kode transaksi terakhir
                $last = DB::table('transaksi')->orderBy('id_transaksi', 'desc')->first();

                if ($last) {
                    // Ambil hanya angka dari kode terakhir, misal TRAN007 -> 7
                    $lastNumber = (int) str_replace('TRAN', '', $last->kode_transaksi);
                    $newNumber = $lastNumber + 1;

                    // Buat kode baru dengan format TRAN001
                    $kodeBaru = 'TRAN' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
                } else {
                    // Kalau belum ada transaksi sama sekali
                    $kodeBaru = 'TRAN001';
                }

                // Tampilkan view tambah transaksi
                echo view('bootstrap.header');
                echo view('bootstrap.menu');
                echo view('barang.v_tambahedit_transaksi', [
                    'customer' => $customer,
                    'barang' => $barang,
                    'kodeBaru' => $kodeBaru
                ]);
                echo view('bootstrap.footer');
            } else {
                return redirect('home');
            }
        } else {
            return redirect('login');
        }
    }




    public function aksi_tambah_transaksi(Request $request)
    {
        // Insert ke tabel transaksi
        $id_transaksi = DB::table('transaksi')->insertGetId([
            'kode_transaksi' => $request->kode_transaksi,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'id_pengguna_petugas' => $request->id_pengguna_petugas,
            'id_pengguna_customer' => $request->id_pengguna_customer,
            'total_harga' => $request->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // Ambil data barang
        $id_barang = $request->id_barang;
        $jumlah = $request->jumlah;
        $satuan_harga = $request->satuan_harga;

        // Simpan detail transaksi + kurangi stok
        for ($i = 0; $i < count($id_barang); $i++) {
            DB::table('detail_transaksi')->insert([
                'id_transaksi' => $id_transaksi,
                'id_barang' => $id_barang[$i],
                'jumlah' => $jumlah[$i],
                'satuan_harga' => $satuan_harga[$i],
            ]);

            // Kurangi stok barang
            DB::table('barang')
                ->where('id_barang', $id_barang[$i])
                ->update([
                    'stok_barang' => DB::raw('stok_barang - ' . $jumlah[$i])
                ]);
        }

        return redirect('/data/transaksi')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function detail_transaksi($id_transaksi)
    {
        // Get the main transaksi
        $transaksi = DB::table('transaksi')
            ->join('pengguna as petugas', 'transaksi.id_pengguna_petugas', '=', 'petugas.id_pengguna')
            ->join('pengguna as customer', 'transaksi.id_pengguna_customer', '=', 'customer.id_pengguna')
            ->select(
                'transaksi.*',
                'petugas.nama as nama_petugas',
                'customer.nama as nama_customer'
            )
            ->where('transaksi.id_transaksi', $id_transaksi)
            ->first();

        // Get the detail barang
        $detail = DB::table('detail_transaksi')
            ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
            ->select(
                'barang.nama_barang',
                'detail_transaksi.jumlah',
                'detail_transaksi.satuan_harga',
                DB::raw('(detail_transaksi.jumlah * detail_transaksi.satuan_harga) as subtotal')
            )
            ->where('detail_transaksi.id_transaksi', $id_transaksi)
            ->get();

        // Send to the view
        return view('barang.v_data_transaksi_detail', [
            'transaksi' => $transaksi,
            'detail' => $detail
        ]);
    }
    public function edit_transaksi($id_transaksi)
    {
        if (session('id_jabatan') == 1 || session('id_jabatan') == 3) {

            // Data utama transaksi
            $transaksi = DB::table('transaksi')
                ->where('id_transaksi', $id_transaksi)
                ->first();

            // Data customer untuk dropdown
            $customer = DB::table('pengguna')->where('id_user_type', 1)->get();

            // Data barang untuk dropdown
            $barang = DB::table('barang')->get();

            // Data detail barang dari transaksi ini
            $detail = DB::table('detail_transaksi')
                ->join('barang', 'detail_transaksi.id_barang', '=', 'barang.id_barang')
                ->where('id_transaksi', $id_transaksi)
                ->select('detail_transaksi.*', 'barang.nama_barang', 'barang.harga_barang')
                ->get();

            echo view('bootstrap.header');
            echo view('bootstrap.menu');
            echo view('barang.v_tambahedit_transaksi', [
                'isi' => $transaksi,
                'customer' => $customer,
                'barang' => $barang,
                'detail' => $detail
            ]);
            echo view('bootstrap.footer');
        } else {
            return redirect('home');
        }
    }


    public function aksi_edit_transaksi(Request $request, $id_transaksi)
    {
        // ===== 1. Kembalikan stok lama dulu =====
        $oldDetails = DB::table('detail_transaksi')->where('id_transaksi', $id_transaksi)->get();

        foreach ($oldDetails as $old) {
            DB::table('barang')
                ->where('id_barang', $old->id_barang)
                ->update([
                    'stok_barang' => DB::raw('stok_barang + ' . $old->jumlah)
                ]);
        }

        // ===== 2. Update data transaksi utama =====
        DB::table('transaksi')->where('id_transaksi', $id_transaksi)->update([
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'id_pengguna_customer' => $request->id_pengguna_customer,
            'total_harga' => $request->total_harga,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // ===== 3. Hapus detail lama =====
        DB::table('detail_transaksi')->where('id_transaksi', $id_transaksi)->delete();

        // ===== 4. Masukkan detail baru dan kurangi stok lagi =====
        $id_barang = $request->id_barang;
        $jumlah = $request->jumlah;
        $satuan_harga = $request->satuan_harga;

        for ($i = 0; $i < count($id_barang); $i++) {
            // Simpan detail baru
            DB::table('detail_transaksi')->insert([
                'id_transaksi' => $id_transaksi,
                'id_barang' => $id_barang[$i],
                'jumlah' => $jumlah[$i],
                'satuan_harga' => $satuan_harga[$i],
            ]);

            // Kurangi stok sesuai jumlah baru
            DB::table('barang')
                ->where('id_barang', $id_barang[$i])
                ->update([
                    'stok_barang' => DB::raw('stok_barang - ' . $jumlah[$i])
                ]);
        }

        return redirect('/data/transaksi')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function aksi_hapus_transaksi($id_transaksi)
    {
        // Ambil semua barang dari transaksi
        $details = DB::table('detail_transaksi')->where('id_transaksi', $id_transaksi)->get();

        // Tambahkan kembali stok barang yang pernah dikurangi
        foreach ($details as $d) {
            DB::table('barang')
                ->where('id_barang', $d->id_barang)
                ->update([
                    'stok_barang' => DB::raw('stok_barang + ' . $d->jumlah)
                ]);
        }

        // Hapus detail transaksi
        DB::table('detail_transaksi')->where('id_transaksi', $id_transaksi)->delete();

        // Hapus transaksi utama
        DB::table('transaksi')->where('id_transaksi', $id_transaksi)->delete();

        return redirect('/data/transaksi')->with('success', 'Transaksi berhasil dihapus!');
    }
}
