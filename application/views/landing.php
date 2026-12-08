<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @var array $packages
 * @var array $title
 */
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#11130f">
  <title><?= html_escape($title) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink: #171914;
      --muted: #73766d;
      --paper: #f5f4ef;
      --white: #fffefa;
      --lime: #d7fb63;
      --line: #e6e5de;
      --display: "Space Grotesk", sans-serif;
      --body: "DM Sans", sans-serif;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; color: var(--ink); background: var(--paper); font: 16px/1.6 var(--body); -webkit-font-smoothing: antialiased; }
    a { color: inherit; text-decoration: none; }
    img { display: block; width: 100%; object-fit: cover; }
    .wrap { width: min(1120px, calc(100% - 48px)); margin-inline: auto; }
    .eyebrow { display: flex; align-items: center; gap: 9px; color: #777a70; font-size: 11px; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; }
    .eyebrow::before { width: 7px; height: 7px; border-radius: 50%; background: #9ac53b; content: ""; }
    .section-heading { max-width: 550px; margin: 12px 0 0; font: 600 clamp(32px, 4vw, 48px)/1.08 var(--display); letter-spacing: -.055em; }
    .section-copy { max-width: 420px; margin: 16px 0 0; color: var(--muted); font-size: 15px; }
    .button { display: inline-flex; min-height: 48px; align-items: center; justify-content: center; gap: 11px; padding: 0 21px; border: 0; border-radius: 4px; background: var(--lime); color: #161812; font-size: 13px; font-weight: 700; transition: transform .2s ease, background .2s ease; }
    .button:hover { transform: translateY(-2px); background: #c9ef54; }
    .button svg { width: 15px; height: 15px; }

    .nav { position: absolute; z-index: 2; top: 0; left: 0; width: 100%; color: #fff; }
    .nav-inner { display: flex; height: 82px; align-items: center; justify-content: space-between; border-bottom: 1px solid rgb(255 255 255 / 16%); }
    .brand { display: inline-flex; align-items: center; gap: 10px; font: 700 20px var(--display); letter-spacing: -.06em; }
    .brand-mark { display: grid; width: 31px; height: 31px; place-items: center; border-radius: 9px; background: var(--lime); color: var(--ink); }
    .brand-mark svg { width: 18px; height: 18px; }
    .nav-links { display: flex; align-items: center; gap: 34px; color: rgb(255 255 255 / 78%); font-size: 12px; }
    .nav-links a:hover { color: #fff; }
    .nav-action { display: flex; align-items: center; gap: 20px; font-size: 12px; font-weight: 600; }
    .nav-action .button { min-height: 39px; padding-inline: 16px; }

    .hero { position: relative; display: flex; min-height: 690px; align-items: center; overflow: hidden; background: #131510; color: white; }
    .hero-image { position: absolute; inset: 0; width: 100%; height: 100%; object-position: center 54%; opacity: .63; }
    .hero::after { position: absolute; inset: 0; background: linear-gradient(90deg, rgb(15 17 13 / 92%) 0%, rgb(15 17 13 / 72%) 43%, rgb(15 17 13 / 18%) 100%), linear-gradient(0deg, rgb(15 17 13 / 35%), transparent 40%); content: ""; }
    .hero-content { position: relative; z-index: 1; padding-top: 68px; }
    .hero .eyebrow { color: #d2d3cb; }
    .hero h1 { max-width: 660px; margin: 22px 0 0; font: 600 clamp(52px, 7.5vw, 88px)/.99 var(--display); letter-spacing: -.075em; }
    .hero h1 span { color: var(--lime); }
    .hero-copy { max-width: 440px; margin: 23px 0 0; color: rgb(255 255 255 / 73%); font-size: 16px; }
    .hero-actions { display: flex; align-items: center; gap: 24px; margin-top: 31px; }
    .text-link { display: inline-flex; align-items: center; gap: 8px; color: white; font-size: 13px; font-weight: 600; }
    .text-link svg { width: 15px; height: 15px; }
    .hero-note { display: flex; align-items: center; gap: 10px; margin-top: 65px; color: rgb(255 255 255 / 68%); font-size: 11px; }
    .hero-note strong { color: white; font-weight: 600; }
    .hero-note span { width: 1px; height: 14px; background: rgb(255 255 255 / 32%); }

    .intro { padding: 36px 0; border-bottom: 1px solid var(--line); background: var(--white); }
    .intro-inner { display: flex; align-items: center; justify-content: space-between; gap: 28px; }
    .intro-label { color: #7a7c73; font-size: 10px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; }
    .intro-title { margin: 3px 0 0; font: 600 21px var(--display); letter-spacing: -.04em; }
    .intro-points { display: flex; gap: clamp(24px, 6vw, 78px); }
    .intro-point { display: flex; align-items: center; gap: 11px; color: #55584f; font-size: 12px; }
    .intro-point svg { width: 19px; height: 19px; flex: 0 0 auto; color: #6a8b2a; }

    .pricing { padding: 112px 0 118px; }
    .section-top { display: flex; align-items: end; justify-content: space-between; gap: 30px; margin-bottom: 39px; }
    .section-top .section-copy { margin-bottom: 3px; }
    .price-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .price-card { position: relative; min-height: 254px; padding: 26px; border: 1px solid #e6e5de; border-radius: 5px; background: var(--white); }
    .price-card.featured { border-color: var(--ink); background: var(--ink); color: white; }
    .price-top { display: flex; align-items: center; justify-content: space-between; }
    .console-label { font: 600 16px var(--display); letter-spacing: -.03em; }
    .console-tag { padding: 5px 9px; border: 1px solid var(--line); border-radius: 3px; color: #7b7d75; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .featured .console-tag { border-color: #484a43; color: #d4d5ce; }
    .price { margin-top: 38px; font: 600 37px/1 var(--display); letter-spacing: -.06em; }
    .price small { font: 500 12px var(--body); letter-spacing: 0; }
    .package-name { margin: 9px 0 0; color: #77796f; font-size: 12px; }
    .featured .package-name { color: #b6b8af; }
    .price-rule { height: 1px; margin: 20px 0 16px; background: var(--line); }
    .featured .price-rule { background: #34372f; }
    .price-detail { display: flex; justify-content: space-between; color: #75776e; font-size: 11px; }
    .featured .price-detail { color: #c1c3ba; }
    .price-detail strong { color: var(--ink); font-weight: 600; }
    .featured .price-detail strong { color: white; }
    .empty-prices { padding: 26px; border: 1px solid var(--line); border-radius: 5px; background: var(--white); color: var(--muted); font-size: 14px; }

    .gallery { padding: 105px 0 112px; background: #eae9e2; }
    .gallery-head { display: flex; align-items: end; justify-content: space-between; gap: 25px; margin-bottom: 36px; }
    .gallery-grid { display: grid; grid-template-columns: 1.18fr .82fr .82fr; grid-template-rows: 225px 175px; gap: 12px; }
    .gallery-item { position: relative; overflow: hidden; border-radius: 4px; background: #d5d4ce; }
    .gallery-item:first-child { grid-row: span 2; }
    .gallery-item img { height: 100%; transition: transform .5s ease; }
    .gallery-item:hover img { transform: scale(1.035); }
    .gallery-caption { position: absolute; right: 12px; bottom: 12px; left: 12px; padding: 10px 12px; border: 1px solid rgb(255 255 255 / 20%); border-radius: 3px; background: rgb(20 21 17 / 55%); color: white; font-size: 11px; backdrop-filter: blur(8px); }

    .testimonial { padding: 108px 0 115px; background: var(--white); }
    .quote-layout { display: grid; grid-template-columns: .75fr 1.25fr; align-items: center; gap: 75px; }
    .quote-mark { color: #a3c548; font: 600 82px/.7 var(--display); }
    .quote { margin: 25px 0 0; font: 500 clamp(23px, 3vw, 35px)/1.35 var(--display); letter-spacing: -.045em; }
    .quote-by { display: flex; align-items: center; gap: 12px; margin-top: 27px; }
    .avatar { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 50%; background: #e9eddc; color: #596c30; font: 700 12px var(--display); }
    .quote-by strong { display: block; font-size: 12px; }
    .quote-by span { color: var(--muted); font-size: 11px; }
    .quote-photo { height: 335px; overflow: hidden; border-radius: 4px; }
    .quote-photo img { height: 100%; }

    .visit { padding: 104px 0; background: #191b16; color: white; }
    .visit-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 70px; }
    .visit .eyebrow { color: #c4c6bc; }
    .visit .section-heading { max-width: 430px; }
    .visit-copy { max-width: 380px; margin: 19px 0 0; color: #b6b8af; font-size: 14px; }
    .visit-details { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; margin-top: 33px; }
    .detail-label { color: #96998f; font-size: 10px; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
    .detail-value { margin-top: 8px; font-size: 14px; font-weight: 600; }
    .detail-sub { margin-top: 3px; color: #aeb0a7; font-size: 11px; }
    .map-card { position: relative; display: flex; min-height: 315px; align-items: end; overflow: hidden; border-radius: 4px; background: #373a2e; }
    .map-card img { position: absolute; inset: 0; height: 100%; opacity: .67; filter: grayscale(1); }
    .map-card::after { position: absolute; inset: 0; background: linear-gradient(0deg, rgb(14 15 13 / 85%), transparent 70%); content: ""; }
    .map-label { position: relative; z-index: 1; padding: 23px; }
    .map-label strong { display: block; font: 600 19px var(--display); }
    .map-label span { display: block; margin-top: 4px; color: #c4c6bc; font-size: 11px; }
    .map-pin { position: absolute; z-index: 1; top: 37%; left: 54%; display: grid; width: 38px; height: 38px; place-items: center; border: 1px solid rgb(255 255 255 / 55%); border-radius: 50%; background: var(--lime); color: var(--ink); box-shadow: 0 0 0 9px rgb(215 251 99 / 18%); }
    .map-pin svg { width: 17px; height: 17px; }

    .footer { padding: 26px 0; background: #191b16; color: #aeb0a7; }
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; border-top: 1px solid #33352f; padding-top: 24px; font-size: 10px; }
    .footer .brand { color: white; font-size: 16px; }
    .footer .brand-mark { width: 25px; height: 25px; border-radius: 7px; }
    .footer .brand-mark svg { width: 15px; height: 15px; }

    @media (max-width: 760px) {
      .wrap { width: min(100% - 36px, 560px); }
      .nav-inner { height: 70px; }
      .nav-links { display: none; }
      .nav-action { gap: 12px; }
      .nav-action > a:first-child { display: none; }
      .hero { min-height: 650px; }
      .hero-image { object-position: 62% center; }
      .hero::after { background: linear-gradient(90deg, rgb(15 17 13 / 88%), rgb(15 17 13 / 47%)), linear-gradient(0deg, rgb(15 17 13 / 40%), transparent 50%); }
      .hero h1 { max-width: 540px; font-size: clamp(52px, 12vw, 73px); }
      .hero-content { padding-top: 60px; }
      .hero-note { margin-top: 52px; }
      .intro-inner { align-items: flex-start; flex-direction: column; }
      .intro-points { flex-wrap: wrap; gap: 15px 25px; }
      .pricing, .gallery, .testimonial { padding: 78px 0; }
      .section-top, .gallery-head { align-items: flex-start; flex-direction: column; }
      .section-top .section-copy { margin-top: 0; }
      .price-grid { grid-template-columns: 1fr; gap: 11px; }
      .price-card { min-height: 0; padding: 23px; }
      .price { margin-top: 27px; }
      .price-rule { margin: 16px 0 13px; }
      .gallery-grid { grid-template-columns: 1fr 1fr; grid-template-rows: 230px 160px 160px; }
      .gallery-item:first-child { grid-column: span 2; grid-row: auto; }
      .quote-layout { grid-template-columns: 1fr; gap: 35px; }
      .quote-photo { height: 260px; }
      .visit { padding: 78px 0; }
      .visit-grid { grid-template-columns: 1fr; gap: 37px; }
      .map-card { min-height: 260px; }
    }
    @media (max-width: 420px) {
      .wrap { width: calc(100% - 32px); }
      .hero-actions { align-items: flex-start; flex-direction: column; gap: 17px; }
      .hero-note { align-items: flex-start; flex-wrap: wrap; gap: 8px; }
      .intro-points { flex-direction: column; }
      .visit-details { grid-template-columns: 1fr; gap: 19px; }
      .footer-inner { align-items: flex-start; flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <header class="nav">
    <div class="wrap nav-inner">
      <a class="brand" href="<?= site_url() ?>" aria-label="Joyverse, beranda">
        <span class="text-white"><i class="fas fa-gamepad mr-2"></i>Joyverse</span>
      </a>
      <nav class="nav-links" aria-label="Navigasi utama">
        <a href="#paket">Paket</a>
        <a href="#suasana">Suasana</a>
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
      <img class="hero-image" src="https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&amp;fit=crop&amp;w=2000&amp;q=85" alt="" fetchpriority="high">
      <div class="wrap hero-content">
        <h1>Waktunya<br>main <span>bareng.</span></h1>
        <p class="hero-copy">Satu tempat buat adu jago, mabar sampai lupa waktu, dan menikmati game favorit di layar yang lebih besar.</p>
        <div class="hero-actions">
          <a class="button" href="#paket">Temukan paketmu <span aria-hidden="true">↗</span></a>
          <a class="text-link" href="#suasana">Lihat suasana
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m7 4 6 6-6 6"/></svg>
          </a>
        </div>
        <!-- <div class="hero-note"><strong>PS3, PS4 &amp; PS5</strong><span></span> Bawa teman, kami siapkan konsolnya</div> -->
      </div>
    </section>

    <section class="intro" aria-label="Keunggulan Joyverse">
      <div class="wrap intro-inner">
        <div>
          <div class="intro-label">Main tanpa ribet</div>
          <h2 class="intro-title">Datang, pilih, langsung main.</h2>
        </div>
        <div class="intro-points">
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3 4.5 6v5.5c0 4.7 3.2 7.8 7.5 9.5 4.3-1.7 7.5-4.8 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>Konsol terawat</div>
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 5h16v12H4zM8 21h8m-4-4v4"/><path d="M8 10h.01M12 10h.01M16 10h.01"/></svg>Layar lega</div>
          <div class="intro-point"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Paket fleksibel</div>
        </div>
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

    <section class="gallery" id="suasana">
      <div class="wrap">
        <div class="gallery-head">
          <div>
            <div class="eyebrow">Ruang untuk mabar</div>
            <h2 class="section-heading">Nyaman buat satu ronde lagi.</h2>
          </div>
          <p class="section-copy">Setup simpel, layar lega, dan teman-teman yang bikin pertandingan makin seru.</p>
        </div>
        <div class="gallery-grid">
          <figure class="gallery-item">
            <img src="https://images.unsplash.com/photo-1607853202273-797f1c22a38e?auto=format&amp;fit=crop&amp;w=1000&amp;h=900&amp;q=80" alt="Konsol PlayStation untuk sesi bermain" loading="lazy">
            <figcaption class="gallery-caption">Pilih konsol, pilih game, gas.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?auto=format&amp;fit=crop&amp;w=720&amp;h=500&amp;q=80" alt="Controller untuk bermain bersama" loading="lazy">
            <figcaption class="gallery-caption">Duel santai atau serius?</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://images.unsplash.com/photo-1592840496694-26d035b52b48?auto=format&amp;fit=crop&amp;w=720&amp;h=500&amp;q=80" alt="Suasana gaming yang nyaman" loading="lazy">
            <figcaption class="gallery-caption">Tempat kumpul, bukan cuma tempat main.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&amp;fit=crop&amp;w=2000&amp;q=85" alt="Keseruan bermain game bersama" loading="lazy">
            <figcaption class="gallery-caption">Yang penting rematch.</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&amp;fit=crop&amp;w=720&amp;h=500&amp;q=80" alt="Ruang bermain dengan layar besar" loading="lazy">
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
          <img src="https://images.unsplash.com/photo-1593305841991-05c297ba4575?auto=format&amp;fit=crop&amp;w=2000&amp;q=85" alt="Teman-teman menikmati permainan bersama" loading="lazy">
        </div>
      </div>
    </section>

    <section class="visit" id="lokasi">
      <div class="wrap visit-grid">
        <div>
          <div class="eyebrow">Mampir ke Joyverse</div>
          <h2 class="section-heading">Ketemu di ruang main.</h2>
          <p class="visit-copy">Ajak temanmu, pilih konsol favorit, lalu mulai pertandingan. Kami tunggu kedatanganmu.</p>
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
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.4204655764142!2d115.19399807489722!3d-8.651499688007066!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd241a9ebfef083%3A0x5975a008047c26fd!2sRENTAL%20PS%20TERDEKAT%20PS%203%20PS%204%20PS%205!5e0!3m2!1sid!2sid!4v1796634487162!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
          <!-- <span class="map-pin" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span> -->
          <!-- <div class="map-label"><strong>Joyverse</strong><span>Denpasar, Bali</span></div> -->
        </div>
      </div>
    </section>
  </main>
  <footer class="footer">
    <div class="wrap footer-inner">
      <a class="brand" href="<?= site_url() ?>">
          <i class="fas fa-gamepad mr-2"></i>
        </span>
        Joyverse
      </a>
      <div>&copy; <?= date('Y') ?> Joyverse. All rights reserved.</div>
    </div>
  </footer>
</body>
</html>
