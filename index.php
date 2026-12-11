<?php
$currentPage = 'home';
$pageTitle = 'Space Digital | Social Media Marketing Agency in Sri Lanka';
$pageDescription = 'Space Digital supports businesses with social media management, content creation, graphic design, video editing, branding, and digital advertising services.';
require_once __DIR__ . '/includes/header.php';

$services = getAgencyServices();
$platforms = getSupportedPlatforms();
$whyChoose = getWhyChooseUs();
$howItWorks = getHowItWorks();
$faqs = array_slice(getAgencyFaqs(), 0, 5);
?>

<!-- Hero Section -->
<section class="sd-hero">
  <div class="sd-container sd-hero-grid">
    <div class="sd-hero-content" data-reveal>
      <div class="sd-hero-kicker">
        <span class="sd-pulse-dot" aria-hidden="true"></span>
        <span><strong>SPACE DIGITAL</strong> &bull; Social Media Marketing Agency</span>
      </div>

      <h1 class="sd-hero-title">
        Build a <span class="sd-outline-word">stronger</span> presence online.
      </h1>

      <p class="sd-hero-desc">
        We help businesses present their brand professionally, reach the right audience, and grow across social media. From content and design to campaign management, Space Digital supports your business at every step.
      </p>

      <div class="sd-hero-actions">
        <a href="services.php" class="sd-btn sd-btn-primary sd-btn-lg">
          <span>Explore Our Services</span>
          <?= renderIcon('arrow-right', 'sd-svg-sm') ?>
        </a>
        <a href="contact.php" class="sd-btn sd-btn-outline sd-btn-lg">
          <span>Contact Us</span>
        </a>
      </div>

      <div class="sd-trust-line">
        <span>Social media strategy &bull; Creative content &bull; Digital campaign support</span>
      </div>
    </div>

    <div class="sd-hero-visual" data-reveal>
      <div class="sd-orbit-stage">
        <div class="sd-stage-glow" aria-hidden="true"></div>
        <div class="sd-stage-ring sd-stage-ring-outer" aria-hidden="true">
          <span class="sd-orbit-satellite"></span>
        </div>
        <div class="sd-stage-ring sd-stage-ring-mid" aria-hidden="true"></div>
        <div class="sd-stage-ring sd-stage-ring-inner" aria-hidden="true"></div>

        <div class="sd-stage-core">
          <img src="<?= e(LOGO_PATH) ?>" alt="Space Digital Official Logo">
        </div>

        <div class="sd-float-pill sd-pill-1"><span class="sd-dot"></span> Social Strategy</div>
        <div class="sd-float-pill sd-pill-2"><span class="sd-dot"></span> Creative Content</div>
        <div class="sd-float-pill sd-pill-3"><span class="sd-dot"></span> Reels &amp; Video</div>
        <div class="sd-float-pill sd-pill-4"><span class="sd-dot"></span> Paid Campaigns</div>
      </div>
    </div>
  </div>
</section>

<!-- Platforms Marquee -->
<section class="sd-marquee-band" aria-label="Platforms We Support">
  <div class="sd-marquee-track">
    <?php for ($loop = 0; $loop < 2; $loop++): ?>
      <div class="sd-marquee-group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
        <?php foreach ($platforms as $platform): ?>
          <div class="sd-marquee-item">
            <span class="sd-marquee-star">&#10022;</span>
            <span><?= e($platform['name']) ?></span>
            <small>(<?= e($platform['tag']) ?>)</small>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endfor; ?>
  </div>
</section>

<!-- About Space Digital Preview -->
<section class="sd-section">
  <div class="sd-container">
    <div class="sd-grid-2" style="align-items: center; gap: 40px;">
      <div data-reveal>
        <span class="sd-eyebrow">About Space Digital</span>
        <h2 class="sd-section-title">Your digital growth partner</h2>
        <p class="sd-section-sub" style="margin-bottom: 16px;">
          Space Digital is a social media marketing agency that helps businesses build a clear, consistent presence online. We combine creative content, practical planning, and platform-specific marketing to help brands connect with their audiences.
        </p>
        <p class="sd-section-sub" style="margin-bottom: 28px;">
          Whether you are starting a new business or improving an existing brand, we can help you choose the right services for your goals and budget.
        </p>
        <a href="about.php" class="sd-btn sd-btn-outline">
          <span>Read Our Story</span>
          <?= renderIcon('arrow-right', 'sd-svg-xs') ?>
        </a>
      </div>

      <div class="sd-grid-2" data-reveal>
        <div class="sd-card">
          <span class="sd-eyebrow">Our Mission</span>
          <h3>Clarity &amp; Impact</h3>
          <p class="sd-card-summary" style="margin-bottom: 0;">
            To help businesses communicate their value clearly and make better use of digital platforms.
          </p>
        </div>
        <div class="sd-card">
          <span class="sd-eyebrow">Our Vision</span>
          <h3>Trusted Partner</h3>
          <p class="sd-card-summary" style="margin-bottom: 0;">
            To become a trusted creative and digital marketing partner for businesses in Sri Lanka and beyond.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Services -->
<section class="sd-section sd-section-alt" id="services">
  <div class="sd-container">
    <div class="sd-section-head" data-reveal>
      <span class="sd-eyebrow">Our Services</span>
      <h2 class="sd-section-title">Everything your brand needs to stand out</h2>
      <p class="sd-section-sub">
        Select individual services or combine them into a monthly package tailored to your platforms and goals.
      </p>
    </div>

    <div class="sd-grid-3">
      <?php foreach ($services as $svc): ?>
        <article class="sd-card" data-reveal>
          <div class="sd-service-top">
            <div class="sd-service-icon">
              <?= renderIcon($svc['icon']) ?>
            </div>
            <span class="sd-service-num"><?= e($svc['id']) ?></span>
          </div>

          <h3><?= e($svc['title']) ?></h3>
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
              <span>Inquire Now</span>
            </button>
            <a href="<?= e(buildWhatsAppUrl('Hi Space Digital, I am interested in ' . $svc['title'] . '. Please share details.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-outline sd-btn-sm" aria-label="WhatsApp about <?= e($svc['title']) ?>">
              <?= renderIcon('whatsapp', 'sd-svg-xs') ?>
              <span>WhatsApp</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why Choose Space Digital -->
<section class="sd-section">
  <div class="sd-container">
    <div class="sd-section-head is-center" data-reveal>
      <span class="sd-eyebrow">Why Choose Space Digital?</span>
      <h2 class="sd-section-title">Built for clarity, creativity, and consistency</h2>
      <p class="sd-section-sub">
        We create and manage content for Facebook, Instagram, TikTok, YouTube, WhatsApp, Threads, and X — with transparent scope from day one.
      </p>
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

<!-- How It Works -->
<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-section-head" data-reveal>
      <span class="sd-eyebrow">How It Works</span>
      <h2 class="sd-section-title">From first message to live delivery</h2>
      <p class="sd-section-sub">A clear 6-step workflow so you always know what happens next.</p>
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

<!-- Plans & Pricing Preview -->
<section class="sd-section">
  <div class="sd-container">
    <div class="sd-cta-box" data-reveal>
      <div>
        <span class="sd-eyebrow">Plans and Pricing</span>
        <h2>Find a plan that fits your business</h2>
        <p>
          Our services can be arranged as individual projects or monthly packages. The price depends on the platforms, number of posts, content type, advertising requirements, and level of support.
        </p>
      </div>
      <div class="sd-cta-actions">
        <a href="plans.php" class="sd-btn sd-btn-primary sd-btn-lg">
          <span>Request a Quote</span>
          <?= renderIcon('arrow-right', 'sd-svg-sm') ?>
        </a>
        <a href="<?= e(buildWhatsAppUrl('Hi Space Digital! Please share your latest price list and package recommendations.')) ?>" target="_blank" rel="noopener noreferrer" class="sd-btn sd-btn-dark sd-btn-lg">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Get Price List</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Preview -->
<section class="sd-section sd-section-alt">
  <div class="sd-container">
    <div class="sd-section-head is-center" data-reveal>
      <span class="sd-eyebrow">Frequently Asked Questions</span>
      <h2 class="sd-section-title">Quick answers before we start</h2>
    </div>

    <div class="sd-faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="sd-faq-item <?= $idx === 0 ? 'is-open' : '' ?>" data-reveal>
          <button type="button" class="sd-faq-trigger" aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
            <span><?= e($faq['q']) ?></span>
            <span class="sd-faq-icon"><?= renderIcon('plus', 'sd-svg-xs') ?></span>
          </button>
          <div class="sd-faq-panel" style="<?= $idx === 0 ? 'max-height: 240px;' : '' ?>">
            <p class="sd-faq-answer"><?= e($faq['a']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="text-align: center; margin-top: 32px;">
      <a href="faq.php" class="sd-btn sd-btn-outline">
        <span>View All FAQs</span>
        <?= renderIcon('arrow-right', 'sd-svg-xs') ?>
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
