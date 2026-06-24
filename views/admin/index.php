<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6"><h1>Kelola Admin</h1></div>
    </div>
  </div>
</section>

<section class="content">
  <div class="card">
    <div class="card-header">
      <button type="button" class="btn btn-brown" data-toggle="modal" data-target="#modalTambah">
        <i class="fas fa-plus"></i> Tambah Admin Baru
      </button>
    </div>
    <div class="card-body">
      <table class="table table-bordered table-striped" id="tabelData">
        <thead>
          <tr>
            <th>No</th>
            <th>Username</th>
            <th>Email</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          $query = mysqli_query($koneksi, "SELECT * FROM admin");
          while($row = mysqli_fetch_assoc($query)) { ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['username']; ?></td>
            <td><?= $row['email']; ?></td>
            <td>
              <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalEdit<?= $row['id_admin']; ?>">
                <i class="fas fa-edit"></i> Edit
              </button>
              <a href="index.php?aksi=hapus_admin&id=<?= $row['id_admin']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus admin ini?')"><i class="fas fa-trash"></i> Hapus</a>
            </td>
          </tr>

          <div class="modal fade" id="modalEdit<?= $row['id_admin']; ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header bg-lightblue-custom">
                  <h5 class="modal-title">Edit Admin</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <form action="index.php?aksi=edit_admin" method="post">
                  <div class="modal-body">
                    <input type="hidden" name="id_admin" value="<?= $row['id_admin']; ?>">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" name="username" class="form-control" value="<?= $row['username']; ?>" required>
                    </div>
                    <div class="form-group">
                      <label>Email</label>
                      <input type="email" name="email" class="form-control" value="<?= $row['email']; ?>" required>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-brown">Simpan Perubahan</button>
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

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-lightblue-custom">
        <h5 class="modal-title">Tambah Admin Baru</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form action="index.php?aksi=tambah_admin" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required autocomplete="off">
          </div>
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required autocomplete="off">
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required autocomplete="off">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-brown">Simpan Admin</button>
        </div>
      </form>
    </div>
  </div>
</div>