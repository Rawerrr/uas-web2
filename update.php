<?php
require 'koneksi.php';

$sql = "UPDATE mahasiswa SET
        nim=:nim,
        nama=:nama,
        jurusan=:jurusan
        WHERE nim=:nim_lama";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':jurusan' => $_POST['jurusan'],
    ':nim_lama' => $_POST['nim_lama']
]);

header("Location: index.php");
exit;
?>
