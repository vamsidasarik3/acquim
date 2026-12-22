/* AcquiMerge Global Frontend Interactions */
(function () {
  'use strict';

  // Ensure body knows navbar is fixed when present
  document.addEventListener('DOMContentLoaded', function () {
    var nav = document.querySelector('.amf-navbar, nav.navbar.nav-1000');
    if (nav) {
      document.body.classList.add('amf-has-nav');
      var onScroll = function () {
        if (window.scrollY > 36) {
          nav.classList.add('is-scrolled');
        } else {
          nav.classList.remove('is-scrolled');
        }
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Bookmark toggle synced with localStorage.favorites
    var favs = [];
    try { favs = JSON.parse(localStorage.getItem('favorites')) || []; } catch (e) { favs = []; }
    var favIds = favs.map(function (item) { return String(item.id); });

    document.querySelectorAll('.amf-opp-bookmark').forEach(function (btn) {
      var id = String(btn.getAttribute('data-id') || '');
      if (favIds.indexOf(id) !== -1) {
        btn.classList.add('is-saved');
        var ic = btn.querySelector('i');
        if (ic) { ic.classList.remove('fa-regular'); ic.classList.add('fa-solid'); }
      }
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var list = [];
        try { list = JSON.parse(localStorage.getItem('favorites')) || []; } catch (err) { list = []; }
        var idx = list.findIndex(function (x) { return String(x.id) === id; });
        var icon = btn.querySelector('i');
        if (idx >= 0) {
          list.splice(idx, 1);
          btn.classList.remove('is-saved');
          if (icon) { icon.classList.remove('fa-solid'); icon.classList.add('fa-regular'); }
        } else {
          list.push({
            id: id,
            title: btn.getAttribute('data-title') || 'Opportunity',
            location: btn.getAttribute('data-location') || '',
            category: btn.getAttribute('data-category') || '',
            image: btn.getAttribute('data-image') || ''
          });
          btn.classList.add('is-saved');
          if (icon) { icon.classList.remove('fa-regular'); icon.classList.add('fa-solid'); }
        }
        try { localStorage.setItem('favorites', JSON.stringify(list)); } catch (err2) {}
      });
    });

    // Global password visibility toggle for auth forms
    document.querySelectorAll('.amf-auth-field .toggler-eye').forEach(function (eye) {
      eye.addEventListener('click', function () {
        var input = this.parentElement.querySelector('input');
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
        var icon = this.querySelector('i');
        if (icon) {
          icon.classList.toggle('fa-eye');
          icon.classList.toggle('fa-eye-slash');
        }
      });
    });

    // Animated statistics counters on viewport entry
    var counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
      var animateCounter = function (el) {
        if (el.getAttribute('data-animated') === '1') return;
        el.setAttribute('data-animated', '1');
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1100;
        var start = performance.now();
        var tick = function (now) {
          var progress = Math.min((now - start) / duration, 1);
          var eased = 1 - Math.pow(1 - progress, 3);
          var current = Math.round(eased * target);
          el.textContent = current.toLocaleString() + suffix;
          if (progress < 1) {
            requestAnimationFrame(tick);
          } else {
            el.textContent = target.toLocaleString() + suffix;
          }
        };
        requestAnimationFrame(tick);
      };

      if ('IntersectionObserver' in window) {
        var obs = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              animateCounter(entry.target);
              obs.unobserve(entry.target);
            }
          });
        }, { threshold: 0.25 });
        counters.forEach(function (c) { obs.observe(c); });
      } else {
        counters.forEach(animateCounter);
      }
    }
  });
})();
