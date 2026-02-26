<?php
require '../koneksi.php';
$stmt = $conn->query("SELECT * FROM mahasiswa ORDER BY NIM ASC");
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
<nav class="navbar navbar-expand-lg bg-transparent">
  <div class="container">
    <a class="navbar-brand fs-2 text-white" href="index.php">
      DATA MAHASISWA
    </a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="btn btn-outline-light me-2" href="index.php">
            Data Mahasiswa
          </a>
        </li>

        <li class="nav-item">
          <a class="btn btn-success me-2" href="Tambah.php">
            Tambah Data
          </a>
        </li>

        <li class="nav-item">
          <a class="btn btn-danger" href="../index.php">
            Kembali
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>


<table class="table table-bordered table-striped bg-transparent" style="font-family: 'Fjalla One'; font-size: 1rem ">
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Alamat</th>
        <th>JURUSAN</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; foreach($data as $row): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['NIM']; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['jurusan']; ?></td>
        <td><?= $row['alamat']; ?></td>
        <td>
            <a href="edit.php?id=<?= $row['NIM']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['NIM']; ?>" 
               onclick="return confirm('Yakin hapus?')" 
               class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>