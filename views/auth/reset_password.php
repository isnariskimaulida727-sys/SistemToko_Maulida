<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password | Sistem Toko</title>
  <link rel="stylesheet" href="adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="adminlte/dist/css/adminlte.min.css">
  <style> body { background-color: #87CEEB !important; } </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center"><h3><b>Buat</b> Sandi Baru</h3></div>
    <div class="card-body">
      <form action="index.php?aksi=proses_reset_password" method="post">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token']); ?>">
        
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Sandi baru" required>
          <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Simpan sandi</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>