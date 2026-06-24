<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Sistem Toko Maulida</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="adminlte/dist/css/adminlte.min.css">
  
  <style>
    body {
        background-color: #87CEEB !important; /* Soft Sky Blue */
    }
    .login-box {
        width: 360px;
        margin: 7% auto;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.19);
    }
    .btn-brown {
        background-color: #A0522D !important;
        color: white !important;
        border-radius: 8px;
    }
    .btn-brown:hover {
        background-color: #8B4513 !important;
    }
    /* Tulisan diatur warnanya soft blue dan lebih tebal (bold) */
    .login-logo b {
        color: #87CEEB !important;
        font-weight: 800 !important;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  
  <div class="card">
    <div class="card-body login-card-body" style="border-radius: 15px;">
      
      <div class="login-logo" style="font-size: 1.5rem; margin-bottom: 20px;">
        <a href="#"><b>Sistem Toko Maulida</b></a>
      </div>

      <p class="login-box-msg">Silakan masuk untuk memulai sesi</p>

      <form action="index.php?aksi=proses_login" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-brown btn-block">Masuk</button>
          </div>
        </div>
      </form>

      <p class="mb-1 mt-3 text-center">
        <a href="index.php?aksi=lupa_password">Lupa Password?</a>
      </p>
    </div>
  </div>
</div>

<script src="adminlte/plugins/jquery/jquery.min.js"></script>
<script src="adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="adminlte/dist/js/adminlte.min.js"></script>
</body>
</html>