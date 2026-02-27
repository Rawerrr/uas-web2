<?php
require '../koneksi.php';

$sql = "UPDATE mahasiswa SET
        nim=:nim,
        nama=:nama,
        jurusan=:jurusan,
        no_hp=:no_hp,
        alamat=:alamat
        WHERE nim=:nim_lama";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':jurusan' => $_POST['jurusan'],
    ':no_hp' => $_POST['no_hp'],
    ':alamat' => $_POST['alamat'],
    ':nim_lama' => $_POST['nim_lama']
]);

header("Location: index.php");
exit;
?>
