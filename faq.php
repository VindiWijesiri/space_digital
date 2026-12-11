<?php
$currentPage = 'faq';
$pageTitle = 'FAQs | Space Digital — Social Media Marketing Agency in Sri Lanka';
$pageDescription = 'Frequently asked questions about Space Digital pricing, content creation, delivery timelines, revisions, paid ads, and placing an order.';
require_once __DIR__ . '/includes/header.php';

$faqs = getAgencyFaqs();
?>

<section class="sd-page-hero">
  <div class="sd-container">
    <div class="sd-breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>FAQs</span>
    </div>
    <span class="sd-eyebrow">Frequently Asked Questions</span>
    <h1 class="sd-section-title">Everything you need to know</h1>
    <p class="sd-section-sub" style="max-width: 700px;">
      Clear answers on how we quote, what materials to send, delivery timelines, account access, and paid advertising.
    </p>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div style="max-width: 880px; margin: 0 auto 28px;" data-reveal>
      <div class="sd-field" style="margin-bottom: 0;">
        <label for="sd-faq-search">Search Questions</label>
        <input type="search" id="sd-faq-search" placeholder="Type a keyword (e.g., price, password, delivery, ads)...">
      </div>
    </div>

    <div class="sd-faq-list" id="sd-faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="sd-faq-item <?= $idx === 0 ? 'is-open' : '' ?>" data-faq-text="<?= e(strtolower($faq['q'] . ' ' . $faq['a'])) ?>" data-reveal>
          <button type="button" class="sd-faq-trigger" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
            <span><?= e($faq['q']) ?></span>
            <span class="sd-faq-icon"><?= renderIcon('plus', 'sd-svg-xs') ?></span>
          </button>
          <div class="sd-faq-panel" style="<?= $idx === 0 ? 'max-height: 260px;' : '' ?>">
            <p class="sd-faq-answer"><?= e($faq['a']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <p id="sd-faq-empty" style="display:none; text-align:center; color: var(--text-muted); margin-top: 24px;">
      No matching questions found. Feel free to ask us directly on WhatsApp!
    </p>
  </div>
</section>

<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-cta-box" data-reveal>
      <div>
        <h2>Still have a question?</h2>
        <p>Reach out to our team directly on WhatsApp or send an inquiry through our contact form.</p>
      </div>
      <div class="sd-cta-actions">
        <a href="<?= e(buildWhatsAppUrl('Hi Space Digital, I have a question about your services.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-primary sd-btn-lg">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Ask on WhatsApp</span>
        </a>
        <a href="contact.php" class="sd-btn sd-btn-dark sd-btn-lg">
          <span>Contact Us</span>
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
