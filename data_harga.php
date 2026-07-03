<?php
     include "koneksi.php";

     $query2 = "SELECT nama_sampah, gambar_sampah
     FROM sampah;";
     $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="shortcut icon" href="gb-1.png" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>BANK SAMPAH</title>
    <link rel="stylesheet"  type="text/css" href="index.css">
</head>
<body>
<nav class="navbar navbar-expand-lg px-3" style="background-color:#ffffff00;">
  <div class="container-fluid" style="margin: 0px 150px;">
  <a href="index.php">
    <img src="gb-1.png" width="80px" class="mt-3"/>
  </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
      <span class="navbar-text"><a href="login.php" class="btn_login">
       LOGIN</a>
      </span>
  </div>
</nav>

<div class="container">
  <center class="mt-4 fs-semibold"><h2 class="judul">DATA SAMPAH</h2></center>
    <div class="wdh-sampah container">
      <?php
          while ($data2 = mysqli_fetch_array($sql2))
          { 
      ?>
      <div class="card-sampah bg-image hover-zoom">
        <img src="img/<?=$data2['gambar_sampah']?>" class="gam-sampah w-100">
        <h6 class="nam-sampah"><?=$data2['nama_sampah']?></h6>
      </div>
      <?php
          }
          ?>
    </div>
</div>


</body>
</html>