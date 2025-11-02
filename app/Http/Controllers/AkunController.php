<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainModel;
use Illuminate\Support\Facades\DB;

class AkunController extends Controller
{
    public function login()
    {
        if (session('id_user') == null) {
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('akun.v_login');
        } else {
            return redirect('home');
        }
    }

    public function aksi_login(Request $request)
    {
        $data = [
            'username' => $request->input('username'),
            'password' => $request->input('password')
        ];

        $model = new MainModel();
        $panggil = $model->login('user', $data);

        if ($panggil && $request->input('username') === $panggil->username) {

            $user = DB::table('user')
                ->join('pengguna', 'pengguna.id_user', '=', 'user.id_user')
                ->join('jabatan', 'jabatan.id_jabatan', '=', 'pengguna.id_jabatan')
                ->select(
                    'user.id_user',
                    'pengguna.id_pengguna',
                    'user.username',
                    'pengguna.nama',
                    'pengguna.jenis_kelamin',
                    'pengguna.no_telp',
                    'pengguna.alamat',
                    'pengguna.tanggal_lahir',
                    'jabatan.id_jabatan',
                    'jabatan.jabatan as nama_jabatan'
                )
                ->where('user.id_user', $panggil->id_user)
                ->first();


            if ($user) {
                $request->session()->put('id_user', $user->id_user);
                $request->session()->put('id_pengguna', $user->id_pengguna);
                $request->session()->put('id_jabatan', $user->id_jabatan);

                $request->session()->put('username', $user->username);
                $request->session()->put('nama', $user->nama);
                $request->session()->put('jenis_kelamin', $user->jenis_kelamin);
                $request->session()->put('no_telp', $user->no_telp);
                $request->session()->put('alamat', $user->alamat);
                $request->session()->put('tanggal_lahir', $user->tanggal_lahir);
                $request->session()->put('jabatan', $user->nama_jabatan);
            }

            return redirect('home');
        } else {
            return back()->withErrors([
                'username' => 'Salah.',
                'password' => 'Salah.'
            ]);
        }
    }



    public function aksi_logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }

    // public function register()
    // {
    //     if (session('id_user') > 0) {
    //         return redirect('home');
    //     } else {
    //         echo view('bootstrap.header');
    //         echo view('bootstrap.footer');
    //         echo view('akun.v_register');
    //     }
    // }

    // public function aksi_register(Request $request)
    // {
    //     $request->validate([
    //         'nama_pengguna' => 'required',
    //         'email_pengguna' => 'required|email|unique:pengguna,email_pengguna',
    //         'password_pengguna' => 'required',
    //     ], [
    //         'email_pengguna.unique' => 'Email sudah terdaftar.'
    //     ]);
    //     $data = array(
    //         'nama_pengguna' => $request->input('nama_pengguna'),
    //         'email_pengguna' => $request->input('email_pengguna'),
    //         'password_pengguna' => $request->input('password_pengguna'),
    //     );
    //     $model = new MainModel();
    //     $model->simpan('pengguna', $data);
    //     return redirect('login');

    // }

    public function c_info_akun()
    {
        if (session('id_user') == 1) {
            $model = new MainModel();
            $table = ['user', 'pengguna', 'jabatan'];
            $data['join'] = $model->m_info_akun($table);
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('akun.v_data_user', $data);
        } else {
            return redirect('login');
        }
    }
    public function tambah_user()
    {
        if (session('id_user') == 1) {
            if (session('id_jabatan') == 1) {
                echo view('bootstrap.header');
                echo view('bootstrap.footer');
                echo view('bootstrap.menu');
                $jabatan = DB::table('jabatan')->get();
                echo view('akun.v_tambahedit_user', ['jabatan' => $jabatan, 'isi' => null]);
            } else {
                return redirect('error');
            }
        } else {
            return redirect('login');
        }
    }

    public function aksi_tambah_user(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
            'tanggal_lahir' => 'required|date',
            // 'jabatan' => 'required',
        ]);

        $id_user = DB::table('user')->insertGetId([
            'username' => $request->username,
            'password' => $request->password,
        ]);


        $id_jabatan = DB::table('jabatan')
            ->where('jabatan', $request->jabatan)
            ->value('id_jabatan');

        $id_user_type = $id_jabatan ? 2 : 1;

        DB::table('pengguna')->insert([
            'id_user' => $id_user,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'tanggal_lahir' => $request->tanggal_lahir,
            'id_jabatan' => $id_jabatan,
            'id_user_type' => $id_user_type,
        ]);

        return redirect('/data/user');
    }

    public function edit_user($id_user)
    {
        if (session('id_user') > 0) {
            $user = DB::table('user')
                ->join('pengguna', 'pengguna.id_user', '=', 'user.id_user')
                ->leftjoin('jabatan', 'jabatan.id_jabatan', '=', 'pengguna.id_jabatan')
                ->select(
                    'user.id_user',
                    'user.username',
                    'user.password',
                    'pengguna.id_pengguna',
                    'pengguna.nama',
                    'pengguna.jenis_kelamin',
                    'pengguna.no_telp',
                    'pengguna.alamat',
                    'pengguna.tanggal_lahir',
                    'jabatan.id_jabatan',
                    'jabatan.jabatan'
                )
                ->where('user.id_user', $id_user)
                ->first();


            $jabatan = DB::table('jabatan')->get();

            echo view('bootstrap.header');
            echo view('bootstrap.menu');
            echo view('akun.v_tambahedit_user', ['isi' => $user, 'jabatan' => $jabatan]);
            echo view('bootstrap.footer');
        } else {
            return redirect('home');
        }
    }

    public function aksi_edit_user(Request $request, $id_user)
    {
        if (session('id_user') > 0) {

            $id_jabatan = $request->input('id_jabatan');
            $id_user_type = $id_jabatan ? 2 : 1;


            $data_user = [
                'username' => $request->input('username'),
                'password' => $request->input('password')
            ];

            $data_pengguna = [
                'nama' => $request->input('nama'),
                'jenis_kelamin' => $request->input('jenis_kelamin'),
                'no_telp' => $request->input('no_telp'),
                'alamat' => $request->input('alamat'),
                'tanggal_lahir' => $request->input('tanggal_lahir'),
                'id_jabatan' => $request->input('id_jabatan'),
                'id_user_type' => $id_user_type,

            ];

            DB::table('user')->where('id_user', $id_user)->update($data_user);
            DB::table('pengguna')->where('id_user', $id_user)->update($data_pengguna);

            return redirect('/data/user');
        } else {
            return redirect('home');
        }
    }
    public function aksi_hapus_user($id_user)
    {
        if (session('id_user') == 1 || session('id_user') == 3) {
            $model = new MainModel();

            $model->hapus('pengguna', ['id_user' => $id_user]);

            $model->hapus('user', ['id_user' => $id_user]);

            return redirect('/data/user');
        } else {
            return redirect('/error');
        }
    }
    public function c_info_karyawan()
    {
        if (session('id_user') == 1) {
            $model = new MainModel();
            $table = ['user', 'pengguna', 'jabatan'];
            $data['join'] = $model->m_info_akun($table);
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('akun.v_data_karyawan', $data);
        } else {
            return redirect('login');
        }
    }

    public function c_info_customer()
    {
        if (session('id_user') == 1) {
            $model = new MainModel();
            $table = ['user', 'pengguna', 'jabatan'];
            $data['join'] = $model->m_info_akun($table);
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('akun.v_data_customer', $data);
        } else {
            return redirect('login');
        }
    }
}
