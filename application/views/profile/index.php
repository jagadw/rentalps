<?php
/**
 * @var array $user
 */
?>
<div class="card">
  <div class="card-header"><h3 class="mb-0">Profil Pengguna</h3></div>
  <div class="card-body">
    <form method="post" action="<?= site_url('profile/update') ?>">
      <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" value="<?= $user['name'] ?>" class="form-control" required></div>
      <div class="form-group"><label>Email</label><input type="email" value="<?= $user['email'] ?>" class="form-control" readonly></div>
      <div class="form-group"><label>Password Baru (kosongkan jika tidak diubah)</label><input type="password" name="password" class="form-control"></div>
      <button type="submit" class="btn btn-primary">Perbarui Profil</button>
    </form>
  </div>
</div>
