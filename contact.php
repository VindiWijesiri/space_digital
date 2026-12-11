<?php
$currentPage = 'contact';
$pageTitle = 'Contact Us | Space Digital — Social Media Marketing Agency in Sri Lanka';
$pageDescription = 'Let’s talk about your business. Contact Space Digital via WhatsApp (0783077777), Hotline (0712770070), email, or our online inquiry form.';
require_once __DIR__ . '/includes/header.php';

$services = getAgencyServices();
?>

<section class="sd-page-hero">
  <div class="sd-container">
    <div class="sd-breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>Contact Us</span>
    </div>
    <span class="sd-eyebrow">Contact Us</span>
    <h1 class="sd-section-title">Let’s talk about your business</h1>
    <p class="sd-section-sub" style="max-width: 700px;">
      Tell us what you want to achieve online. Our team can help you identify the services that fit your needs.
    </p>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container sd-contact-layout">
    <!-- Left Column: Official Agency Contact Info -->
    <div class="sd-contact-info-card" data-reveal>
      <span class="sd-eyebrow">Direct Channels</span>
      <h2 style="font-family: var(--font-display); font-size: 1.7rem; margin-bottom: 8px;">Reach Space Digital</h2>
      <p style="color: var(--text-secondary); font-size: 0.95rem;">
        Every inquiry submitted on this page is stored securely and forwarded directly to our WhatsApp (<strong>0783077777</strong>) for fast response.
      </p>

      <div class="sd-contact-list">
        <div class="sd-contact-item">
          <div class="sd-contact-icon"><?= renderIcon('whatsapp', 'sd-svg-sm') ?></div>
          <div>
            <h4>Call / WhatsApp</h4>
            <p>
              <a href="<?= e(buildWhatsAppUrl('Hi Space Digital!')) ?>" target="_blank" rel="noopener noreferrer">078 307 7777 (WhatsApp)</a><br>
              <a href="tel:+94767293535">076 729 3535</a> / <a href="tel:+94712770070">071 277 0070 (Hotline)</a><br>
              <a href="tel:+94782996592">+94 (78) 299 6592</a>
            </p>
          </div>
        </div>

        <div class="sd-contact-item">
          <div class="sd-contact-icon"><?= renderIcon('mail', 'sd-svg-sm') ?></div>
          <div>
            <h4>Email</h4>
            <p><a href="mailto:<?= e(AGENCY_EMAIL) ?>"><?= e(AGENCY_EMAIL) ?></a></p>
          </div>
        </div>

        <div class="sd-contact-item">
          <div class="sd-contact-icon"><?= renderIcon('map-pin', 'sd-svg-sm') ?></div>
          <div>
            <h4>Address &amp; Contact Person</h4>
            <p>
              <strong><?= e(AGENCY_OWNER) ?></strong><br>
              <?= e(AGENCY_ADDRESS) ?>
            </p>
          </div>
        </div>

        <div class="sd-contact-item">
          <div class="sd-contact-icon"><?= renderIcon('orbit', 'sd-svg-sm') ?></div>
          <div>
            <h4>Social Profiles</h4>
            <p>
              <a href="<?= e(SOCIAL_LINKS['facebook']) ?>" target="_blank" rel="noopener noreferrer">Facebook</a> &bull;
              <a href="<?= e(SOCIAL_LINKS['instagram']) ?>" target="_blank" rel="noopener noreferrer">Instagram</a> &bull;
              <a href="<?= e(buildWhatsAppUrl('Hi Space Digital!')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Validated Inquiry Form -->
    <div class="sd-form-card" data-reveal>
      <span class="sd-eyebrow">Send Inquiry</span>
      <h2 style="font-family: var(--font-display); font-size: 1.7rem; margin-bottom: 6px;">Start Your Project</h2>
      <p style="color: var(--text-secondary); font-size: 0.92rem; margin-bottom: 22px;">
        Complete the form below and click <strong>Send Inquiry</strong> to open your pre-filled inquiry directly in WhatsApp.
      </p>

      <form id="sd-contact-form" class="sd-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
        <input type="text" name="website_hp" class="sd-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="plan_type" value="Contact Form Inquiry">

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="contact-name">Name <span class="sd-req">*</span></label>
            <input type="text" id="contact-name" name="name" placeholder="Your full name" required>
            <span class="sd-error-msg"></span>
          </div>

          <div class="sd-field">
            <label for="contact-business">Business name</label>
            <input type="text" id="contact-business" name="business_name" placeholder="Your business or brand name">
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="contact-phone">Phone or WhatsApp number <span class="sd-req">*</span></label>
            <input type="tel" id="contact-phone" name="phone" placeholder="e.g., 0783077777" required>
            <span class="sd-error-msg"></span>
          </div>

          <div class="sd-field">
            <label for="contact-email">Email address <span class="sd-req">*</span></label>
            <input type="email" id="contact-email" name="email" placeholder="you@example.com" required>
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="contact-social">Social media page or profile link</label>
            <input type="url" id="contact-social" name="social_link" placeholder="https://instagram.com/yourpage">
            <span class="sd-error-msg"></span>
          </div>

          <div class="sd-field">
            <label for="contact-service">Service you are interested in <span class="sd-req">*</span></label>
            <select id="contact-service" name="service_interest" required>
              <option value="">Select a service...</option>
              <?php foreach ($services as $svc): ?>
                <option value="<?= e($svc['title']) ?>"><?= e($svc['title']) ?></option>
              <?php endforeach; ?>
              <option value="Monthly Package / Retainer">Monthly Package / Retainer</option>
              <option value="Custom / Multiple Services">Custom / Multiple Services</option>
            </select>
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-field">
          <label for="contact-message">
            <span>Message <span class="sd-req">*</span></span>
            <span class="sd-char-count" data-count-for="contact-message">0 / 2000</span>
          </label>
          <textarea id="contact-message" name="message" rows="4" placeholder="Tell us about your business, platforms, and what you would like to achieve..." required></textarea>
          <span class="sd-error-msg"></span>
        </div>

        <div class="sd-form-status" id="contact-form-status" aria-live="polite"></div>

        <button type="submit" class="sd-btn sd-btn-primary sd-btn-lg sd-btn-block">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Send Inquiry</span>
        </button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
