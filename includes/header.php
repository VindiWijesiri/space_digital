<?php
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? SITE_TITLE_DEFAULT;
$pageDescription = $pageDescription ?? SITE_META_DESC;
$currentPage = $currentPage ?? 'home';
$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="theme-color" content="#E5131F">
  <link rel="canonical" href="<?= e(SITE_URL) ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= e(LOGO_PATH) ?>">
  <link rel="icon" type="image/jpeg" href="<?= e(LOGO_PATH) ?>">

  <!-- Prevent Theme Flash & Handle Preloader (Show on Initial Load & Reload, Skip on Page Navigation) -->
  <script>
    (function () {
      try {
        var saved = localStorage.getItem('sd_theme');
        var theme = (saved === 'light' || saved === 'dark') ? saved : 'dark';
        document.documentElement.setAttribute('data-theme', theme);

        var navEntry = (window.performance && performance.getEntriesByType) ? performance.getEntriesByType('navigation')[0] : null;
        var isReload = navEntry ? (navEntry.type === 'reload') : (window.performance && performance.navigation && performance.navigation.type === 1);

        if (!isReload && sessionStorage.getItem('sd_intro_seen') === '1') {
          document.documentElement.classList.add('sd-skip-preloader');
        }
      } catch (e) {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    })();
  </script>

  <!-- Google Fonts: Outfit & Plus Jakarta Sans (Clean, Professional Agency Typography) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="sd-loading">

  <!-- Preloader / Loading Animation Before Site Viewing -->
  <div id="sd-preloader" class="sd-preloader" aria-hidden="false" role="status" aria-label="Loading Space Digital">
    <div class="sd-preloader-inner">
      <div class="sd-preloader-orbit">
        <div class="sd-orbit-ring sd-orbit-ring-1"></div>
        <div class="sd-orbit-ring sd-orbit-ring-2"></div>
        <div class="sd-preloader-logo-frame">
          <img src="<?= e(LOGO_PATH) ?>" alt="Space Digital Official Logo" class="sd-preloader-logo">
        </div>
      </div>
      <div class="sd-preloader-meta">
        <span class="sd-preloader-brand">SPACE <span>DIGITAL</span></span>
        <span class="sd-preloader-sub">LAUNCHING CREATIVE ORBIT</span>
      </div>
      <div class="sd-preloader-bar-wrap">
        <div class="sd-preloader-bar" id="sd-preloader-bar"></div>
      </div>
      <span class="sd-preloader-pct" id="sd-preloader-pct">0%</span>
    </div>
  </div>

  <!-- Subtle Ambient Grid & Cursor Spotlight -->
  <div class="sd-ambient-grid" aria-hidden="true"></div>
  <div class="sd-cursor-glow" id="sd-cursor-glow" aria-hidden="true"></div>

  <!-- Top Utility Ticker Bar -->
  <div class="sd-topbar">
    <div class="sd-container sd-topbar-inner">
      <div class="sd-topbar-left">
        <span class="sd-pulse-dot" aria-hidden="true"></span>
        <span>Social media strategy &bull; Creative content &bull; Digital campaign support</span>
      </div>
      <div class="sd-topbar-right">
        <a href="tel:<?= e(HOTLINE_TEL) ?>" class="sd-topbar-link">Hotline: <?= e(HOTLINE_LOCAL) ?></a>
        <span class="sd-sep" aria-hidden="true">/</span>
        <a href="<?= e(buildWhatsAppUrl('Hi Space Digital, I would like to know more about your services.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-topbar-link sd-topbar-wa">WhatsApp: <?= e(WHATSAPP_DISPLAY) ?></a>
      </div>
    </div>
  </div>

  <!-- Main Sticky Navigation -->
  <header class="sd-header" id="sd-header">
    <div class="sd-container sd-header-inner">
      <a href="index.php" class="sd-brand" aria-label="Space Digital Home">
        <div class="sd-logo-frame">
          <img src="<?= e(LOGO_PATH) ?>" alt="Space Digital Logo" class="sd-logo-img">
        </div>
        <div class="sd-brand-text">
          <span class="sd-brand-name">SPACE <em>DIGITAL</em></span>
          <span class="sd-brand-tag">Social Media Marketing Agency</span>
        </div>
      </a>

      <nav class="sd-nav" aria-label="Main Navigation">
        <a href="index.php" class="sd-nav-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a>
        <a href="about.php" class="sd-nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About</a>
        <a href="services.php" class="sd-nav-link <?= $currentPage === 'services' ? 'is-active' : '' ?>">Services</a>
        <a href="plans.php" class="sd-nav-link <?= $currentPage === 'plans' ? 'is-active' : '' ?>">Plans</a>
        <a href="faq.php" class="sd-nav-link <?= $currentPage === 'faq' ? 'is-active' : '' ?>">FAQs</a>
        <a href="contact.php" class="sd-nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a>
      </nav>

      <div class="sd-header-actions">
        <!-- Theme Switcher (Dark / Light) -->
        <button type="button" class="sd-theme-toggle" id="sd-theme-toggle" aria-label="Toggle Dark and Light Mode" title="Switch Theme">
          <span class="sd-theme-icon sd-icon-sun"><?= renderIcon('sun', 'sd-svg-sm') ?></span>
          <span class="sd-theme-icon sd-icon-moon"><?= renderIcon('moon', 'sd-svg-sm') ?></span>
          <span class="sd-theme-label" id="sd-theme-label">Light</span>
        </button>

        <button type="button" class="sd-btn sd-btn-primary sd-btn-sm sd-hide-mobile js-open-quote" data-service="Social Media Management">
          <span>Request a Quote</span>
          <?= renderIcon('arrow-right', 'sd-svg-xs') ?>
        </button>

        <button type="button" class="sd-hamburger" id="sd-hamburger" aria-label="Open Menu" aria-expanded="false" aria-controls="sd-mobile-drawer">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="sd-mobile-drawer" id="sd-mobile-drawer" aria-hidden="true">
    <div class="sd-mobile-drawer-inner">
      <div class="sd-mobile-links">
        <a href="index.php" class="sd-mobile-link <?= $currentPage === 'home' ? 'is-active' : '' ?>"><span>01</span> Home</a>
        <a href="about.php" class="sd-mobile-link <?= $currentPage === 'about' ? 'is-active' : '' ?>"><span>02</span> About</a>
        <a href="services.php" class="sd-mobile-link <?= $currentPage === 'services' ? 'is-active' : '' ?>"><span>03</span> Services</a>
        <a href="plans.php" class="sd-mobile-link <?= $currentPage === 'plans' ? 'is-active' : '' ?>"><span>04</span> Plans &amp; Pricing</a>
        <a href="faq.php" class="sd-mobile-link <?= $currentPage === 'faq' ? 'is-active' : '' ?>"><span>05</span> FAQs</a>
        <a href="contact.php" class="sd-mobile-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>"><span>06</span> Contact Us</a>
      </div>
      <div class="sd-mobile-footer">
        <a href="<?= e(buildWhatsAppUrl('Hello Space Digital! I would like to discuss a project.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-primary sd-btn-block">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Chat on WhatsApp (078 307 7777)</span>
        </a>
        <p class="sd-mobile-meta"><?= e(AGENCY_ADDRESS) ?> &bull; <?= e(AGENCY_EMAIL) ?></p>
      </div>
    </div>
  </div>

  <main id="sd-main">
