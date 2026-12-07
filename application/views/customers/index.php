<?php
/**
 * @var array $customers
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Data Pelanggan UMKM</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCust">+ Tambah Pelanggan</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Nama Pelanggan</th><th>No. HP</th><th>NIK / Jaminan</th><th>Alamat</th></tr></thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td><strong><?= $c['nama_pelanggan'] ?></strong></td>
          <td><?= $c['no_hp'] ?></td>
          <td><?= $c['nik_jaminan'] ?></td>
          <td><?= $c['alamat'] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalCust"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('customers/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Pelanggan</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Pelanggan</label><input type="text" name="nama_pelanggan" class="form-control" required></div>
      <div class="form-group"><label>No. HP</label><input type="text" name="no_hp" class="form-control" required></div>
      <div class="form-group"><label>NIK / Jaminan</label><input type="text" name="nik_jaminan" class="form-control"></div>
      <div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
