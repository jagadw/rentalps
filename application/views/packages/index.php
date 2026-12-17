<?php
/**
 * @var array $packages
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Master Paket & Tarif Sewa</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalPkg">+ Tambah Paket</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Nama Paket</th><th>Konsol</th><th>Durasi</th><th>Harga Paket</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($packages as $p): ?>
        <tr>
          <td><strong><?= html_escape($p['nama_paket']) ?></strong></td>
          <td><?= html_escape($p['tipe_konsol']) ?></td>
          <td><?= (int)$p['durasi_jam'] ?> Jam</td>
          <td><?= format_rupiah($p['harga']) ?></td>
          <td><?= $p['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-pkg" title="Edit" aria-label="Edit" data-toggle="modal" data-target="#modalEditPkg" data-action="<?= site_url('packages/update/'.$p['id']) ?>" data-nama="<?= htmlspecialchars((string)$p['nama_paket'], ENT_QUOTES, 'UTF-8') ?>" data-konsol="<?= htmlspecialchars((string)$p['tipe_konsol'], ENT_QUOTES, 'UTF-8') ?>" data-durasi="<?= (int)$p['durasi_jam'] ?>" data-harga="<?= (float)$p['harga'] ?>" data-active="<?= (int)$p['is_active'] ?>"><i class="fas fa-edit"></i></button>
            <form method="post" action="<?= site_url('packages/delete/'.$p['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus paket ini?')">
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
<div class="modal fade" id="modalPkg"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('packages/store') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Paket Tarif</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Paket</label><input type="text" name="nama_paket" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option><option>Semua</option></select></div>
      <div class="form-group"><label>Durasi (Jam)</label><input type="number" name="durasi_jam" class="form-control" required></div>
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalEditPkg"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formEditPkg" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Edit Paket Tarif</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Paket</label><input type="text" name="nama_paket" id="editPkgNama" class="form-control" required></div>
      <div class="form-group"><label>Tipe Konsol</label><select name="tipe_konsol" id="editPkgKonsol" class="form-control"><option>PS3</option><option>PS4</option><option>PS5</option><option>Semua</option></select></div>
      <div class="form-group"><label>Durasi (Jam)</label><input type="number" name="durasi_jam" id="editPkgDurasi" class="form-control" required></div>
      <div class="form-group"><label>Harga (Rp)</label><input type="number" name="harga" id="editPkgHarga" class="form-control" required></div>
      <div class="form-check"><input type="checkbox" name="is_active" id="editPkgActive" value="1" class="form-check-input"> <label class="form-check-label" for="editPkgActive">Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Perbarui</button></div>
  </form>
</div></div></div>
