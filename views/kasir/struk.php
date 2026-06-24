<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        body { font-family: monospace; width: 280px; margin: 0 auto; color: #000; font-size: 13px; }
        .text-center { text-align: center; }
        .garis { border-bottom: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; font-size: 13px; }
        td { padding: 2px 0; }
        .kanan { text-align: right; }
        
        /* CSS agar tombol tidak ikut tercetak */
        @media print {
            .btn-cetak { display: none; }
        }
    </style>
</head>

<body>
    <div class="text-center">
        <strong>SISTEM TOKO MAULIDA </strong><br>
        <p>Paguyangan, Jawa Tengah<br>Telp: 087710383581</p>
    </div>
    
    <div class="garis"></div>
    <p>
        No. Nota : TRX-<?= $dt['id_transaksi']; ?><br>
        Tanggal  : <?= date('d-m-Y H:i', strtotime($dt['tanggal'])); ?>
    </p>
    <div class="garis"></div>
    
    <table>
        <tr>
            <td colspan="3"><?= $dt['nama_barang']; ?></td>
        </tr>
        <tr>
            <td><?= $dt['qty']; ?> x</td>
            <td>Rp <?= number_format($dt['harga'], 0, ',', '.'); ?></td>
            <td class="kanan">Rp <?= number_format($dt['total_harga'], 0, ',', '.'); ?></td>
        </tr>
    </table>
    
    <div class="garis"></div>
    
    <table>
        <tr>
            <td><strong>TOTAL</strong></td>
            <td class="kanan"><strong>Rp <?= number_format($dt['total_harga'], 0, ',', '.'); ?></strong></td>
        </tr>
        <tr>
            <?php $tunai = isset($_GET['tunai']) ? $_GET['tunai'] : 0; ?>
            <td>TUNAI</td>
            <td class="kanan">Rp <?= number_format($tunai, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td class="kanan">Rp <?= number_format($tunai - $dt['total_harga'], 0, ',', '.'); ?></td>
        </tr>
    </table>
    
    <div class="garis"></div>
    <div class="text-center">
        <p>Terima Kasih<br>Selamat Belanja Kembali!</p>
        
        <button class="btn-cetak" onclick="window.print()" style="margin-top: 10px; cursor: pointer;">
            CETAK STRUK
        </button>
    </div>
</body>
</html>