/* ==========================================================================
   AcquiMerge — Global Motion Engine (IntersectionObserver + rAF)
   Zero dependencies. Safe for dynamic/AJAX updates. Respects reduced motion.
   ========================================================================== */
(function () {
  'use strict';

  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealObserver = null;

  var SELECTORS = [
    { sel: '.amf-heading-center', kind: 'up',    stagger: 0 },
    { sel: '.amf-heading-bar',    kind: 'up',    stagger: 0 },
    { sel: '.amf-cat-head',       kind: 'up',    stagger: 0 },
    { sel: '.amf-stat-item',      kind: 'up',    stagger: 70 },
    { sel: '.amf-v2-vertical',    kind: 'up',    stagger: 45 },
    { sel: '.amf-explore-card',   kind: 'scale', stagger: 75 },
    { sel: '.amf-featured-col',   kind: 'up',    stagger: 65 },
    { sel: '.amf-cta-slot',       kind: 'scale', stagger: 0 },
    { sel: '.amf-step',           kind: 'up',    stagger: 85 },
    { sel: '.amf-trust-item',     kind: 'up',    stagger: 70 },
    { sel: '.amf-why-card',       kind: 'up',    stagger: 75 },
    { sel: '.amf-cta-banner',     kind: 'scale', stagger: 0 },
    { sel: '.amf-faq .accordion-item', kind: 'up', stagger: 50 },
    { sel: '.service-card',       kind: 'up',    stagger: 70 },
    { sel: '.about-container',    kind: 'up',    stagger: 0 },
    { sel: '.contact-form-box',   kind: 'left',  stagger: 0 },
    { sel: '.contact-map-box',    kind: 'right', stagger: 0 },
    { sel: '.contact-info-item',  kind: 'up',    stagger: 65 },
    { sel: '.buyercontainer > .row > div > .section-box', kind: 'up', stagger: 60 },
    { sel: '.amf-footer .row > div', kind: 'up', stagger: 65 }
  ];

  function tagRevealElements(root) {
    var scope = root || document;
    SELECTORS.forEach(function (cfg) {
      var nodes = scope.querySelectorAll(cfg.sel);
      nodes.forEach(function (el, idx) {
        if (el.hasAttribute('data-reveal')) return;
        el.setAttribute('data-reveal', cfg.kind);
        if (cfg.stagger > 0) {
          var delay = Math.min(idx % 6, 5) * cfg.stagger;
          el.style.transitionDelay = delay + 'ms';
        }
        if (revealObserver) {
          revealObserver.observe(el);
        } else {
          el.classList.add('is-revealed');
        }
      });
    });
  }

  function initScrollReveals() {
    if (prefersReduced || !('IntersectionObserver' in window)) {
      document.querySelectorAll('[data-reveal]').forEach(function (el) {
        el.classList.add('is-revealed');
      });
      return;
    }

    document.documentElement.classList.add('amf-motion-ready');

    revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          el.classList.add('is-revealed');
          revealObserver.unobserve(el);
          // Clear transitionDelay shortly after reveal so hover transitions stay snappy
          setTimeout(function () {
            el.style.transitionDelay = '';
          }, 900);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -36px 0px' });

    tagRevealElements(document);

    // Ensure anything already above/in viewport on load reveals promptly
    setTimeout(function () {
      document.querySelectorAll('[data-reveal]:not(.is-revealed)').forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.top < window.innerHeight * 0.96) {
          el.classList.add('is-revealed');
          if (revealObserver) revealObserver.unobserve(el);
        }
      });
    }, 120);
  }

  // Subtle GPU scroll parallax for hero architectural image
  function initHeroParallax() {
    if (prefersReduced) return;
    var hero = document.querySelector('.amf-hero');
    var bg = document.querySelector('.amf-hero-bg');
    if (!hero || !bg) return;

    var ticking = false;
    var update = function () {
      ticking = false;
      var rect = hero.getBoundingClientRect();
      if (rect.bottom < 0 || rect.top > window.innerHeight) return;
      var offset = Math.max(-24, Math.min(36, -rect.top * 0.12));
      bg.style.setProperty('--am-hero-py', offset.toFixed(1) + 'px');
    };
    window.addEventListener('scroll', function () {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    }, { passive: true });
    update();
  }

  // Smooth card animation when switching Featured Opportunities filter pills
  function initFeaturedFilterMotion() {
    var pills = document.querySelectorAll('#featuredFilterPills .amf-pill-btn');
    if (!pills.length) return;
    pills.forEach(function (btn) {
      btn.addEventListener('click', function () {
        requestAnimationFrame(function () {
          document.querySelectorAll('#featuredGrid .amf-featured-col').forEach(function (col) {
            if (col.style.display !== 'none') {
              col.classList.remove('is-filtered-in', 'is-revealed');
              void col.offsetWidth;
              col.classList.add('is-revealed', 'is-filtered-in');
            }
          });
        });
      });
    });
  }

  // Observe dynamic/AJAX additions inside key containers
  function initDynamicObserver() {
    if (!('MutationObserver' in window)) return;
    ['featuredGrid', 'favoriteListings'].forEach(function (id) {
      var target = document.getElementById(id);
      if (!target) return;
      var mo = new MutationObserver(function () {
        tagRevealElements(target);
      });
      mo.observe(target, { childList: true });
    });
  }

  // Public API for manual AJAX refresh if needed
  window.AcquiMergeMotion = {
    refresh: function (root) {
      tagRevealElements(root || document);
    }
  };

  // Non-blocking submit loading feedback for auth, contact, seller & buyer forms
  function initFormSubmitFeedback() {
    document.querySelectorAll('form').forEach(function (form) {
      if (form.id === 'proposalForm') return; // leave homepage search instant
      form.addEventListener('submit', function (e) {
        if (e.defaultPrevented) return;
        // Wait a microtask in case another listener calls preventDefault()
        setTimeout(function () {
          if (e.defaultPrevented) return;
          var btn = form.querySelector('button[type="submit"], button:not([type])');
          if (btn && !btn.classList.contains('is-submitting')) {
            btn.classList.add('is-submitting');
            btn.setAttribute('aria-busy', 'true');
            // Safety reset if server responds slowly or download keeps page open
            setTimeout(function () {
              btn.classList.remove('is-submitting');
              btn.removeAttribute('aria-busy');
            }, 12000);
          }
        }, 0);
      });
    });

    // Reset loading states on back/forward cache restore
    window.addEventListener('pageshow', function () {
      document.querySelectorAll('.is-submitting').forEach(function (btn) {
        btn.classList.remove('is-submitting');
        btn.removeAttribute('aria-busy');
      });
    });

    // Password eye toggle pop micro-animation
    document.querySelectorAll('.toggler-eye').forEach(function (eye) {
      eye.addEventListener('click', function () {
        eye.classList.add('is-pop');
        setTimeout(function () { eye.classList.remove('is-pop'); }, 160);
      });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initScrollReveals();
    initHeroParallax();
    initFeaturedFilterMotion();
    initDynamicObserver();
    initFormSubmitFeedback();
  });
})();
