<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <title>tanda bukti penarikan</title>
</head>
<body>
    <?php
        include "koneksi.php";
        session_start();
        $id_users = $_SESSION['id_users'];
        $username = $_SESSION['username'];

        $query2 = "SELECT users.id_users, users.username, setor.Tanggal, 
        SUM(setor.jumlah_sampah * sampah.harga_sampah) AS tabungan
        FROM setor
        INNER JOIN users ON  setor.id_users=users.id_users
        INNER JOIN sampah ON setor.id_sampah=sampah.id_sampah
        WHERE setor.id_users='1' AND setor.flag_tarik='1' AND setor.Tanggal='2023-09-01 11:04:21.72913'
        GROUP BY setor.id_users; ";
        $sql2=mysqli_query($koneksi, $query2) or die (mysqli_error($koneksi));
    ?>
    <div class="container">
        <center><h2 class="">DETAILS PENARIKAN</h2>
                <p><i>PT.SAMBO (SAMPAH BRO)</i></p>
        </center>
        <hr>
        <div class="row">
            <h5 class="mx-3 col-sm-5">nama</h5>
            <h5 class="col-sm-5">: saya</h5>
        </div>
        <div class="row">
            <h5 class="mx-3 col-sm-5">No.Rekening</h5>
            <h5 class="col-sm-5">: 0212-2121</h5>
        </div>
        <div class="row">
            <h5 class="mx-3 col-sm-5">Jenis Bank</h5>
            <h5 class="col-sm-5">: BRI</h5>
        </div>
        <div class="row">
            <h5 class="mx-3 col-sm-5">Nominal</h5>
            <h5 class="col-sm-5">: IDR. 20.000</h5>
        </div>
        <div class="row">
            <h5 class="mx-3 col-sm-5">Tanggal</h5>
            <h5 class="col-sm-5">: 17 agustus 2023</h5>
        </div>
        <div class="d-flex mb-3">
            <div class="me-auto p-2">
                <p class="m-0 pt-5 text-center">BANK SAMPAH</p>
                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Tanda_tangan_bapak.png" width="100px" height="auto" alt="ttd">
                <p class="m-0 text-center">Bambang Ngawi</p>
                <hr class="m-0 p-0 text-center">
                <p class="text-center">Pimpinan</p>
            </div>
            <div class="p-2">
            <p class="m-0 pt-5 text-center">BANK BRI</p>
                <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Tanda_tangan_bapak.png" width="100px" height="auto" alt="ttd">
                <p class="m-0 text-center">Adi Sucipto</p>
                <hr class="m-0 p-0 text-center">
                <p class="text-center">Sekertaris</p>
            </div>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>