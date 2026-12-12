  </main>

  <!-- Footer -->
  <footer class="sd-footer">
    <div class="sd-container">
      <div class="sd-footer-top">
        <div class="sd-footer-brand-col">
          <a href="index.php" class="sd-brand sd-footer-brand">
            <div class="sd-logo-frame">
              <img src="<?= e(LOGO_PATH) ?>" alt="Space Digital Official Logo" class="sd-logo-img">
            </div>
            <div class="sd-brand-text">
              <span class="sd-brand-name">SPACE <em>DIGITAL</em></span>
              <span class="sd-brand-tag">Social Media Marketing Agency</span>
            </div>
          </a>
          <p class="sd-footer-desc">
            Creative support for your business across digital platforms.
          </p>
          <div class="sd-footer-owner">
            <span><strong><?= e(AGENCY_OWNER) ?></strong> &mdash; <?= e(AGENCY_ADDRESS) ?></span>
          </div>
        </div>

        <div class="sd-footer-col sd-footer-accordion">
          <h3 class="sd-footer-heading">
            <button type="button" class="sd-footer-accordion-trigger" aria-expanded="false" aria-controls="sd-footer-quick-links">
              <span>Quick Links</span>
              <span class="sd-footer-accordion-icon" aria-hidden="true">
                <?= renderIcon('plus', 'sd-svg-xs') ?>
              </span>
            </button>
          </h3>
          <div class="sd-footer-accordion-panel" id="sd-footer-quick-links">
            <ul class="sd-footer-links">
              <li><a href="index.php">Home</a></li>
              <li><a href="about.php">About</a></li>
              <li><a href="services.php">Services</a></li>
              <li><a href="plans.php">Plans</a></li>
              <li><a href="faq.php">FAQs</a></li>
              <li><a href="contact.php">Contact</a></li>
            </ul>
          </div>
        </div>

        <div class="sd-footer-col sd-footer-accordion">
          <h3 class="sd-footer-heading">
            <button type="button" class="sd-footer-accordion-trigger" aria-expanded="false" aria-controls="sd-footer-social-links">
              <span>Social Links</span>
              <span class="sd-footer-accordion-icon" aria-hidden="true">
                <?= renderIcon('plus', 'sd-svg-xs') ?>
              </span>
            </button>
          </h3>
          <div class="sd-footer-accordion-panel" id="sd-footer-social-links">
            <ul class="sd-footer-links">
              <li><a href="<?= e(SOCIAL_LINKS['facebook']) ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
              <li><a href="<?= e(SOCIAL_LINKS['instagram']) ?>" target="_blank" rel="noopener noreferrer">Instagram</a></li>
              <li><a href="<?= e(SOCIAL_LINKS['tiktok']) ?>" target="_blank" rel="noopener noreferrer">TikTok</a></li>
              <li><a href="<?= e(SOCIAL_LINKS['youtube']) ?>" target="_blank" rel="noopener noreferrer">YouTube</a></li>
              <li><a href="<?= e(buildWhatsAppUrl('Hi Space Digital, I visited your website and would like to inquire.')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
            </ul>
          </div>
        </div>

        <div class="sd-footer-col">
          <h3 class="sd-footer-heading">Direct Contact</h3>
          <ul class="sd-footer-contact">
            <li>
              <?= renderIcon('whatsapp', 'sd-svg-xs sd-text-red') ?>
              <a href="<?= e(buildWhatsAppUrl('Hi Space Digital!')) ?>" target="_blank" rel="noopener noreferrer">078 307 7777 (WhatsApp)</a>
            </li>
            <li>
              <?= renderIcon('phone', 'sd-svg-xs sd-text-red') ?>
              <a href="tel:+94712770070">071 277 0070 (Hotline)</a>
            </li>
            <li>
              <?= renderIcon('phone', 'sd-svg-xs sd-text-red') ?>
              <a href="tel:+94767293535">076 729 3535</a> / <a href="tel:+94782996592">+94 (78) 299 6592</a>
            </li>
            <li>
              <?= renderIcon('mail', 'sd-svg-xs sd-text-red') ?>
              <a href="mailto:<?= e(AGENCY_EMAIL) ?>"><?= e(AGENCY_EMAIL) ?></a>
            </li>
            <li>
              <?= renderIcon('map-pin', 'sd-svg-xs sd-text-red') ?>
              <span><?= e(AGENCY_ADDRESS) ?></span>
            </li>
          </ul>
        </div>
      </div>

      <div class="sd-footer-bottom">
        <p>&copy; <?= date('Y') ?> Space Digital. All rights reserved.</p>
        <div class="sd-footer-bottom-links">
          <span>Developed by <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener noreferrer" class="sd-dev-link">Chandila</a></span>
          <span class="sd-sep" aria-hidden="true">&bull;</span>
          <a href="admin/inquiries.php" class="sd-subtle-link">Client Inquiries Portal</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Quick Quote / WhatsApp Inquiry Modal -->
  <div class="sd-modal" id="sd-quote-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="sd-quote-modal-title">
    <div class="sd-modal-backdrop" data-close-modal></div>
    <div class="sd-modal-dialog">
      <button type="button" class="sd-modal-close" data-close-modal aria-label="Close Quote Modal">&times;</button>
      <div class="sd-modal-header">
        <span class="sd-eyebrow">Direct WhatsApp &amp; Agency Inquiry</span>
        <h2 id="sd-quote-modal-title">Request a Custom Quote</h2>
        <p>Fill in your details below. Your inquiry is saved securely and opens directly in our WhatsApp (<strong>+94 78 307 7777</strong>).</p>
      </div>
      <form id="sd-modal-form" class="sd-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken ?? getCsrfToken()) ?>">
        <input type="text" name="website_hp" class="sd-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="plan_type" id="modal-plan-type" value="Quote Request">

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="modal-name">Name <span class="sd-req">*</span></label>
            <input type="text" id="modal-name" name="name" placeholder="Your full name" required>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="modal-business">Business Name</label>
            <input type="text" id="modal-business" name="business_name" placeholder="Your brand or company">
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="modal-phone">Phone or WhatsApp Number <span class="sd-req">*</span></label>
            <input type="tel" id="modal-phone" name="phone" placeholder="e.g., 0783077777" required>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="modal-email">Email Address <span class="sd-req">*</span></label>
            <input type="email" id="modal-email" name="email" placeholder="you@business.com" required>
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-form-grid">
          <div class="sd-field">
            <label for="modal-service">Service You Are Interested In <span class="sd-req">*</span></label>
            <select id="modal-service" name="service_interest" required>
              <option value="">Select a service...</option>
              <?php foreach (getAgencyServices() as $svc): ?>
                <option value="<?= e($svc['title']) ?>"><?= e($svc['title']) ?></option>
              <?php endforeach; ?>
              <option value="Monthly Package / Retainer">Monthly Package / Retainer</option>
              <option value="Custom / Multiple Services">Custom / Multiple Services</option>
            </select>
            <span class="sd-error-msg"></span>
          </div>
          <div class="sd-field">
            <label for="modal-social">Social Media Page / Profile Link</label>
            <input type="url" id="modal-social" name="social_link" placeholder="https://instagram.com/yourbrand">
            <span class="sd-error-msg"></span>
          </div>
        </div>

        <div class="sd-field">
          <label for="modal-platforms">Platforms (Optional)</label>
          <input type="text" id="modal-platforms" name="platforms" placeholder="e.g., Facebook, Instagram, TikTok">
          <span class="sd-error-msg"></span>
        </div>

        <div class="sd-field">
          <label for="modal-message">Message <span class="sd-req">*</span></label>
          <textarea id="modal-message" name="message" rows="3" placeholder="Tell us about your goals, timeline, and content needs..." required></textarea>
          <span class="sd-error-msg"></span>
        </div>

        <div class="sd-form-status" id="modal-form-status" aria-live="polite"></div>

        <button type="submit" class="sd-btn sd-btn-primary sd-btn-block">
          <?= renderIcon('whatsapp', 'sd-svg-sm') ?>
          <span>Send Inquiry to WhatsApp</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Floating WhatsApp Button (Right Bottom Corner: +94 78 307 7777) -->
  <a
    href="<?= e(buildWhatsAppUrl('Hello Space Digital! I visited your website and would like to inquire about your services.')) ?>"
    target="_blank"
    rel="noopener noreferrer"
    class="sd-wa-float"
    aria-label="Chat with Space Digital on WhatsApp +94 78 307 7777"
    title="Chat on WhatsApp (+94 78 307 7777)"
  >
    <span class="sd-wa-pulse" aria-hidden="true"></span>
    <span class="sd-wa-tooltip">WhatsApp: +94 78 307 7777</span>
    <?= renderIcon('whatsapp', 'sd-wa-icon') ?>
  </a>

  <script src="assets/js/main.js"></script>
</body>
</html>
