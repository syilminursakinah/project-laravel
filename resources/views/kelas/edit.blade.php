<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Kelas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS Pastel Elegan -->
  <style>
    body {
      background-color: #fef9f0; /* pastel krem lembut */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h1 {
      color: #6a5970; /* pastel ungu kalem */
      font-weight: 600;
      margin-bottom: 25px;
    }

    .container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    }

    .form-label {
      color: #6b4f01; /* coklat pastel lembut */
      font-weight: 500;
    }

    .form-control {
      border-radius: 10px;
      border: 2px solid #d6e4e5; /* pastel biru-hijau */
      padding: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #a3d2ca; /* pastel hijau kalem */
      box-shadow: 0 0 8px rgba(163,210,202,0.5);
    }

    .btn-primary {
      background-color: #a3d2ca; /* pastel hijau kalem */
      border-color: #a3d2ca;
      color: #fff;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 10px;
      padding: 10px 20px;
    }

    .btn-primary:hover {
      background-color: #8ac6b7;
      border-color: #8ac6b7;
      transform: scale(1.05);
    }

    .btn-secondary {
      background-color: #ffd7b5; /* pastel oranye lembut */
      border-color: #ffd7b5;
      color: #6b4f01;
      font-weight: 500;
      border-radius: 10px;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }

    .btn-secondary:hover {
      background-color: #ffc694;
      border-color: #ffc694;
      transform: scale(1.05);
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h1 class="text-center mb-4">Edit Kelas</h1>

  <form action="{{ route('kelas.update', $kelas->id) }}" method="POST" class="mx-auto" style="max-width: 600px;">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="nama_kelas" class="form-label">Nama Kelas</label>
      <input type="text" class="form-control" id="nama_kelas" name="nama_kelas"
             value="{{ $kelas->nama_kelas }}" required>
    </div>

    <div class="mb-3">
      <label for="jurusan" class="form-label">Jurusan</label>
      <input type="text" class="form-control" id="jurusan" name="jurusan"
             value="{{ $kelas->jurusan }}" required>
    </div>

    <button type="submit" class="btn btn-primary me-2">Update</button>
    <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
