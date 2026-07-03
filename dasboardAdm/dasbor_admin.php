<?php
    include "../koneksi.php";

    session_start();
    $id_users = $_SESSION['id_users'];
    $username = $_SESSION['username'];


    $no=1;
    $query = "SELECT setor.id_users, users.username, setor.jumlah_sampah, setor.Tanggal,  
    sampah.harga_sampah, 
    sampah.nama_sampah, 
    SUM(setor.jumlah_sampah) * sampah.harga_sampah AS harga_total 
    FROM setor 
    INNER JOIN users ON  setor.id_users=users.id_users
    INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
    GROUP BY setor.id_setor
    ORDER BY setor.Tanggal DESC;";
    $sql=mysqli_query($koneksi, $query) or die (mysqli_error($koneksi));
    //$sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
    //$t = mysqli_fetch_array($sql);
    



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
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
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
          <a class="navbar-brand brand-logo" href="dasbor_admin.php">
            <h1 class="dpn"><span class="adm" style="color: #9dcd5b">Sam</span><span class="adm" style="color: #503524">BO</span></h1>   
          </a>
          <a class="navbar-brand brand-logo-mini" href="dasbor_admin.php"><img src="../LogoPer.png" alt="logo" /></a>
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
                <img class="img-xs rounded-circle ml-2" src="avatar-admin.png" alt="Profile image"> <?php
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
                  <img class="img-xs rounded-circle" src="avatar-admin.png" alt="profile image">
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
              <a class="nav-link" href="dasbor_admin.php">
                <span class="menu-title">Dashboard</span>
                <i class="icon-screen-desktop menu-icon"></i>
              </a>
            </li>
            <li class="nav-item nav-category"><span class="nav-link">Menu</span></li>
            <li class="nav-item">
              <a class="nav-link" href="nasabah.php">
                <span class="menu-title">Data Nasabah</span>
                <i class="icon-people menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="dtsampah_admin.php">
                <span class="menu-title">Data Sampah</span>
                <i class="icon-notebook menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="user_report.php">
                <span class="menu-title">Report</span>
                <i class="icon-info menu-icon"></i>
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
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="d-sm-flex align-items-baseline report-summary-header">
                          <h5 class="font-weight-semibold">INFO USER</h5> <span class="ml-auto">Updated Report</span> <button class="btn btn-icons border-0 p-2"><i class="icon-refresh"></i></button>
                        </div>
                      </div>
                    </div>
                    <div class="row report-inner-cards-wrapper">
                      <div class=" col-md -6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">SALDO MEMBER</span>
                          <?php 
            include "../koneksi.php";
            $no=1;
            $query2 = "SELECT users.id_users, users.username, setor.id_setor, 
            SUM(setor.jumlah_sampah)  AS jumlah_total_sam, 
            SUM(setor.jumlah_sampah * sampah.harga_sampah) AS tabungan
            FROM setor
            INNER JOIN users ON  setor.id_users=users.id_users
            INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
            WHERE flag_tarik='0';";
            $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
            //$t = mysqli_fetch_array($sql);
            while ($data2 = mysqli_fetch_array($sql2))
            //var_dump($t['username']);
            //while ($data2 = mysqli_fetch_array($sql2)) 
            { //$total = $data['harga_sampah'] + $data['harga_total'];
             ?>

              <h4>Rp.<?=number_format($data2['tabungan'], 0, '.', '.')?></h4>

            <?php

            }
        ?>
                          <span class="report-count"> 2 Reports</span>
                        </div>
                        <div class="inner-card-icon bg-success">
                        <i class="icon-credit-card"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">SALDO MEMBER</span>
                          <?php 
            include "../koneksi.php";
            $no=1;
            $query2 = "SELECT users.id_users, users.username, setor.id_setor,
            SUM(setor.jumlah_sampah) AS juml_sampah, 
            SUM(setor.jumlah_sampah)  AS jumlah_total_sam, 
            SUM(setor.jumlah_sampah * sampah.harga_sampah) AS tabungan
            FROM setor
            INNER JOIN users ON  setor.id_users=users.id_users
            INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah;";
            $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
            while ($data2 = mysqli_fetch_array($sql2))
            { 
             ?>

              <h4>Rp.<?=number_format($data2['tabungan'], 0, '.', '.')?></h4>

                         <span class="report-count"> 3 Reports</span>
                        </div>
                        <div class="inner-card-icon bg-warning">
                          <i class="icon-briefcase"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">SAMPAH MASUK</span>
                          <h4><?=number_format($data2['juml_sampah'], 0, ',', ',')?></h4>
                          <span class="report-count"> 5 Reports</span>
                        </div>
                        <?php

}
?>                           <?php 
include "../koneksi.php";
$no=1;
$query2 = "SELECT COUNT(id_users) AS total_user
FROM users
WHERE level='';";
$sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
while ($data2 = mysqli_fetch_array($sql2))
{ 
 ?>
                        <div class="inner-card-icon bg-warning">
                          <i class="icon-credit-card"></i>
                        </div>
                      </div>
                      <div class="col-md-6 col-xl report-inner-card">
                        <div class="inner-card-text">
                          <span class="report-title">TOTAL MEMBER</span>
                          <h4><?=$data2['total_user']?></h4>
                          <span class="report-count"> 9 Reports</span>
                        </div>
                        <div class="inner-card-icon bg-primary">
                          <i class="icon-diamond"></i>
                        </div>
                      </div>
                      <?php
} ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>      
            <div class="row">
              <div class="col-md-4 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Diagram Data Sampah Masuk</h4>
                    <div class="aligner-wrapper">
                      <canvas id="grafik" height="300"></canvas>
                      <div class="wrapper d-flex flex-column justify-content-center absolute absolute-center pt-5">
 <?php 
  $query2 = "SELECT SUM(jumlah_sampah) AS jum_sampah
             FROM setor;";
  $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
  while ($data2 = mysqli_fetch_array($sql2))
{ 
 ?>
                        <h2 class="text-center mb-0 mt-3 font-weight-bold"><?=number_format($data2['jum_sampah'],0,'.',',')?></h2>
<?php }
?>
                        <small class="d-block text-center text-muted  font-weight-semibold mb-0">Total sampah</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-8 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body performane-indicator-card">
                    <div class="d-sm-flex">
                      <h4 class="card-title flex-shrink-1">Diagram Data Sampah Masuk</h4>
                    </div>
                    <canvas id="grafik2" class="ct-chart mt-4"></canvas>
                  </div>
                </div>
              </div>
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body performane-indicator-card">
                    <div class="d-sm-flex">
                      <h4 class="card-title flex-shrink-1">Rekap Penjualan harian</h4>
                    </div>
                    <canvas id="grafik3" class="ct-chart mt-2" height="100px"></canvas>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">Riwayat Penjualan Member</h4>
                      <a href="#" class="text-dark ml-auto mb-3 mb-sm-0"> View all Products</a>
                    </div>


                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th class="font-weight-bold">No</th>
                            <th class="font-weight-bold">id user</th>
                            <th class="font-weight-bold">nama</th>
                            <th class="font-weight-bold">sampah</th>
                            <th class="font-weight-bold">jumlah sampah</th>
                            <th class="font-weight-bold">harga/sampah</th>
                            <th class="font-weight-bold">Total</th>
                            <th class="font-weight-bold">tgl</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php 
                while ($data = mysqli_fetch_array($sql))
            {
             ?>
            <tr>
              <td><?=$no++?>.</td>
              <td><?=$data['id_users']?></td>
              <td><?=$data['username']?></td>
              <td><?=$data['nama_sampah']?></td>
              <td><?=number_format($data['jumlah_sampah'], 0, '.', '.')?></td>
              <td><?=number_format($data['harga_sampah'], 0, '.', '.')?></td>
              <td><?=number_format($data['harga_total'], 0, '.', '.')?></td>
              <td><?=date('d M Y H:i', strtotime($data['Tanggal']));?></td>
            </tr>
                          <?php
            }
        ?>
                        </tbody>
                      </table>

                      <?php
                    
                      ?>

                    </div>
                    <div class="d-flex mt-4 flex-wrap">
                      <nav class="ml-auto">
                        <ul class="pagination separated pagination-success">
                          <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-left"></i></a></li>
                          <li class="page-item active"><a href="#" class="page-link">1</a></li>
                          <li class="page-item"><a href="#" class="page-link">2</a></li>
                          <li class="page-item"><a href="#" class="page-link">3</a></li>
                          <li class="page-item"><a href="#" class="page-link">4</a></li>
                          <li class="page-item"><a href="#" class="page-link"><i class="icon-arrow-right"></i></a></li>
                        </ul>
                      </nav>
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
    <?php
        include '../koneksi.php';
    //Query untuk menampilkan tabel jenis kelamin
        $nama_jk= "";
        $jumlah=null;

        $sql="SELECT sampah.nama_sampah AS nama, 
        SUM(setor.jumlah_sampah) AS juml
        FROM setor
        INNER JOIN sampah ON  setor.id_sampah=sampah.id_sampah
        INNER JOIN users ON  setor.id_users=users.id_users
        GROUP BY sampah.nama_sampah;";

    $hasil=mysqli_query($koneksi,$sql);

    while ($data = mysqli_fetch_array($hasil)) {
        $jk=$data['nama'];
        $nama_jk .= "'$jk'". ", ";

        $jum=$data['juml'];
        $jumlah .= "$jum". ", ";
    }
    //Query untuk menampilkan tabel mahasiswa2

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


    ?>
<script>
    var ctx = document.getElementById('grafik').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'doughnut',

        // The data for our dataset
        data: {
            labels: [<?php echo $nama_jk; ?>],
            datasets: [{
                label:'Data sampah',
                backgroundColor: ['rgba(0, 240, 222, 0.8)', 'rgba(248, 37, 25, 0.8)','rgba(250, 156, 31, 0.8)','rgba(213, 123, 53, 0.8)','rgba(132, 134, 123, 0.8)','rgba(124, 531, 341, 0.8)','rgba(4, 213, 123, 0.8)'],
                data: [<?php echo $jumlah; ?>]
            },
            ]
        },
    })
    var ctx = document.getElementById('grafik2').getContext('2d');
    var chart = new Chart(ctx, {
        // The type of chart we want to create
        type: 'bar',

        // The data for our dataset
        data: {
            labels: [<?php echo $nama_jk; ?>],
            datasets: [{
                label:'Data sampah',
                backgroundColor: ['rgba(0, 240, 222, 0.8)', 'rgba(248, 37, 25, 0.8)','rgba(250, 156, 31, 0.8)','rgba(213, 123, 53, 0.8)','rgba(132, 134, 123, 0.8)','rgba(124, 531, 341, 0.8)','rgba(4, 213, 123, 0.8)'],
                data: [<?php echo $jumlah; ?>]
            },
            ]
        },
    })

    var ctx = document.getElementById('grafik3').getContext('2d');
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

  </body>
</html>