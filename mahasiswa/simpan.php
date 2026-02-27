<?php
require '../koneksi.php';

$sql = "INSERT INTO mahasiswa (nim,nama,jurusan,no_hp,alamat)
        VALUES (:nim,:nama,:jurusan,:no_hp,:alamat)";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':jurusan' => $_POST['jurusan'],
    ':no_hp' => $_POST['no_hp'],
    ':alamat' => $_POST['alamat']
]);

header("Location: index.php");
exit;
?>
