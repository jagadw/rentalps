<?php
/**
 * @var array $role
 * @var array $menus
 */
?>
<div class="card">
  <div class="card-header"><h3 class="mb-0">Matriks Hak Akses Menu: <?= $role['role_name'] ?></h3></div>
  <form method="post" action="<?= site_url('roles/change_access') ?>">
    <input type="hidden" name="role_id" value="<?= $role['id'] ?>">
    <div class="card-body">
      <?php foreach ($menus as $m): ?>
      <div class="custom-control custom-checkbox mb-2">
        <input class="custom-control-input" id="menu_<?= $m['id'] ?>" type="checkbox" name="menu_ids[]" value="<?= $m['id'] ?>" <?= check_role_menu($role['id'], $m['id']) ?>>
        <label class="custom-control-label" for="menu_<?= $m['id'] ?>"><?= $m['title'] ?> (<code>/<?= $m['url'] ?></code>)</label>
      </div>
      <?php endforeach; ?>
      <button type="submit" class="btn btn-primary mt-3">Simpan Matriks Akses</button>
      <a href="<?= site_url('roles') ?>" class="btn btn-secondary mt-3">Kembali</a>
    </div>
  </form>
</div>
