<?php
     include "../koneksi.php";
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
    <script src="https://kit.fontawesome.com/5ee07d89ce.js" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Saira:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css"/>
    <link rel="stylesheet"  type="text/css" href="../index.css">
    <link href="css/styles.css" rel="stylesheet"/>
    <link href="benf.css"type="text/css" rel="stylesheet"/>
    <link href="../css/card.css" rel="stylesheet" />

    
    <title>BANK SAMPAH</title>

</head>
<body>
        <!----------------------------------------------------------------------------------------->
        <!--------------------------------------NAVBAR--------------------------------------------->
        <!----------------------------------------------------------------------------------------->

        <nav class="navbar navbar-expand-lg px-3" style="background-color:#ffffff00;">
          <div class="container-fluid" style="margin: 0px 150px;">
          <a href="index.php">
            <img src="../logoPer.png" width="150px" class="pt-3"/>
          </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
                <div>
                <li><a style="position: absolute; top: 40px; left: 430px" class="btn nv" href="#visi">visi & misi</a></li>
                <li><a style="position: absolute; top: 40px; left: 580px" class="btn nv" href="#leaderboard">leaderboard</a></li>
                <li><a style="position: absolute; top: 40px; left: 730px" class="btn nv" href="#hotline">hotline</a></li>
                <li><a style="position: absolute; top: 40px; left: 880px" class="btn nv" href="data_harga.php">data sampah</a></li>
                <li><a style="position: absolute; top: 80px; left: 880px" class="btn nv" href="us.php">tentang kami</a></li>
                <li><a style="position: absolute; top: 80px; left: 430px" class="btn nv" href="maintenence.php">help</a></li>
                <li><a style="position: absolute; top: 80px; left: 580px" class="btn nv" href="maintenence.php">statistik</a></li>
                <li><a style="position: absolute; top: 80px; left: 730px" class="btn nv" href="maintenence.php">benefit</a></li>
                <li class="nav-item dropdown nv" style="position: absolute; top: 40px; left: 1030px">
                <a class="btn nav-link dropdown-toggle" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                  Jenis Sampah
                </a>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                  <li><a class="dropdown-item" href="sampah/plastik.php">Sampah Plastik</a></li>
                  <li><a class="dropdown-item" href="sampah/logam.php">Sampah Logam</a></li>
                  <li><a class="dropdown-item" href="sampah/kertas.php">Sampah Kertas</a></li>
                </ul>
              </li>
              </div>
              </ul>
              <span class="navbar-text"><a href="./data-login/login.php" class="btn_login">
               LOGIN</a>
              </span>
            </div>
          </div>
        </nav>
        
        <!-------------------------------------------------------------------------------------------->
        <!------------------------------------SliderUtama--------------------------------------------->
        <!-------------------------------------------------------------------------------------------->
       <div class="container container-slider">
        <div class="slide-container active">
          <div class="slide">
            <div class="content">
              <h3 class="sl">BUDI ANGGORO</h3>
              <p class="sla">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum nulla iusto qui sequi eius nesciunt sapiente dolorum voluptates omnis? Consequuntur nobis reprehenderit impedit voluptatum alias soluta cupiditate, veritatis ab beatae corrupti magni voluptate corporis iste.</p>
              <a href="../data-login/login.php" class="button">ikut</a>
            </div>
            <div class="image">
            <img src="../avatar-admin.png" alt="">
            </div>
          </div>
        </div>
        <div class="slide-container">
          <div class="slide">
            <div class="content">
              <h3 class="sl">DEWI SRIKANDI</h3>
              <p class="sla">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum nulla iusto qui sequi eius nesciunt sapiente dolorum voluptates omnis? Consequuntur nobis reprehenderit impedit voluptatum alias soluta cupiditate, veritatis ab beatae corrupti magni voluptate corporis iste.</p>
              <a href="../data-login/login.php" class="button">ikut</a>
            </div>
            <div class="image">
            <img src="orang2.png" alt="">
            </div>
          </div>
        </div>
        <div class="slide-container">
          <div class="slide">
            <div class="content">
              <h3 class="sl">MAMAT NIKITA</h3>
              <p class="sla">Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum nulla iusto qui sequi eius nesciunt sapiente dolorum voluptates omnis? Consequuntur nobis reprehenderit impedit voluptatum alias soluta cupiditate, veritatis ab beatae corrupti magni voluptate corporis iste.</p>
              <a href="../data-login/login.php" class="button">ikut</a>
            </div>
            <div class="image">
            <img src="../avatar-admin.png" alt="">
            </div>
          </div>
        </div>

        <div id="prev" onclick=" prev()">  </div>
        <div id="next" onclick=" next()"> > </div>


       </div>
       <script src="benn.js"></script>
<!------------------------------------------------------------------------------------------->
<!------------------------------------TAMPL AKHR--------------------------------------------->
<!------------------------------------------------------------------------------------------->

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
                <p class="text-justify">BANK SAMPAH merupakan tempat dimana anda bisa menjual barang atau sampah dengan harga yang menguntungkan. Ayo jaga bumi ini dari limbah sampah!!</p>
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
            <ul class="social-icons" >
              <li><a class="facebook" style="text-decoration:none;" href="#"><i class="icon-social-facebook"></i></a></li>
              <li><a class="twitter" style="text-decoration:none;" href="#"><i class=" icon-social-twitter"></i></a></li>
              <li><a class="dribbble" style="text-decoration:none;" href="#"><i class="icon-social-dribbble"></i></a></li>
              <li><a class="linkedin" style="text-decoration:none;" href="#"><i class=" icon-social-linkedin"></i></a></li>   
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
  <script>

// Inspiration -  Frontend Mentor
// https://www.frontendmentor.io/challenges/myteam-multipage-website-mxlEauvW
const cardControllers = document.querySelectorAll("[data-card-controller]");

cardControllers.forEach(controller => {
  controller.addEventListener("click", (e) => {
    const card = e.currentTarget.parentElement.parentElement;
    const isVisible = card.dataset.visible;

    if (isVisible === "false") {
      card.setAttribute("data-visible", true);
    } else {
      card.setAttribute("data-visible", false);
    }
  })
})

  </script>

</body>
</html>