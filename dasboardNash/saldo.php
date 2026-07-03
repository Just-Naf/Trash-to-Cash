<?php
    include "../koneksi.php";

    session_start();
    $id_users = $_SESSION['id_users'];
    $username = $_SESSION['username'];


    $no=1;
    $query2 = "SELECT users.id_users, users.username, setor.id_setor, 
    SUM(setor.jumlah_sampah)  AS jumlah_total_sam, 
    SUM(setor.jumlah_sampah * sampah.harga_sampah) AS tabungan
    FROM setor
    INNER JOIN users ON  setor.id_users=users.id_users
    INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
    WHERE setor.id_users='$_SESSION[id_users]' AND flag_tarik='0';";
    $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
    //$t = mysqli_fetch_array($sql);
    while ($data2 = mysqli_fetch_array($sql2))
    { 

//$tampilPeg=mysqli_query($koneksi, "SELECT * FROM setor WHERE username='$_SESSION[username]'");
//$peg=mysqli_fetch_array($tampilPeg);
//var_dump($peg);

//Query untuk menampilkan tabel jenis kelamin

//Query untuk menampilkan tabel mahasiswa2


?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>BANK SAMPAH</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="sweetalert2.min.js"></script>
    <link rel="stylesheet" href="sweetalert2.min.css">
      


    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="./vendors/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="./vendors/chartist/chartist.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../logoPer.png" />
  </head>
  <body>



    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="navbar-brand-wrapper d-flex align-items-center">
          <a class="navbar-brand brand-logo" href="dasbor_us.php">
            <img src="../dasboardNash/images/gb-1.png" alt="logo" class="" width="30%" height="30%" />   
          </a>
          <a class="navbar-brand brand-logo-mini" href="dasbor_us.php"><img src="../dasboardNash/images/gb-1.png" alt="logo" /></a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center flex-grow-1">
          <h5 class="mb-0 font-weight-medium d-none d-lg-flex">Welcome</h5>
          <ul class="navbar-nav navbar-nav-right ml-auto">
            <form class="search-form d-none d-md-block" action="#">
              <i class="icon-magnifier"></i>
              <input type="search" class="form-control" placeholder="Search Here" title="Search here">
            </form>


            <li class="nav-item dropdown d-none d-xl-inline-flex user-dropdown">
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle ml-2" src="avatar-user.jpg" alt="Profile image"> <?php
                echo "<span class='navbar-text'><b>". $_SESSION['username'] ."</b></span>";?></a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <a href="../data-login/logout.php" class="dropdown-item"><i class="dropdown-item-icon icon-power text-primary"></i>Sign Out</a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="icon-menu"></span>
          </button>
        </div>
      </nav>
            <!-- partial -->
            <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
            <a href="../data-login/logout.php" class="nav-link">
                <div class="profile-image">
                  <img class="img-xs rounded-circle" src="avatar-user.jpg" alt="profile image">
                </div>
                <div class="text-wrapper">
                  <p class="profile-name"><?=$_SESSION['username']?></p>
                  <p class="designation">Logout</p>
                </div>
                <div class="icon-container">
                  <i class="icon-logout"></i>
                </div>
              </a>

            </li>
            <li class="nav-item nav-category">
              <span class="nav-link">Dashboard</span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="dasbor_us.php">
                <span class="menu-title">Dashboard</span>
                <i class="icon-screen-desktop menu-icon"></i>
              </a>
            </li>
            <li class="nav-item nav-category"><span class="nav-link">Menu</span></li>
            <li class="nav-item">
              <a class="nav-link" href="saldo.php">
                <span class="menu-title">Saldo Anda</span>
                <i class="icon-wallet menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="dtsampah.php">
                <span class="menu-title">Data Sampah</span>
                <i class="icon-grid menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="jual_sampah.php">
                <span class="menu-title">Jual Sampah</span>
                <i class="icon-trash menu-icon"></i>
              </a>
            </li>

          </ul>
        </nav>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="row purchace-popup">
              <div class="col-12 stretch-card grid-margin">
                <div class="card card-secondary">

                </div>
              </div>
            </div>     
               
             
            <div class="row">

              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body performane-indicator-card">
                  <div class="d-sm-flex align-items-baseline ">
                          <h4 class="font-weight-medium">SALDO TERSEDIA</h4> 
                          <button class="btn btn-success ml-auto mr-2 border-0 p-2" data-toggle="modal" data-target="#exampleModalCenter">Tarik Dana</i></button>
                          <a href="dasbor_us.php #riwayat-penjualan" class="btn btn-light  border-0 p-2 ">details</i></a> 
                        </div>
                    <div class="d-sm-flex flex-wrap">
                     
                      <div class="table-responsive p-1 d-flex flex-wrap">
                        <h1 class="pr-3 text-secondary font-weight-medium">IDR</h1> <h1 class="font-weight-bold"><?=number_format($data2['tabungan'], 0, '.', '.')?></h1>

            </div>
<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">TARIK SALDO</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Yakin ingin melakukan penarikan ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <?php
             echo "<a href='tarik.php?id_setor=".$data2['id_setor']."' class='tbl-yakin btn btn-success'>Yakin</a>"; ?>
      </div>
    </div>
  </div>
</div>
            <?php
            }
        ?>


                    </div>
                    <div id="performance-indicator-chart" class="ct-chart mt-4"></div>
                  </div>
                </div>
              </div>
            </div>


            <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <div class="row income-expense-summary-chart-text">
                      <div class="col-xl-4">
                        <h5>Data Saldo</h5>
                        <p class="small text-muted">Berikut adalah data saldo anda, anda bisa melihat berapa banyak saldo yang pernah anda tarik dan berapa banyak saldo yang pernah masuk ke akun anda.</p>
                      </div>
                      <div class=" col-md-3 col-xl-2">
                        <p class="income-expense-summary-chart-legend"> <span style="border-color: #6469df"></span> Saldo Ditarik </p>
                        <?php
                           $query2 = "SELECT users.id_users, users.username, setor.id_setor, 
                           SUM(setor.jumlah_sampah * sampah.harga_sampah) AS di_tarik
                           FROM setor
                           INNER JOIN users ON  setor.id_users=users.id_users
                           INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
                           WHERE setor.id_users='$_SESSION[id_users]' AND flag_tarik='1'";
                           $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
                           $data2 = mysqli_fetch_array($sql2)
                        ?>
                        <h3>IDR <?=number_format($data2['di_tarik'],0,'.','.')?></h3>
                      </div>
                      <div class="col-md-3 col-xl-2">
                        <p class="income-expense-summary-chart-legend"> <span style="border-color: #37ca32"></span> Saldo Masuk </p>
                        <?php
                           $query2 = "SELECT users.id_users, users.username, setor.id_setor, 
                           SUM(setor.jumlah_sampah * sampah.harga_sampah) AS saldo_masuk
                           FROM setor
                           INNER JOIN users ON  setor.id_users=users.id_users
                           INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
                           WHERE setor.id_users='$_SESSION[id_users]'";
                           $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
                           $data2 = mysqli_fetch_array($sql2)
                        ?>
                        <h3>IDR <?=number_format($data2['saldo_masuk'],0,'.','.')?></h3>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-start mb-4">
                      <h4 class="card-title mb-sm-0">Riwayat Penarikan</h4>
                      <a href="cetak.php" target="_blank" class='btn btn-dark btn-icon-text ml-auto'><i class='icon-printer btn-icon-prepend'></i>download</a>
                    </div>


                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th class="font-weight-bold">No</th>
                            <th class="font-weight-bold">Nominal saldo ditarik</th>
                            <th class="font-weight-bold">Tanggal</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php 
    $no=1;
    $query2 = "SELECT users.id_users, users.username, setor.Tanggal, 
    SUM(setor.jumlah_sampah * sampah.harga_sampah) AS tabungan
    FROM setor
    INNER JOIN users ON  setor.id_users=users.id_users
    INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
    WHERE setor.id_users='$_SESSION[id_users]' AND setor.flag_tarik='1'
    GROUP BY setor.id_users, setor.Tanggal
    ORDER BY Tanggal DESC;";
    $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
    while ($data2 = mysqli_fetch_array($sql2))
    { 
      ?>
            <tr>
              <td><?=$no++?>.</td>
              <td><?=number_format($data2['tabungan'], 0, '.', '.')?></td>
              <td><?=date('d M Y H:i', strtotime($data2['Tanggal']));?></td>
            </tr>
                          <?php
            }
        ?>
                        </tbody>
                      </table>

                      <?php
                    
                      ?>

                    </div>
                  </div>
                </div>
              </div>
            </div>


          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="./vendors/chart.js/Chart.min.js"></script>
    <script src="./vendors/moment/moment.min.js"></script>
    <script src="./vendors/daterangepicker/daterangepicker.js"></script>
    <script src="./vendors/chartist/chartist.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="js/off-canvas.js"></script>
    <script src="js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="./js/dashboard.js"></script>
    <!-- End custom js for this page -->
    <script>
    var ctx = document.getElementById('grafik').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'doughnut',

        // The data for our dataset
        data: {
            labels: [<?php echo $nama_sm; ?>],
            datasets: [{
                label:'Data Sampah',
                backgroundColor: ['rgba(225, 0, 0, 0.5)', 'rgb( 0, 0, 252, 0.5)','rgb(255, 105, 180, 0.5)'],
                borderColor: ['rgb(255, 99, 132)'],
                data: [<?php echo $jumlah; ?>]
            },
            ]
        },
    })
    </script>
  </body>