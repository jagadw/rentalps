<?php
/**
 * @var array $users
 * @var array $roles
 */
?>
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h3 class="mb-0">Daftar Pengguna</h3>
    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalUser">+ Tambah User</button>
  </div>
  <div class="table-responsive">
    <table class="table align-items-center table-flush">
      <thead class="thead-light"><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td><?= html_escape($u['name']) ?></td>
          <td><?= html_escape($u['email']) ?></td>
          <td><span class="badge badge-primary"><?= html_escape($u['role_name']) ?></span></td>
          <td><?= $u['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' ?></td>
          <td>
            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-user" title="Edit" aria-label="Edit" data-toggle="modal" data-target="#modalEditUser" data-action="<?= site_url('users/update/'.$u['id']) ?>" data-name="<?= htmlspecialchars((string)$u['name'], ENT_QUOTES, 'UTF-8') ?>" data-email="<?= htmlspecialchars((string)$u['email'], ENT_QUOTES, 'UTF-8') ?>" data-role="<?= (int)$u['role_id'] ?>" data-active="<?= (int)$u['is_active'] ?>"><i class="fas fa-edit"></i></button>
            <form method="post" action="<?= site_url('users/toggle_status/'.$u['id']) ?>" class="d-inline">
              <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
              <button type="submit" class="btn btn-sm btn-secondary" title="Toggle Aktif" aria-label="Toggle Aktif"><i class="fas fa-power-off"></i></button>
            </form>
            <?php if ((int)$u['id'] !== (int)$this->session->userdata('user_id')): ?>
              <form method="post" action="<?= site_url('users/delete/'.$u['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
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
<div class="modal fade" id="modalUser"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('users/store') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
      <div class="form-group"><label>Role</label>
        <select name="role_id" class="form-control">
          <?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= html_escape($r['role_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-check"><input type="checkbox" name="is_active" value="1" checked class="form-check-input"> <label class="form-check-label">Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
<div class="modal fade" id="modalEditUser"><div class="modal-dialog"><div class="modal-content">
  <form method="post" id="formEditUser" action="">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <div class="modal-header"><h5 class="modal-title">Edit Pengguna</h5><button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama</label><input type="text" name="name" id="editUserName" class="form-control" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" id="editUserEmail" class="form-control" required></div>
      <div class="form-group"><label>Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
      <div class="form-group"><label>Role</label>
        <select name="role_id" id="editUserRole" class="form-control">
          <?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= html_escape($r['role_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-check"><input type="checkbox" name="is_active" id="editUserActive" value="1" class="form-check-input"> <label class="form-check-label" for="editUserActive">Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button><button type="submit" class="btn btn-primary">Perbarui</button></div>
  </form>
</div></div></div>
