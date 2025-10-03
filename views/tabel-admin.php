<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <h1>Tabel Kepegawaian</h1>
  <table id="myTable">
    <thead>
      <tr>
        <th>No</th>
        <th>Pilihan</th>
        <th>Silahkan Pilih</th>
      </tr>
    </thead>
    <tbody>
      <tr data-value="Tampilan Data Pegawai">
        <td>1</td>
        <td>Tampilan Data Pegawai</td>
        <td><a href="tabelpegawai.php" class="btn btn-primary">Tampilkan</a></td>
      </tr>
      <tr data-value="Hanya Admin">
        <td>2</td>
        <td>Hanya Admin</td>
        <td><a href="../views/login/login.php" class="btn btn-primary">Tampilkan</a></td>
      </tr>
    </tbody>
  </table>

  <script>
    // Fungsi untuk redirect dengan efek fade-out
    function goToPage(page) {
      document.body.style.opacity = "0"; // buat efek menghilang
      setTimeout(function() {
        window.location.href = page; // redirect
      }, 500); // delay 0.5 detik
    }
  </script> 
</body>
</html>