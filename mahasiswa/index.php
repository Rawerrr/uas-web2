<?php
require '../koneksi.php';
$data = $con->query("SELECT * FROM mahasiswa");
?>

<!doctype html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Data Mahasiswa</h3>

<a href="Tambah.php" class="btn btn-primary mb-3">Tambah Data</a>
<a href="../index.php" class="btn btn-secondary mb-3">Kembali</a>

<table class="table table-bordered">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($data as $row): ?>
    <tr>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td><?= $row['no_hp'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['nim'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $row['nim'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
