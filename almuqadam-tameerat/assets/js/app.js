/* ==========================================================================
   AL-MUQADAM TAMEERAT (PVT) LTD — WORDPRESS GSAP + LENIS + AJAX INTERACTIONS
   ========================================================================== */

(() => {
  'use strict';

  const DATA = window.AMT_DATA || {};
  const FEATURES = DATA.features || {};
  const ALL_PROJECTS = Array.isArray(DATA.projects) ? DATA.projects : [];
  const ALL_EQUIPMENT = Array.isArray(DATA.equipment) ? DATA.equipment : [];
  const SECTOR_INFO = DATA.sectors || {};
  const SERVICE_META = Array.isArray(DATA.services) ? DATA.services : [];
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // -------------------- LENIS SMOOTH SCROLL + GSAP TICKER --------------------
  let lenis = null;
  const smoothScrollEnabled = FEATURES.smoothScroll !== false;
  if (smoothScrollEnabled && !prefersReducedMotion && typeof Lenis !== 'undefined') {
    lenis = new Lenis({
      duration: 1.15,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
      touchMultiplier: 1.5
    });

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
      });
      gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (time) => {
        lenis.raf(time);
        requestAnimationFrame(raf);
      };
      requestAnimationFrame(raf);
    }
  }

  // Smooth anchor scrolling for same-page hash links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const targetId = anchor.getAttribute('href');
      if (!targetId || targetId === '#') return;
      const targetEl = document.querySelector(targetId);
      if (!targetEl) return;
      e.preventDefault();
      closeMobileDrawer();
      if (lenis) {
        lenis.scrollTo(targetEl, { offset: -70 });
      } else {
        targetEl.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // -------------------- HEADER HIDE ON SCROLL DOWN --------------------
  const siteHeader = document.getElementById('site-header');
  let lastScrollY = window.scrollY;
  window.addEventListener(
    'scroll',
    () => {
      const currentY = window.scrollY;
      if (currentY > 140 && currentY > lastScrollY) {
        siteHeader?.classList.add('is-hidden');
      } else {
        siteHeader?.classList.remove('is-hidden');
      }
      lastScrollY = currentY;
    },
    { passive: true }
  );

  // -------------------- MOBILE DRAWER --------------------
  const mobileMenuBtn = document.getElementById('mobile-menu-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');

  function closeMobileDrawer() {
    mobileMenuBtn?.classList.remove('is-open');
    mobileMenuBtn?.setAttribute('aria-expanded', 'false');
    mobileDrawer?.classList.remove('is-open');
    mobileDrawer?.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('is-locked');
  }

  mobileMenuBtn?.addEventListener('click', () => {
    const isOpen = mobileDrawer?.classList.toggle('is-open');
    mobileMenuBtn.classList.toggle('is-open', Boolean(isOpen));
    mobileMenuBtn.setAttribute('aria-expanded', String(Boolean(isOpen)));
    mobileDrawer?.setAttribute('aria-hidden', String(!isOpen));
    document.body.classList.toggle('is-locked', Boolean(isOpen));
  });

  // -------------------- SUBTLE MAGNETIC BUTTONS --------------------
  const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (!prefersReducedMotion && hasFinePointer && typeof gsap !== 'undefined') {
    document.querySelectorAll('.magnetic-btn').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const relX = e.clientX - rect.left - rect.width / 2;
        const relY = e.clientY - rect.top - rect.height / 2;
        gsap.to(btn, { x: relX * 0.16, y: relY * 0.16, duration: 0.35, ease: 'power2.out' });
      });
      btn.addEventListener('mouseleave', () => {
        gsap.to(btn, { x: 0, y: 0, duration: 0.45, ease: 'elastic.out(1, 0.5)' });
      });
    });
  }

  // -------------------- GSAP TIMELINES --------------------
  function initAnimations() {
    if (prefersReducedMotion || typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
      return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // Scroll progress bar
    if (document.querySelector('.scroll-progress-bar')) {
      gsap.to('.scroll-progress-bar', {
        scaleX: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: document.body,
          start: 'top top',
          end: 'bottom bottom',
          scrub: 0.2
        }
      });
    }

    // Immediate Hero Entrance Timeline
    const heroLines = document.querySelectorAll('.hero-title .line-inner');
    const heroFades = document.querySelectorAll('.hero-fade');
    if (heroLines.length) {
      const tl = gsap.timeline();
      tl.from(heroLines, {
        yPercent: 105,
        duration: 0.85,
        stagger: 0.1,
        ease: 'expo.out'
      }).from(
        heroFades,
        {
          y: 22,
          opacity: 0,
          duration: 0.7,
          stagger: 0.07,
          ease: 'power3.out'
        },
        '-=0.5'
      );
    }

    // Hero Background Parallax Scrub
    const heroBg = document.querySelector('.hero-bg-img');
    if (heroBg) {
      gsap.to(heroBg, {
        yPercent: 12,
        scale: 1,
        ease: 'none',
        scrollTrigger: {
          trigger: '.hero',
          start: 'top top',
          end: 'bottom top',
          scrub: true
        }
      });
    }

    // Parallax Images
    document.querySelectorAll('.parallax-img').forEach((img) => {
      gsap.fromTo(
        img,
        { yPercent: -7 },
        {
          yPercent: 7,
          ease: 'none',
          scrollTrigger: {
            trigger: img.parentElement,
            start: 'top bottom',
            end: 'bottom top',
            scrub: true
          }
        }
      );
    });

    // Reveal-Up Elements
    document.querySelectorAll('.reveal-up').forEach((el) => {
      gsap.from(el, {
        y: 34,
        opacity: 0,
        duration: 0.82,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          once: true
        }
      });
    });

    // Clip-Path Reveals
    document.querySelectorAll('.reveal-clip').forEach((el) => {
      gsap.from(el, {
        clipPath: 'inset(8% 0% 8% 0% round 24px)',
        opacity: 0,
        y: 30,
        duration: 0.9,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 86%',
          once: true
        }
      });
    });

    // Animated KPI Counters
    document.querySelectorAll('[data-count]').forEach((numEl) => {
      const target = Number(numEl.dataset.count);
      if (Number.isNaN(target)) return;
      const suffix = numEl.dataset.suffix || '';
      const pad = numEl.textContent.trim().startsWith('0') ? 2 : 0;
      const obj = { val: 0 };

      ScrollTrigger.create({
        trigger: numEl,
        start: 'top 90%',
        once: true,
        onEnter: () => {
          gsap.to(obj, {
            val: target,
            duration: 1.35,
            ease: 'power2.out',
            onUpdate: () => {
              const rounded = Math.round(obj.val);
              const formatted = pad ? String(rounded).padStart(pad, '0') : String(rounded);
              numEl.textContent = formatted + suffix;
            }
          });
        }
      });
    });
  }

  initAnimations();

  // -------------------- INTERACTIVE SECTOR TABS --------------------
  const sectorTabs = document.querySelectorAll('.sector-tab');
  const sectorStat = document.querySelector('.sector-stat');
  const sectorDesc = document.getElementById('sector-description');

  sectorTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const key = tab.dataset.sector;
      const data = SECTOR_INFO[key];
      if (!data) return;

      sectorTabs.forEach((t) => t.classList.remove('is-active'));
      tab.classList.add('is-active');
      if (sectorStat) sectorStat.textContent = data.stat;
      if (sectorDesc) sectorDesc.textContent = data.text;
    });
  });

  // -------------------- INTERACTIVE SERVICES + 01-04 PILLARS --------------------
  const serviceRows = document.querySelectorAll('.service-row');
  const previewImgs = document.querySelectorAll('.service-preview-img');
  const pillarBars = document.querySelectorAll('.pillar-bar');
  const previewCode = document.getElementById('preview-code');
  const previewTitle = document.getElementById('preview-title');

  function activateService(index) {
    serviceRows.forEach((r) => r.classList.toggle('is-active', r.dataset.service === String(index)));
    pillarBars.forEach((p) => p.classList.toggle('is-active', p.dataset.pillar === String(index)));
    previewImgs.forEach((img) => img.classList.toggle('is-visible', img.dataset.preview === String(index)));
    const meta = SERVICE_META[index];
    if (meta && previewCode && previewTitle) {
      previewCode.textContent = meta.code;
      previewTitle.textContent = meta.title;
    }
  }

  serviceRows.forEach((row) => {
    const idx = Number(row.dataset.service);
    row.addEventListener('mouseenter', () => activateService(idx));
    row.addEventListener('click', () => activateService(idx));
  });

  pillarBars.forEach((bar) => {
    bar.addEventListener('click', () => activateService(Number(bar.dataset.pillar)));
  });

  // -------------------- PROJECT CATEGORY FILTER --------------------
  const filterChips = document.querySelectorAll('.filter-chip');
  const projectCards = document.querySelectorAll('.project-card[data-category]');

  filterChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      const filter = chip.dataset.filter;
      filterChips.forEach((c) => c.classList.remove('is-active'));
      chip.classList.add('is-active');

      projectCards.forEach((card) => {
        const show = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('is-hidden', !show);
      });

      if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.refresh();
      }
    });
  });

  // -------------------- LIVE EQUIPMENT SEARCH + GRID/TABLE VIEW TOGGLE (/equipments/) --------------------
  const fleetSearchInput = document.getElementById('fleet-search-input');
  const equipmentTable = document.getElementById('equipment-table');
  const equipmentTableView = document.getElementById('equipment-table-view');
  const equipmentGridView = document.getElementById('equipment-grid-view');
  const fleetCountLabel = document.getElementById('fleet-count-label');
  const viewToggleBtns = document.querySelectorAll('[data-fleet-view]');

  if (fleetSearchInput && (equipmentTable || equipmentGridView)) {
    const tableRows = equipmentTable ? Array.from(equipmentTable.querySelectorAll('tbody tr')) : [];
    const gridCards = equipmentGridView ? Array.from(equipmentGridView.querySelectorAll('.equipment-grid-card')) : [];

    fleetSearchInput.addEventListener('input', () => {
      const term = fleetSearchInput.value.trim().toLowerCase();
      let visible = 0;

      tableRows.forEach((tr) => {
        const match = !term || (tr.dataset.search || '').includes(term);
        tr.style.display = match ? '' : 'none';
        if (match) visible++;
      });

      gridCards.forEach((card) => {
        const match = !term || (card.dataset.search || '').includes(term);
        card.style.display = match ? '' : 'none';
      });

      if (fleetCountLabel) {
        fleetCountLabel.textContent = `${visible} UNITS LISTED`;
      }
    });
  }

  viewToggleBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const mode = btn.dataset.fleetView;
      viewToggleBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
      equipmentTableView?.classList.toggle('is-hidden', mode !== 'table');
      equipmentGridView?.classList.toggle('is-hidden', mode !== 'grid');
    });
  });

  // -------------------- BEFORE / AFTER COMPARISON SLIDER --------------------
  document.querySelectorAll('[data-ba-slider]').forEach((slider) => {
    const range = slider.querySelector('[data-ba-range]');
    if (!range) return;
    const sync = () => {
      slider.style.setProperty('--ba-pos', `${range.value}%`);
    };
    range.addEventListener('input', sync);
    sync();
  });

  // -------------------- FULL-SCREEN PROJECT GALLERY LIGHTBOX --------------------
  const lightboxEl = document.getElementById('amt-lightbox');
  const lbImg = document.getElementById('amt-lb-img');
  const lbCaption = document.getElementById('amt-lb-caption');
  const lbCounter = document.getElementById('amt-lb-counter');
  const lbTriggers = Array.from(document.querySelectorAll('[data-lightbox-src]'));

  if (lightboxEl && lbImg && lbTriggers.length) {
    let currentIdx = 0;

    function showLightboxImage(idx) {
      currentIdx = (idx + lbTriggers.length) % lbTriggers.length;
      const item = lbTriggers[currentIdx];
      lbImg.src = item.dataset.lightboxSrc || '';
      lbImg.alt = item.dataset.lightboxCaption || '';
      if (lbCaption) lbCaption.textContent = item.dataset.lightboxCaption || '';
      if (lbCounter) lbCounter.textContent = `${currentIdx + 1} / ${lbTriggers.length}`;
    }

    function openLightbox(idx) {
      showLightboxImage(idx);
      lightboxEl.classList.add('is-open');
      lightboxEl.setAttribute('aria-hidden', 'false');
      document.body.classList.add('is-locked');
    }

    function closeLightbox() {
      lightboxEl.classList.remove('is-open');
      lightboxEl.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('is-locked');
    }

    lbTriggers.forEach((trigger, i) => {
      trigger.addEventListener('click', () => openLightbox(i));
    });

    document.getElementById('amt-lb-close')?.addEventListener('click', closeLightbox);
    document.getElementById('amt-lb-prev')?.addEventListener('click', () => showLightboxImage(currentIdx - 1));
    document.getElementById('amt-lb-next')?.addEventListener('click', () => showLightboxImage(currentIdx + 1));

    lightboxEl.addEventListener('click', (e) => {
      if (e.target === lightboxEl) closeLightbox();
    });

    window.addEventListener('keydown', (e) => {
      if (!lightboxEl.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLightbox();
      if (e.key === 'ArrowLeft') showLightboxImage(currentIdx - 1);
      if (e.key === 'ArrowRight') showLightboxImage(currentIdx + 1);
    });
  }

  // -------------------- SECURE WORDPRESS AJAX FORM SUBMISSION --------------------
  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  async function submitAjaxForm(formEl, feedbackContainer) {
    const submitBtn = formEl.querySelector('button[type="submit"]');
    const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

    // Client-side 5MB check for optional attachments
    const fileInput = formEl.querySelector('input[type="file"]');
    if (fileInput && fileInput.files && fileInput.files[0]) {
      if (fileInput.files[0].size > 5 * 1024 * 1024) {
        if (feedbackContainer) {
          feedbackContainer.innerHTML = '<div class="amt-form-error">Attachment exceeds 5MB limit. Please upload a smaller PDF/DOCX/XLSX file.</div>';
        }
        return;
      }
    }

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Sending...</span>';
    }

    const fd = new FormData(formEl);
    fd.append('action', 'amt_submit_inquiry');
    fd.append('nonce', DATA.nonce || '');
    fd.append('source', formEl.dataset.source || 'Website Form');

    try {
      const res = await fetch(DATA.ajaxUrl, { method: 'POST', body: fd });
      const json = await res.json();

      if (json && json.success) {
        const msg = json.data?.message || 'Thank you! Your inquiry has been received.';
        if (feedbackContainer) {
          feedbackContainer.innerHTML = `<div class="form-success"><strong>Submitted Successfully</strong><p style="margin-top:0.4rem;">${escapeHtml(msg)}</p></div>`;
        }
        formEl.reset();
      } else {
        const err = json?.data?.message || 'Could not submit inquiry. Please try again.';
        if (feedbackContainer) {
          feedbackContainer.innerHTML = `<div class="amt-form-error">${escapeHtml(err)}</div>`;
        }
      }
    } catch (_err) {
      if (feedbackContainer) {
        feedbackContainer.innerHTML = `<div class="amt-form-error">Network error. Please call us directly at ${escapeHtml(DATA.phone || '+92-51-6100022')}.</div>`;
      }
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnHtml;
      }
    }
  }

  // Bind inline forms (/contact-us/ & /careers/)
  document.querySelectorAll('.amt-ajax-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const feedback = form.querySelector('.amt-form-feedback');
      submitAjaxForm(form, feedback);
    });
  });

  // -------------------- SHARED MODALS (Projects, Fleet, Quote Form) --------------------
  const modalBackdrop = document.getElementById('modal-backdrop');
  const modalEyebrow = document.getElementById('modal-eyebrow');
  const modalTitle = document.getElementById('modal-title');
  const modalBody = document.getElementById('modal-body');
  const modalClose = document.getElementById('modal-close');

  function openModal(eyebrow, title, htmlContent) {
    if (!modalBackdrop) return;
    modalEyebrow.textContent = eyebrow;
    modalTitle.textContent = title;
    modalBody.innerHTML = htmlContent;
    modalBackdrop.classList.add('is-open');
    modalBackdrop.setAttribute('aria-hidden', 'false');
    document.body.classList.add('is-locked');
  }

  function closeModal() {
    if (!modalBackdrop) return;
    modalBackdrop.classList.remove('is-open');
    modalBackdrop.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('is-locked');
  }

  modalClose?.addEventListener('click', closeModal);
  modalBackdrop?.addEventListener('click', (e) => {
    if (e.target === modalBackdrop) closeModal();
  });
  window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
  });

  document.getElementById('open-projects-modal')?.addEventListener('click', () => {
    const itemsHtml = ALL_PROJECTS.map(
      (p, i) => `
        <div class="modal-list-item">
          <div>
            <strong>${String(i + 1).padStart(2, '0')}. ${p.url ? `<a href="${escapeHtml(p.url)}" style="text-decoration:underline;">${escapeHtml(p.name)}</a>` : escapeHtml(p.name)}</strong>
            <div style="font-size:0.8rem;color:#5c5b57;">${escapeHtml(p.location)}</div>
          </div>
          <span>${escapeHtml(p.category)}</span>
        </div>
      `
    ).join('');
    openModal('EXECUTED PORTFOLIO', `All ${ALL_PROJECTS.length} Delivered Projects`, `<div class="modal-list">${itemsHtml}</div>`);
  });

  document.getElementById('open-fleet-modal')?.addEventListener('click', () => {
    const itemsHtml = ALL_EQUIPMENT.map(
      (eq, i) => `
        <div class="modal-list-item">
          <strong>${String(i + 1).padStart(2, '0')}. ${escapeHtml(eq.name)}</strong>
          <span>${escapeHtml(eq.make)}</span>
        </div>
      `
    ).join('');
    openModal('OWNED ASSET INVENTORY', `${ALL_EQUIPMENT.length} Machinery & Equipment Units`, `<div class="modal-list">${itemsHtml}</div>`);
  });

  document.querySelectorAll('[data-open-quote]').forEach((btn) => {
    btn.addEventListener('click', () => {
      closeMobileDrawer();
      const uploadFieldHtml = FEATURES.fileUploads
        ? `
          <div class="form-field">
            <label for="q-file">Attach BOQ / Tender Document (Optional — PDF, DOCX, XLSX, max 5MB)</label>
            <input id="q-file" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="amt-file-input" />
          </div>
        `
        : '';

      const formHtml = `
        <form class="quote-form" id="quote-inquiry-form" data-source="Quote Consultation Modal" enctype="multipart/form-data">
          <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;" aria-hidden="true" />
          <div class="quote-form-row">
            <div class="form-field">
              <label for="q-name">Full Name *</label>
              <input id="q-name" name="name" type="text" required placeholder="e.g. Tariq Mahmood" />
            </div>
            <div class="form-field">
              <label for="q-phone">Phone / WhatsApp *</label>
              <input id="q-phone" name="phone" type="tel" required placeholder="+92-300-0000000" />
            </div>
          </div>
          <div class="quote-form-row">
            <div class="form-field">
              <label for="q-email">Email Address *</label>
              <input id="q-email" name="email" type="email" required placeholder="name@company.com" />
            </div>
            <div class="form-field">
              <label for="q-sector">Project Category</label>
              <select id="q-sector" name="sector">
                <option>Commercial / Institutional Building</option>
                <option>Residential / Housing Society</option>
                <option>Roads &amp; Civil Infrastructure</option>
                <option>Water Supply / HT Electrical</option>
              </select>
            </div>
          </div>
          <div class="form-field">
            <label for="q-msg">Project Scope &amp; Location *</label>
            <textarea id="q-msg" name="message" rows="4" required placeholder="Share project location (Islamabad / Rawalpindi / Other), estimated timeline, and scope..."></textarea>
          </div>
          ${uploadFieldHtml}
          <button type="submit" class="btn-pill btn-pill--accent" style="justify-self:start;">
            <span>Submit Consultation Request</span>
          </button>
          <div id="modal-form-feedback" class="amt-form-feedback" aria-live="polite"></div>
        </form>
      `;
      openModal('AL-MUQADAM TAMEERAT', 'Request Project Consultation', formHtml);

      const modalForm = document.getElementById('quote-inquiry-form');
      const modalFeedback = document.getElementById('modal-form-feedback');
      modalForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        submitAjaxForm(modalForm, modalFeedback);
      });
    });
  });
})();
