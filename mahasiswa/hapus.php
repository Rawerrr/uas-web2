<?php
require '../koneksi.php';

$stmt = $con->prepare("DELETE FROM mahasiswa WHERE nim=:id");
$stmt->execute([':id'=>$_GET['id']]);

header("Location: index.php");
exit;
?>
