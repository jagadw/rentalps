<?php
/**
 * @var array $user
 */
?>
<div class="card">
  <div class="card-header"><h3 class="mb-0">Profil Pengguna</h3></div>
  <div class="card-body">
    <form method="post" action="<?= site_url('profile/update') ?>">
      <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
      <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" value="<?= html_escape($user['name']) ?>" class="form-control" required></div>
      <div class="form-group"><label>Email</label><input type="email" value="<?= html_escape($user['email']) ?>" class="form-control" readonly></div>
      <div class="form-group"><label>Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
      <button type="submit" class="btn btn-primary">Perbarui Profil</button>
    </form>
  </div>
</div>
