<?php
include 'koneksi.php';

$username = "'".$_GET['username']."'";
$password = "'".$_GET['password']."'";

$query = "SELECT * FROM `tbl_admin` WHERE `username` = $username AND `password` = $password";
$cek_query = mysqli_query($koneksi, $query);
$cek = mysqli_num_rows($cek_query);
// echo $query;

if ($cek > 0) {
    // echo "Record updated successfully";
        header("Location: ../../../views/dashboard/dashboard.php");
  } else {
    echo  "<br>Username Password Salah";
  }


?>
