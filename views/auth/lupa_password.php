<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Lupa Password</title>
  <link rel="stylesheet" href="adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="adminlte/dist/css/adminlte.min.css">
  <style>.btn-brown { background-color: #8B4513 !important; color: white !important; }</style>
</head>
<body class="hold-transition login-page bg-lightblue">
<div class="login-box">
  <div class="card card-outline card-warning">
    <div class="card-body">
      <p class="login-box-msg">Masukkan email Anda untuk menerima link reset password baru.</p>
      <form action="index.php?aksi=proses_reset" method="post">
        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Alamat Email" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-brown btn-block">Kirim Link Reset</button>
          </div>
        </div>
      </form>
      <p class="mt-3 mb-1"><a href="index.php?aksi=login">Kembali ke Login</a></p>
    </div>
  </div>
</div>
</body>
</html>