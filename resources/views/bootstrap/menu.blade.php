<style>
  body {
    padding-left: 240px;
  }

  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 240px;
    padding: 1rem;
  }
</style>
<nav class="sidebar bg-dark navbar-dark d-flex flex-column">
  <a class="navbar-brand w-100 text-center" href="/home"><img src="{{ asset('images/mykasir.png') }}"
      style="height: 60px;"></a>
  <hr class="text-white">

  <ul class="navbar-nav flex-column w-100 flex-grow-1">

    <!--
  id_jabatan 1 = admin
  id_jabatan 2 = manager
  id_jabatan 3 = leaderkasir
  id_jabatan 4 = kasir
-->

    @if (session('id_jabatan') == 1 || session('id_jabatan') == 2 || session('id_jabatan') == 3 || session('id_jabatan') == 4)
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">Data Master</a>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="/data/barang">Barang</a></li>
        <li><a class="dropdown-item" href="#">Return wip</a></li>
        <li><a class="dropdown-item" href="#">Reject wip</a></li>
      </ul>
    </li>
    @endif

    @if (session('id_jabatan') == 1)
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
        Data Akun
      </a>
      <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="/data/user">Data User</a></li>
        <li><a class="dropdown-item" href="/data/karyawan">Data Karyawan</a></li>
        <li><a class="dropdown-item" href="/data/customer">Data Customer</a></li>
      </ul>
    </li>
    @endif

    @if (session('id_jabatan') == 1 || session('id_jabatan') == 2 || session('id_jabatan') == 3 || session('id_jabatan') == 4)
    <li class="nav-item">
      <a class="nav-link text-white" href="/transaksi">Transaksi Barang</a>
    </li>
    @endif


    @if (session('id_jabatan') == 1 || session('id_jabatan') == 2)
    <li class="nav-item">
      <a class="nav-link text-white" href="/laporan/barang">Laporan Barang</a>
    </li>
    @endif



    <li class="nav-item mt-auto">
      <a class="btn btn-danger w-100" href="/logout">Logout</a>
    </li>


  </ul>
</nav>