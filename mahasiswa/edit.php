<?php
require '../koneksi.php';

$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM mahasiswa WHERE nim=:id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html>
<head>
<title>Edit Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Edit Data</h3>

<form method="POST" action="update.php">

<input type="hidden" name="nim_lama" value="<?= $data['nim'] ?>">

NIM:
<input type="text" name="nim" value="<?= $data['nim'] ?>" class="form-control"><br>

Nama:
<input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control"><br>

Jurusan:
<input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" class="form-control"><br>

No HP:
<input type="text" name="no_hp" value="<?= $data['no_hp'] ?>" class="form-control"><br>

Alamat:
<textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea><br>

<button class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
