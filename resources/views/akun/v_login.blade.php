<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow p-4" style="width: 400px;">
    <h2 class="text-center mb-4">Login</h2>

    <form action="/login" method="POST">
      @csrf
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" name="username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" class="form-control" name="password" required>
      </div>

      <!-- <div class="text-end mb-3">
        <a href="register" class="text-decoration-none" style="font-size: 14px;">Belum punya akun? Klik sini</a>
      </div> -->

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
      @if ($errors->has('email') || $errors->has('password'))
      <small style="color:red;">Username atau password salah.</small>
      @endif
    </form>
  </div>
</div>