<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Data Barang (CRUD & Join Table)</h1>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="card">
    <div class="card-header">
      
      <button type="button" class="btn btn-primary ml-2" data-bs-toggle="modal" data-toggle="modal" data-bs-target="#modalTambahBarang" data-target="#modalTambahBarang">
        <i class="fas fa-plus"></i> Tambah Barang
      </button>
    </div>
    
    <div class="card-body">
      <table id="tabelData" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Kategori</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          foreach ($dataBarang as $row) { ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_kategori']; ?></td>
            <td><?= $row['nama_barang']; ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
              <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-toggle="modal" data-bs-target="#modalEdit<?= $row['id_barang']; ?>" data-target="#modalEdit<?= $row['id_barang']; ?>">
                <i class="fas fa-edit"></i> Edit
              </button>
              <a href="index.php?aksi=hapus_barang&id=<?= $row['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?')"><i class="fas fa-trash"></i> Hapus</a>
            </td>
          </tr>

          <div class="modal fade" id="modalEdit<?= $row['id_barang']; ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-warning">
                  <h5 class="modal-title">Edit Data Barang</h5>
                  <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form action="index.php?aksi=update_barang" method="post">

                <div class="form-group">
    <label>Kategori</label>
    <select name="id_kategori" class="form-control" required>
        <?php
        // Ambil data kategori dari database agar muncul di dropdown
        $query_kat = mysqli_query($koneksi, "SELECT * FROM kategori");
        while($k = mysqli_fetch_assoc($query_kat)){
            // Pilih kategori yang sesuai dengan data barang saat ini
            $selected = ($k['id_kategori'] == $data_barang_saat_ini['id_kategori']) ? 'selected' : '';
            echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
        }
        ?>
    </select>
</div>
                  <div class="modal-body">
                    <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                    
                    <div class="form-group">
                      <label>Nama Barang</label>
                      <input type="text" name="nama_barang" class="form-control" value="<?= $row['nama_barang']; ?>" required>
                    </div>
                    <div class="form-group">
                      <label>Harga (Rp)</label>
                      <input type="number" name="harga" class="form-control" value="<?= $row['harga']; ?>" required>
                    </div>
                    <div class="form-group">
                      <label>Stok</label>
                      <input type="number" name="stok" class="form-control" value="<?= $row['stok']; ?>" required>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update Data</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<div class="modal fade" id="modalTambahBarang" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Data Barang Baru</h5>
        <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
      <form action="index.php?aksi=simpan_barang" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: BRG-001" required autocomplete="off">
          </div>
          <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control" required>
              <option value="">-- Pilih Kategori --</option>
              <?php 
              require_once 'config/koneksi.php';
              $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
              while($k = mysqli_fetch_assoc($kat)) {
                  echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
              }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" required autocomplete="off">
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Stok Awal</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>