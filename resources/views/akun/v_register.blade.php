<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px;">
      <h2 class="text-center mb-4">Register</h2>

      <form action="/register" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" class="form-control" name="nama_pengguna" required>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email_pengguna" required>
          @error('email_pengguna')
            <small style="color:red;">{{ $message }}</small>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password_pengguna" required>
        </div>

        <div class="text-end mb-3">
          <a href="login" class="text-decoration-none" style="font-size: 14px;">Punya akun? Klik sini</a>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Register</button>
        </div>
      </form>
    </div>
  </div>