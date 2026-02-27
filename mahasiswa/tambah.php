<!doctype html>
<html>
<head>
<title>Tambah Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Tambah Data Mahasiswa</h3>

<form method="POST" action="simpan.php">

NIM:
<input type="text" name="nim" class="form-control" required><br>

Nama:
<input type="text" name="nama" class="form-control" required><br>

Jurusan:
<input type="text" name="jurusan" class="form-control" required><br>

No HP:
<input type="text" name="no_hp" class="form-control" required><br>

Alamat:
<textarea name="alamat" class="form-control" required></textarea><br>

<button class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
