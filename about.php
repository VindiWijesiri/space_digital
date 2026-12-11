<?php
$currentPage = 'about';
$pageTitle = 'About Us | Space Digital — Social Media Marketing Agency in Sri Lanka';
$pageDescription = 'Learn about Space Digital, our mission, vision, workflow, and how we help businesses in Sri Lanka and beyond grow online.';
require_once __DIR__ . '/includes/header.php';

$whyChoose = getWhyChooseUs();
$howItWorks = getHowItWorks();
$platforms = getSupportedPlatforms();
?>

<section class="sd-page-hero">
  <div class="sd-container">
    <div class="sd-breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>About Space Digital</span>
    </div>
    <span class="sd-eyebrow">About Space Digital</span>
    <h1 class="sd-section-title">Your digital growth partner</h1>
    <p class="sd-section-sub" style="max-width: 720px;">
      Space Digital is a social media marketing agency that helps businesses build a clear, consistent presence online. We combine creative content, practical planning, and platform-specific marketing to help brands connect with their audiences.
    </p>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div class="sd-grid-2" style="align-items: stretch;">
      <div class="sd-card" data-reveal>
        <span class="sd-eyebrow">Who We Are</span>
        <h3>Tailored for Growing Brands</h3>
        <p class="sd-card-summary">
          Whether you are starting a new business or improving an existing brand, we can help you choose the right services for your goals and budget.
        </p>
        <div class="sd-service-note" style="margin-top: auto; margin-bottom: 0;">
          <strong>Led by:</strong> <?= e(AGENCY_OWNER) ?><br>
          <strong>Location:</strong> <?= e(AGENCY_ADDRESS) ?><br>
          <strong>Email:</strong> <?= e(AGENCY_EMAIL) ?>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 24px;">
        <div class="sd-card" data-reveal>
          <span class="sd-eyebrow">Our Mission</span>
          <h3>Clear Brand Communication</h3>
          <p class="sd-card-summary" style="margin-bottom: 0;">
            To help businesses communicate their value clearly and make better use of digital platforms.
          </p>
        </div>

        <div class="sd-card" data-reveal>
          <span class="sd-eyebrow">Our Vision</span>
          <h3>Sri Lanka &amp; Beyond</h3>
          <p class="sd-card-summary" style="margin-bottom: 0;">
            To become a trusted creative and digital marketing partner for businesses in Sri Lanka and beyond.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-section-head is-center" data-reveal>
      <span class="sd-eyebrow">Platforms We Support</span>
      <h2 class="sd-section-title">Multi-platform creative coverage</h2>
      <p class="sd-section-sub">
        We create and manage content for platforms such as Facebook, Instagram, TikTok, YouTube, WhatsApp, Threads, and X. Services depend on your selected package, platform requirements, and project scope.
      </p>
    </div>

    <div class="sd-why-grid" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));">
      <?php foreach ($platforms as $p): ?>
        <div class="sd-why-card" style="text-align: center;" data-reveal>
          <span class="sd-why-num" style="font-size: 1.25rem;"><?= e($p['name']) ?></span>
          <p><?= e($p['tag']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div class="sd-section-head" data-reveal>
      <span class="sd-eyebrow">Why Choose Space Digital?</span>
      <h2 class="sd-section-title">Built around transparent collaboration</h2>
    </div>

    <div class="sd-why-grid">
      <?php foreach ($whyChoose as $item): ?>
        <div class="sd-why-card" data-reveal>
          <span class="sd-why-num"><?= e($item['num']) ?></span>
          <h3><?= e($item['title']) ?></h3>
          <p><?= e($item['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-section-head" data-reveal>
      <span class="sd-eyebrow">How It Works</span>
      <h2 class="sd-section-title">Six clear steps to launch</h2>
    </div>

    <div class="sd-steps-grid">
      <?php foreach ($howItWorks as $step): ?>
        <div class="sd-step-card" data-reveal>
          <span class="sd-step-badge">STEP <?= e($step['step']) ?></span>
          <h3><?= e($step['title']) ?></h3>
          <p><?= e($step['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div class="sd-cta-box" data-reveal>
      <div>
        <h2>Ready to strengthen your social media presence?</h2>
        <p>Talk directly with Space Digital on WhatsApp or send us an inquiry with your brand details.</p>
      </div>
      <div class="sd-cta-actions">
        <a href="contact.php" class="sd-btn sd-btn-primary sd-btn-lg">
          <span>Contact Us</span>
          <?= renderIcon('arrow-right', 'sd-svg-sm') ?>
        </a>
        <a href="<?= e(buildWhatsAppUrl('Hi Space Digital, I read about your agency and would like to discuss working together.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-dark sd-btn-lg">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>WhatsApp Us</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
