<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MainModel;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function home()
    {
        if (session('id_user') == null) {
            return redirect('login');
        } else {
            echo view('bootstrap.header');
            echo view('bootstrap.footer');
            echo view('bootstrap.menu');
            echo view('v_home');
        }
    }
}