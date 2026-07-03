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
        include "../koneksi.php";
        session_start();
        $id_users = $_SESSION['id_users'];
        $username = $_SESSION['username'];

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
            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-start mb-4">
                      <h4 class="card-title mb-sm-0">Riwayat Penarikan</h4>
                    </div>
                    <p class="">Nama Pengguna : <?= $_SESSION['username']; ?></p>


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
    <script>window.print();</script>
</body>
</html>