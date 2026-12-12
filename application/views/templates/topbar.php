<?php
/**
 * @var string $title
 */
?>
<nav class="navbar navbar-top navbar-expand navbar-dark bg-primary border-bottom">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <button type="button" class="btn btn-sm btn-link text-white d-md-none mr-2 p-1" id="btnSidenavToggle" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
      <span class="h4 mb-0 text-white text-uppercase text-truncate"><?= html_escape($title ?? 'Dashboard') ?></span>
      <ul class="navbar-nav align-items-center ml-auto">
        <li class="nav-item dropdown">
          <a class="nav-link pr-0" href="<?= site_url('profile') ?>">
            <div class="media align-items-center">
              <span class="avatar avatar-sm rounded-circle bg-white text-primary font-weight-bold">
                <?= htmlspecialchars(strtoupper(substr((string)($this->session->userdata('name') ?? ''), 0, 1)), ENT_QUOTES, 'UTF-8') ?>
              </span>
              <div class="media-body ml-2 d-none d-lg-block">
                <span class="mb-0 text-sm font-weight-bold text-white"><?= htmlspecialchars((string)($this->session->userdata('name') ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                <small class="d-block text-white-50"><?= htmlspecialchars((string)($this->session->userdata('role_name') ?? ''), ENT_QUOTES, 'UTF-8') ?></small>
              </div>
            </div>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body pt-4">
      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('success') ?>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <?= $this->session->flashdata('error') ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<div class="container-fluid mt--5">
