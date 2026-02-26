<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nim       = $_POST['nim'];
    $nama      = $_POST['nama'];
    $alamat    = $_POST['alamat'];
    $jurusan   = $_POST['jurusan'];
    $nim_lama  = $_POST['nim_lama'];

    $sql = "UPDATE mahasiswa 
            SET NIM=:nim, 
                nama=:nama, 
                alamat=:alamat, 
                jurusan=:jurusan
            WHERE NIM=:nim_lama";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':nim'       => $nim,
        ':nama'      => $nama,
        ':alamat'    => $alamat,
        ':jurusan'   => $jurusan,
        ':nim_lama'  => $nim_lama
    ]);

    header("Location: index.php");
    exit;

} else {
    echo "Akses tidak diizinkan";
}
