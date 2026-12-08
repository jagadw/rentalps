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
          <td><?= $u['name'] ?></td>
          <td><?= $u['email'] ?></td>
          <td><span class="badge badge-primary"><?= $u['role_name'] ?></span></td>
          <td><?= $u['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Nonaktif</span>' ?></td>
          <td><a href="<?= site_url('users/toggle_status/'.$u['id']) ?>" class="btn btn-sm btn-outline-primary">Toggle Aktif</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalUser"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('users/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Pengguna</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama</label><input type="text" name="name" class="form-control" required></div>
      <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
      <div class="form-group"><label>Role</label>
        <select name="role_id" class="form-control">
          <?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= $r['role_name'] ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-check"><input type="checkbox" name="is_active" value="1" checked class="form-check-input"> <label class="form-check-label">Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
