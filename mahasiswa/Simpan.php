<?php

require '../koneksi.php';

$nim    = $_POST ['nim'];
$nama   = $_POST ['nama'];
$jurusan= $_POST ['jurusan'];
$alamat = $_POST ['alamat'];

$sql = "INSERT INTO mahasiswa (NIM, nama, jurusan, alamat)
        VALUES (:nim, :nama, :jurusan, :alamat)";

$stmt = $conn->prepare($sql);
$stmt -> execute([
    ':nim'  => $nim,
    ':nama' => $nama,
    ':jurusan'=> $jurusan,
    ':alamat'=> $alamat
]);

header("Location: index.php");
exit;

