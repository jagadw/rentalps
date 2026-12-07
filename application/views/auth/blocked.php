<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>403 Akses Ditolak</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/argon-dashboard@1.2.0/assets/css/argon.css">
</head>
<body class="bg-secondary">
  <div class="container py-8 text-center">
    <h1 class="display-1 text-danger font-weight-bold">403</h1>
    <h2 class="mb-3">Akses Ditolak (Forbidden)</h2>
    <p class="text-muted mb-4">Role <strong><?= htmlspecialchars((string)($this->session->userdata('role_name') ?? 'Guest'), ENT_QUOTES, 'UTF-8') ?></strong> tidak memiliki izin mengakses halaman ini.</p>
    <a href="<?= site_url('dashboard') ?>" class="btn btn-primary">Kembali ke Dashboard</a>
  </div>
</body>
</html>
