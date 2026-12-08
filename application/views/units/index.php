<?php
/**
 * @var array $units
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Master Unit PlayStation</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalUnit">+ Tambah Unit PS</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Kode</th><th>Nama Unit</th><th>Konsol</th><th>TV</th><th>Status</th><th>Keterangan</th></tr></thead>
      <tbody>
        <?php foreach ($units as $u): ?>
        <tr>
          <td><strong><?= $u['kode_unit'] ?></strong></td>
          <td><?= $u['nama_unit'] ?></td>
          <td><span class="badge badge-info"><?= $u['tipe_konsol'] ?></span></td>
          <td><?= $u['nomor_tv'] ?></td>
          <td><span class="badge badge-<?= $u['status']=='Tersedia'?'success':($u['status']=='Disewa'?'warning':'danger') ?>"><?= $u['status'] ?></span></td>
          <td><?= $u['keterangan'] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalUnit"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('units/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Unit PS</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Kode Unit</label><input type="text" name="kode_unit" class="form-control" placeholder="PS5-03" required></div>
      <div class="form-group"><label>Nama Unit</label><input type="text" name="nama_unit" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option></select></div>
      <div class="form-group"><label>Nomor TV</label><input type="text" name="nomor_tv" class="form-control" required></div>
      <div class="form-group"><label>Status</label><select name="status" class="form-control"><option>Tersedia</option><option>Maintenance</option></select></div>
      <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
