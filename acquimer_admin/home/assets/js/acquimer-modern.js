/* AcquiMerge Modern Admin JS */
(function (window, $) {
  'use strict';

  window.AcquiMerge = {
    toast: function (message, type) {
      type = type || 'success';
      var container = document.getElementById('amToastContainer');
      if (!container) return;
      var toast = document.createElement('div');
      toast.className = 'am-toast ' + (type === 'error' ? 'is-error' : 'is-success');
      toast.innerHTML = '<span>' + message + '</span>';
      container.appendChild(toast);
      setTimeout(function () {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.2s';
        setTimeout(function () {
          if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 200);
      }, 3500);
    },

    confirm: function (options) {
      var opts = $.extend({
        title: 'Confirm Action',
        message: 'Are you sure you want to proceed?',
        confirmText: 'Confirm',
        confirmClass: 'am-btn-danger',
        onConfirm: function () {}
      }, options || {});

      var $modal = $('#amConfirmModal');
      $modal.find('.am-confirm-title').text(opts.title);
      $modal.find('.am-confirm-message').text(opts.message);
      var $btn = $modal.find('.am-confirm-submit');
      $btn.text(opts.confirmText)
          .removeClass('am-btn-danger am-btn-primary')
          .addClass(opts.confirmClass);

      $btn.off('click').on('click', function () {
        $modal.modal('hide');
        opts.onConfirm();
      });
      $modal.modal('show');
    }
  };

  $(document).ready(function () {
    // Legacy $.notify compatibility shim -> routes to modern AcquiMerge.toast
    if (typeof $.notify !== 'function') {
      $.notify = function (msg, type) {
        window.AcquiMerge.toast(msg, type === 'error' ? 'error' : 'success');
      };
    }

    // Initialize Lucide icons if available
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }

    // Sidebar toggle (desktop collapse vs mobile drawer)
    var $body = $('body');
    var STORAGE_KEY = 'am_sidebar_collapsed';

    if (window.innerWidth > 991 && localStorage.getItem(STORAGE_KEY) === '1') {
      $body.addClass('am-sidebar-collapsed');
    }

    $('#amSidebarToggle').on('click', function (e) {
      e.preventDefault();
      if (window.innerWidth <= 991) {
        $body.toggleClass('am-mobile-sidebar-open');
      } else {
        $body.toggleClass('am-sidebar-collapsed');
        localStorage.setItem(STORAGE_KEY, $body.hasClass('am-sidebar-collapsed') ? '1' : '0');
      }
    });

    $('#amSidebarBackdrop').on('click', function () {
      $body.removeClass('am-mobile-sidebar-open');
    });

    // Expandable / Collapsible sidebar groups
    $('.am-nav-group > .am-nav-link').on('click', function (e) {
      e.preventDefault();
      var $group = $(this).closest('.am-nav-group');
      if ($body.hasClass('am-sidebar-collapsed') && window.innerWidth > 991) {
        $body.removeClass('am-sidebar-collapsed');
        localStorage.setItem(STORAGE_KEY, '0');
      }
      $group.toggleClass('is-open');
    });

    // Topbar Account Dropdown
    $('#amAccountTrigger').on('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).closest('.am-account-dropdown').toggleClass('is-open');
    });

    $(document).on('click', function (e) {
      if (!$(e.target).closest('.am-account-dropdown').length) {
        $('.am-account-dropdown').removeClass('is-open');
      }
    });
  });
})(window, jQuery);
