<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Pastel Elegan -->
    <style>
      body {
        background-color: #fdf6f0; /* pastel krem lembut */
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }

      h3 {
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

      .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #d6e4e5; /* pastel biru-hijau */
        padding: 10px;
        transition: all 0.3s ease;
      }

      .form-control:focus, .form-select:focus {
        border-color: #a3d2ca; /* pastel hijau kalem */
        box-shadow: 0 0 8px rgba(163,210,202,0.5);
      }

      .form-check-label {
        color: #6a5970;
        font-weight: 500;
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
    </style>
  </head>
  <body>

  <div class="container mt-5">
    <h3 class="text-center mb-4">Tambah Siswa</h3>

    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="nisn" name="nisn">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama">
        </div>

        <div class="mb-3">
            <label for="id_kelas" class="form-label">Kelas</label>
            <select name="id_kelas" id="id_kelas" class="form-select">
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Jenis Kelamin</label>
        </div>

        <div class="form-check mb-2">
            <input type="radio" class="form-check-input" id="jk_l" name="jenis_kelamin" value="L">
            <label class="form-check-label" for="jk_l">Laki-laki</label>
        </div>

        <div class="form-check mb-3">
            <input type="radio" class="form-check-input" id="jk_p" name="jenis_kelamin" value="P">
            <label class="form-check-label" for="jk_p">Perempuan</label>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control" id="alamat" name="alamat">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp">
        </div>

        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
