<?php
$currentPage = 'plans';
$pageTitle = 'Plans & Pricing | Space Digital — Social Media Marketing Agency';
$pageDescription = 'Find a plan that fits your business. Request a custom quote for individual projects or monthly social media packages from Space Digital.';
require_once __DIR__ . '/includes/header.php';

$services = getAgencyServices();
$platforms = getSupportedPlatforms();
?>

<section class="sd-page-hero">
  <div class="sd-container">
    <div class="sd-breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <span>Plans &amp; Pricing</span>
    </div>
    <span class="sd-eyebrow">Plans and Pricing</span>
    <h1 class="sd-section-title">Find a plan that fits your business</h1>
    <p class="sd-section-sub" style="max-width: 740px;">
      Our services can be arranged as individual projects or monthly packages. The price depends on the platforms, number of posts, content type, advertising requirements, and level of support.
    </p>
  </div>
</section>

<section class="sd-section">
  <div class="sd-container">
    <div class="sd-grid-2" style="margin-bottom: 48px;">
      <div class="sd-card" data-reveal>
        <span class="sd-eyebrow">Option 01</span>
        <h3>Individual Projects</h3>
        <p class="sd-card-summary">
          Ideal when you need specific deliverables such as logo design, business cards, promotional posters, or short-form video edits.
        </p>
        <ul class="sd-check-list">
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Fixed scope and delivery timeline</span></li>
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Branding, design, or video editing</span></li>
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Clear quotation before work begins</span></li>
        </ul>
        <button type="button" class="sd-btn sd-btn-outline js-open-quote" data-service="Branding and Design" data-plan="Individual Project">
          <span>Request Project Quote</span>
        </button>
      </div>

      <div class="sd-card" style="border-color: var(--sd-red);" data-reveal>
        <span class="sd-eyebrow">Option 02 &bull; Most Popular</span>
        <h3>Monthly Packages</h3>
        <p class="sd-card-summary">
          Designed for businesses that want consistent monthly content, page management, scheduling, and ongoing campaign support.
        </p>
        <ul class="sd-check-list">
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Monthly content planning &amp; scheduling</span></li>
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Custom graphics, reels, and captions</span></li>
          <li><?= renderIcon('check', 'sd-svg-xs') ?><span>Optional paid advertising support</span></li>
        </ul>
        <button type="button" class="sd-btn sd-btn-primary js-open-quote" data-service="Monthly Package / Retainer" data-plan="Monthly Package">
          <span>Request Monthly Quote</span>
          <?= renderIcon('arrow-right', 'sd-svg-xs') ?>
        </button>
      </div>
    </div>

    <!-- Interactive Quote Builder -->
    <div class="sd-quote-builder" id="quote-builder" data-reveal>
      <div class="sd-section-head" style="margin-bottom: 28px;">
        <span class="sd-eyebrow">Interactive Quote Builder</span>
        <h2 class="sd-section-title" style="font-size: 2rem;">Request a tailored quotation on WhatsApp</h2>
        <p class="sd-section-sub">
          Contact us for the latest price list and a suitable recommendation. Select your preferences below and submit directly to WhatsApp.
        </p>
      </div>

      <form id="sd-plans-form" class="sd-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
        <input type="text" name="website_hp" class="sd-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

        <div class="sd-field">
          <label>1. Engagement Type</label>
          <div class="sd-chip-group" data-chip-mode="single" data-target-input="plan-type-input">
            <label class="sd-chip is-selected"><input type="radio" name="plan_choice" value="Monthly Package" checked>Monthly Package</label>
            <label class="sd-chip"><input type="radio" name="plan_choice" value="Individual Project">Individual Project</label>
            <label class="sd-chip"><input type="radio" name="plan_choice" value="Not Sure — Recommend Me">Not Sure — Recommend Me</label>
          </div>
          <input type="hidden" name="plan_type" id="plan-type-input" value="Monthly Package">
        </div>

        <div class="sd-field">
          <label>2. Platforms You Use</label>
          <div class="sd-chip-group" data-chip-mode="multi" data-target-input="platforms-input">
            <?php foreach ($platforms as $p): ?>
              <label class="sd-chip"><input type="checkbox" value="<?= e($p['name']) ?>"><?= e($p['name']) ?></label>
            <?php endforeach; ?>
          </div>
          <input type="hidden" name="platforms" id="platforms-input" value="">
        </div>

        <div class="sd-form-grid" style="margin-top: 18px;">
          <div class="sd-field">
            <label for="plan-name">Name <span class="sd-req">*</span></label>
            <input type="text" id="plan-name" name="name" placeholder="Your full name" required>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="plan-business">Business Name</label>
            <input type="text" id="plan-business" name="business_name" placeholder="Your business name">
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="plan-phone">Phone or WhatsApp Number <span class="sd-req">*</span></label>
            <input type="tel" id="plan-phone" name="phone" placeholder="e.g., 0783077777" required>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="plan-email">Email Address <span class="sd-req">*</span></label>
            <input type="email" id="plan-email" name="email" placeholder="you@business.com" required>
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="plan-service">Primary Service Interested In <span class="sd-req">*</span></label>
            <select id="plan-service" name="service_interest" required>
              <option value="">Select a service...</option>
              <?php foreach ($services as $svc): ?>
                <option value="<?= e($svc['title']) ?>"><?= e($svc['title']) ?></option>
              <?php endforeach; ?>
              <option value="Monthly Package / Retainer">Monthly Package / Retainer</option>
              <option value="Custom / Multiple Services">Custom / Multiple Services</option>
            </select>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="plan-social">Social Media Page / Profile Link</label>
            <input type="url" id="plan-social" name="social_link" placeholder="https://facebook.com/yourpage">
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-field">
          <label for="plan-message">
            <span>Project Details / Post Volume / Budget Notes <span class="sd-req">*</span></span>
            <span class="sd-char-count" data-count-for="plan-message">0 / 2000</span>
          </label>
          <textarea id="plan-message" name="message" rows="4" placeholder="Tell us how many posts/videos you need per month, your goals, or any specific deadline..." required></textarea>
          <span class="sd-error-msg"></span>
        </div>

        <div class="sd-form-status" id="plans-form-status" aria-live="polite"></div>

        <button type="submit" class="sd-btn sd-btn-primary sd-btn-lg">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Request a Quote via WhatsApp</span>
        </button>

        <p class="sd-service-note" style="margin-top: 20px; margin-bottom: 0;">
          All package details, delivery timelines, revisions, and advertising costs should be confirmed in writing before an order is placed.
        </p>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
