<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>✏️ Edit Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(160deg, #e3f2fd 0%, #bbdefb 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 500px;
      padding: 30px;
    }

    .card h3 {
      color: #0d47a1;
      font-weight: 600;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-control {
      border-radius: 12px;
    }

    .btn-primary {
      background-color: #64b5f6;
      border: none;
      border-radius: 12px;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background-color: #42a5f5;
      transform: translateY(-2px);
    }

    .btn-secondary {
      border-radius: 12px;
      background-color: #b0bec5;
      border: none;
    }

    .btn-secondary:hover {
      background-color: #90a4ae;
    }

    .form-label {
      font-weight: 500;
      color: #1565c0;
    }
  </style>
</head>
<body>
  <div class="card">
    <h3>✏️ Edit Barang</h3>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('barang.update', $barangs->kode_barang) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="kode_barang" class="form-control" value="{{ $barangs->kode_barang }}" disabled>
      </div>

      <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" value="{{ $barangs->nama_barang }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $barangs->harga }}" required>
      </div>

      <div class="mb-3">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select name="kategori_id" id="kategori_id" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                {{ $kategori->id == $barangs->kategori_id ? 'selected' : '' }}>
                {{ $kategori->nama_kategori }}
            </option>
        @endforeach
        </select>
      </div>


      <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('barang.index') }}" class="btn btn-secondary px-4"> Kembali</a>
        <button type="submit" class="btn btn-primary px-4"> Update</button>
      </div>
    </form>
  </div>
</body>
</html>
