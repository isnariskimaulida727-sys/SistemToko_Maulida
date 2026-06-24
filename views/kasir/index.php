<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Transaksi Kasir</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <form action="index.php?aksi=proses_kasir" method="post">
    <div class="row">

    <?php if(isset($_GET['id_terakhir'])): ?>
    <a href="index.php?aksi=cetak_struk_kasir&id=<?= $_GET['id_terakhir']; ?>" target="_blank" class="btn btn-success btn-block mt-2">
        <i class="fas fa-print"></i> CETAK NOTA SEKARANG
    </a>
<?php endif; ?>
      
      <div class="col-md-8">
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title">Input Pembelian</h3>
          </div>
          <div class="card-body">
            
            <div class="row">
              <div class="col-md-4 form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" readonly>
              </div>
              
              <div class="col-md-8 form-group">
                <label>Cari / Scan Barang</label>
                <select name="id_barang" id="pilih_barang" class="form-control" required>
                  <option value="" data-stok="0" data-harga="0">-- Pilih Barang --</option>
                  <?php foreach ($dataBarang as $brg): ?>
                    <option value="<?= $brg['id_barang']; ?>" data-stok="<?= $brg['stok']; ?>" data-harga="<?= $brg['harga']; ?>">
                      <?= $brg['kode_barang']; ?> - <?= $brg['nama_barang']; ?> (Rp <?= number_format($brg['harga'], 0, ',', '.'); ?>)
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 form-group">
                <label>Sisa Stok Tersedia</label>
                <input type="text" id="sisa_stok" class="form-control bg-light" value="0" readonly>
              </div>
              
              <div class="col-md-4 form-group">
                <label>Jumlah Beli</label>
                <input type="number" name="qty" id="qty" class="form-control" min="1" required>
              </div>
              
              <div class="col-md-4 form-group">
                <label>Uang Tunai (Rp)</label>
                <input type="number" name="uang_tunai" id="uang_tunai" class="form-control" min="0" required>
              </div>
            </div>

          </div>
        </div>
      </div>

      <div class="col-md-4">
        
        <div class="small-box bg-info">
          <div class="inner">
            <h3>Rp <span id="tampil_total">0</span></h3>
            <p>Total Pembayaran</p>
          </div>
          <div class="icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
        </div>

        <div class="small-box bg-success">
          <div class="inner">
            <h3>Rp <span id="tampil_kembalian">0</span></h3>
            <p>Kembalian</p>
          </div>
          <div class="icon">
            <i class="fas fa-money-bill-wave"></i>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg mt-3">
          <i class="fas fa-check-circle"></i> PROSES BAYAR
        </button>

      </div>
    </div>
  </form>
</section>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const pilihBarang = document.getElementById('pilih_barang');
    const inputQty = document.getElementById('qty');
    const inputTunai = document.getElementById('uang_tunai');
    const sisaStok = document.getElementById('sisa_stok');
    const tampilTotal = document.getElementById('tampil_total');
    const tampilKembalian = document.getElementById('tampil_kembalian');

    function hitungKasir() {
      // Mengambil data harga dan stok dari opsi yang dipilih
      const opsiTerpilih = pilihBarang.options[pilihBarang.selectedIndex];
      const harga = parseInt(opsiTerpilih.getAttribute('data-harga')) || 0;
      const stok = parseInt(opsiTerpilih.getAttribute('data-stok')) || 0;
      
      const qty = parseInt(inputQty.value) || 0;
      const tunai = parseInt(inputTunai.value) || 0;

      // Sisa stok otomatis berubah
      sisaStok.value = stok;

      // Hitung Total Pembayaran
      const total = harga * qty;
      const kembalian = tunai - total;

      // Tampilkan ke layar dalam format angka Rupiah
      tampilTotal.innerText = new Intl.NumberFormat('id-ID').format(total);
      
      // Hitung Kembalian (hanya jika uang mencukupi)
      if(tunai >= total && total > 0) {
        tampilKembalian.innerText = new Intl.NumberFormat('id-ID').format(kembalian);
      } else {
        tampilKembalian.innerText = "0";
      }
    }

    // Pemicu (Trigger) agar fungsi berjalan otomatis setiap kali ada ketikan atau pilihan
    pilihBarang.addEventListener('change', hitungKasir);
    inputQty.addEventListener('input', hitungKasir);
    inputTunai.addEventListener('input', hitungKasir);
  });
</script>