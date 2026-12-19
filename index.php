<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';

$siteTitle     = 'ROYSTHEA DIGITAL';
$siteTagline   = 'TP77';
$siteDesc      = 'Toko digital, pulsa, PPOB, dan produk fisik ROYSTHEA77.';
$canonicalUrl  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'tp77.byethost4.com')
    . ($_SERVER['REQUEST_URI'] ?? '/index.php');
$themeColor    = '#ededed';
$bodyClass     = isset($_COOKIE['rd_theme']) && $_COOKIE['rd_theme'] === 'dark' ? 'dark-mode' : '';
?>
<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= htmlspecialchars($siteTitle . ' - ' . $siteTagline, ENT_QUOTES, 'UTF-8') ?></title>

  <script>
    (function () {
      try {
        var u = location.toString().replace(/\?m=0|&m=0|\?m=1|&m=1/g, '');
        if (u !== location.toString() && window.history && window.history.replaceState) {
          window.history.replaceState({}, document.title, u);
        }
        if (localStorage && localStorage.getItem('theme') === 'dark') {
          document.documentElement.classList.add('dark-mode');
        }
      } catch (e) {}
    })();
  </script>

  <!-- Primary Meta & Open Graph -->
  <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta name="author" content="<?= htmlspecialchars($siteTitle . ' Team', ENT_QUOTES, 'UTF-8') ?>"/>
  <meta name="application-name" content="<?= htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta name="description" content="<?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta property="og:type" content="website"/>
  <meta property="og:locale" content="id_ID"/>
  <meta property="og:site_name" content="<?= htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta property="og:title" content="<?= htmlspecialchars($siteTitle . ' - ' . $siteTagline, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta property="og:description" content="<?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta name="twitter:card" content="summary_large_image"/>
  <meta name="twitter:title" content="<?= htmlspecialchars($siteTitle . ' - ' . $siteTagline, ENT_QUOTES, 'UTF-8') ?>"/>
  <meta name="twitter:description" content="<?= htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>"/>

  <!-- Theme Color -->
  <meta name="theme-color" content="<?= $themeColor ?>"/>
  <meta name="msapplication-TileColor" content="<?= $themeColor ?>"/>
  <meta name="msapplication-navbutton-color" content="<?= $themeColor ?>"/>
  <meta name="apple-mobile-web-app-status-bar-style" content="<?= $themeColor ?>"/>
  <meta name="apple-mobile-web-app-capable" content="yes"/>

  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" media="print" onload="if(media!='all')media='all'"/>
  <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css"/></noscript>
  <script src="https://cdn.jsdelivr.net/gh/fontawesome-icon/icon@main/new.js"></script>

  <!-- ROYSTHEA Skin CSS (GitHub CDN) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/roysthea/ROYSTHEA@main/roysthea-skin.css"/>

  <style>
    :root {
      --rd-body: #ededed;
      --rd-body-color: #333333;
      --rd-body-font: normal normal 14px system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      --rd-font-sans-serif: system-ui, -apple-system, 'Segoe UI', Helvetica Neue, Arial, Noto Sans, Liberation Sans, sans-serif;
      --rd-header-svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1920 1080'%3E%3Cdefs%3E%3CradialGradient id='bgGrad' cx='50%25' cy='50%25' r='75%25' fx='30%25' fy='30%25'%3E%3Cstop offset='0%25' stop-color='%23FFD700'/%3E%3Cstop offset='35%25' stop-color='%23FF8C00'/%3E%3Cstop offset='70%25' stop-color='%23E65100'/%3E%3Cstop offset='100%25' stop-color='%238B2500'/%3E%3C/radialGradient%3E%3C/defs%3E%3Crect width='1920' height='1080' fill='url(%23bgGrad)'/%3E%3C/svg%3E");
      --rd-header-dasi: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='52' viewBox='0 0 60 52'%3E%3Crect width='60' height='52' fill='%232A0845'/%3E%3Cpath d='M30 0 L55 15 L55 45 L30 60 L5 45 L5 15 Z' fill='none' stroke='%23C77DFF' stroke-width='2' opacity='0.4'/%3E%3Cpolygon points='30,12 45,21 45,39 30,48 15,39 15,21' fill='%239D4EDD' opacity='0.25'/%3E%3C/svg%3E");
      --rd-header-jass-fill: %23ededed;
      --rd-header-jass-stroke: %23ffffff;
      --rd-header-jass-bg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 100' preserveAspectRatio='none'%3E%3Cpath d='M0,5 C400,60 600,60 1000,5 L1000,100 L0,100 Z' fill='%23ededed'/%3E%3Cpath d='M0,5 C400,60 600,60 1000,5' fill='none' stroke='%23ffffff' stroke-width='4'/%3E%3C/svg%3E");
      --rd-body-bg: #ffffff;
      --rd-primary: #f67938;
      --rd-heading-color: #000000;
      --rd-heading-link: #000000;
      --rd-heading-hover: #f67938;
      --rd-link-color: #f67938;
      --rd-link-hover: #f46013;
      --rd-blockquote: #f67938;
      --rd-btn-primary: #f67938;
      --rd-btn-primary-hover: #f46013;
      --rd-btn-light-hover: #000000;
      --rd-border-light: #efefef;
      --rd-bg-light: #f3f7f9;
      --rd-archive-bg: #fff;
      --rd-nav-color: #686868;
      --rd-nav-hover: #f67938;
      --rd-nav-selected: #f67938;
      --rd-dropdown-bg: #ffffff;
      --rd-dropdown-color: #686868;
      --rd-dropdown-hover: #f67938;
      --rd-dropdown-selected: #f67938;
      --rd-header-bg: #ffffff;
      --rd-header-color: #686868;
      --rd-header-border: #efefef;
      --rd-footer-bg: #212529;
      --rd-footer-color: #9fa6ad;
      --rd-footer-link: #9fa6ad;
      --rd-footer-border: #323539;
      --rd-socket-bg: #09080c;
      --rd-socket-color: #9fa6ad;
      --rd-popup-bg: #fff;
    }

    .dark-mode {
      --rd-body: #121212;
      --rd-body-bg: #121212;
      --rd-bg-light: #1e1e1e;
      --rd-archive-bg: #1a1a1a;
      --rd-popup-bg: #1a1a1a;
      --rd-body-color: #e0e0e0;
      --rd-heading-color: #ffffff;
      --rd-heading-link: #ffffff;
      --rd-blockquote: #b0b0b0;
      --rd-header-bg: #1a1a1a;
      --rd-header-color: #ffffff;
      --rd-nav-color: #e0e0e0;
      --rd-nav-hover: #bb86fc;
      --rd-nav-selected: #bb86fc;
      --rd-dropdown-bg: #242424;
      --rd-dropdown-color: #ffffff;
      --rd-dropdown-hover: #333333;
      --rd-dropdown-selected: #bb86fc;
      --rd-footer-bg: #1a1a1a;
      --rd-footer-color: #b0b0b0;
      --rd-footer-link: #ffffff;
      --rd-socket-bg: #111111;
      --rd-socket-color: #888888;
      --rd-border-light: #2d2d2d;
      --rd-header-border: #2d2d2d;
      --rd-footer-border: #2d2d2d;
      --rd-btn-primary: #bb86fc;
      --rd-btn-primary-hover: #3700b3;
      --rd-btn-light-hover: #ffffff;
      --rd-primary: #bb86fc;
      --rd-heading-hover: #bb86fc;
      --rd-link-color: #bb86fc;
      --rd-link-hover: #ffffff;
      --rd-header-jass-fill: %231a1a1a;
      --rd-header-jass-stroke: %232d2d2d;
      --rd-header-jass-bg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1000 100' preserveAspectRatio='none'%3E%3Cpath d='M0,5 C400,60 600,60 1000,5 L1000,100 L0,100 Z' fill='%231a1a1a'/%3E%3Cpath d='M0,5 C400,60 600,60 1000,5' fill='none' stroke='%232d2d2d' stroke-width='4'/%3E%3C/svg%3E");
    }

    #header-main,
    .header-navigation,
    #LinkList1 {
      display: flex !important;
      flex-wrap: wrap !important;
      justify-content: center !important;
      width: 100% !important;
      margin: 5px 0 !important;
      color: #ffffff !important;
      fill: currentColor !important;
    }
  </style>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<header class="header-navigation mp-header" content="itemid" id="header" itemid="#header" itemscope="itemscope" itemtype="https://schema.org/WPHeader">
<div class="container mp-header-inner" id="header-logo">
<a class="rd-brand-link" href="/index.php" title="ROYSTHEA DIGITAL - TP77">
<svg width="270" height="67" viewBox="0 0 270 67" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="ROYSTHEA77">
<rect width="270" height="67" fill="none" />
<g stroke="#ffffff" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round">
<path d="M10 55 H35 L45 40 H25 Z" />
<path d="M30 40 L45 20 L60 35" />
<path d="M60 35 L55 45" />
</g>
<text x="75" y="35" font-family="Arial, Helvetica, sans-serif" font-weight="bold" font-size="22" fill="#333333">
ROYSTHEA<tspan fill="#007700">77</tspan>
</text>
<text x="75" y="55" font-family="Arial, Helvetica, sans-serif" font-style="italic" font-size="10" fill="#444444">
Menembus Malam, Menjemput Siang
</text>
</svg>
</a>
</div>
</header>
<div class="header-dasi">
<input class="d-none" id="navbar-toggle" type="checkbox" />
<div class="container position-relative px-3 flex-nowrap mp-subnav-inner" id="header-main">
<div class="mp-header-left">
<button class="mp-icon-btn mp-cart-btn" onclick="scrollToCheckout()" title="Keranjang / Checkout" type="button">
<svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1.003 1.003 0 0 0 20 4H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
</button>
<button class="mp-icon-btn" onclick="openModal('helpModal')" title="Cara Order" type="button">
<svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
</button>
</div>
<div class="mp-header-center">
<div class="mp-search-wrap">
<input type="text" id="topSearchInput" class="mp-search-input" placeholder="Cari pulsa, data, game..." oninput="handleTopSearch(this.value)" />
</div>
</div>
<nav class="mp-subnav" aria-label="Navigasi Utama">
<a href="/index.php" class="mp-subnav-link">Beranda</a>
<a href="/store/" class="mp-subnav-link">Toko</a>
<a href="/blog/" class="mp-subnav-link">Blog &amp; Info</a>
<a href="/user/dashboard.php" class="mp-subnav-link">Member</a>
<a href="/admin/" class="mp-subnav-link">Admin</a>
</nav>
<div class="mp-header-right">
<button class="mp-icon-btn" onclick="toggleThemeMode()" title="Mode Terang / Gelap" type="button" id="themeToggleBtn">
<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
</button>
<?php if (isset($_SESSION['user_id'])): ?>
<a class="mp-user-pill" href="/user/dashboard.php"><?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
<?php else: ?>
<a class="mp-rd-guest-link" href="/user/login.php" title="Login / Daftar Member">RD</a>
<?php endif; ?>
<label class="mp-icon-btn" for="navbar-toggle" title="Menu">☰</label>
</div>
</div>
</div>
<div class="header-jass" aria-hidden="true">
</div>

<div class="rd-below-search-logo">
<div class="rd-below-search-inner">
<div class="rd-brand-badge">
<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
<div>
<div class="rd-brand-title">ROYSTHEA77</div>
<div class="rd-brand-tag">Menembus Malam, Menjemput Siang</div>
</div>
</div>
<div class="rd-brand-actions">
<a href="store/" class="rd-pill-link">Shop</a>
<a href="blog/" class="rd-pill-link">Blog</a>
</div>
</div>
</div>
<main class="mp-container">
<!-- Hero Card ala Referensi + Identitas ROYSTHEA77 dari XML -->
<section class="mp-hero-card rd-pattern-layer">
<div class="mp-hero-top">
<div class="mp-hero-brand">
<svg width="42" height="42" viewBox="0 0 60 52" fill="none">
<g stroke="#18181b" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
<path d="M8 42 H32 L42 27 H22 Z"/>
<path d="M27 27 L42 9 L56 23"/>
<path d="M56 23 L51 32"/>
</g>
</svg>
<div>
<h1>ROYSTHEA<span>77</span></h1>
<div class="mp-tagline">Menembus Malam, Menjemput Siang</div>
</div>
</div>
<a class="mp-hero-pill" href="blog/index.php" title="Buka Blog">
<span>Blog</span>
<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
</a>
</div>
<div class="mp-hero-stat">
<?php if (isset($_SESSION['user_id'])): ?>
<div class="mp-hero-stat-label">Member &bull; <?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
<div class="mp-hero-stat-val"><?php echo $user_paid_count; ?> Transaksi Selesai</div>
<?php else: ?>
<div class="mp-hero-stat-label">ROYSTHEA DIGITAL &bull; PayPal (USD)</div>
<div class="mp-hero-stat-val">Digital &amp; Produk Fisik</div>
<?php endif; ?>
</div>
<div class="mp-hero-bottom-bar">
<?php if (!isset($_SESSION['user_id'])): ?>
<span>Masuk dengan akun member untuk SN, Token &amp; Resi</span>
<a class="mp-round-go" href="user/login.php" title="Login"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg></a>
<?php else: ?>
<span>Cek SN, Token PLN &amp; Nomor Resi di Dashboard</span>
<a class="mp-round-go" href="user/dashboard.php" title="Dashboard"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg></a>
<?php endif; ?>
</div>
</section>
<div class="mp-alert" id="globalAlert"></div>
<!-- Card 1: Tujuan / Penerima -->
<section class="mp-app-card">
<div class="mp-card-head">
<div>
<h2>Tujuan / Penerima</h2>
<p class="mp-card-sub">Nomor HP / ID Tujuan / Nama &amp; Alamat Penerima</p>
</div>
<button class="mp-pill-action" onclick="document.getElementById('custTarget').focus()" type="button">
<span>Isi</span>
<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
</button>
</div>
<input class="mp-input" id="custTarget" placeholder="Nomor HP / ID Tujuan / Nama Penerima Barang" type="text"/>
<div id="physicalAddressBox" style="display:none;">
<textarea class="mp-textarea" id="shippingAddress" rows="3" placeholder="Alamat Lengkap Pengiriman Barang (Jalan, No. Rumah, Kelurahan, Kecamatan, Kota, Kode Pos)"></textarea>
</div>
</section>
<!-- Card 2: Kategori Ikon + Kartu Produk Gelap ROYSTHEA77 -->
<section class="mp-app-card">
<div class="mp-card-head">
<h2>Kategori &amp; Produk</h2>
<button class="mp-pill-action" onclick="filterCat('all', document.querySelector('.mp-cat-tile[data-slug=all]'))" type="button">
<span>Lihat semua</span>
<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
</button>
</div>
<div class="mp-cat-grid" id="categoryTabs">
<button class="mp-cat-tile active" data-slug="all" onclick="filterCat('all', this)" type="button">
<div class="mp-cat-icon-box"><?php echo $catIcons['all']; ?></div>
<span>Semua</span>
</button>
<?php foreach ($categories as $cat):
$slug = $cat['slug'];
$icon = $catIcons[$slug] ?? $catIcons['all'];
?>
<button class="mp-cat-tile" data-slug="<?php echo htmlspecialchars($slug); ?>" onclick="filterCat('<?php echo htmlspecialchars($slug); ?>', this)" type="button">
<div class="mp-cat-icon-box"><?php echo $icon; ?></div>
<span><?php echo htmlspecialchars($cat['name']); ?></span>
</button>
<?php endforeach; ?>
</div>
<div class="mp-prod-grid" id="productContainer"></div>
</section>
<!-- Card 3: Pembayaran PayPal & Ringkasan -->
<section class="mp-app-card">
<div class="mp-card-head">
<h2>Pembayaran</h2>
<span class="mp-pill-badge">PayPal (USD)</span>
</div>
<div class="mp-pay-list" id="paymentContainer">
<div class="mp-pay-item selected" onclick="selectPay('PAYPAL_USD', this)">
<div style="display:flex; align-items:center; gap:10px;">
<div class="mp-pay-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/></svg></div>
<div>
<div class="mp-pay-title">PayPal Checkout (USD)</div>
<div class="mp-pay-sub">Pembayaran instan via PayPal / Kartu</div>
</div>
</div>
<span class="mp-pay-tag tag-usd">USD</span>
</div>
</div>
<div class="mp-summary-box">
<div class="mp-sum-row"><span>Produk:</span><strong id="sumProd">-</strong></div>
<div class="mp-sum-row"><span>Tipe:</span><strong id="sumType">Digital</strong></div>
<div class="mp-sum-row"><span>Tujuan:</span><strong id="sumTarget">-</strong></div>
<div class="mp-sum-row mp-sum-total"><span>Total Bayar:</span><strong id="sumTotal">$0.00 USD</strong></div>
</div>
</section>
<!-- Card 4: Riwayat Transaksi -->
<section class="mp-app-card">
<div class="mp-card-head">
<h2>Riwayat transaksi</h2>
<a class="mp-pill-action" href="user/dashboard.php">
<span>Lihat semua</span>
<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
</a>
</div>
<?php if (!isset($_SESSION['user_id'])): ?>
<p style="font-size:13px; color:#52525b; line-height:1.55;">
Silakan login terlebih dahulu untuk melihat riwayat transaksi, menyalin SN / Token PLN, atau melacak nomor resi paket fisik Anda.
</p>
<?php elseif (empty($recent_orders)): ?>
<p style="font-size:13px; color:#71717a;">Belum ada riwayat transaksi pada akun Anda.</p>
<?php else: ?>
<?php foreach ($recent_orders as $o): ?>
<div class="mp-hist-item">
<div style="display:flex; justify-content:space-between; font-weight:700;">
<span><?php echo htmlspecialchars($o['product_name']); ?></span>
<span style="color:#fbbf24;">
<?php echo $o['payment_method'] === 'PAYPAL_USD' ? '$' . number_format($o['amount_usd'], 2) : 'Rp ' . number_format($o['amount_idr'], 0, ',', '.'); ?>
</span>
</div>
<div style="font-size:11px; color:#a1a1aa; margin:4px 0;">
<?php echo htmlspecialchars($o['ref_id']); ?> &bull; <?php echo htmlspecialchars($o['target_number']); ?>
</div>
<div>
<span class="mp-badge <?php echo $o['payment_status'] === 'PAID' ? 'b-paid' : 'b-wait'; ?>">Bayar: <?php echo $o['payment_status']; ?></span>
<span class="mp-badge <?php echo $o['topup_status'] === 'SUCCESS' ? 'b-ok' : ($o['topup_status'] === 'FAILED' ? 'b-fail' : 'b-wait'); ?>">
<?php echo $o['is_physical'] ? 'Kirim: ' . $o['topup_status'] : 'Proses: ' . $o['topup_status']; ?>
</span>
</div>
<?php if (!empty($o['sn_token'])): ?>
<div class="mp-sn"><?php echo $o['is_physical'] ? 'No. Resi: ' : 'SN / Token: '; ?><?php echo htmlspecialchars($o['sn_token']); ?></div>
<?php elseif ($o['payment_status'] === 'UNPAID' && !empty($o['checkout_url'])): ?>
<div style="margin-top:6px;"><a href="<?php echo htmlspecialchars($o['checkout_url']); ?>" style="color:#fbbf24; font-weight:700; font-size:12px;">Lanjutkan Pembayaran &rarr;</a></div>
<?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>
</section>
<!-- Card 5: Blog / Info Random ROYSTHEA77 -->
<?php include __DIR__ . '/blog/widget_home.php'; ?>
</main>
<!-- Floating Bottom Checkout Dock -->
<div class="mp-bottom-dock">
<button class="mp-dock-btn" id="btnSubmit" onclick="submitOrder()" type="button">
<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M11 21h-1l1-7H7.5c-.58 0-.57-.32-.38-.66.19-.34.05-.08.07-.12C8.48 10.94 10.42 7.54 13 3h1l-1 7h3.5c.49 0 .56.33.47.51l-.07.15C12.96 17.55 11 21 11 21z"/></svg>
<span>CHECKOUT SEKARANG</span>
</button>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
const CATEGORIES = <?php echo json_encode($categories, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
const CATALOG = <?php echo json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
let currentCategory = 'all';
let searchKeyword = '';
let selectedProduct = CATALOG[0] || null;
let selectedPayment = 'PAYPAL_USD';
</script>
<script src="assets/app.js"></script>
</body>
</html>
