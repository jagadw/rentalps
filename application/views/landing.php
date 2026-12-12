<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#11130f">
  <title>Joyverse</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/fonts.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
</head>
<body>
  <header class="nav">
    <div class="wrap nav-inner">
      <a class="brand" href="<?= site_url() ?>" aria-label="Joyverse, beranda">
        <i class="fas fa-gamepad brand-icon"></i>Joyverse
      </a>
      <nav class="nav-links" aria-label="Navigasi utama">
        <a href="#paket">Paket</a>
        <a href="#galeri">Galeri</a>
        <a href="#cerita">Cerita pemain</a>
        <a href="#lokasi">Lokasi</a>
      </nav>
      <div class="nav-action">
        <a href="<?= site_url('auth') ?>">Masuk</a>
        <a class="button" href="#paket">Lihat paket <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </header>

  <main>
    <section class="hero">
      <img class="hero-image" src="<?= base_url('assets/img/hero-gaming.jpg') ?>" alt="" fetchpriority="high">
      <div class="wrap hero-content">
        <h1>Waktunya<br>main <span>bareng.</span></h1>
        <p class="hero-copy">Satu tempat buat nongkrong, mabar sampai lupa waktu dan menikmati game favorit di layar yang lebih besar.</p>
        <div class="hero-actions">
          <a class="button" href="#paket">Temukan paketmu <span aria-hidden="true">↗</span></a>
          <a class="text-link" href="#galeri">Lihat galeri
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m7 4 6 6-6 6"/></svg>
          </a>
        </div>
      </div>
    </section>

    <section class="intro" aria-label="Keunggulan Joyverse">
      <div class="wrap intro-inner">
        <div>
          <div class="intro-label">Main tanpa ribet</div>
          <h2 class="intro-title">Datang, pilih, langsung main.</h2>
        </div>
        <!-- <div class="intro-points">
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 4.5 6v5.5c0 4.7 3.2 7.8 7.5 9.5 4.3-1.7 7.5-4.8 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>Konsol terawat</div>
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h16v12H4zM8 21h8m-4-4v4"/><path d="M8 10h.01M12 10h.01M16 10h.01"/></svg>Layar lega</div>
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Paket fleksibel</div>
        </div> -->
      </div>
    </section>

    <section class="pricing" id="paket">
      <div class="wrap">
        <div class="section-top">
          <div>
            <div class="eyebrow">Pilih konsolmu</div>
            <h2 class="section-heading">Mulai dari satu jam.</h2>
          </div>
          <p class="section-copy">Mau pemanasan sebentar atau lanjut sampai malam? Ada pilihan buat tiap gaya main.</p>
        </div>
        <?php if (!empty($packages)): ?>
          <div class="price-grid">
            <?php foreach (['PS3', 'PS4', 'PS5'] as $console): ?>
              <?php if (isset($packages[$console])): $package = $packages[$console]; ?>
                <article class="price-card <?= $console === 'PS5' ? 'featured' : '' ?>">
                  <div class="price-top">
                    <span class="console-label"><?= html_escape($console) ?></span>
                    <span class="console-tag"><?= (int)$package['durasi_jam'] ?> jam</span>
                  </div>
                  <div class="price"><?= 'Rp' . number_format((float)$package['harga'], 0, ',', '.') ?><small> / paket</small></div>
                  <p class="package-name"><?= html_escape($package['nama_paket']) ?></p>
                  <div class="price-rule"></div>
                  <div class="price-detail"><span>Durasi</span><strong><?= (int)$package['durasi_jam'] ?> jam main</strong></div>
                </article>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="empty-prices">Paket sedang diperbarui. Silakan hubungi kami untuk info tarif terbaru.</div>
        <?php endif; ?>
      </div>
    </section>

    <section class="gallery" id="galeri">
      <div class="wrap">
        <div class="gallery-head">
          <div>
            <div class="eyebrow">Ruang untuk mabar</div>
            <h2 class="section-heading">Nyaman bikin nambah lagi.</h2>
          </div>
          <p class="section-copy">Setup simpel, layar lega dan teman-teman yang bikin ngegame makin seru.</p>
        </div>
        <div class="gallery-grid">
          <figure class="gallery-item">
            <img src="<?= base_url('assets/img/gallery-console.jpg') ?>" alt="Konsol PlayStation untuk sesi bermain" loading="lazy">
            <figcaption class="gallery-caption">Pilih konsol, pilih game, gas.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('assets/img/gallery-controller.jpg') ?>" alt="Controller untuk bermain bersama" loading="lazy">
            <figcaption class="gallery-caption">Main santai atau serius?</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('assets/img/gallery-lounge.jpg') ?>" alt="galeri gaming yang nyaman" loading="lazy">
            <figcaption class="gallery-caption">Tempat kumpul, bukan cuma tempat main.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('assets/img/hero-gaming.jpg') ?>" alt="Keseruan bermain game bersama" loading="lazy">
            <figcaption class="gallery-caption">Yang penting rematch.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('assets/img/gallery-screen.jpg') ?>" alt="Ruang bermain dengan layar besar" loading="lazy">
            <figcaption class="gallery-caption">Ambil tempat favoritmu.</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <section class="testimonial" id="cerita">
      <div class="wrap quote-layout">
        <div>
          <div class="eyebrow">Cerita dari pemain</div>
          <div class="quote-mark" aria-hidden="true">“</div>
          <blockquote class="quote">“Tempatnya nyaman buat mabar. Tahu-tahu sudah waktunya nambah satu jam lagi.”</blockquote>
          <div class="quote-by">
            <div class="avatar" aria-hidden="true">AR</div>
            <div><strong>Andi R.</strong><span>Pemain Joyverse</span></div>
          </div>
        </div>
        <div class="quote-photo">
          <img src="<?= base_url('assets/img/hero-gaming.jpg') ?>" alt="Teman-teman menikmati permainan bersama" loading="lazy">
        </div>
      </div>
    </section>

    <section class="visit" id="lokasi">
      <div class="wrap visit-grid">
        <div>
          <div class="eyebrow">Mampir ke Joyverse</div>
          <h2 class="section-heading">Ketemu di ruang main.</h2>
          <p class="visit-copy">Ajak temanmu, pilih konsol favorit, lalu mulai game. Kami tunggu kedatanganmu.</p>
          <div class="visit-details">
            <div>
              <div class="detail-label">Lokasi</div>
              <div class="detail-value">Denpasar, Bali</div>
              <div class="detail-sub">Jl. Terus No. 123</div>
            </div>
            <div>
              <div class="detail-label">Jam operasional</div>
              <div class="detail-value">Setiap hari</div>
              <div class="detail-sub">10.00 – 23.00 WITA</div>
            </div>
          </div>
        </div>
        <div class="map-card">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.4204655764142!2d115.19399807489722!3d-8.651499688007066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd241a9ebfef083%3A0x5975a008047c26fd!2sRENTAL%20PS%20TERDEKAT%20PS%203%20PS%204%20PS%205!5e0!3m2!1sid!2sid!4v1796634487162!5m2!1sid!2sid" width="600" height="450" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="brand" href="<?= site_url() ?>">
        <i class="fas fa-gamepad brand-icon"></i>Joyverse
      </a>
      <div>&copy; <?= date('Y') ?> Joyverse. All rights reserved.</div>
    </div>
  </footer>
</body>
</html>
