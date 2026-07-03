<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="shortcut icon" href="../logoPer.png" />
  <title>Document</title>
</head>
<body>


<?php 
// koneksi database
include '../koneksi.php';

// menangkap data yang di kirim dari form
$nama_sampah = $_POST['nama_sampah'];
$harga_sampah = $_POST['harga_sampah'];
$kategori = $_POST['kategori'];
// menginput data ke database
mysqli_query($koneksi,"INSERT INTO sampah VALUES('','$nama_sampah','$harga_sampah','$kategori')");
// mengalihkan halaman kembali ke index.php
?>
<script language="JavaScript">
setTimeout(function () {
  Swal.fire({
icon: 'success',
title: 'Selamat anda berhasl login',
showConfirmButton: false,
timer: 800
})
} ,1);
window.setTimeout(function(){
  window.location.replace('dtsampah_admin.php');
} ,800);
</script> 

<?php
?>
</body>
</html>