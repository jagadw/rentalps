<nav class="sidenav navbar navbar-vertical fixed-left navbar-expand-xs navbar-dark" id="sidenav-main">
  <div class="scrollbar-inner">
    <div class="sidenav-header align-items-center">
      <a class="navbar-brand" href="<?= site_url('dashboard') ?>">
        <span class="font-weight-bold text-white"><i class="fas fa-gamepad mr-2"></i>Joyverse</span>
      </a>
    </div>
    <div class="navbar-inner">
      <div class="collapse navbar-collapse" id="sidenav-collapse-main">
        <ul class="navbar-nav">
          <?php $menus = get_user_menus(); $seg = strtolower($this->uri->segment(1) ?: 'dashboard'); ?>
          <?php foreach ($menus as $m): ?>
          <li class="nav-item">
            <a class="nav-link <?= ($seg == $m['url']) ? 'active font-weight-bold' : '' ?>" href="<?= site_url($m['url']) ?>">
              <i class="<?= html_escape($m['icon']) ?>"></i>
              <span class="nav-link-text"><?= html_escape($m['title']) ?></span>
            </a>
          </li>
          <?php endforeach; ?>
          <li class="nav-item mt-3">
            <a class="nav-link text-danger" href="<?= site_url('auth/logout') ?>">
              <i class="ni ni-user-run text-danger"></i>
              <span class="nav-link-text">Keluar</span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
<div class="main-content" id="panel">
