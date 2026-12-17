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
      <thead class="thead-light"><tr><th>Kode</th><th>Nama Unit</th><th>Konsol</th><th>TV</th><th>Status</th><th>Keterangan</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($units as $u): ?>
        <tr>
          <td><strong><?= html_escape($u['kode_unit']) ?></strong></td>
          <td><?= html_escape($u['nama_unit']) ?></td>
          <td><span class="badge badge-info"><?= html_escape($u['tipe_konsol']) ?></span></td>
          <td><?= html_escape($u['nomor_tv']) ?></td>
          <td><span class="badge badge-<?= $u['status']=='Tersedia'?'success':($u['status']=='Disewa'?'warning':'danger') ?>"><?= html_escape($u['status']) ?></span></td>
          <td><?= html_escape($u['keterangan'] ?? '') ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-unit" title="Edit" aria-label="Edit" data-toggle="modal" data-target="#modalEditUnit" data-action="<?= site_url('units/update/'.$u['id']) ?>" data-kode="<?= htmlspecialchars((string)$u['kode_unit'], ENT_QUOTES, 'UTF-8') ?>" data-nama="<?= htmlspecialchars((string)$u['nama_unit'], ENT_QUOTES, 'UTF-8') ?>" data-konsol="<?= htmlspecialchars((string)$u['tipe_konsol'], ENT_QUOTES, 'UTF-8') ?>" data-tv="<?= htmlspecialchars((string)$u['nomor_tv'], ENT_QUOTES, 'UTF-8') ?>" data-status="<?= htmlspecialchars((string)$u['status'], ENT_QUOTES, 'UTF-8') ?>" data-keterangan="<?= htmlspecialchars((string)($u['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><i class="fas fa-edit"></i></button>
            <form method="post" action="<?= site_url('units/delete/'.$u['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus unit PS ini?')">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
              <button type="submit" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus"><i class="fas fa-trash"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalUnit"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('units/store') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Unit PS</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Kode Unit</label><input type="text" name="kode_unit" class="form-control" placeholder="PS5-03" required></div>
      <div class="form-group"><label>Nama Unit</label><input type="text" name="nama_unit" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option></select></div>
      <div class="form-group"><label>Nomor TV</label><input type="text" name="nomor_tv" class="form-control" required></div>
      <div class="form-group"><label>Status</label><select name="status" class="form-control"><option>Tersedia</option><option>Maintenance</option></select></div>
      <div class="form-group"><label>Keterangan</label><textarea name="keterangan" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalEditUnit"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formEditUnit" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Edit Unit PS</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Kode Unit</label><input type="text" name="kode_unit" id="editUnitKode" class="form-control" required></div>
      <div class="form-group"><label>Nama Unit</label><input type="text" name="nama_unit" id="editUnitNama" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" id="editUnitKonsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option></select></div>
      <div class="form-group"><label>Nomor TV</label><input type="text" name="nomor_tv" id="editUnitTv" class="form-control" required></div>
      <div class="form-group"><label>Status</label><select name="status" id="editUnitStatus" class="form-control"><option>Tersedia</option><option>Disewa</option><option>Maintenance</option></select></div>
      <div class="form-group"><label>Keterangan</label><textarea name="keterangan" id="editUnitKeterangan" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Perbarui</button></div>
  </form>
</div></div></div>
