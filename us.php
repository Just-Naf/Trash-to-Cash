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
    <script src="https://kit.fontawesome.com/5ee07d89ce.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Saira:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet"  type="text/css" href="index.css">
    <link href="../css/styles.css" rel="stylesheet" />
    <link href="css/card.css" rel="stylesheet" />

    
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
        
        <!-------------------------------------------------------------------------------------------->
        <!------------------------------------ABOUT----US--------------------------------------------->
        <!-------------------------------------------------------------------------------------------->
        <section class="sectionUs" id="visi">
            <div class="container px-5">
                <div class="row gx-5 align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <div class="fadeup_gam pl- pt-0">
                            <img class="img-fluid dutaSamUs" style="width:500em; border-radius: 20px 20px 20px 300px;" src="https://imgx.sonora.id/crop/0x0:0x0/700x465/photo/2023/07/11/istockphoto-1396284932-170667aj-20230711013820.jpg" alt="..." />
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="p-1">
                            <div class="kami">
                            <h2 class="judul fadeup">Visi Kami Ciptakan Lingkungan Sehat</h2>
                            <p class="vk2 fadeup">Sistem Bank Sampah Digital mendorong partisipasi aktif untuk memilah dan menabung sampah dengan bertujuan untuk membuat masyarakat lebih berdaya, lingkungan lebih lestari dan membangun budaya gotong royong antar masyarakat</p>
                            </div>
                            <div class="div2">
 
                          </div>
                          <div class="boutUs fadeup" style=" position:relative; left: 700px;">
   <a href="index.php" class="tenKam">
       <span class="bulet" aria-hidden="true">
           <span class="tanda panah"></span>
        </span>
        <h6 class="button-text">kembali</h6>
    </a>
  </div>
</div>
</div>
</div>
</section>
<!------------------------------------------------------------------------------------------->
<!------------------------------------program us--------------------------------------------->
<!------------------------------------------------------------------------------------------->


<section class="sectionCr">
  <div class="containerCr flow-content">
    <p class="awl">Layanan</p>
    <h2 class="section-title">program kami</h2>
    <ul role="list" class="grid">
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
            <div class="card__img mx-auto">
          <i class="fa-solid fa-building-columns fa-3x" style="color: #9dcd5b; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">Bank Sampah</p>
              <p class="card__position">Pembangunan Cabang</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name">Bank Sampah</p>
            <q>Pembangunan cabang di setiap RT yang agar mengurangi jumlah sampah yang berserakah.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
           <div class="card__img mx-auto">
           <i class="fa-solid fa-book-open fa-3x" style="color: #2664cf; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">Edukasi</p>
              <p class="card__position">Training Center</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name">Edukasi</p>
            <q>Training center, pelatihan, serta pendampingan pengeolaan sampah, pemiahan sampah, dan pelatihan keterampilan.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
           <div class="card__img mx-auto">
           <i class="fa-solid fa-hand-holding-dollar fa-3x" style="color: #ffd700; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">Sedekah</p>
              <p class="card__position">Sedekah Hasil Penjualan</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name">Sedekah</p>
            <q>Menyisihkan sebagian hasil penjualan dan memberikannya untuk beasiswa anak yatim, sembako untuk yang membutuhkan, dan listrik pada rumah ibadah.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
           <div class="card__img mx-auto">
           <i class="fa-brands fa-shopify fa-3x" style="color: #FF8C00; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">SamBAt</p>
              <p class="card__position">SamBO Mart</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name">SamBAt</p>
            <q>Sabagai marketplace nasabah SamBO untuk membeli maupun menjual sesuatu.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
           <div class="card__img mx-auto">
           <i class="fa-solid fa-hands-holding-circle fa-3x" style="color: #228622; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">S.A.E.P.</p>
              <p class="card__position">Save All Earth Population</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name">S.A.E.P.</p>
            <q>Program ajakan untuk melestarikan lingkungan dan menjaga ekosistem agar menyelamatkan seluruh populasi di bumi.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
      <li>
        <article class="card" data-visible="false">
          <div class="card__front flow-content">
           <div class="card__img mx-auto">
           <i class="fa-solid fa-shop fa-3x" style="color: #dc143c; position:relative; top: 13px;"></i>
          </div>
            <div class="flow-content" data-spacing="sm">
              <p class="card__name">EOE</p>
              <p class="card__position">Project Manager</p>
            </div>
          </div>
          <div class="card__back flow-content">
            <p class="card__name"> EOE</p>
            <q>Success is a team effort, and I'm proud to be part of this incredible team.</q>
          </div>
          <footer class="card__footer">
            <button data-card-controller class="card__toggle">
              <i class="fa-solid fa-plus card__toggle-icon"></i>
            </button>
          </footer>
        </article>
      </li>   
    </ul>
  </div>
</section>


<!------------------------------------------------------------------------------------------->
<!------------------------------------TAMPL AKHR--------------------------------------------->
<!------------------------------------------------------------------------------------------->

<div class="d-flex align-items-center justify-content-center flex-column "  style="height: 120vh; width: auto; font-size:x-large; background-image: url(bg.jpg); background-size:cover;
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