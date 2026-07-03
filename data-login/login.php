<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Acme&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="../gb-1.png" />
 
    <title>LOGIN</title>
</head>
<body>
<div class="login-container">
  <form action="proses_login.php?op=in" method="POST" class="login-form">
    <div class="login-form-inner">
      <h1 style="font-family: 'Acme', sans-serif;">Login</h1>
      <p class="body-text">Untuk melanjutkan anda harus login!!</p>


      <div class="sign-in-seperator">
        <span>Masuk menggunakan Username</span>
      </div>

      <div class="login-form-group">
        <label for="username">Username <span class="required-star">*</span></label>
        <input type="text" placeholder="Username Anda" id="username" name="username">
      </div>
      <div class="login-form-group">
        <label for="pwd">Password <span class="required-star">*</span></label>
        <input autocomplete="off" type="password" name="password" placeholder="Minimum 8 characters" id="pwd">
      </div>
            <div class="register-div">Tidak bisa login? <a href="register.php" class="link create-account" -link>Buat akun ?</a></div>
  
       <button name="submit" class="rounded-button login-cta">Login</button>
  </div>

  </form>

</div>


    </body>
    </html>
