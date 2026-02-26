<?php
require '../koneksi.php';

$sql = "INSERT INTO mahasiswa (nim, nama, jurusan, no_hp)
        VALUES (:nim, :nama, :jurusan, :no_hp)";

$stmt = $con->prepare($sql);
$stmt->execute([
    ':nim' => $_POST['nim'],
    ':nama' => $_POST['nama'],
    ':jurusan' => $_POST['jurusan'],
    ':no_hp' => $_POST['no_hp']
]);

header("Location: index.php");
exit;
?>
