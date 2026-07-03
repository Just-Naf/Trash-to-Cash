<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

include("../koneksi.php");

session_start();
$id_users = $_SESSION['id_users'];
$username = $_SESSION['username'];


if( isset($_GET['id_setor']) ){

    // ambil id dari query string
    $id_setor = $_GET['id_setor'];

    // buat query hapus
    $sql = "UPDATE setor SET flag_tarik ='1' WHERE flag_tarik='0' AND setor.id_users='$_SESSION[id_users]';";
    $query = mysqli_query($koneksi, $sql);

    // apakah query hapus berhasil?
    if( $query ){
        ?>
        <script language="JavaScript">
                  setTimeout(function () {
                    Swal.fire({
  icon: 'success',
  title: 'Selamat anda terah menarik saldo anda',
  showConfirmButton: false,
  timer: 800
})
                  } ,1);
                  window.setTimeout(function(){
                    window.location.replace('saldo.php');
                  } ,800);
              </script> 
              <?php
    } else {
        die("gagal tarik...");
    }

} else {
    die("akses dilarang...");
}

?>
