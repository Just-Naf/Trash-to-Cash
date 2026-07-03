<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  type="text/css" href="index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="shortcut icon" href="logoPer.png" />
    <title>BANK SAMPAH</title>
</head>
<body>
<nav class="navbar navbar-expand-lg px-3" style="background-color:#ffffff00;">
  <div class="container-fluid" style="margin: 0px 150px;">
  <a href="index.php">
    <img src="gb-1.png" width="80px" class="mt-3"/>
  </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
      <span class="navbar-text"><a href="index.php" class="btn_login">
       Kembali</a>
      </span>
  </div>
</nav>

    <div class="container">
        <form method="POST" action="proses_report.php">
            <div class="form row">
                <div class="col-md-6">
                <label class="pt-3">Nama</label>
                <input type="text" name="pelapor" class="form-control" required>
                </div>
                <div class="col-md-6">
                <label class="pt-3">No.Phone</label>
                <input type="number" name="no_phone" class="form-control" required>
                </div>
            </div>
            <div class="col">
                <label class="pt-3">Email Anda</label>
                <input type="email" name="email" class="form-control" required>
                </div>
            <div class="col">
                <label class="pt-3">Pesan</label>
                <textarea name="isi" cols="30" rows="5" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success mt-3">Kirim</button>
            <button type="reset" class="btn btn-danger mt-3">reset</button>
        </form>
    </div>
</body>
</html>