<?php
/**
 * @var array $roles
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Daftar Role RBAC</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalRole">+ Tambah Role</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>ID</th><th>Nama Role</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($roles as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><strong><?= html_escape($r['role_name']) ?></strong></td>
          <td><?= html_escape($r['description'] ?? '') ?></td>
          <td>
            <a href="<?= site_url('roles/access/'.$r['id']) ?>" class="btn btn-sm btn-warning" title="Atur Hak Akses" aria-label="Atur Hak Akses"><i class="fas fa-key"></i></a>
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-role" title="Edit" aria-label="Edit" data-toggle="modal" data-target="#modalEditRole" data-action="<?= site_url('roles/update/'.$r['id']) ?>" data-name="<?= htmlspecialchars((string)$r['role_name'], ENT_QUOTES, 'UTF-8') ?>" data-description="<?= htmlspecialchars((string)($r['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"><i class="fas fa-edit"></i></button>
            <?php if ((int)$r['id'] !== 1): ?>
              <form method="post" action="<?= site_url('roles/delete/'.$r['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus role ini?')">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <button type="submit" class="btn btn-sm btn-danger" title="Hapus" aria-label="Hapus"><i class="fas fa-trash"></i></button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalRole"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('roles/store') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Role</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Role</label><input type="text" name="role_name" class="form-control" required></div>
      <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalEditRole"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formEditRole" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Edit Role</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Role</label><input type="text" name="role_name" id="editRoleName" class="form-control" required></div>
      <div class="form-group"><label>Deskripsi</label><textarea name="description" id="editRoleDescription" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Perbarui</button></div>
  </form>
</div></div></div>
