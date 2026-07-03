<?php
     include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="stylesheet"  type="text/css" href="index.css">
    <link rel="shortcut icon" href="logoPer.png" />
    <link href="../css/styles.css" rel="stylesheet" />

    
    <title>BANK SAMPAH</title>

</head>
<body>
  <style>
  </style>
        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------NAVBAR--------------------------------------------->
        <!----------------------------------------------------------------------------------------->

        

        <header role="banner">
      <nav class="navbar navbar-expand-md" style="background-color:#ffffff00;">
        <div class="container">
          <a class="navbar-brand" href="index.php">
          <img src="logoPer.png" width="150px"/>
          </a>
          <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarsExample05" aria-controls="navbarsExample05" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarsExample05">
          <div class="col d-flex flex-column align-items-center justify-content-center">            
          <div class="row">
          <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link nv" href="#visi">visi-misi</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nv" href="#leaderboard">leaderboard</a>
              </li>
              <li class="nav-item dropdown nv">
                <a class="btn nav-link dropdown-toggle" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                  Jenis Sampah
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                  <li><a class="dropdown-item" href="sampah/plastik.php">Sampah Plastik</a></li>
                  <li><a class="dropdown-item" href="sampah/logam.php">Sampah Logam</a></li>
                  <li><a class="dropdown-item" href="sampah/kertas.php">Sampah Kertas</a></li>
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link nv" href="#hotline">hotline</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nv" href="./data-login/login.php">data sampah</a>
              </li>
            </ul>
          </div>
          <div class="row">
          <ul class="navbar-nav ">
              <li class="nav-item">
                <a class="nav-link nv" href="help.php">help</a>
              </li>
              <li class="nav-item" >
                <a class="nav-link nv" href="#statistik">statistik</a>
              </li>

              <li class="nav-item">
                <a class="nav-link nv" href="#benefit">benefit</a>
              </li>
              <li class="nav-item">
                <a class="nav-link nv" href="us.php">tentang</a>
              </li>
            </ul>
          </div>
          </div>

            <ul class="navbar-nav ml-auto">
              <li class="nav-item cta-btn">
              <span class="navbar-text"><a href="./data-login/login.php" class="btn_login">
               LOGIN</a>
              </span>              </li>
            </ul>
            
          </div>
        </div>
      </nav>
    </header>
                <!------------------------------------------------------------------------------------------->
                <!------------------------------------TAMPL AWAL--------------------------------------------->
                <!------------------------------------------------------------------------------------------->
        
        <div class="d-flex align-items-center justify-content-center flex-column "  style="height: 120vh; width: auto; font-size:x-large; background-image: url(bg.jpg); background-size:cover;
        " >
            <h1 class="animate__animated animate__fadeInDown text-center" style="font-family: 'Acme', sans-serif;">NABUNG <span style="color: #9dcd5b">SAMPAH</span> BISA JADI <span style="color: #9dcd5b">RUPIAH</span> </h1>
            <p class="animate__animated animate__fadeInDown animate__slower" 
            style="text-align:center; font-size: medium;">Yuk mulai buang sampah kalian di 
            <span class="smb" style="color: #9dcd5b">Sam</span><span class="smb" style="color: #503524">BO</span>
            <br>dijamin bakal banyak keuntungan dan gabakalan gelo</p>
           
            <center>
            <p class="fs-5 po" style="margin-top:150px; margin-bottom: 100px;">#MulaiDariDiri<br>   
            <span class="material-symbols-outlined">
            keyboard_double_arrow_down
            </span></p></center>
        </div>

        <!-------------------------------------------------------------------------------------------->
        <!------------------------------------VISI & MISI--------------------------------------------->
        <!-------------------------------------------------------------------------------------------->
        <section class="sectionInd" id="visi">
            <div class="container px-5">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <div class="fadeup_gam pl- pt-0">
                          <img class="img-fluid dutaSam" style="width:500em; border-radius: 20px 20px 20px 300px;" src="https://imgx.sonora.id/crop/0x0:0x0/700x465/photo/2023/07/11/istockphoto-1396284932-170667aj-20230711013820.jpg" alt="..." />
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="p-1">
                            <h2 class="judul fadeup">Visi Kami Ciptakan Lingkungan Sehat</h2>
                            <p class="vk2 fadeup">Sistem Bank Sampah Digital mendorong partisipasi aktif untuk memilah dan menabung sampah dengan bertujuan untuk membuat masyarakat lebih berdaya, lingkungan lebih lestari dan membangun budaya gotong royong antar masyarakat</p>
                            <div class="div2">
  <?php
              $query = "SELECT COUNT(users.username) AS total_users FROM users;";
    $sql=mysqli_query($koneksi, $query) or die (mysqli_error($koneksi));
    while ($data = mysqli_fetch_array($sql)) {
  ?>
  <div class="nas row">
    <div class="col p-0">
  <p class="text-center m-0"><?=number_format($data['total_users'], 0, '.', '.')?></p>
  <h5 class="text-center">Nasabah</h5>
  <?php
} $query = "SELECT SUM(setor.jumlah_sampah) AS juml_sampah, COUNT(id_setor) AS juml_transaksi FROM setor;";
$sql=mysqli_query($koneksi, $query) or die (mysqli_error($koneksi));
while ($data = mysqli_fetch_array($sql)) {
?>
    </div>
    <div class="col p-0">
  <p class="text-center m-0"><?=number_format($data['juml_sampah'], 0, '.', '.')?></p>
  <h5 class="text-center">Sampah Terkumpul</h5>

    </div>
    <div class="col p-0">
  <p class="text-center m-0"><?=number_format($data['juml_transaksi'], 0, '.', '.')?></p>
  <h5 class="text-center">Total Transaksi</h5>
    </div>
  </div> 
    <?php
}?>
                          </div>
                          <div class="ces">
   <a href="us.php" class="learn-more">
  <span class="circle" aria-hidden="true">
  <span class="icon arrow"></span>
  </span>
  <h6 class="button-text">Cari tau lebih lanjut</h6>
</a></div>
                    </div>
                </div>
            </div>
        </section>

        <!--------------------------------------------------------------------------------------------->
        <!--------------------------------------LEDERBOARD--------------------------------------------->
        <!--------------------------------------------------------------------------------------------->

          <div id="leaderboard" class="container p-3">
            <h1 class="judul" style="text-align:center; margin:1em 0; font-family: 'Acme', sans-serif;">LEADERBOARD PENYELAMAT DUNIA</h1>
<table class="table align-middle cell-border stripe hover">

          <thead>
            <tr class="hover-overlay ripple" data-mdb-ripple-color="light">
              <th class="text-center hover-overlay ripple" data-mdb-ripple-color="light" style="background-color: #29aafe;">No.</th>
              <th class="text-center" style="background-color: #29aafe;">Username</th>
              <th class="text-center" style="background-color: #29aafe;">Jumlah Sampah</th>
            </tr>
            </thead>
          <tbody>
            <?php 
            $no=1;
            $total=0;
            $query = "SELECT users.username, 
                      SUM(setor.jumlah_sampah) AS juml_sampah
                      FROM setor
                      INNER JOIN users ON  setor.id_users=users.id_users
                      GROUP BY setor.id_users
                      ORDER BY juml_sampah DESC;";
            $sql=mysqli_query($koneksi, $query) or die (mysqli_error($koneksi));
            while ($data = mysqli_fetch_array($sql)) 
            { ?>
            <tr>
              <td class="text-center"><?=$no++?>.</td>
              <td class="text-center"><?=$data['username']?></td>
              <td class="text-center"><?=$data['juml_sampah']?></td>
            </tr>
            <?php
            }
        ?>
            </tbody>
        </table>
        </div>

        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------STATISTIK------------------------------------------>
        <!----------------------------------------------------------------------------------------->
        <div style="height: 120vh; width: auto; background-image: url(bg-b.jpg); background-size:cover;">
        <div class="statistik container mt-5 pt-5 pb-3" id="statistik" >
        <h1 class="text-center font-weight-bold mb-4" style="font-family: 'Acme', sans-serif;">STATISTIK</h1>
        <canvas id="myChart" class="ct-chart mt-2" height="100px"></canvas>
        </div>
        </div>

        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------BERITA--------------------------------------------->
        <!----------------------------------------------------------------------------------------->
          <div id="hotline" class="berita" style="height: 120vh; width: auto; background-image: url(ber.jpg); background-size:cover;">
            
            <div class="container">
              <h1 class="text-center font-weight-bold pt-5" style="font-family: 'Acme', sans-serif;">BERITA</h1>
              <div class="card-group">
  <div class="card m-3 rounded">
    <img class="card-img-top rounded-top" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRQtdexmw3s4EZ3tcwbKNBnUFb-ZmWVfjzOj792gK3peA&s" alt="">
    <div class="card-body">
      <h5 class="card-title">Gunung Bromo Kebakaran</h5>
      <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
    </div>
    <div class="card-footer bg-white border-0 rounded-bottom">
      <a href="#" class="text-muted"><i>selengkapnya</i></a>
    </div>
  </div>
  <div class="card m-3 rounded">
    <img class="card-img-top rounded-top" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTU1Cb0P5ZJL-CxbXAGvmsNFm821I84UOSrHocr5hHzEA&s" alt="">
    <div class="card-body">
      <h5 class="card-title">Jejak Elien</h5>
      <p class="card-text">This card has supporting text below as a natural lead-in to additional content.</p>
    </div>
    <div class="card-footer bg-white border-0 rounded-bottom">
      <a href="#" class="text-muted"><i>selengkapnya</i></a>
    </div>
  </div>
  <div class="card m-3 rounded">
    <img class="card-img-top rounded-top" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSHAXHjY5dYb3sVRigQnMR7_rTaBEvCpnK3f09AM_t2Mg&s" alt="">
    <div class="card-body">
      <h5 class="card-title">Kota Antartika</h5>
      <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This card has even longer content than the first to show that equal height action.</p>
    </div>
    <div class="card-footer bg-white border-0 rounded-bottom">
      <a href="#" class="text-muted"><i>selengkapnya</i></a>
    </div>
  </div>
</div>
  </div>
  </div>
  
        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------SPONSOR-------------------------------------------->
        <!----------------------------------------------------------------------------------------->
        <div style="height: 120vh; width: auto; background-image: url(bg-b2.jpg); background-size:cover;">
        <div class="container  mb-5 pt-3 pb-3" >
          <h1 class="text-center font-weight-bold mb-4" style="font-family: 'Acme', sans-serif;">KAMI ANGGOTA DARI</h1>
            <div class="d-flex flex-wrap justify-content-center">
                <div class="m-3 p-4 border rounded d-flex flex-nowrap align-items-center flex-column" style="width: 270px;">
                  <img src="wabi.png" width="170px" alt="">
                  <p class="text-center mb-0 mt-3">PT. WABI TEKNOLOGI INDONESIA</p>
                </div>
                <div class="m-3 p-4 border rounded d-flex flex-nowrap align-items-center flex-column" style="width: 270px;">
                  <img src="utdi.png" width="170px" alt="">
                  <p class="text-center mb-0 mt-3">UNIVERSITAS TEKNOLOGI DIGITAL INDONESIA</p>
                </div>
                <div class="m-3 p-4 border rounded d-flex flex-nowrap align-items-center flex-column" style="width: 270px;">
                  <img src="smkn tembarak.png" width="170px" alt="">
                  <p class="text-center mb-0 mt-3">SMKN TEMBARAK</p>
                </div>

            </div>

        </div>
        </div>

        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------FOOTER--------------------------------------------->
        <!----------------------------------------------------------------------------------------->

        <footer class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-6">
            <h6>About</h6>
            <p class="text-justify">BANK SAMPAH merupakan tempat dimana anda bisa menjual barang atau sampah dengan harga yang menguntungkan. Ayo jaga bumi ini dari limbah sampah!!</p>
          </div>

          <div class="col-xs-6 col-md-3">
            <h6>Categories</h6>
            <ul class="footer-links">
              <li><a href="#leaderboard">Leaderboard</a></li>
              <li><a href="#hotline">Berita</a></li>
              <li><a href="#">Tentang Kami</a></li>
              <li><a href="./data-login/login.php">Jual sampah</a></li>
              <li><a href="#">Daftar Harga Sampah</a></li>
            </ul>
          </div>

          <div class="col-xs-6 col-md-3">
            <h6>Quick Links</h6>
            <ul class="footer-links">
              <li><a href="#">About Us</a></li>
              <li><a href="help.php">Contact Us</a></li>
              <li><a href="#">Contribute</a></li>
              <li><a href="#">Privacy Policy</a></li>
              <li><a href="#">Sitemap</a></li>
            </ul>
          </div>
        </div>
        <hr>
      </div>
      <div class="container">
        <div class="row">
          <div class="col-md-8 col-sm-6 col-xs-12">
            <p class="copyright-text">Copyright &copy; 2017 All Rights Reserved by SamBO
            </p>
          </div>

          <div class="col-md-4 col-sm-6 col-xs-12">
            <ul class="social-icons" >
              <li><a class="facebook" style="text-decoration:none;" href="#"><i class="bi bi-facebook"></i></a></li>
              <li><a class="twitter" style="text-decoration:none;" href="#"><i class="bi bi-twitter"></i></a></li>
              <li><a class="whatsapp" style="text-decoration:none;" href="#"><i class="bi bi-whatsapp"></i></a></li>
              <li><a class="linkedin" style="text-decoration:none;" href="#"><i class="bi bi-linkedin"></i></a></li>   
            </ul>
          </div>
        </div>
      </div>
</footer>



<script>
document.addEventListener("DOMContentLoaded", function () {
  const options = {
    root: null,
    rootMargin: "0px",
    threshold: 0.4
  };

  // TEXT ANIMATION

  let fadeupCallback = (entries) => {
    entries.forEach((entry) => {
      let container = entry.target;
      container.classList.add("not-fading-up_gam");

      if (entry.isIntersecting) {
        container.classList.add("fading-up_gam");
        return;
      }

      if (entry.boundingClientRect.top > 0) {
        container.classList.remove("fading-up_gam");
      }
    });
  };
  let fadeupCallbac = (entries) => {
    entries.forEach((entry) => {
      let container = entry.target;
      container.classList.add("not-fading-up");

      if (entry.isIntersecting) {
        container.classList.add("fading-up");
        return;
      }

      if (entry.boundingClientRect.top > 0) {
        container.classList.remove("fading-up");
      }
    });
  };

  let fadeupObserver = new IntersectionObserver(fadeupCallback, options);

  document.querySelectorAll(".fadeup_gam").forEach((fadeup) => {
    fadeupObserver.observe(fadeup);
  });
  document.querySelectorAll(".fadeup").forEach((fadeup) => {
    fadeupObserver.observe(fadeup);
  });
});


  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="path/to/chartjs/dist/chart.umd.js"></script>
      <?php
        include 'koneksi.php';
    
        $nama_sm= "";
        $jmlh=null;

        $sql="SELECT DATE_FORMAT(setor.Tanggal, '%d-%M-%Y') AS `bulan`, 
        SUM(setor.jumlah_sampah) AS total
        FROM setor
        INNER JOIN sampah ON  setor.id_sampah=sampah.id_sampah
        INNER JOIN users ON  setor.id_users=users.id_users
        GROUP BY bulan;";

    $top=mysqli_query($koneksi,$sql);

    while ($data2 = mysqli_fetch_array($top)) {
        $sm=$data2['bulan'];
        $nama_sm .= "'$sm'". ", ";

        $jum=$data2['total'];
        $jmlh .= "$jum". ", ";
    }
    //Query untuk menampilkan tabel mahasiswa2

    ?>
<script>
    var ctx = document.getElementById('myChart').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'line',

        // The data for our dataset
        data: {
            labels: [<?php echo $nama_sm; ?>],
            datasets: [{
                label:'Data penjualan',
                backgroundColor: ['rgba(0, 240, 222, 0.8)', 'rgba(248, 37, 25, 0.8)','rgba(250, 156, 31, 0.8)','rgba(0, 4, 251, 0.8)'],
                data: [<?php echo $jmlh; ?>]
            },
            ]
        },
    })
</script>
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap.min.js"></script>




</body>
</html>