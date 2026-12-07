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
          <td><?= $r['id'] ?></td>
          <td><strong><?= $r['role_name'] ?></strong></td>
          <td><?= $r['description'] ?></td>
          <td><a href="<?= site_url('roles/access/'.$r['id']) ?>" class="btn btn-sm btn-warning">Atur Hak Akses</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal fade" id="modalRole"><div class="modal-dialog"><div class="modal-content">
  <form method="post" action="<?= site_url('roles/store') ?>">
    <div class="modal-header"><h5 class="modal-title">Tambah Role</h5></div>
    <div class="modal-body">
      <div class="form-group"><label>Nama Role</label><input type="text" name="role_name" class="form-control" required></div>
      <div class="form-group"><label>Deskripsi</label><textarea name="description" class="form-control"></textarea></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
  </form>
</div></div></div>
