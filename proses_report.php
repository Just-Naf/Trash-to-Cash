<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php 
// koneksi database
include 'koneksi.php';
 
// menangkap data yang di kirim dari form
$pelapor = $_POST['pelapor'];
$no_phone = $_POST['no_phone'];
$email = $_POST['email'];
$isi = $_POST['isi'];
$tgl_report =  date("Y-m-d H:i:s");
 
// menginput data ke database
mysqli_query($koneksi,"INSERT INTO report values('','$pelapor','$no_phone','$email','$isi','$tgl_report')");
 
    ?>
    <script language="JavaScript">
              setTimeout(function () {
                Swal.fire({
  icon: 'success',
  title: 'Oops...',
  text: 'Something went wrong!',
  footer: '<a href="help.php">apakah masih ada yang bisa dibantu?</a>',
})
              } ,1);
              window.setTimeout(function(){
                window.location.replace('index.php');
              } ,3000);
          </script> 
