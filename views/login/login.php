<?php
$koneksi = mysqli_connect("localhost","root","","db_pegawai");

// check connection
if (mysqli_connect_errno()) {
    echo "koneksi database gagal : " . mysqli_connect_error();
} 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../../assets/css/login.css">
</head>
<body>
      <div class="login-container">
    <h2>Login Admin</h2>
    <form action="../../controllers/ceklogin.php">
      <div class="input-group">
        <label for="username">Username</label>
        <input type="text" id="username" placeholder="Masukkan username" required autocomplete="off" required>
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn">Login</button>
    </form>
  </div>

 <script type="text/javascript">
     function redirect_login() {
        window.location.replace("../../views/dashboard/dashboard.php");
     }
 </script>
 <script type="text/javascript">
     function redirect_back() {
        window.location.replace("../../views/login/login.php");
     }
 </script>
</body>
</html>