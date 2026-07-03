<?php
    include "../koneksi.php";

    session_start();
    $id_users = $_SESSION['id_users'];
    $username = $_SESSION['username'];


    $query = "SELECT * FROM sampah;";
    $sql = mysqli_query($koneksi, $query );
    $no = 0;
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
    <link rel="stylesheet" href="./css/sampah.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="../logoPer.png" />
  </head>
  <body>



    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="navbar-brand-wrapper d-flex align-items-center">
          <a class="navbar-brand brand-logo" href="dasbor_us.php">
            <img src="../dasboardNash/images/gb-1.png" alt="logo" class="mt-5" width="30%" height="30%" />   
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
            <li class="nav-item nav-category"><span class="nav-link">UI Elements</span></li>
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
                          <i class="icon-people"></i>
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
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">Data Barang</h4>
                      <a href="#" class="text-dark ml-auto mb-3 mb-sm-0"> View all Products</a>
                    </div>


                    <div class="table-responsive border rounded p-1 mb-3">
                    <table border="1" class="table">
    <thead style="text-align: center;;">
        <tr>
            <th class="font-weight-bold">No</th>
            <th class="font-weight-bold">Nama Barang</th>
            <th class="font-weight-bold">harga</th>
            <th class="font-weight-bold">Opsi</th>
        </tr>
    </thead>
    <tbody>

        <?php
        $no=1;
        $sql = "SELECT * FROM sampah";
        $query = mysqli_query($koneksi, $sql);

        while($data = mysqli_fetch_array($query)){
            echo "<tr>";
            

            echo "<td>". $no++.".</td>";
            echo "<td>".$data['nama_sampah']."</td>";
            echo "<td>".number_format($data['harga_sampah'],0,'.','.')."</td>";
            echo "<td><a href='hapus.php?id_sampah=$data[id_sampah]' class='tmbl-hps-edt'><i class='icon-trash menu-icon'></i></a>";
            echo "<a href='edit_sampah.php?id_sampah=$data[id_sampah]' class='tmbl-hps-edt' ><i class='icon-pencil menu-icon'></i></a>";
           ?> <button class="tmbl-hps-edt" data-toggle="modal" data-target="#exampleModalCenter2<?php echo $data['id_sampah']; ?>">Edit</button>          
           <?php echo "</tr>"; ?>
           <div class="modal fade" id="exampleModalCenter2<?php echo $data['id_barang']; ?>" tabindex="1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content modal-body p-0">

      <div class="card">
      <div class="modal-header border-0">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
                  <div class="card-body">
                  <h5 class="modal-titlemb-3 text-center" id="exampleModalLongTitle">EDIT SAMPAH</h5>
                    <form method="POST" action="proses_sampah.php" enctype="multipart/form-data" class="forms-sample">
                        <input type="hidden" class="form-control" name="id_sampah" id="exampleInputUsername1" value="<?php echo $data['id_sampah'] ?>">
                    <div class="form-group">
                        <label for="exampleInputUsername1">Nama Sampah</label>
                        <input type="text" class="form-control" name="nama_sampah" id="exampleInputUsername1" value="<?php echo $data['nama_sampah'] ?>">
                      </div>
                    <div class="form-group">
                        <label for="exampleInputUsername1">Harga Sampah</label>
                        <input type="number" class="form-control" name="harga_sampah" id="exampleInputUsername1" value="<?php echo $data['harga_sampah'] ?>">
                      </div>
                      <button type="submit" class="btn button-63">Simpan Produk</button>
                      <button type="reset" class="btn btn-light">Reset</button>
                    </form>
                  </div>
                </div>
    </div>
  </div>
</div>
           <?php
        }
        ?>

    </tbody>
    </table>
    

  </div>
  <a href="#exampleModalCenter2" data-toggle="modal">coba</a>
  <button class="button-63" data-toggle="modal" data-target="#exampleModalCenter1">Tambah sampah</button>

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
    <script src="path/to/chartjs/dist/chart.umd.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    <!--POOP UP-->
    <div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content modal-body p-0">

      <div class="card">
      <div class="modal-header border-0">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
                  <div class="card-body">
                  <h5 class="modal-titlemb-3 text-center" id="exampleModalLongTitle">TAMBAH SAMPAH</h5>
                    <form method="POST" action="proses_sampah.php" enctype="multipart/form-data" class="forms-sample">
                    <div class="form-group">
                        <label for="exampleInputUsername1">Nama Sampah</label>
                        <input type="text" class="form-control" name="nama_sampah" id="exampleInputUsername1" placeholder="nama sampah">
                      </div>
                    <div class="form-group">
                        <label for="exampleInputUsername1">Harga Sampah</label>
                        <input type="number" class="form-control" name="harga_sampah" id="exampleInputUsername1" placeholder="20.000">
                      </div>
                      <label for="exampleInputUsername1">Satuan</label>
                      <div class="form-group ml-3">
                        <input class="form-check-input" type="radio" name="kategori" id="exampleRadios1" value="kilo" checked>
                        <label class="form-check-label p-0 pt-1" for="exampleRadios1">
                          Kilogram
                        </label>
                      </div>
                        <div class="form-group ml-3">
                        <input class="form-check-input" type="radio" name="kategori" id="exampleRadios1" value="satuan">
                        <label class="form-check-label p-0 pt-1" for="exampleRadios1">
                          satuan
                        </label>
                      </div>
                      <button type="submit" class="btn button-63">Simpan Produk</button>
                      <button type="reset" class="btn btn-light">Reset</button>
                    </form>
                  </div>
                </div>
    </div>
  </div>
</div>



  </body>
</html>