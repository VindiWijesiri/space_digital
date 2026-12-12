/**
 * Space Digital — Main Interactive Scripts & Form Validations
 */
(function () {
  'use strict';

  /* ========================================================================
     1. Loading Animation (Initial Visit & Page Reload — Skipped on Nav)
     ======================================================================== */
  const preloader = document.getElementById('sd-preloader');
  const preloaderBar = document.getElementById('sd-preloader-bar');
  const preloaderPct = document.getElementById('sd-preloader-pct');

  const skipPreloader = document.documentElement.classList.contains('sd-skip-preloader');

  function finishPreloader() {
    try {
      sessionStorage.setItem('sd_intro_seen', '1');
    } catch (e) {}
    if (!preloader || preloader.classList.contains('is-done')) {
      document.body.classList.remove('sd-loading');
      return;
    }
    if (preloaderBar) preloaderBar.style.width = '100%';
    if (preloaderPct) preloaderPct.textContent = '100%';
    setTimeout(() => {
      preloader.classList.add('is-done');
      preloader.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('sd-loading');
    }, 200);
  }

  if (skipPreloader) {
    if (preloader) {
      preloader.style.display = 'none';
      preloader.setAttribute('aria-hidden', 'true');
    }
    document.body.classList.remove('sd-loading');
  } else if (preloader) {
    let pct = 0;
    const timer = setInterval(() => {
      pct = Math.min(pct + Math.floor(Math.random() * 18) + 12, 92);
      if (preloaderBar) preloaderBar.style.width = pct + '%';
      if (preloaderPct) preloaderPct.textContent = pct + '%';
      if (pct >= 92) clearInterval(timer);
    }, 85);

    window.addEventListener('load', () => {
      clearInterval(timer);
      setTimeout(finishPreloader, 300);
    });

    // Safety fallback
    setTimeout(() => {
      clearInterval(timer);
      finishPreloader();
    }, 2000);
  } else {
    document.body.classList.remove('sd-loading');
  }

  /* ========================================================================
     2. Dark Mode & Light Mode Theme Switcher
     ======================================================================== */
  const themeToggle = document.getElementById('sd-theme-toggle');
  const themeLabel = document.getElementById('sd-theme-label');

  function syncThemeLabel(theme) {
    if (!themeLabel) return;
    themeLabel.textContent = theme === 'dark' ? 'Light' : 'Dark';
  }

  const initialTheme = document.documentElement.getAttribute('data-theme') || 'dark';
  syncThemeLabel(initialTheme);

  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try {
        localStorage.setItem('sd_theme', next);
      } catch (e) {}
      syncThemeLabel(next);
    });
  }

  /* ========================================================================
     3. Mobile Navigation Drawer & Sticky Header
     ======================================================================== */
  const header = document.getElementById('sd-header');
  const hamburger = document.getElementById('sd-hamburger');
  const drawer = document.getElementById('sd-mobile-drawer');

  window.addEventListener('scroll', () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 20);
  }, { passive: true });

  function toggleDrawer(forceState) {
    if (!hamburger || !drawer) return;
    const isOpen = typeof forceState === 'boolean' ? forceState : !drawer.classList.contains('is-open');
    document.documentElement.classList.toggle('sd-drawer-open', isOpen);
    drawer.classList.toggle('is-open', isOpen);
    hamburger.classList.toggle('is-open', isOpen);
    hamburger.setAttribute('aria-expanded', String(isOpen));
    drawer.setAttribute('aria-hidden', String(!isOpen));
  }

  if (hamburger && drawer) {
    hamburger.addEventListener('click', () => toggleDrawer());
    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => toggleDrawer(false));
    });
  }

  /* ========================================================================
     4. Cursor Glow & Scroll Reveal Animations
     ======================================================================== */
  const cursorGlow = document.getElementById('sd-cursor-glow');
  if (cursorGlow && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.addEventListener('mousemove', (e) => {
      cursorGlow.style.left = e.clientX + 'px';
      cursorGlow.style.top = e.clientY + 'px';
      cursorGlow.classList.add('is-visible');
    }, { passive: true });
  }

  const revealEls = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && revealEls.length > 0) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-revealed'));
  }

  /* ========================================================================
     5. FAQ Accordion & Live Search
     ======================================================================== */
  document.querySelectorAll('.sd-faq-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.sd-faq-item');
      const panel = item.querySelector('.sd-faq-panel');
      const isOpen = item.classList.contains('is-open');

      // Close siblings in same list
      const list = item.closest('.sd-faq-list');
      if (list) {
        list.querySelectorAll('.sd-faq-item.is-open').forEach((openItem) => {
          if (openItem !== item) {
            openItem.classList.remove('is-open');
            openItem.querySelector('.sd-faq-trigger').setAttribute('aria-expanded', 'false');
            openItem.querySelector('.sd-faq-panel').style.maxHeight = null;
          }
        });
      }

      if (isOpen) {
        item.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        panel.style.maxHeight = null;
      } else {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }
    });
  });

  /* ========================================================================
     5b. Footer Accordion (Mobile <= 720px)
     ======================================================================== */
  const footerMobileMq = window.matchMedia('(max-width: 720px)');
  document.querySelectorAll('.sd-footer-accordion-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!footerMobileMq.matches) return;
      const item = btn.closest('.sd-footer-accordion');
      const panel = item ? item.querySelector('.sd-footer-accordion-panel') : null;
      if (!item || !panel) return;

      const isOpen = item.classList.contains('is-open');
      if (isOpen) {
        item.classList.remove('is-open');
        btn.setAttribute('aria-expanded', 'false');
        panel.style.maxHeight = null;
      } else {
        item.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }
    });
  });

  const faqSearch = document.getElementById('sd-faq-search');
  if (faqSearch) {
    const faqItems = document.querySelectorAll('#sd-faq-list .sd-faq-item');
    const faqEmpty = document.getElementById('sd-faq-empty');

    faqSearch.addEventListener('input', () => {
      const q = faqSearch.value.trim().toLowerCase();
      let visibleCount = 0;
      faqItems.forEach((item) => {
        const text = item.getAttribute('data-faq-text') || '';
        const match = q === '' || text.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) visibleCount++;
      });
      if (faqEmpty) faqEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
    });
  }

  /* ========================================================================
     6. Interactive Chip Selectors (Plans Page)
     ======================================================================== */
  document.querySelectorAll('.sd-chip-group').forEach((group) => {
    const mode = group.getAttribute('data-chip-mode');
    const targetId = group.getAttribute('data-target-input');
    const targetInput = targetId ? document.getElementById(targetId) : null;

    group.querySelectorAll('.sd-chip').forEach((chip) => {
      chip.addEventListener('click', (e) => {
        e.preventDefault();
        const input = chip.querySelector('input');
        if (mode === 'single') {
          group.querySelectorAll('.sd-chip').forEach((c) => c.classList.remove('is-selected'));
          chip.classList.add('is-selected');
          if (input) input.checked = true;
          if (targetInput && input) targetInput.value = input.value;
        } else {
          chip.classList.toggle('is-selected');
          if (input) input.checked = chip.classList.contains('is-selected');
          if (targetInput) {
            const vals = [];
            group.querySelectorAll('.sd-chip.is-selected input').forEach((inp) => vals.push(inp.value));
            targetInput.value = vals.join(', ');
          }
        }
      });
    });
  });

  /* ========================================================================
     7. Quick Quote Modal
     ======================================================================== */
  const quoteModal = document.getElementById('sd-quote-modal');
  const modalServiceSelect = document.getElementById('modal-service');
  const modalPlanInput = document.getElementById('modal-plan-type');

  function openQuoteModal(serviceName, planName) {
    if (!quoteModal) return;
    if (modalServiceSelect && serviceName) {
      const opts = Array.from(modalServiceSelect.options);
      const found = opts.find((o) => o.value === serviceName);
      if (found) modalServiceSelect.value = serviceName;
    }
    if (modalPlanInput && planName) {
      modalPlanInput.value = planName;
    }
    quoteModal.classList.add('is-open');
    quoteModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeQuoteModal() {
    if (!quoteModal) return;
    quoteModal.classList.remove('is-open');
    quoteModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.js-open-quote').forEach((btn) => {
    btn.addEventListener('click', () => {
      openQuoteModal(btn.getAttribute('data-service') || '', btn.getAttribute('data-plan') || 'Quote Request');
    });
  });

  if (quoteModal) {
    quoteModal.querySelectorAll('[data-close-modal]').forEach((el) => {
      el.addEventListener('click', closeQuoteModal);
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeQuoteModal();
        toggleDrawer(false);
      }
    });
  }

  /* ========================================================================
     8. Comprehensive Client-Side Form Validation & WhatsApp Submission
     ======================================================================== */
  function setFieldState(fieldEl, errorMessage) {
    const wrapper = fieldEl.closest('.sd-field');
    if (!wrapper) return true;
    const msgEl = wrapper.querySelector('.sd-error-msg');
    if (errorMessage) {
      wrapper.classList.add('has-error');
      wrapper.classList.remove('is-valid');
      if (msgEl) msgEl.textContent = errorMessage;
      return false;
    } else {
      wrapper.classList.remove('has-error');
      if (fieldEl.value.trim() !== '') {
        wrapper.classList.add('is-valid');
      } else {
        wrapper.classList.remove('is-valid');
      }
      if (msgEl) msgEl.textContent = '';
      return true;
    }
  }

  function validateField(el) {
    const name = el.name;
    const val = el.value.trim();

    if (name === 'name') {
      if (!val) return setFieldState(el, 'Please enter your full name.');
      if (val.length < 2 || val.length > 120) return setFieldState(el, 'Name must be between 2 and 120 characters.');
      if (!/^[\p{L}\s.'-]+$/u.test(val)) return setFieldState(el, 'Name may only contain letters, spaces, dots, and hyphens.');
      return setFieldState(el, '');
    }

    if (name === 'business_name') {
      if (val !== '' && (val.length < 2 || val.length > 150)) {
        return setFieldState(el, 'Business name must be between 2 and 150 characters.');
      }
      return setFieldState(el, '');
    }

    if (name === 'phone') {
      const clean = val.replace(/[\s\-().]/g, '');
      if (!val) return setFieldState(el, 'Please enter your phone or WhatsApp number.');
      if (!/^\+?[0-9]{9,15}$/.test(clean)) {
        return setFieldState(el, 'Enter a valid number (e.g., 0783077777 or +94783077777).');
      }
      return setFieldState(el, '');
    }

    if (name === 'email') {
      if (!val) return setFieldState(el, 'Please enter your email address.');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
        return setFieldState(el, 'Please enter a valid email address.');
      }
      return setFieldState(el, '');
    }

    if (name === 'social_link') {
      if (val === '') return setFieldState(el, '');
      let testUrl = val;
      if (!/^https?:\/\//i.test(testUrl)) testUrl = 'https://' + testUrl;
      try {
        const parsed = new URL(testUrl);
        if (!parsed.hostname.includes('.')) throw new Error('Invalid host');
        return setFieldState(el, '');
      } catch (e) {
        return setFieldState(el, 'Please enter a valid social media URL (e.g., https://instagram.com/yourpage).');
      }
    }

    if (name === 'service_interest') {
      if (!val) return setFieldState(el, 'Please select the service you are interested in.');
      return setFieldState(el, '');
    }

    if (name === 'message') {
      if (!val) return setFieldState(el, 'Please tell us about your business and requirements.');
      if (val.length < 10) return setFieldState(el, 'Message must be at least 10 characters.');
      if (val.length > 2000) return setFieldState(el, 'Message cannot exceed 2000 characters.');
      return setFieldState(el, '');
    }

    return true;
  }

  // Character counters
  document.querySelectorAll('textarea[name="message"]').forEach((ta) => {
    const counter = document.querySelector(`[data-count-for="${ta.id}"]`);
    if (!counter) return;
    ta.addEventListener('input', () => {
      counter.textContent = `${ta.value.length} / 2000`;
    });
  });

  // Bind validation & AJAX submission to all agency forms
  document.querySelectorAll('#sd-contact-form, #sd-plans-form, #sd-modal-form').forEach((form) => {
    const fields = form.querySelectorAll('input[name], select[name], textarea[name]');
    fields.forEach((field) => {
      if (field.type === 'hidden' || field.classList.contains('sd-hp')) return;
      field.addEventListener('blur', () => validateField(field));
      field.addEventListener('input', () => {
        if (field.closest('.sd-field')?.classList.contains('has-error')) {
          validateField(field);
        }
      });
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const statusBox = form.querySelector('.sd-form-status');
      const submitBtn = form.querySelector('button[type="submit"]');

      let allValid = true;
      let firstInvalid = null;
      fields.forEach((field) => {
        if (field.type === 'hidden' || field.classList.contains('sd-hp')) return;
        const ok = validateField(field);
        if (!ok) {
          allValid = false;
          if (!firstInvalid) firstInvalid = field;
        }
      });

      if (!allValid) {
        if (statusBox) {
          statusBox.className = 'sd-form-status is-error';
          statusBox.textContent = 'Please fix the highlighted fields before submitting.';
        }
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Sending to WhatsApp...</span>';
      }
      if (statusBox) {
        statusBox.className = 'sd-form-status';
        statusBox.textContent = '';
      }

      try {
        const formData = new FormData(form);
        const res = await fetch('api/submit-inquiry.php', {
          method: 'POST',
          body: formData,
        });
        const data = await res.json();

        if (!res.ok || !data.success) {
          if (data.errors) {
            Object.entries(data.errors).forEach(([fieldName, errMsg]) => {
              const target = form.querySelector(`[name="${fieldName}"]`);
              if (target) setFieldState(target, errMsg);
            });
          }
          if (statusBox) {
            statusBox.className = 'sd-form-status is-error';
            statusBox.textContent = data.message || 'Validation failed. Please check your details.';
          }
        } else {
          if (statusBox) {
            statusBox.className = 'sd-form-status is-success';
            statusBox.innerHTML = `
              <strong>Thank you!</strong> Your inquiry has been recorded.<br>
              <a href="${data.whatsapp_url}" target="_blank" rel="noopener noreferrer" style="color: var(--sd-red); font-weight: 700; text-decoration: underline;">
                Click here if WhatsApp did not open automatically &rarr;
              </a>
            `;
          }
          // Open WhatsApp directly
          window.open(data.whatsapp_url, '_blank', 'noopener,noreferrer');
          form.reset();
          form.querySelectorAll('.sd-field').forEach((w) => w.classList.remove('is-valid', 'has-error'));
        }
      } catch (err) {
        if (statusBox) {
          statusBox.className = 'sd-form-status is-error';
          statusBox.textContent = 'Network error. Please try again or message us directly on WhatsApp (+94 78 307 7777).';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnHtml;
        }
      }
    });
  });
})();
