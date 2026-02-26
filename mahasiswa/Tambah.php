<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php $base = '/uts_joki'; ?>

<body style="
  background-image: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)), 
  url('<?= $base ?>/asset/bg.jpg');
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 100vh;
  color: white;
">
    
    
    <div class="container mt-4">
        
        <h3>Tambah Data Mahasiswa</h3>
        
        <form method="POST" action="Simpan.php">
            
            NIM :
            <input type="text" name="nim" class="form-control" required><br>
            
            Nama :
            <input type="text" name="nama" class="form-control" required><br>
            
            Jurusan :
            <input type="text" name="jurusan" class="form-control" required><br>
            
            Alamat :
            <textarea name="alamat" class="form-control" required></textarea><br>
            
            
            <button type="submit" class="btn btn-success">Simpan</button>
            
        </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>