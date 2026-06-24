<?php
// 1. Memulai session untuk sistem login
session_start(); 

// 2. Load File Koneksi, Controller, dan Model
require_once 'config/koneksi.php'; 
require_once 'models/ModelBarang.php';
require_once 'controllers/ControllerUtama.php';

$modelBarang = new ModelBarang();
$controller = new ControllerUtama();

// 3. Menangkap parameter aksi dari URL (Default: index)
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : 'index';

// 4. SISTEM KEAMANAN (Cek login)
if (!isset($_SESSION['status_login']) && $aksi != 'login' && $aksi != 'proses_login' && $aksi != 'lupa_password' && $aksi != 'proses_reset') {
    header("Location: index.php?aksi=login");
    exit;
}

// 5. ROUTER MVC
switch ($aksi) {
    
    // ================= FITUR AUTENTIKASI =================
    case 'login':
        require_once 'views/auth/login.php';
        break;

    case 'proses_login':
        $user = $_POST['username'];
        $pass = md5($_POST['password']);
        $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
        
        if (mysqli_num_rows($cek) > 0) {
            $_SESSION['status_login'] = true;
            header("Location: index.php?aksi=dashboard"); 
        } else {
            echo "<script>alert('Login Gagal! Username atau Password salah.'); window.location='index.php?aksi=login';</script>";
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?aksi=login");
        break;

    case 'dashboard':
        require_once 'views/layout/header.php';
        require_once 'views/dashboard/index.php';
        require_once 'views/layout/footer.php';
        break;    

    case 'lupa_password':
        require_once 'views/auth/lupa_password.php';
        break;

    case 'proses_reset':
        echo "<script>alert('Fitur kirim link ke email sedang disiapkan!'); window.location='index.php?aksi=login';</script>";
        break;

    // ================= FITUR KELOLA ADMIN =================
    case 'kelola_admin':
        require_once 'views/layout/header.php';
        require_once 'views/admin/index.php'; 
        require_once 'views/layout/footer.php';
        break;

    case 'tambah_admin':
        $user = $_POST['username'];
        $email = $_POST['email'];
        $pass = md5($_POST['password']); 
        mysqli_query($koneksi, "INSERT INTO admin (username, email, password) VALUES ('$user', '$email', '$pass')");
        echo "<script>alert('Admin baru berhasil ditambahkan!'); window.location='index.php?aksi=kelola_admin';</script>";
        break;

    // --- TAMBAHAN LOGIKA EDIT ADMIN ---
    case 'edit_admin':
        $id = $_POST['id_admin'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        
        if (!empty($_POST['password'])) {
            $pass = md5($_POST['password']);
            mysqli_query($koneksi, "UPDATE admin SET username='$username', email='$email', password='$pass' WHERE id_admin='$id'");
        } else {
            mysqli_query($koneksi, "UPDATE admin SET username='$username', email='$email' WHERE id_admin='$id'");
        }
        echo "<script>alert('Data admin berhasil diupdate!'); window.location='index.php?aksi=kelola_admin';</script>";
        break;
    // ----------------------------------

    case 'hapus_admin':
        $id = $_GET['id'];
        mysqli_query($koneksi, "DELETE FROM admin WHERE id_admin='$id'");
        echo "<script>alert('Admin berhasil dihapus!'); window.location='index.php?aksi=kelola_admin';</script>";
        break;

    // ================= CRUD MANAJEMEN BARANG =================
    case 'simpan_barang':
        $kode_barang = $_POST['kode_barang'];
        $id_kategori = $_POST['id_kategori'];
        $nama_barang = $_POST['nama_barang'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];

        $query_tambah = "INSERT INTO barang (kode_barang, id_kategori, nama_barang, harga, stok) 
                         VALUES ('$kode_barang', '$id_kategori', '$nama_barang', '$harga', '$stok')";
        
        if (mysqli_query($koneksi, $query_tambah)) {
            echo "<script>alert('Barang baru berhasil ditambahkan!'); window.location='index.php?aksi=manajemen_barang';</script>";
        } else {
            echo "<script>alert('Gagal menambah data: " . mysqli_error($koneksi) . "'); window.location='index.php?aksi=manajemen_barang';</script>";
        }
        break;

    case 'update_barang':
        $id_barang = $_POST['id_barang'];
        $id_kategori = $_POST['id_kategori']; // Tambahkan ini
        $nama_barang = $_POST['nama_barang'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];

        $query_update = "UPDATE barang SET 
                            id_kategori = '$id_kategori', 
                            nama_barang = '$nama_barang', 
                            harga = '$harga', 
                            stok = '$stok' 
                         WHERE id_barang = '$id_barang'";
        
        if (mysqli_query($koneksi, $query_update)) {
            echo "<script>alert('Data barang dan kategori berhasil diupdate!'); window.location='index.php?aksi=manajemen_barang';</script>";
        } else {
            echo "<script>alert('Gagal mengupdate data!'); window.location='index.php?aksi=manajemen_barang';</script>";
        }
        break;

    case 'hapus_barang':
        $id_barang = $_GET['id'];
        mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id_barang'");
        echo "<script>alert('Data barang berhasil dihapus!'); window.location='index.php?aksi=manajemen_barang';</script>";
        break;

    // ================= FITUR EXPORT / SPREADSHEET =================
    case 'export_excel':
        $controller->exportExcel();
        break;
    
    case 'cetak_pdf':
        $controller->cetakPDF();
        break;

    case 'kirim_email':
        $controller->kirimEmail('emailtujuan@gmail.com');
        echo "<script>alert('Email sedang diproses!'); window.location='index.php';</script>";
        break;

    case 'test_spreadsheet_logic':
        $hasil = $controller->hitungTransaksi(50000, 15, 'Aktif');
        echo "<pre>"; print_r($hasil); echo "</pre>";
        break;

    // ================= MENU LAINNYA =================
    case 'manajemen_barang':
        $dataBarang = $modelBarang->getBarangJoinKategori();
        require_once 'views/layout/header.php';
        require_once 'views/barang/index.php';
        require_once 'views/layout/footer.php';
        break;
        

    // ================= FITUR TRANSAKSI KASIR =================
    case 'kasir':
        $dataBarang = [];
        $query_brg = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
        while($b = mysqli_fetch_assoc($query_brg)){
            $dataBarang[] = $b;
        }

        require_once 'views/layout/header.php';
        require_once 'views/kasir/index.php';
        require_once 'views/layout/footer.php';
        break;

    case 'proses_kasir':
        $id_barang = $_POST['id_barang'];
        $qty = $_POST['qty'];
        $uang_tunai = $_POST['uang_tunai'];
        
        $tanggal = $_POST['tanggal'] . " " . date('H:i:s'); 

        $cek_brg = mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE id_barang='$id_barang'");
        $data_aktual = mysqli_fetch_assoc($cek_brg);
        
        $harga = $data_aktual['harga'];
        $stok_sekarang = $data_aktual['stok'];
        $total_harga = $harga * $qty;

        if($qty > $stok_sekarang) {
            echo "<script>alert('Transaksi Gagal! Stok tidak mencukupi.'); window.location='index.php?aksi=kasir';</script>";
            exit;
        }
        if($uang_tunai < $total_harga) {
            echo "<script>alert('Transaksi Gagal! Uang tunai kurang.'); window.location='index.php?aksi=kasir';</script>";
            exit;
        }

        $query_trx = "INSERT INTO transaksi (id_barang, qty, total_harga, diskon, pajak, grand_total, tanggal) 
                      VALUES ('$id_barang', '$qty', '$total_harga', 0, 0, '$total_harga', '$tanggal')";

        if(mysqli_query($koneksi, $query_trx)) {
            $id_transaksi = mysqli_insert_id($koneksi); 
            
            // Kurangi stok barang
            mysqli_query($koneksi, "UPDATE barang SET stok = stok - $qty WHERE id_barang='$id_barang'");

            // Script untuk membuka struk di tab baru dan refresh halaman kasir
           // Ganti bagian echo... script di index.php dengan ini:
echo "<script>
        alert('Transaksi Berhasil! Silakan klik tombol cetak nota di bawah.');
        window.location='index.php?aksi=kasir&id_terakhir=$id_transaksi';
      </script>";
        }
        break;

    case 'cetak_struk_kasir':
        $id_trx = $_GET['id'];
        $query = mysqli_query($koneksi, "SELECT transaksi.*, barang.nama_barang, barang.harga 
                                         FROM transaksi 
                                         JOIN barang ON transaksi.id_barang = barang.id_barang 
                                         WHERE transaksi.id_transaksi='$id_trx'");
        $dt = mysqli_fetch_assoc($query);
        
        require_once 'views/kasir/struk.php';
        exit;
        break;

    // ================= FITUR LAPORAN =================
    case 'laporan':
        if (isset($_GET['tgl_awal']) && isset($_GET['tgl_akhir'])) {
            $tgl_awal = $_GET['tgl_awal'] . " 00:00:00"; 
            $tgl_akhir = $_GET['tgl_akhir'] . " 23:59:59"; 
            
            $query_laporan = "SELECT transaksi.*, barang.nama_barang 
                              FROM transaksi 
                              JOIN barang ON transaksi.id_barang = barang.id_barang 
                              WHERE transaksi.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'
                              ORDER BY transaksi.tanggal DESC";
        } else {
            $query_laporan = "SELECT transaksi.*, barang.nama_barang 
                              FROM transaksi 
                              JOIN barang ON transaksi.id_barang = barang.id_barang 
                              ORDER BY transaksi.tanggal DESC";
        }

        $result = mysqli_query($koneksi, $query_laporan);
        $dataLaporan = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $dataLaporan[] = $row;
            }
        }

        require_once 'views/layout/header.php';
        require_once 'views/laporan/index.php'; 
        require_once 'views/layout/footer.php';
        break;

        // ================= TAMBAHAN FITUR LUPA & RESET PASSWORD =================
    case 'lupa_password':
        require_once 'views/auth/lupa_password.php';
        break;

    case 'proses_reset':
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $token = bin2hex(random_bytes(32)); 
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $cek = mysqli_query($koneksi, "UPDATE admin SET reset_token='$token', reset_expiry='$expiry' WHERE email='$email'");
        
        if(mysqli_affected_rows($koneksi) > 0) {
            echo "<script>alert('Link reset telah dibuat! (Token untuk simulasi: $token)'); window.location='index.php?aksi=login';</script>";
        } else {
            echo "<script>alert('Email tidak terdaftar!'); window.location='index.php?aksi=lupa_password';</script>";
        }
        break;

    case 'reset_password':
        $token = $_GET['token'];
        $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE reset_token='$token' AND reset_expiry > NOW()");
        if(mysqli_num_rows($cek) > 0) {
            require_once 'views/auth/reset_password.php';
        } else {
            echo "<script>alert('Link kadaluarsa atau tidak valid!'); window.location='index.php?aksi=login';</script>";
        }
        break;

   case 'proses_reset':
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $token = bin2hex(random_bytes(32)); 
    $expiry = date("Y-m-d H:i:s", strtotime('+1 hour')); // Berlaku 1 jam

    $cek = mysqli_query($koneksi, "UPDATE admin SET reset_token='$token', reset_expiry='$expiry' WHERE email='$email'");
    
    if(mysqli_affected_rows($koneksi) > 0) {
        $link = "http://localhost/sistem_toko/index.php?aksi=reset_password&token=$token";
        
        // Panggil controller pengirim email (Anda bisa buat fungsi ini di ControllerUtama.php)
        $controller->kirimEmailReset($email, $link); 
        
        echo "<script>alert('Link reset password berhasil dikirim ke email Anda!'); window.location='index.php?aksi=login';</script>";
    } else {
        echo "<script>alert('Email tidak terdaftar!'); window.location='index.php?aksi=lupa_password';</script>";
    }
    break;

case 'proses_reset':
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        // Generate token unik
        $token = bin2hex(random_bytes(32)); 
        // Set waktu kadaluarsa 1 jam
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // Update database dengan token dan waktu kadaluarsa
        $cek = mysqli_query($koneksi, "UPDATE admin SET reset_token='$token', reset_expiry='$expiry' WHERE email='$email'");
        
        if(mysqli_affected_rows($koneksi) > 0) {
            // Membuat link untuk reset
            $link = "http://localhost/sistem_toko/index.php?aksi=reset_password&token=$token";
            
            // Panggil fungsi kirim email yang baru dibuat di ControllerUtama
            $controller->kirimEmailReset($email, $link); 
            
            echo "<script>alert('Link reset password berhasil dikirim ke email Anda!'); window.location='index.php?aksi=login';</script>";
        } else {
            echo "<script>alert('Email tidak terdaftar!'); window.location='index.php?aksi=lupa_password';</script>";
        }
        break;
}
?>