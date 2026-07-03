

<?php
     include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet"  type="text/css" href="../index.css">
    <link rel="stylesheet"  type="text/css" href="samp.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
    <script type="text/javascript" src="datatables/datatables.js"></script>
    <script type="text/javascript" src="sampah.js"></script>
    <title>Document</title>
    
</head>
<body>
<header role="banner">
      <nav class="navbar navbar-expand-md" style="background-color:#ffffff00;">
        <div class="container">
          <a class="navbar-brand" href="index.php">
          <img src="../logoPer.png" width="150px"/>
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
                  <li><a class="dropdown-item" href="plastik.php">Sampah Plastik</a></li>
                  <li><a class="dropdown-item" href="logam.php">Sampah Logam</a></li>
                  <li><a class="dropdown-item" href="kertas.php">Sampah Kertas</a></li>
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

  <!------------------------------------------atas------------------------------------------>

  <div style="" class="col d-flex flex-column align-items-center justify-content-center">
  

  <p class="jen">jenis sampah</p>
  <h2 class="jdl">Plasik</h2>

  <a href="../index.php" class="btn btn-danger btnb">
  <i class="fa fa-angle-double-left" aria-hidden="true"></i>  
  </a>

  
  </div>

   <!-----------------------------------------card------------------------------------------>

<ul class="card-list">
  
  <li class="card">
    <a class="card-image" href="https://michellezauner.bandcamp.com/album/psychopomp-2" target="_blank" style="background-image: url(asset/plastik1.jpg);" data-image-full="asset/plastik1.jpg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/psychopomp-100.jpg" alt="Psychopomp" />
    </a>
    <a class="card-description" href="https://michellezauner.bandcamp.com/album/psychopomp-2" target="_blank">
      <h2 class="ht">Gelas Plasik</h2>
      <p class="des">gelas plastik minuman ringan tanpa label</p>
    </a>
  </li>
  
  <li class="card">
    <a class="card-image" href="https://inlovewithaghost.bandcamp.com/album/lets-go" target="_blank" style="background-image: url(asset/plastik2.jpg);" data-image-full="asset/plastik2.jpg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/lets-go-100.jpg" alt="let's go" />
    </a>
    <a class="card-description" href="https://inlovewithaghost.bandcamp.com/album/lets-go" target="_blank">
      <h2 class="ht">Botol Bening</h2>
      <p class="des">botol minum berwarna bening</p>
    </a>
  </li>
  
  <li class="card">
    <a class="card-image" href="https://vulfpeck.bandcamp.com/album/the-beautiful-game" target="_blank" style="background-image: url(asset/plastik3.jpg);" data-image-full="asset/plastik3.jpg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/beautiful-game-100.jpg" alt="The Beautiful Game" />
    </a>
    <a class="card-description" href="https://vulfpeck.bandcamp.com/album/the-beautiful-game" target="_blank">
      <h2 class="ht">Botol Berwarna</h2>
      <p class="des">botol minum berwarna berbagai merk</p>
    </a>
  </li>
  
  <li class="card">
    <a class="card-image" href="https://convergecult.bandcamp.com/album/jane-doe" target="_blank" style="background-image: url(asset/plastik4.jpeg);" data-image-full="asset/plastik4.jpeg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/jane-doe-100.jpg" alt="Jane Doe" />
    </a>
    <a class="card-description" href="https://convergecult.bandcamp.com/album/jane-doe" target="_blank">
      <h2 class="ht">Tutup Galon</h2>
      <p class="des">tutup galon dari berbagai merk</p>
    </a>
  </li>
</ul>
<br>
<ul class="card-list">
  
  <li class="card">
    <a class="card-image" href="https://michellezauner.bandcamp.com/album/psychopomp-2" target="_blank" style="background-image: url(asset/plastik5.jpeg);" data-image-full="asset/plastik5.jpeg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/psychopomp-100.jpg" alt="Psychopomp" />
    </a>
    <a class="card-description" href="https://michellezauner.bandcamp.com/album/psychopomp-2" target="_blank">
      <h2 class="ht">Tutup Botol</h2>
      <p class="des">tutup botol dari berbagai merk</p>
    </a>
  </li>
  
  <li class="card">
    <a class="card-image" href="https://inlovewithaghost.bandcamp.com/album/lets-go" target="_blank" style="background-image: url(asset/plastik6.jpeg);" data-image-full="asset/plastik6.jpeg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/lets-go-100.jpg" alt="let's go" />
    </a>
    <a class="card-description" href="https://inlovewithaghost.bandcamp.com/album/lets-go" target="_blank">
      <h2 class="ht">Plastik Bening</h2>
      <p class="des">semua kantong plastik bening</p>
    </a>
  </li>
  
  <li class="card">
    <a class="card-image" href="https://vulfpeck.bandcamp.com/album/the-beautiful-game" target="_blank" style="background-image: url(asset/plastik7.jpg);" data-image-full="asset/plastik7.jpg">
      <img src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/310408/beautiful-game-100.jpg" alt="The Beautiful Game" />
    </a>
    <a class="card-description" href="https://vulfpeck.bandcamp.com/album/the-beautiful-game" target="_blank">
      <h2 class="ht">Plastik Berwarna</h2>
      <p class="des">semua kantong plastik berwarna</p>
    </a>
  </li>
</ul>

</div>

<!-- bawah--> 
<div class="d-flex align-items-center justify-content-center flex-column "  style="height: 120vh; width: auto; font-size:x-large; background-image: url(../bg.jpg); background-size:cover;
" >
    <h1 class="animate__animated animate__fadeInDown" style="font-family: 'Acme', sans-serif;">NABUNG <span style="color: #9dcd5b">SAMPAH</span> BISA JADI <span style="color: #9dcd5b">RUPIAH</span> </h1>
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
<!----------------------------------------------------------------------------------------->
        <!--------------------------------------FOOTER--------------------------------------------->
        <!----------------------------------------------------------------------------------------->

        <footer class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-6">
            <h6>About</h6>
            <p class="text-justify"><i>BANK SAMPAH </i>merupakan tempat dimana anda bisa menjual barang atau sampah dengan harga yang menguntungkan.</p>
          </div>

          <div class="col-xs-6 col-md-3">
            <h6>Categories</h6>
            <ul class="footer-links">
              <li><a href="http://scanfcode.com/category/c-language/">Leaderboard</a></li>
              <li><a href="http://scanfcode.com/category/front-end-development/">Berita</a></li>
              <li><a href="http://scanfcode.com/category/back-end-development/">Tentang Kami</a></li>
              <li><a href="http://scanfcode.com/category/java-programming-language/">Jual sampah</a></li>
              <li><a href="http://scanfcode.com/category/android/">Daftar Harga Sampah</a></li>
            </ul>
          </div>

          <div class="col-xs-6 col-md-3">
            <h6>Quick Links</h6>
            <ul class="footer-links">
              <li><a href="#">About Us</a></li>
              <li><a href="#">Contact Us</a></li>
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
            <p class="copyright-text">Copyright &copy; 2017 All Rights Reserved by Bank sampah
            </p>
          </div>

          <div class="col-md-4 col-sm-6 col-xs-12">
            <ul class="social-icons">
              <li><a class="facebook" href="#"><i class="fa fa-facebook"></i></a></li>
              <li><a class="twitter" href="#"><i class="fa fa-twitter"></i></a></li>
              <li><a class="dribbble" href="#"><i class="fa fa-dribbble"></i></a></li>
              <li><a class="linkedin" href="#"><i class="fa fa-linkedin"></i></a></li>   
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

</body>
</html>