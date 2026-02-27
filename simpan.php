<?php
require 'koneksi.php';

$sql = "INSERT INTO mahasiswa (nim,nama,jurusan)
        VALUES (:nim,:nama,:jurusan)";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':jurusan' => $_POST['jurusan']
]);

header("Location: index.php");
exit;
?>
