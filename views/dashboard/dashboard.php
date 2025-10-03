<?php  
include '../../controllers/koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
        <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>
    <header>
      Selamat Datang Di Halaman Admin
    </header>

  <div class="container">
    <a href="tambah.php" class="card">➕ Tambah Data</a>
    <a href="ubah.php" class="card">✏️ Ubah Data</a>
    <a href="hapus.php" class="card">🗑️ Hapus Data</a>
  </div>

  <div class="logout">
    <a href="../login/login.php">Logout</a>
  </div>
</body>
</html>