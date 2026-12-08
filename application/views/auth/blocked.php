<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Akses Ditolak - Joyverse</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/argon.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="blocked-page">
  <div class="container py-8 text-center">
    <div class="blocked-code mb-3">403</div>
    <h2 class="mb-3">Akses Ditolak (Forbidden)</h2>
    <p class="text-muted mb-4">Role <strong><?= htmlspecialchars((string)($this->session->userdata('role_name') ?? 'Guest'), ENT_QUOTES, 'UTF-8') ?></strong> tidak memiliki izin mengakses halaman ini.</p>
    <a href="<?= site_url('dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
  </div>
</body>
</html>
