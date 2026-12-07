<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Joyverse</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/argon-dashboard@1.2.0/assets/css/argon.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-default">
  <div class="main-content">
    <div class="header bg-gradient-primary py-7 py-lg-8">
      <div class="container text-center">
        <h1 class="text-white"><i class="fas fa-gamepad mr-2"></i>Joyverse</h1>
        <p class="text-lead text-light">Sistem Informasi Manajemen Penyewaan PlayStation Berbasis RBAC</p>
      </div>
    </div>
    <div class="container mt--7 pb-5">
      <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
          <div class="card bg-secondary border-0 mb-0">
            <div class="card-body px-lg-5 py-lg-5">
              <div class="text-center text-muted mb-4"><small>Masuk dengan akun terdaftar</small></div>
              <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger text-sm"><?= $this->session->flashdata('error') ?></div>
              <?php endif; ?>
              <?php if (validation_errors()): ?>
                <div class="alert alert-danger text-sm"><?= validation_errors() ?></div>
              <?php endif; ?>
              <form method="post" action="<?= site_url('auth') ?>">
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
        </div>
      </div>
    </div>
  </div>
</body>
</html>
