<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar | Inventori Pastel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(160deg, #e3f2fd 0%, #bbdefb 100%);
      font-family: 'Poppins', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .card {
      width: 100%;
      max-width: 400px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      border: none;
    }
    .card-header {
      background: linear-gradient(90deg, #90caf9, #64b5f6);
      color: white;
      text-align: center;
      font-weight: 600;
      font-size: 1.4rem;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }
    .btn-primary {
      background-color: #64b5f6;
      border: none;
      border-radius: 50px;
    }
    .btn-primary:hover {
      background-color: #42a5f5;
    }
    a {
      color: #1565c0;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header"> Daftar Akun</div>
    <div class="card-body p-4">
      <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label for="name" class="form-label">Nama Lengkap</label>
          <input type="text" name="name" class="form-control rounded-pill" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" class="form-control rounded-pill" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" class="form-control rounded-pill" required>
        </div>
        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
          <input type="password" name="password_confirmation" class="form-control rounded-pill" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
      </form>

      <div class="text-center mt-3">
        Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
      </div>
    </div>
  </div>
</body>
</html>
