<?php
/**
 * @var array $role
 * @var array $menus
 */
?>
<div class="card">
  <div class="card-header"><h3 class="mb-0">Matriks Hak Akses Menu: <?= html_escape($role['role_name']) ?></h3></div>
  <form method="post" action="<?= site_url('roles/change_access') ?>">
    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
    <input type="hidden" name="role_id" value="<?= (int)$role['id'] ?>">
    <div class="card-body">
      <?php foreach ($menus as $m): ?>
      <div class="custom-control custom-checkbox mb-2">
        <input class="custom-control-input" id="menu_<?= (int)$m['id'] ?>" type="checkbox" name="menu_ids[]" value="<?= (int)$m['id'] ?>" <?= check_role_menu($role['id'], $m['id']) ?>>
        <label class="custom-control-label" for="menu_<?= (int)$m['id'] ?>"><?= html_escape($m['title']) ?> (<code>/<?= html_escape($m['url']) ?></code>)</label>
      </div>
      <?php endforeach; ?>
      <button type="submit" class="btn btn-primary mt-3">Simpan Matriks Akses</button>
      <a href="<?= site_url('roles') ?>" class="btn btn-secondary mt-3">Kembali</a>
    </div>
  </form>
</div>
