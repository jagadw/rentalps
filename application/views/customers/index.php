<?php
/**
 * @var array $customers
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Data Pelanggan</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalCust">+ Tambah Pelanggan</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Nama Pelanggan</th><th>No. HP</th><th>NIK / Jaminan</th><th>Alamat</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td><strong><?= html_escape($c['nama_pelanggan']) ?></strong></td>
          <td><?= html_escape($c['no_hp']) ?></td>
          <td><?= html_escape($c['nik_jaminan'] ?? '') ?></td>
          <td><?= html_escape($c['alamat'] ?? '') ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-cust" title="Edit" aria-label="Edit" data-toggle="modal" data-target="#modalEditCust" data-action="<?= site_url('customers/update/'.$c['id']) ?>" data-nama="<?= htmlspecialchars((string)$c['nama_pelanggan'], ENT_QUOTES, 'UTF-8') ?>" data-hp="<?= htmlspecialchars((string)$c['no_hp'], ENT_QUOTES, 'UTF-8') ?>" data-nik="<?= htmlspecialchars((string)($c['nik_jaminan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-alamat="<?= htmlspecialchars((string)($c['alamat'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><i class="fas fa-edit"></i></button>
            <form method="post" action="<?= site_url('customers/delete/'.$c['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus data pelanggan ini?')">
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
<div class="modal fade" id="modalCust"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('customers/store') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Pelanggan</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Pelanggan</label><input type="text" name="nama_pelanggan" class="form-control" required></div>
      <div class="form-group"><label>No. HP</label><input type="text" name="no_hp" class="form-control" required></div>
      <div class="form-group"><label>NIK / Jaminan</label><input type="text" name="nik_jaminan" class="form-control"></div>
      <div class="form-group"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalEditCust"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formEditCust" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Edit Pelanggan</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Pelanggan</label><input type="text" name="nama_pelanggan" id="editCustNama" class="form-control" required></div>
      <div class="form-group"><label>No. HP</label><input type="text" name="no_hp" id="editCustHp" class="form-control" required></div>
      <div class="form-group"><label>NIK / Jaminan</label><input type="text" name="nik_jaminan" id="editCustNik" class="form-control"></div>
      <div class="form-group"><label>Alamat</label><textarea name="alamat" id="editCustAlamat" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Perbarui</button></div>
  </form>
</div></div></div>
