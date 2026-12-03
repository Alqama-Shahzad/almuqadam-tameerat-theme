/* ==========================================================================
   AL-MUQADAM TAMEERAT (PVT) LTD — HIGH-PERFORMANCE 60FPS GSAP + LENIS + UI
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
  const isTouchDevice = window.matchMedia('(pointer: coarse)').matches;

  // -------------------- LIGHTWEIGHT LENIS SMOOTH SCROLL (DESKTOP ONLY) --------------------
  let lenis = null;
  const smoothScrollEnabled = FEATURES.smoothScroll !== false;
  const hasStackSection = Boolean(document.querySelector('#projects-grid.projects-stack-wrap'));

  if (smoothScrollEnabled && !prefersReducedMotion && !isTouchDevice && typeof Lenis !== 'undefined') {
    lenis = new Lenis({
      lerp: 0.14,
      smoothWheel: true,
      wheelMultiplier: 1.0
    });

    if (hasStackSection && typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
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
        lenis.scrollTo(targetEl, { offset: -76 });
      } else {
        targetEl.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // -------------------- HEADER AUTO-HIDE + SCROLL PROGRESS BAR (SINGLE PASSIVE RAF) --------------------
  const siteHeader = document.getElementById('site-header');
  const progressBar = document.querySelector('.scroll-progress-bar');
  let lastScrollY = window.scrollY;
  let scrollTicking = false;

  function updateScrollUI() {
    const currentY = window.scrollY;
    if (currentY > 150 && currentY > lastScrollY + 4) {
      siteHeader?.classList.add('is-hidden');
    } else if (currentY < lastScrollY - 4 || currentY <= 150) {
      siteHeader?.classList.remove('is-hidden');
    }
    lastScrollY = currentY;

    if (progressBar) {
      const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const ratio = Math.min(1, Math.max(0, currentY / maxScroll));
      progressBar.style.transform = `scaleX(${ratio})`;
    }
    scrollTicking = false;
  }

  window.addEventListener(
    'scroll',
    () => {
      if (scrollTicking) return;
      scrollTicking = true;
      requestAnimationFrame(updateScrollUI);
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

  // -------------------- ZERO-LAG INTERSECTION OBSERVERS (REVEALS, COUNTERS, TICKER) --------------------
  function animateCounter(el) {
    const target = Number(el.dataset.count);
    if (Number.isNaN(target)) return;
    const suffix = el.dataset.suffix || '';
    const pad = el.textContent.trim().startsWith('0') ? 2 : 0;
    const duration = 900;
    const start = performance.now();

    function step(now) {
      const progress = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - progress, 3);
      const rounded = Math.round(target * eased);
      const formatted = pad ? String(rounded).padStart(pad, '0') : String(rounded);
      el.textContent = formatted + suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      }
    }
    requestAnimationFrame(step);
  }

  function initObservers() {
    if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
      return;
    }

    document.body.classList.add('js-anim');

    // 1. Reveal-Up Elements (Zero ScrollTrigger overhead!)
    const revealEls = document.querySelectorAll('.reveal-up');
    if (revealEls.length) {
      const revealIO = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-revealed');
              revealIO.unobserve(entry.target);
            }
          });
        },
        { rootMargin: '0px 0px -6% 0px', threshold: 0.05 }
      );
      revealEls.forEach((el) => revealIO.observe(el));
    }

    // 2. KPI Number Counters
    const countEls = document.querySelectorAll('[data-count]');
    if (countEls.length) {
      const countIO = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              countIO.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.2 }
      );
      countEls.forEach((el) => countIO.observe(el));
    }

    // 3. Pause Kinetic Banner Animation When Off-Screen
    const kineticBanner = document.querySelector('.kinetic-banner');
    if (kineticBanner) {
      const tickerIO = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            kineticBanner.classList.toggle('is-inview', entry.isIntersecting);
          });
        },
        { rootMargin: '120px 0px' }
      );
      tickerIO.observe(kineticBanner);
    }
  }

  // -------------------- GPU-ONLY GSAP (HERO ENTRANCE + 3 STACKED PROJECT CARDS) --------------------
  let stackMatchMedia = null;

  function setupStackedProjectCards() {
    if (prefersReducedMotion || typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
      return;
    }

    const wrap = document.querySelector('#projects-grid.projects-stack-wrap');
    if (!wrap) return;

    if (stackMatchMedia) {
      stackMatchMedia.revert();
    }

    if (wrap.classList.contains('is-filtered')) {
      return;
    }

    const cards = Array.from(wrap.querySelectorAll('.project-stack-card:not(.is-hidden)'));
    if (cards.length < 2) return;

    stackMatchMedia = gsap.matchMedia();
    stackMatchMedia.add('(min-width: 960px)', () => {
      cards.forEach((card, idx) => {
        const nextCard = cards[idx + 1];
        if (!nextCard) return;

        gsap.to(card, {
          scale: 0.96,
          ease: 'none',
          force3D: true,
          scrollTrigger: {
            trigger: nextCard,
            start: 'top 80%',
            end: 'top 24%',
            scrub: 0.25
          }
        });
      });
    });
  }

  function runHeroEntrance() {
    if (prefersReducedMotion || typeof gsap === 'undefined') {
      return;
    }
    const heroLines = document.querySelectorAll('.hero-title .line-inner');
    const heroFades = document.querySelectorAll('.hero-fade');
    if (!heroLines.length) return;

    const tl = gsap.timeline();
    tl.from(heroLines, {
      yPercent: 100,
      duration: 0.72,
      stagger: 0.08,
      ease: 'expo.out',
      force3D: true,
      clearProps: 'transform'
    }).from(
      heroFades,
      {
        y: 16,
        opacity: 0,
        duration: 0.55,
        stagger: 0.05,
        ease: 'power2.out',
        force3D: true,
        clearProps: 'transform,opacity'
      },
      '-=0.4'
    );
  }

  function initPreloader(onHeroReady) {
    const preloader = document.getElementById('amt-preloader');
    if (!preloader) {
      onHeroReady();
      return;
    }

    const skip = document.documentElement.classList.contains('amt-skip-preloader') || prefersReducedMotion;
    if (skip || typeof gsap === 'undefined') {
      preloader.remove();
      onHeroReady();
      return;
    }

    const mode = preloader.dataset.plMode || 'session';
    const center = preloader.querySelector('.amt-pl-center');
    const barFill = preloader.querySelector('.amt-pl-bar-fill');
    const cols = preloader.querySelectorAll('.amt-pl-col');

    // Safety fallback so site can never stay blocked
    const fallbackTimer = setTimeout(() => {
      preloader.remove();
    }, 2600);

    const plTl = gsap.timeline({
      onComplete: () => {
        clearTimeout(fallbackTimer);
        if (mode === 'session') {
          try {
            sessionStorage.setItem('amt_preloader_seen', '1');
          } catch (_e) {}
        }
        preloader.remove();
      }
    });

    plTl
      .from(center, {
        y: 12,
        opacity: 0,
        duration: 0.32,
        ease: 'power2.out',
        force3D: true
      })
      .to(
        barFill,
        {
          scaleX: 1,
          duration: 0.52,
          ease: 'power2.inOut',
          force3D: true
        },
        '-=0.12'
      )
      .to(center, {
        y: -14,
        opacity: 0,
        duration: 0.24,
        ease: 'power2.in',
        force3D: true
      })
      .to(
        cols,
        {
          yPercent: -100,
          duration: 0.62,
          stagger: 0.065,
          ease: 'expo.inOut',
          force3D: true
        },
        '-=0.06'
      )
      .add(() => {
        onHeroReady();
      }, '-=0.38');
  }

  function initAnimations() {
    initObservers();

    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && !prefersReducedMotion) {
      gsap.registerPlugin(ScrollTrigger);
      ScrollTrigger.config({ ignoreMobileResize: true });
    }

    // Run Option 1 Architectural 4-Pillar Preloader -> seamlessly trigger Hero Entrance
    initPreloader(runHeroEntrance);

    // Homepage Stacked Project Cards (ONLY 3 lightweight GPU triggers total)
    setupStackedProjectCards();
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
  const stackWrap = document.querySelector('#projects-grid.projects-stack-wrap');

  filterChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      const filter = chip.dataset.filter;
      filterChips.forEach((c) => c.classList.remove('is-active'));
      chip.classList.add('is-active');

      projectCards.forEach((card) => {
        const show = filter === 'all' || card.dataset.category === filter;
        card.classList.toggle('is-hidden', !show);
      });

      if (stackWrap) {
        stackWrap.classList.toggle('is-filtered', filter !== 'all');
        setupStackedProjectCards();
      }

      if (typeof ScrollTrigger !== 'undefined') {
        ScrollTrigger.refresh();
      }
    });
  });

  // -------------------- PROJECTS PAGE SWIPEABLE CARD SLIDERS --------------------
  document.querySelectorAll('[data-card-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-card-track]');
    const prevBtn = slider.querySelector('[data-card-prev]');
    const nextBtn = slider.querySelector('[data-card-next]');
    const dots = Array.from(slider.querySelectorAll('.card-dot'));
    const counter = slider.querySelector('[data-card-counter]');
    const total = dots.length;
    if (!track || total < 2) return;

    function getCurrentIndex() {
      const w = track.clientWidth || 1;
      return Math.max(0, Math.min(total - 1, Math.round(track.scrollLeft / w)));
    }

    function updateIndicators(idx) {
      dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
      if (counter) counter.textContent = `${idx + 1} / ${total}`;
    }

    function scrollToSlide(idx) {
      const wrapped = (idx + total) % total;
      track.scrollTo({ left: wrapped * track.clientWidth, behavior: 'smooth' });
      updateIndicators(wrapped);
    }

    prevBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      scrollToSlide(getCurrentIndex() - 1);
    });

    nextBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      scrollToSlide(getCurrentIndex() + 1);
    });

    dots.forEach((dot, i) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        scrollToSlide(i);
      });
    });

    let rafLock = false;
    track.addEventListener(
      'scroll',
      () => {
        if (rafLock) return;
        rafLock = true;
        requestAnimationFrame(() => {
          updateIndicators(getCurrentIndex());
          rafLock = false;
        });
      },
      { passive: true }
    );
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

  // -------------------- CAREERS QUICK APPLY PRE-FILL --------------------
  document.querySelectorAll('[data-quick-apply]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const roleVal = btn.dataset.quickApply || '';
      const roleInput = document.getElementById('c-role');
      const applyCard = document.getElementById('career-apply-card');
      if (roleInput) {
        roleInput.value = roleVal;
      }
      if (applyCard) {
        if (lenis) {
          lenis.scrollTo(applyCard, { offset: -95 });
        } else {
          applyCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        setTimeout(() => roleInput?.focus(), 450);
      }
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

  // -------------------- SECURE WORDPRESS AJAX INLINE FORMS (/contact-us/ & /careers/) --------------------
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

  document.querySelectorAll('.amt-ajax-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const feedback = form.querySelector('.amt-form-feedback');
      submitAjaxForm(form, feedback);
    });
  });

  // -------------------- DIRECTORY MODALS (Projects List & Fleet Schedule Only) --------------------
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
})();
