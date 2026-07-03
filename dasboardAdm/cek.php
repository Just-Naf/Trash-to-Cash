<?php
    include "../koneksi.php";

    session_start();
    $id_users = $_SESSION['id_users'];
    $username = $_SESSION['username'];


    $query = "SELECT * FROM report
              ORDER BY tgl_report DESC;";
    $sql = mysqli_query($koneksi, $query );

    
    


?>
<div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">REPORT USER</h4>
                    </div>
                    <div class="d-flex flex-wrap m-3">
                    <?php
                        while ($data2 = mysqli_fetch_array($sql)){
                    ?>
                    <div class="card shadow m-3" style="width: 18rem;">
                      <div class="card-body">
                        <h5 class="card-title"><?=$data2['pelapor']?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?=$data2['email']?></h6>
                        <h6 class="card-subtitle mb-2 text-muted">No. <?=$data2['no_phone']?></h6>
                        <p class="card-text"><?=$data2['isi']?></p>
                    </div>
                    </div>
                    

                    <?php
                    }
                    ?>