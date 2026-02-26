<?php
require '../koneksi.php';

$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE NIM=:id");
$stmt->execute([':id'=>$_GET['id']]);

header("Location: index.php");
exit;
?>