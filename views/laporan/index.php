<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Laporan Transaksi</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="card">
    <div class="card-header">
      <form action="index.php" method="get" class="form-inline">
        <input type="hidden" name="aksi" value="laporan">
        
        <label class="mr-2">Mulai Tanggal:</label>
        <input type="date" name="tgl_awal" class="form-control mr-3" value="<?= isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '' ?>" required>
        
        <label class="mr-2">Sampai Tanggal:</label>
        <input type="date" name="tgl_akhir" class="form-control mr-3" value="<?= isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '' ?>" required>
        
        <button type="submit" class="btn btn-brown mr-3"><i class="fas fa-filter"></i> Terapkan</button>
        
        <a href="index.php?aksi=export_excel<?= isset($_GET['tgl_awal']) ? '&tgl_awal='.$_GET['tgl_awal'].'&tgl_akhir='.$_GET['tgl_akhir'] : ''; ?>" class="btn btn-success mr-2">
            <i class="fas fa-file-excel"></i> Unduh Excel
        </a>
        <a href="index.php?aksi=cetak_pdf<?= isset($_GET['tgl_awal']) ? '&tgl_awal='.$_GET['tgl_awal'].'&tgl_akhir='.$_GET['tgl_akhir'] : ''; ?>" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Unduh PDF
        </a>
      </form>
    </div>
    
    <div class="card-body">
      <table class="table table-bordered table-striped" id="tabelData">
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Qty</th>
            <th>Total Harga</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $total_pendapatan = 0; // Menyiapkan wadah kosong untuk menghitung total
          
          if(isset($dataLaporan) && !empty($dataLaporan)) {
              $no = 1;
              foreach ($dataLaporan as $row) { 
                  // Menambahkan setiap total harga ke wadah pendapatan
                  $total_pendapatan += $row['total_harga']; 
              ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])); ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['qty']; ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
              </tr>
              <?php }
          } 
          ?>
        </tbody>
        <tfoot>
          <tr class="bg-light">
            <th colspan="4" class="text-right text-uppercase" style="font-size: 18px;">Total Pendapatan:</th>
            <th class="text-primary" style="font-size: 18px;">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</section>