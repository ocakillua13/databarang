<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>🛍️ Daftar Barang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      background: linear-gradient(160deg, #e3f2fd 0%, #bbdefb 100%);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 50px 15px;
    }

    .card {
      width: 100%;
      max-width: 900px;
      background-color: #ffffff;
      border: none;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-header {
      background: linear-gradient(90deg, #90caf9, #64b5f6);
      color: white;
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      padding: 20px;
      letter-spacing: 0.5px;
    }

    .search-box {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
    }

    .search-box input {
      border-radius: 50px;
      padding: 10px 20px;
      border: 1px solid #bbdefb;
      box-shadow: inset 0 2px 5px rgba(0,0,0,0.05);
      transition: 0.3s;
    }

    .search-box input:focus {
      outline: none;
      border-color: #64b5f6;
      box-shadow: 0 0 8px rgba(100,181,246,0.4);
    }

    .table {
      border-radius: 15px;
      overflow: hidden;
    }

    .table thead {
      background-color: #bed6ecff;
      color: #0d47a1;
      font-weight: 600;
    }

    .table tbody tr:hover {
      background-color: #e3f2fd;
      transition: 0.2s;
    }

    /* 🌸 Tombol biru-putih senada */
    .btn {
      border: none;
      transition: all 0.3s ease;
      font-weight: 500;
      border-radius: 50px;
    }

    .btn-primary {
      background-color: #64b5f6;
      color: white;
    }

    .btn-primary:hover {
      background-color: #42a5f5;
      transform: translateY(-2px);
    }

    .btn-edit {
      background-color: #bbdefb;
      color: #0d47a1;
    }

    .btn-edit:hover {
      background-color: #90caf9;
      color: white;
    }

    .btn-delete {
      background-color: #e3f2fd;
      color: #1565c0;
    }

    .btn-delete:hover {
      background-color: #64b5f6;
      color: white;
    }

    .alert {
      border-radius: 12px;
      font-weight: 500;
      color: #0d47a1;
      background-color: #c8e6c9;
      border: none;
    }

    .footer {
      text-align: center;
      font-size: 0.9rem;
      color: #78909c;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header">
       Daftar Barang
    </div>
    <div class="card-body p-4">

      <!-- 🔍 Search & Tambah -->
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <form action="{{ route('barang.index') }}" method="GET" class="search-box w-100 w-md-50">
          <input type="text" name="search" class="form-control" placeholder=" Cari berdasarkan nama atau kode..." value="{{ request('search') }}">
          <button type="submit" class="btn btn-primary rounded-pill px-4">Cari</button>
        </form>

        <a href="{{ route('barang.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm mt-2 mt-md-0">+ Tambah Barang</a>
      </div>

      @if (session('success'))
        <div class="alert text-center">
          {{ session('success') }}
        </div>
      @endif

      <!-- 🧾 Tabel -->
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th>Kode Barang</th>
              <th>Kategori</th>
              <th>Nama Barang</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($barangs as $barang)
              <tr>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->kategori->nama_kategori }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td>
                  <a href="{{ route('barang.edit', $barang->kode_barang) }}" class="btn btn-edit btn-sm px-3"> Edit</a>
                  <form action="{{ route('barang.destroy', $barang->kode_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete btn-sm px-3"> Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-muted fst-italic">Tidak ada barang ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="footer">
      Dibuat oleh Mauza 💙
      </div>
    </div>
  </div>
</body>
</html>
