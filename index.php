<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Dynamic Content</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=home">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=profil">Profil</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=kontak">Kontak</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=berita">Berita</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="mahasiswa/">Mahasiswa</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php?page=galeri">Galeri</a>
      </li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
<?php
$direktori = "content";


$page = $_GET['page'] ?? 'home';
$page = strtolower($page);


$allowed_pages = [
    'home',
    'profil',
    'kontak',
    'berita',
    'mahasiswa',
    'galeri'
];


if (in_array($page, $allowed_pages) && file_exists("$direktori/$page.php")) {
    include "$direktori/$page.php";
} else {
    include "$direktori/home.php";
}
?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
