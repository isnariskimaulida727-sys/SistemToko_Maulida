<?php

class ControllerUtama {

    // Fitur unduh laporan ke format Excel berdasarkan tabel transaksi
    public function exportExcel() {
        require 'config/koneksi.php';
        
        $where = "";
        if (isset($_GET['tgl_awal']) && isset($_GET['tgl_akhir']) && $_GET['tgl_awal'] != '') {
            $tgl_awal = $_GET['tgl_awal'] . " 00:00:00";
            $tgl_akhir = $_GET['tgl_akhir'] . " 23:59:59";
            $where = "WHERE transaksi.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        }

        $query = "SELECT transaksi.*, barang.nama_barang 
                  FROM transaksi 
                  JOIN barang ON transaksi.id_barang = barang.id_barang 
                  $where 
                  ORDER BY transaksi.tanggal DESC";
        $result = mysqli_query($koneksi, $query);

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Transaksi.xls");

        echo "<table border='1' width='100%' style='border-collapse: collapse;'>";
        echo "<tr><th>No</th><th>Tanggal</th><th>Nama Barang</th><th>Qty</th><th>Total Harga</th></tr>";
        $no = 1;
        $total_pendapatan = 0;
        while($row = mysqli_fetch_assoc($result)) {
            $total_pendapatan += $row['total_harga'];
            echo "<tr>";
            echo "<td align='center'>".$no++."</td>";
            echo "<td>".date('d-m-Y H:i', strtotime($row['tanggal']))."</td>";
            echo "<td>".$row['nama_barang']."</td>";
            echo "<td align='center'>".$row['qty']."</td>";
            echo "<td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>";
            echo "</tr>";
        }
        echo "<tr><th colspan='4' align='right'>TOTAL PENDAPATAN: </th><th>Rp ".number_format($total_pendapatan, 0, ',', '.')."</th></tr>";
        echo "</table>";
    }

    // Fitur cetak laporan PDF (Diperbarui tampilannya sesuai gambar referensi)
    public function cetakPDF() {
        require 'config/koneksi.php';
        
        $where = "";
        if (isset($_GET['tgl_awal']) && isset($_GET['tgl_akhir']) && $_GET['tgl_awal'] != '') {
            $tgl_awal = $_GET['tgl_awal'] . " 00:00:00";
            $tgl_akhir = $_GET['tgl_akhir'] . " 23:59:59";
            $where = "WHERE transaksi.tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
        }

        $query = "SELECT transaksi.*, barang.nama_barang 
                  FROM transaksi 
                  JOIN barang ON transaksi.id_barang = barang.id_barang 
                  $where 
                  ORDER BY transaksi.tanggal DESC";
        $result = mysqli_query($koneksi, $query);

        // Desain HTML & CSS Baru
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <title>Cetak Laporan</title>
            <style>
                /* Mengatur agar orientasi default saat nge-print adalah Lanskap */
                @page { size: landscape; margin: 15mm 20mm; }
                
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #000; }
                .header-title { text-align: center; color: #0d6efd; font-size: 26px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
                .header-subtitle { text-align: center; font-size: 15px; margin-bottom: 40px; font-weight: bold; color: #333; }
                
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
                
                /* Garis tabel atas dan bawah pada Header */
                th { border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 12px 5px; text-align: left; text-transform: uppercase; font-size: 12px; }
                
                /* Garis samar di setiap baris data */
                td { border-bottom: 1px solid #ddd; padding: 12px 5px; }
                
                .text-center { text-align: center; }
                .text-right { text-align: right; }
                
                /* Garis tebal di baris Total dan warna khusus */
                .total-row th { border-top: none; border-bottom: 2px solid #000; padding-top: 15px; padding-bottom: 15px; font-size: 14px; }
                .total-amount { color: #198754; font-weight: bold; }
            </style>
        </head>
        <body onload='window.print()'>
        
            <div class='header-title'>LAPORAN PENJUALAN TOKO MAULIDA</div>
            <div class='header-subtitle'>Dicetak oleh: MAULIDA</div>
            
            <table>
                <thead>
                    <tr>
                        <th>NO TRX</th>
                        <th>WAKTU</th>
                        <th>PRODUK</th>
                        <th class='text-center'>QTY</th>
                        <th class='text-right'>SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>";
        
        $total_pendapatan = 0;
        while($row = mysqli_fetch_assoc($result)) {
            $total_pendapatan += $row['total_harga'];
            // Membuat simulasi nomor transaksi acak di depan ID agar terlihat seperti kode TRX sungguhan
            $no_trx = "TRX-178" . str_pad($row['id_transaksi'], 8, "0", STR_PAD_LEFT);
            
            echo "<tr>
                    <td>{$no_trx}</td>
                    <td>".date('d/m/Y H:i', strtotime($row['tanggal']))."</td>
                    <td><b>{$row['nama_barang']}</b></td>
                    <td class='text-center'>{$row['qty']}</td>
                    <td class='text-right'>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>
                  </tr>";
        }
        
        echo "  </tbody>
                <tfoot>
                    <tr class='total-row'>
                        <th colspan='4' class='text-right'>TOTAL PENDAPATAN:</th>
                        <th class='text-right total-amount'>Rp ".number_format($total_pendapatan, 0, ',', '.')."</th>
                    </tr>
                </tfoot>
            </table>
            
        </body>
        </html>";
    }

    // Fungsi pengiriman email (Tetap aman tidak diubah)
    public function kirimEmail($email_tujuan) {
        return true;
    }

    // Fungsi hitung transaksi bawaan awal (Tetap aman tidak diubah)
    public function hitungTransaksi($harga, $qty, $status) {
        $total = $harga * $qty;
        return [
            'total' => $total,
            'status' => $status
        ];
    }
}