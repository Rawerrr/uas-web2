<?php
require '../koneksi.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE NIM = :id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php $base = '/uts_joki'; ?>

<body style="
  background-image: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)), 
  url('<?= $base ?>/asset/bg.jpg');
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 100vh;
  color: white;
">

<div class="container mt-4">
<h3>Edit Data</h3>

<form method="POST" action="update.php">

<input type="hidden" name="nim_lama" value="<?= $data['NIM']; ?>">

NIM :
<input type="text" name="nim" value="<?= $data['NIM']; ?>" class="form-control"><br>

Nama :
<input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control"><br>

Jurusan :
<input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" class="form-control"><br>

Alamat :
<textarea name="alamat" class="form-control"><?= $data['alamat']; ?></textarea><br>

<button type="submit" class="btn btn-primary">Update</button>

</form>
</div>

</body>
</html>
