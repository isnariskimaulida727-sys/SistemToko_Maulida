<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Toko MAULIDA</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <link rel="stylesheet" href="adminlte/dist/css/adminlte.min.css">
  
  <style>
    /* Styling agar sidebar terlihat profesional */
    .brand-link { background-color: #343a40 !important; border-bottom: 1px solid #4b545c !important; text-align: center; }
    .nav-sidebar .nav-link { padding: 12px 16px !important; }
    .nav-icon { width: 30px !important; text-align: center; }
  </style>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php?aksi=dashboard" class="brand-link">
      <span class="brand-text font-weight-bold">SISTEM TOKO MAULIDA</span>
    </a>

    <div class="sidebar">
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          
          <li class="nav-item">
            <a href="index.php?aksi=dashboard" class="nav-link <?= (isset($_GET['aksi']) && $_GET['aksi'] == 'dashboard') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i> <p>Dashboard</p>
            </a>
          </li>

          <li class="nav-item">
            <a href="index.php?aksi=manajemen_barang" class="nav-link <?= (isset($_GET['aksi']) && $_GET['aksi'] == 'manajemen_barang') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-box-open"></i> <p>Manajemen Barang</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="index.php?aksi=kasir" class="nav-link <?= (isset($_GET['aksi']) && $_GET['aksi'] == 'kasir') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-cash-register"></i> <p>Transaksi Kasir</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="index.php?aksi=laporan" class="nav-link <?= (isset($_GET['aksi']) && $_GET['aksi'] == 'laporan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-file-invoice"></i> <p>Laporan Transaksi</p>
            </a>
          </li>
          
          <li class="nav-item">
            <a href="index.php?aksi=kelola_admin" class="nav-link <?= (isset($_GET['aksi']) && $_GET['aksi'] == 'kelola_admin') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-shield"></i> <p>Kelola Admin</p>
            </a>
          </li>
          
          <li class="nav-item mt-4">
            <a href="index.php?aksi=logout" class="nav-link text-warning">
              <i class="nav-icon fas fa-power-off"></i> <p>Logout</p>
            </a>
          </li>

        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">