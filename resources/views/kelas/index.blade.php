<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laravel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS Pastel Elegan -->
  <style>
    body {
      background-color: #fef6f0; /* pastel krem */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar {
      background-color: #a3d2ca; /* pastel hijau muda */
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .navbar-brand, .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
    }

    .navbar-nav .nav-link.active {
      background-color: #f7b7a3; /* pastel peach untuk aktif */
      border-radius: 6px;
      color: #fff !important;
    }

    .container {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    h1 {
      color: #6a5970; /* pastel ungu kalem */
      font-weight: 600;
      margin-bottom: 25px;
      text-align: center;
    }

    table thead {
      background-color: #d6e4e5; /* pastel biru-hijau */
      color: #2c3e50;
    }

    table tbody tr:hover {
      background-color: #fcefe3; /* pastel peach saat hover */
      transition: 0.2s;
    }

    .btn-primary {
      background-color: #a3d2ca;
      border-color: #a3d2ca;
      color: #fff;
      font-weight: 500;
    }

    .btn-primary:hover {
      background-color: #8ac6b7;
      border-color: #8ac6b7;
    }

    .btn-warning {
      background-color: #f7b7a3;
      border-color: #f7b7a3;
      color: #fff;
    }

    .btn-warning:hover {
      background-color: #f4a285;
      border-color: #f4a285;
    }

    .btn-danger {
      background-color: #f28c8c;
      border-color: #f28c8c;
      color: #fff;
    }

    .btn-danger:hover {
      background-color: #ea6f6f;
      border-color: #ea6f6f;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">MyApp</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('siswa.*')) active @endif" 
             href="{{ route('siswa.index') }}">Data Siswa</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('kelas.*')) active @endif" 
             href="{{ route('kelas.index') }}">Data Kelas</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h1>Data Kelas</h1>
  <a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">Tambah</a>

  <table class="table table-bordered table-striped text-center">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Kelas</th>
        <th>Jurusan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($data as $kelas)
      <tr>
        <th>{{ $loop->iteration }}</th>
        <td>{{ $kelas->nama_kelas }}</td>
        <td>{{ $kelas->jurusan }}</td>
        <td>
          <a href="{{ route('kelas.edit', $kelas->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <a href="{{ route('kelas.hapus', $kelas->id) }}" class="btn btn-danger btn-sm">Hapus</a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
