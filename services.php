<?php
$currentPage = 'services';
$pageTitle = 'Our Services | Space Digital — Social Media Marketing Agency in Sri Lanka';
$pageDescription = 'Explore Space Digital services: Social Media Management, Content Creation, Digital Advertising Support, Branding & Design, Video Editing, and Social Media Strategy.';
require_once __DIR__ . '/includes/header.php';

$services = getAgencyServices();
$platforms = getSupportedPlatforms();
?>

<section class="sd-page-hero">
  <div class="sd-container">
    <div class="sd-breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>Services</span>
    </div>
    <span class="sd-eyebrow">Our Services</span>
    <h1 class="sd-section-title">Creative &amp; strategic solutions for social growth</h1>
    <p class="sd-section-sub" style="max-width: 720px;">
      From monthly social media management to short-form reels editing, branding, and digital advertising support — choose what fits your business goals.
    </p>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div class="sd-grid-3">
      <?php foreach ($services as $svc): ?>
        <article class="sd-card" id="<?= e($svc['slug']) ?>" data-reveal>
          <div class="sd-service-top">
            <div class="sd-service-icon">
              <?= renderIcon($svc['icon']) ?>
            </div>
            <span class="sd-service-num"><?= e($svc['id']) ?></span>
          </div>

          <h2><?= e($svc['title']) ?></h2>
          <p class="sd-card-summary"><?= e($svc['summary']) ?></p>

          <ul class="sd-check-list">
            <?php foreach ($svc['features'] as $feat): ?>
              <li>
                <?= renderIcon('check', 'sd-svg-xs') ?>
                <span><?= e($feat) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php if (!empty($svc['note'])): ?>
            <p class="sd-service-note"><?= e($svc['note']) ?></p>
          <?php endif; ?>

          <div class="sd-card-actions">
            <button type="button" class="sd-btn sd-btn-primary sd-btn-sm js-open-quote" data-service="<?= e($svc['title']) ?>">
              <span>Request Quote</span>
            </button>
            <a href="<?= e(buildWhatsAppUrl('Hello Space Digital, I want to inquire about ' . $svc['title'] . '.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-outline sd-btn-sm">
              <?= renderIcon('whatsapp', 'sd-svg-xs') ?>
              <span>WhatsApp</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-section-head is-center" data-reveal>
      <span class="sd-eyebrow">Platforms We Support</span>
      <h2 class="sd-section-title">We create and manage content across major channels</h2>
      <p class="sd-section-sub">
        Services depend on your selected package, platform requirements, and project scope.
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
    <div class="sd-cta-box" data-reveal>
      <div>
        <h2>Not sure which service fits your brand?</h2>
        <p>Tell us your goals and platforms — we will recommend the right mix and send you a clear quotation.</p>
      </div>
      <div class="sd-cta-actions">
        <a href="plans.php" class="sd-btn sd-btn-primary sd-btn-lg">
          <span>Build a Custom Quote</span>
          <?= renderIcon('arrow-right', 'sd-svg-sm') ?>
        </a>
        <a href="<?= e(buildWhatsAppUrl('Hi Space Digital, can you help me choose the right social media services for my business?')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-dark sd-btn-lg">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Chat on WhatsApp</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
