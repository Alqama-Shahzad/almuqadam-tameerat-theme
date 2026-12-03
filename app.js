/* ==========================================================================
   AL-MUQADAM TAMEERAT (PVT) LTD — GSAP + LENIS + INTERACTIONS
   ========================================================================== */

(() => {
  'use strict';

  // -------------------- CLIENT DATA (13 Projects & 16 Machinery Units) --------------------
  const ALL_PROJECTS = [
    { name: 'Construction of PAFWA Skills Development Centre (PSDC)', location: 'Sector E-9, Islamabad', category: 'Institutional' },
    { name: 'Construction of Roads in Residential Colony of Westridge', location: 'Westridge, Rawalpindi', category: 'Roads & Civil' },
    { name: 'Laying of Premix Roads in Office Area', location: 'Sector E-9, Islamabad', category: 'Roads & Civil' },
    { name: 'Laying of Premix Roads in Residential Area', location: 'Sector E-9, Islamabad', category: 'Roads & Civil' },
    { name: 'Laying of Premix Roads in Javed Sultan Shaheed Colony', location: 'Rawalpindi', category: 'Roads & Civil' },
    { name: 'Laying of 3KM, 4" GI Pipe Line', location: 'Murree', category: 'Water & Utilities' },
    { name: 'Laying of 4KM, 8" HDPE Water Supply Pipe', location: 'Rawalpindi', category: 'Water & Utilities' },
    { name: 'Construction of 100,000 Gallons Water Tank', location: 'EME College, Rawalpindi', category: 'Water & Utilities' },
    { name: 'Installation of Water Supply Pumps (40HP) at Various Locations', location: 'Rawalpindi', category: 'Water & Utilities' },
    { name: 'Construction of 02 × Married Officers Quarters (MOQs)', location: 'Sialkot', category: 'Defense Housing' },
    { name: 'Improvement & Replacement of HT Cable', location: 'Sector E-9, Islamabad', category: 'Electrical & HT' },
    { name: 'Construction of 192-Men Barrack', location: 'Chaklala Garrison, Rawalpindi', category: 'Defense Facility' },
    { name: 'Construction of Girls Hostel', location: 'Sector E-9, Islamabad', category: 'Institutional' }
  ];

  const ALL_EQUIPMENT = [
    { name: 'DOZER D-85', make: 'KOMATSU' },
    { name: 'DOZER D-4', make: 'CATERPILLAR' },
    { name: 'EXCAVATOR EX-200', make: 'HITACHI' },
    { name: 'EXCAVATOR EX-100', make: 'DAEWOO' },
    { name: 'FRONT END LOADER-996', make: 'CATERPILLAR' },
    { name: 'MOTOR GRADER 500', make: 'KOMATSU' },
    { name: 'ROAD ROLLER 8 TON', make: 'KAWASAKI' },
    { name: 'SHEEP FOOT ROLLER', make: 'LOCAL WITH TRACTOR' },
    { name: 'TANDEM ROLLER', make: 'DYNAPAC' },
    { name: 'CONCRETE MIXER MACHINE', make: 'LOCAL' },
    { name: 'SCRAPER', make: 'LOCAL' },
    { name: 'TRUCK', make: 'LOCAL' },
    { name: 'DUMPERS', make: 'HINO & NISSAN' },
    { name: 'TRACTOR WITH TROLLEY', make: 'BELARUS' },
    { name: 'TRACTOR WITH BLADE', make: 'BELARUS' },
    { name: 'SHUTTERING PLATES', make: 'LOCAL' }
  ];

  const SECTOR_INFO = {
    defense: {
      stat: '01 / DEFENSE & INSTITUTIONAL',
      text: 'Turnkey barracks, Married Officers Quarters (MOQs), hostels, and skill development centers delivered for MES, PAFWA, and Army Housing.'
    },
    roads: {
      stat: '02 / ROADS & CIVIL INFRASTRUCTURE',
      text: 'Machine-laid premix asphalt road networks, residential colony streets, grading, and heavy earthmoving across Islamabad and Rawalpindi.'
    },
    water: {
      stat: '03 / WATER SUPPLY & HT UTILITIES',
      text: '100,000-gallon RCC water reservoirs, 40HP pumping stations, multi-kilometer GI/HDPE pipelines, and HT power cable upgradation.'
    },
    commercial: {
      stat: '04 / RESIDENTIAL & COMMERCIAL',
      text: 'Custom residences, modern corporate offices, and retail spaces built with disciplined timelines and certified structural quality.'
    }
  };

  const SERVICE_META = [
    { code: '01 — DISCIPLINE', title: 'Residential Developments' },
    { code: '02 — DISCIPLINE', title: 'Commercial & Institutional' },
    { code: '03 — DISCIPLINE', title: 'Civil & Road Infrastructure' },
    { code: '04 — DISCIPLINE', title: 'Industrial & Utility Systems' }
  ];

  // -------------------- LENIS SMOOTH SCROLL + GSAP TICKER --------------------
  let lenis = null;
  if (typeof Lenis !== 'undefined') {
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

  // Smooth anchor scrolling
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

  // -------------------- MAGNETIC BUTTONS (SUBTLE) --------------------
  const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  if (hasFinePointer && typeof gsap !== 'undefined') {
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
    if (typeof gsap === 'undefined') {
      return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // Scroll progress bar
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

    // Immediate Hero Entrance Timeline (No blocking preloader)
    const heroLines = document.querySelectorAll('.hero-title .line-inner');
    const heroFades = document.querySelectorAll('.hero-fade');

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

    // Hero Background Parallax Scrub
    gsap.to('.hero-bg-img', {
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

    // Parallax Images inside frames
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

    // Reveal-Up Staggered Elements
    document.querySelectorAll('.reveal-up').forEach((el) => {
      gsap.from(el, {
        y: 36,
        opacity: 0,
        duration: 0.85,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          once: true
        }
      });
    });

    // Clip-Path Image & Card Reveals
    document.querySelectorAll('.reveal-clip').forEach((el) => {
      gsap.from(el, {
        clipPath: 'inset(8% 0% 8% 0% round 24px)',
        opacity: 0,
        y: 32,
        duration: 0.95,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 86%',
          once: true
        }
      });
    });

    // Animated KPI Number Counters
    document.querySelectorAll('[data-count]').forEach((numEl) => {
      const target = Number(numEl.dataset.count);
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

  // -------------------- INTERACTIVE SERVICES + 01-04 PILLAR SWITCHER --------------------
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
  const projectCards = document.querySelectorAll('.project-card');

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

  // -------------------- MODALS (13 Projects, 16 Equipment, Quote Form) --------------------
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
            <strong>${String(i + 1).padStart(2, '0')}. ${p.name}</strong>
            <div style="font-size:0.8rem;color:#5c5b57;">${p.location}</div>
          </div>
          <span>${p.category}</span>
        </div>
      `
    ).join('');
    openModal('EXECUTED PORTFOLIO', 'All 13 Delivered Projects', `<div class="modal-list">${itemsHtml}</div>`);
  });

  document.getElementById('open-fleet-modal')?.addEventListener('click', () => {
    const itemsHtml = ALL_EQUIPMENT.map(
      (eq, i) => `
        <div class="modal-list-item">
          <strong>${String(i + 1).padStart(2, '0')}. ${eq.name}</strong>
          <span>${eq.make}</span>
        </div>
      `
    ).join('');
    openModal('OWNED ASSET INVENTORY', '16 Machinery & Equipment Units', `<div class="modal-list">${itemsHtml}</div>`);
  });

  document.querySelectorAll('[data-open-quote]').forEach((btn) => {
    btn.addEventListener('click', () => {
      closeMobileDrawer();
      const formHtml = `
        <form class="quote-form" id="quote-inquiry-form">
          <div class="quote-form-row">
            <div class="form-field">
              <label for="q-name">Full Name *</label>
              <input id="q-name" type="text" required placeholder="e.g. Tariq Mahmood" />
            </div>
            <div class="form-field">
              <label for="q-phone">Phone / WhatsApp *</label>
              <input id="q-phone" type="tel" required placeholder="+92-300-0000000" />
            </div>
          </div>
          <div class="quote-form-row">
            <div class="form-field">
              <label for="q-email">Email Address *</label>
              <input id="q-email" type="email" required placeholder="name@company.com" />
            </div>
            <div class="form-field">
              <label for="q-sector">Project Category</label>
              <select id="q-sector">
                <option>Commercial / Institutional Building</option>
                <option>Residential / Housing Society</option>
                <option>Roads &amp; Civil Infrastructure</option>
                <option>Water Supply / HT Electrical</option>
              </select>
            </div>
          </div>
          <div class="form-field">
            <label for="q-msg">Project Scope &amp; Location</label>
            <textarea id="q-msg" rows="4" required placeholder="Share project location (Islamabad / Rawalpindi / Other), estimated timeline, and scope..."></textarea>
          </div>
          <button type="submit" class="btn-pill btn-pill--accent" style="justify-self:start;">
            <span>Submit Consultation Request</span>
          </button>
        </form>
      `;
      openModal('AL-MUQADAM TAMEERAT', 'Request Project Consultation', formHtml);

      document.getElementById('quote-inquiry-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        modalBody.innerHTML = `
          <div class="form-success">
            <strong>Consultation Request Prepared!</strong>
            <p style="margin-top:0.5rem;">Thank you. For direct tender or project inquiries, our Islamabad office can also be reached at <strong>+92-51-6100022</strong> or <strong>info@almuqadam.com</strong>.</p>
          </div>
        `;
      });
    });
  });
})();
