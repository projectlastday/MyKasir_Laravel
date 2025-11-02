<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MainModel extends Model
{
    function login($table, $where)
    {
        return DB::table($table)->where($where)->first();
    }
    function simpan($table, $data)
    {
        DB::table($table)->insert($data);
    }
    function tampil($table)
    {
        return DB::table($table)->get();
    }
    public function hapus($table, $where)
    {
        return DB::table($table)->where($where)->delete();
    }

    function edit($table, $where)
    {
        return DB::table($table)->where($where)->first();
    }

    function updateData($table, $where, $data)
    {
        DB::table($table)->where($where)->update($data);
    }

    public function m_info_akun($table)
    {
        return DB::table($table[0])
            ->leftJoin($table[1], "$table[0].id_user", '=', "$table[1].id_user")
            ->leftJoin($table[2], "$table[1].id_jabatan", '=', "$table[2].id_jabatan")
            ->get();
    }

    // public function m_info_akun_by_session($id_user)
    // {
    //     return DB::table('user')
    //         ->join('pengguna', 'pengguna.id_user', '=', 'user.id_user')
    //         ->join('jabatan', 'jabatan.id_jabatan', '=', 'pengguna.id_jabatan')
    //         ->where('user.id_user', $id_user)
    //         ->select('user.*', 'pengguna.*', 'jabatan.*')
    //         ->get();
    // }
}
