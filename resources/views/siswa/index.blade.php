<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Pastel Elegan -->
    <style>
        body {
            background-color: #fdf6f0; /* pastel krem lembut */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1 {
            color: #6a5970; /* pastel ungu kalem */
            text-align: center;
            margin-bottom: 25px;
        }

        .navbar {
            background-color: #a3d2ca !important; /* pastel hijau kalem */
        }

        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
        }

        .navbar .nav-link.active {
            color: #ffb3b3 !important; /* pastel merah lembut */
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .btn-primary {
            background-color: #a3d2ca; /* pastel hijau kalem */
            border-color: #a3d2ca;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #8ac6b7;
            border-color: #8ac6b7;
            transform: scale(1.05);
        }

        .btn-warning {
            background-color: #ffd8b1; /* pastel oranye lembut */
            border-color: #ffd8b1;
            color: #6b4f01;
            font-weight: 500;
            border-radius: 8px;
        }

        .btn-warning:hover {
            background-color: #ffc896;
            border-color: #ffc896;
        }

        .btn-danger {
            background-color: #ffb3b3; /* pastel merah lembut */
            border-color: #ffb3b3;
            color: #6b4f01;
            font-weight: 500;
            border-radius: 8px;
        }

        .btn-danger:hover {
            background-color: #ff9999;
            border-color: #ff9999;
        }

        table {
            background-color: #fdfdfd;
        }

        th {
            background-color: #ffe6e6; /* pastel merah muda lembut */
        }

        td {
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #fdf6f0; /* pastel krem lembut */
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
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
    <h1 class="text-center mb-4">Data Siswa</h1>

    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">
        Tambah
    </a>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead>
        <tr>
            <th>#</th>
            <th>NISN</th>
            <th>Kelas</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        </thead>

        <tbody>
        @foreach($data as $siswa)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $siswa->nisn }}</td>
                <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>
                    {{ $siswa->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}
                </td>
                <td>{{ $siswa->alamat }}</td>
                <td>{{ $siswa->no_hp }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $siswa->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('siswa.destroy', $siswa->id) }}"
                          method="POST"
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
