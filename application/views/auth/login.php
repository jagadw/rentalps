<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#131510">
  <title>Login - Joyverse</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/argon.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="auth-page">
  <div class="main-content">
    <div class="auth-hero">
      <div class="container text-center">
        <h1><i class="fas fa-gamepad mr-2 brand-icon"></i>Joyverse</h1>
        <p class="text-lead mb-0">Silakan masuk ke akun Anda!</p>
      </div>
    </div>
    <div class="container mt--6 pb-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card auth-card mb-3">
            <div class="card-body px-lg-5 py-lg-5">
              <div class="text-center text-muted mb-4"><small>Masuk dengan akun terdaftar</small></div>
              <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger text-sm"><?= $this->session->flashdata('error') ?></div>
              <?php endif; ?>
              <?php if (validation_errors()): ?>
                <div class="alert alert-danger text-sm"><?= validation_errors() ?></div>
              <?php endif; ?>
              <form method="post" action="<?= site_url('auth') ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                <div class="form-group mb-3">
                  <input class="form-control" name="email" placeholder="Email" type="email" required>
                </div>
                <div class="form-group">
                  <input class="form-control" name="password" placeholder="Password" type="password" required>
                </div>
                <div class="text-center">
                  <button type="submit" class="btn btn-primary my-4 btn-block">Masuk</button>
                </div>
              </form>
            </div>
          </div>
          <div class="text-center">
            <a href="<?= site_url() ?>" class="auth-back-link">&lt; Kembali ke Beranda</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
