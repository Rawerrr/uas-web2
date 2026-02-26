<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Kaisar Rahaded</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap" rel="stylesheet">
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



<nav class="navbar navbar-expand-lg bg-transparent">
  <div class="container">
    <a class="navbar-brand fs-2 text-white" href="index.php">
      KAISAR
    </a>

    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">

       <?php
$menus = ['Home','Profil','Kontak','Berita','Galeri'];

foreach ($menus as $menu) {
  echo "
  <li class='nav-item'>
    <a class='nav-link text-white fs-5' href='index.php?page=$menu'>$menu</a>
  </li>";
}
?>

<!-- Menu Mahasiswa Masuk Folder -->
<li class="nav-item">
  <a class="nav-link text-white fs-5" href="mahasiswa/">Mahasiswa</a>
</li>


      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
<?php
$direktori = __DIR__ . "/content";

$page = $_GET['page'] ?? 'Home';
$page = ucfirst(strtolower($page));

$allowed_pages = ['Home','Profil','Kontak','Berita','Galeri'];

$file = "$direktori/$page.php";

if (in_array($page, $allowed_pages) && file_exists($file)) {
    include $file;
} else {
    include "$direktori/Home.php";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
