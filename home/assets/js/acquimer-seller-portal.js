/* ==========================================================================
   AcquiMerge — Seller Portal Master Layout Controller
   Vanilla JS, zero additional dependencies.
   Handles fixed/collapsible sidebar, mobile drawer, groups, active route/tab
   sync, dynamic page header/breadcrumb updates, and logout confirmation.
   ========================================================================== */
(function () {
  'use strict';

  var STORAGE_KEY = 'amf_sp_sidebar_collapsed';
  var TABLET_MAX = 1199;
  var MOBILE_MAX = 767;

  var TAB_META = {
    overview: {
      title: 'Dashboard',
      subtitle: 'Overview of your businesses, proposals, buyer inquiries, and deal progress.',
      group: 'Overview'
    },
    editprofile: {
      title: 'My Profile',
      subtitle: 'Manage your personal details and company profile information.',
      group: 'Account'
    },
    assignedplan: {
      title: 'My Plan',
      subtitle: 'Review your active subscription plan and proposal limits.',
      group: 'Account'
    },
    postdeal: {
      title: 'My Businesses',
      subtitle: 'Add and manage your registered business entities and diligence files.',
      group: 'Business Management'
    },
    postoppo: {
      title: 'My Proposals',
      subtitle: 'Publish, update, and monitor your acquisition, merger, and equity proposals.',
      group: 'Deal Management'
    },
    leads: {
      title: 'Buyer Bids & Interest',
      subtitle: 'Review incoming buyer inquiries and respond to bids.',
      group: 'Deal Management'
    },
    documents: {
      title: 'Documents & Verification',
      subtitle: 'Upload, manage and track your business verification documents.',
      group: ''
    },
    uploadagreement: {
      title: 'Upload Agreement',
      subtitle: 'Upload deal agreements for accepted buyer inquiries.',
      group: 'Documents'
    },
    logout: {
      title: 'Counter-Sign',
      subtitle: 'Review buyer-signed agreements and upload your counter-signed copy.',
      group: 'Deal Completion'
    },
    financialclosure: {
      title: 'Financial Closure',
      subtitle: 'Track payment receipts, due balances, and financial closure records.',
      group: 'Deal Completion'
    },
    assetclosure: {
      title: 'Asset Closure',
      subtitle: 'Submit final handover documents and close completed deals.',
      group: 'Deal Completion'
    },
    notifications: {
      title: 'Notifications',
      subtitle: 'Recent status updates across your submitted proposals.',
      group: 'Overview'
    }
  };

  function getSidebar() {
    return document.getElementById('amfSpSidebar');
  }

  function getBackdrop() {
    return document.getElementById('amfSpBackdrop');
  }

  function isMobile() {
    return window.innerWidth <= MOBILE_MAX;
  }

  function isTablet() {
    return window.innerWidth > MOBILE_MAX && window.innerWidth <= TABLET_MAX;
  }

  function openMobileDrawer() {
    var backdrop = getBackdrop();
    document.body.classList.add('amf-sp-drawer-open');
    if (backdrop) {
      backdrop.classList.add('is-visible');
      backdrop.setAttribute('aria-hidden', 'false');
    }
    var toggle = document.getElementById('amfSpMobileToggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
  }

  function closeMobileDrawer() {
    var backdrop = getBackdrop();
    document.body.classList.remove('amf-sp-drawer-open');
    if (backdrop) {
      backdrop.classList.remove('is-visible');
      backdrop.setAttribute('aria-hidden', 'true');
    }
    var toggle = document.getElementById('amfSpMobileToggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  }

  function applyInitialCollapseState() {
    var saved = null;
    try { saved = localStorage.getItem(STORAGE_KEY); } catch (e) { saved = null; }

    if (isMobile()) {
      document.body.classList.remove('amf-sp-sidebar-collapsed');
      return;
    }

    if (saved === '1') {
      document.body.classList.add('amf-sp-sidebar-collapsed');
    } else if (saved === '0') {
      document.body.classList.remove('amf-sp-sidebar-collapsed');
    } else if (isTablet()) {
      document.body.classList.add('amf-sp-sidebar-collapsed');
    }
  }

  function toggleSidebarCollapse() {
    if (isMobile()) {
      closeMobileDrawer();
      return;
    }
    var collapsed = document.body.classList.toggle('amf-sp-sidebar-collapsed');
    try { localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0'); } catch (e) {}
    var btn = document.getElementById('amfSpCollapseBtn');
    if (btn) {
      btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      btn.setAttribute('title', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    }
  }

  function setActiveSidebarLink(tabId) {
    var sidebar = getSidebar();
    if (!sidebar) return;
    sidebar.querySelectorAll('.amf-sp-nav-link').forEach(function (link) {
      var targetTab = link.getAttribute('data-sp-tab');
      var isActive = (targetTab === tabId);
      link.classList.toggle('is-active', isActive);
      if (isActive) {
        link.setAttribute('aria-current', 'page');
        var group = link.closest('.amf-sp-group');
        if (group && group.classList.contains('is-collapsed')) {
          group.classList.remove('is-collapsed');
          var gBtn = group.querySelector('.amf-sp-group-toggle');
          if (gBtn) gBtn.setAttribute('aria-expanded', 'true');
        }
      } else {
        link.removeAttribute('aria-current');
      }
    });
  }

  function updatePageHeader(tabId) {
    var meta = TAB_META[tabId];
    if (!meta) return;

    var titleEl = document.getElementById('spPageTitle');
    var subEl = document.getElementById('spPageSubtitle');
    var crumbEl = document.getElementById('spBreadcrumb');

    if (titleEl) titleEl.textContent = meta.title;
    if (subEl) subEl.textContent = meta.subtitle;

    if (crumbEl) {
      var homeUrl = crumbEl.getAttribute('data-home-url') || '';
      var html = '<li><a href="' + homeUrl + '">Seller Portal</a></li>';
      if (tabId !== 'overview' && meta.group) {
        html += '<li>' + meta.group + '</li>';
      }
      html += '<li class="is-current" aria-current="page">' + meta.title + '</li>';
      crumbEl.innerHTML = html;
    }
  }

  function showTab(tabId, opts) {
    opts = opts || {};
    var panels = document.querySelectorAll('.amf-sp-main .buyer-tab-content');
    if (!panels.length) return false;

    var target = document.getElementById(tabId);
    if (!target) {
      target = document.getElementById('overview') || panels[0];
      if (!target) return false;
      tabId = target.id;
    }

    panels.forEach(function (panel) {
      panel.style.display = 'none';
      panel.classList.remove('active');
    });

    target.style.display = 'block';
    target.classList.add('active');

    setActiveSidebarLink(tabId);
    updatePageHeader(tabId);

    if (opts.updateUrl !== false && window.history && window.history.replaceState) {
      try {
        var url = new URL(window.location.href);
        if (tabId === 'overview') {
          url.searchParams.delete('tab');
        } else {
          url.searchParams.set('tab', tabId);
        }
        window.history.replaceState({}, '', url.toString());
      } catch (e) {}
    }

    if (isMobile()) {
      closeMobileDrawer();
    }

    if (opts.scrollTop !== false) {
      window.scrollTo({ top: 0, behavior: 'auto' });
    }

    return true;
  }

  function getInitialTabFromUrl() {
    try {
      var params = new URLSearchParams(window.location.search);
      var qTab = params.get('tab');
      if (qTab && document.getElementById(qTab)) return qTab;
    } catch (e) {}

    if (window.location.hash) {
      var hTab = window.location.hash.replace(/^#/, '');
      if (hTab && document.getElementById(hTab)) return hTab;
    }

    return 'overview';
  }

  function handleLogoutClick(e) {
    e.preventDefault();
    var href = this.getAttribute('href');
    if (!href) return;

    if (typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function') {
      window.Swal.fire({
        title: 'Sign out?',
        text: 'Are you sure you want to log out of your AcquiMerge Seller account?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#091D32',
        cancelButtonColor: '#64748B',
        confirmButtonText: 'Sign out',
        cancelButtonText: 'Cancel'
      }).then(function (result) {
        if (result.isConfirmed) {
          window.location.href = href;
        }
      });
    } else if (window.confirm('Are you sure you want to sign out?')) {
      window.location.href = href;
    }
  }

  function bindEvents() {
    var mobileToggle = document.getElementById('amfSpMobileToggle');
    var drawerClose = document.getElementById('amfSpDrawerClose');
    var backdrop = getBackdrop();
    var collapseBtn = document.getElementById('amfSpCollapseBtn');
    var sidebar = getSidebar();

    if (mobileToggle) {
      mobileToggle.addEventListener('click', function () {
        if (document.body.classList.contains('amf-sp-drawer-open')) {
          closeMobileDrawer();
        } else {
          openMobileDrawer();
        }
      });
    }

    if (drawerClose) {
      drawerClose.addEventListener('click', closeMobileDrawer);
    }

    if (backdrop) {
      backdrop.addEventListener('click', closeMobileDrawer);
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', toggleSidebarCollapse);
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('amf-sp-drawer-open')) {
        closeMobileDrawer();
      }
    });

    if (sidebar) {
      // Expandable navigation groups
      sidebar.querySelectorAll('.amf-sp-group-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var group = btn.closest('.amf-sp-group');
          if (!group) return;
          var isCollapsed = group.classList.toggle('is-collapsed');
          btn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
        });
      });

      // Sidebar navigation items: switch tabs in-place on sellerpanel.php, navigate normally on subpages
      var isPanelPage = document.querySelectorAll('.amf-sp-main .buyer-tab-content').length > 0;
      sidebar.querySelectorAll('.amf-sp-nav-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
          var tabId = link.getAttribute('data-sp-tab');
          if (isPanelPage && tabId && document.getElementById(tabId)) {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button === 1) return;
            e.preventDefault();
            showTab(tabId);
          } else if (isMobile()) {
            closeMobileDrawer();
          }
        });
      });

      // Logout button
      var logoutBtn = document.getElementById('amfSpLogoutBtn');
      if (logoutBtn) {
        logoutBtn.addEventListener('click', handleLogoutClick);
      }
    }

    // Handle window resize cleanly
    var resizeTimer = null;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () {
        if (!isMobile()) {
          closeMobileDrawer();
          var saved = null;
          try { saved = localStorage.getItem(STORAGE_KEY); } catch (e) { saved = null; }
          if (saved === null) {
            document.body.classList.toggle('amf-sp-sidebar-collapsed', isTablet());
          }
        } else {
          document.body.classList.remove('amf-sp-sidebar-collapsed');
        }
      }, 120);
    });
  }

  // Expose backwards-compatible global helpers for existing inline onclick="showTab(...)"
  window.spShowTab = showTab;
  window.showTab = showTab;

  function initDocumentUploader() {
    var dropzone = document.getElementById('spDocDropzone');
    var fileInput = document.getElementById('spDocFileInput');
    var promptEl = document.getElementById('spDocDropPrompt');
    var selectedEl = document.getElementById('spDocDropSelected');
    var nameEl = document.getElementById('spDocFileName');
    var sizeEl = document.getElementById('spDocFileSize');
    var clearBtn = document.getElementById('spDocClearFile');
    var errorEl = document.getElementById('spDocFileError');
    var form = document.getElementById('spDocUploadForm');

    if (!dropzone || !fileInput) return;

    var allowedExts = ['gif', 'jpg', 'jpeg', 'png', 'pdf', 'mp4'];
    var maxBytes = 100 * 1024 * 1024; // Matches server upload ini_set 100M

    function formatSize(bytes) {
      if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
      if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
      return bytes + ' B';
    }

    function showError(msg) {
      if (!errorEl) return;
      errorEl.textContent = msg;
      errorEl.classList.remove('d-none');
    }

    function clearError() {
      if (!errorEl) return;
      errorEl.textContent = '';
      errorEl.classList.add('d-none');
    }

    function resetFile() {
      fileInput.value = '';
      if (promptEl) promptEl.classList.remove('d-none');
      if (selectedEl) selectedEl.classList.add('d-none');
      if (nameEl) nameEl.textContent = '';
      if (sizeEl) sizeEl.textContent = '';
    }

    function handleFile(file) {
      clearError();
      if (!file) {
        resetFile();
        return;
      }
      var parts = file.name.split('.');
      var ext = parts.length > 1 ? parts.pop().toLowerCase() : '';
      if (allowedExts.indexOf(ext) === -1) {
        resetFile();
        showError('Unsupported file format. Please upload PDF, JPG, JPEG, PNG, GIF, or MP4.');
        return;
      }
      if (file.size <= 0) {
        resetFile();
        showError('The selected file appears to be empty.');
        return;
      }
      if (file.size > maxBytes) {
        resetFile();
        showError('File exceeds the 100 MB upload limit.');
        return;
      }
      if (nameEl) nameEl.textContent = file.name;
      if (sizeEl) sizeEl.textContent = formatSize(file.size);
      if (promptEl) promptEl.classList.add('d-none');
      if (selectedEl) selectedEl.classList.remove('d-none');
    }

    fileInput.addEventListener('change', function () {
      handleFile(fileInput.files && fileInput.files[0]);
    });

    ['dragenter', 'dragover'].forEach(function (evName) {
      dropzone.addEventListener(evName, function (e) {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function (evName) {
      dropzone.addEventListener(evName, function (e) {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove('is-dragover');
      });
    });

    dropzone.addEventListener('drop', function (e) {
      var files = e.dataTransfer && e.dataTransfer.files;
      if (files && files.length) {
        try {
          var dt = new DataTransfer();
          dt.items.add(files[0]);
          fileInput.files = dt.files;
        } catch (err) {}
        handleFile(files[0]);
      }
    });

    if (clearBtn) {
      clearBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        clearError();
        resetFile();
      });
    }

    if (form) {
      form.addEventListener('submit', function (e) {
        var typeSel = document.getElementById('spDocTypeSelect');
        if (typeSel && !typeSel.value) {
          e.preventDefault();
          showError('Please select a document type.');
          typeSel.focus();
          return;
        }
        if (!fileInput.files || !fileInput.files.length) {
          e.preventDefault();
          showError('Please choose a document file to upload.');
          return;
        }
      });
    }

    // Replace existing document flow (uses existing Welcome/document POST with hidden id)
    var replaceId = document.getElementById('spDocReplaceId');
    var replaceBanner = document.getElementById('spDocReplaceBanner');
    var replaceLabel = document.getElementById('spDocReplaceLabel');
    var cancelReplace = document.getElementById('spDocCancelReplace');
    var submitLabel = document.getElementById('spDocSubmitLabel');
    var typeSelect = document.getElementById('spDocTypeSelect');
    var uploadCard = document.getElementById('spDocUploadCard');

    document.querySelectorAll('.js-sp-doc-replace').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-doc-id') || '';
        var type = btn.getAttribute('data-doc-type') || '';
        var label = btn.getAttribute('data-doc-label') || 'document';
        if (replaceId) replaceId.value = id;
        if (typeSelect && type) typeSelect.value = type;
        if (replaceLabel) replaceLabel.textContent = label;
        if (replaceBanner) replaceBanner.classList.remove('d-none');
        if (submitLabel) submitLabel.textContent = 'Replace Document';
        clearError();
        if (uploadCard) uploadCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    if (cancelReplace) {
      cancelReplace.addEventListener('click', function () {
        if (replaceId) replaceId.value = '';
        if (replaceBanner) replaceBanner.classList.add('d-none');
        if (submitLabel) submitLabel.textContent = 'Submit Document';
        clearError();
        resetFile();
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    applyInitialCollapseState();
    bindEvents();
    initDocumentUploader();

    // Auto-initialize tab state when on sellerpanel.php
    var hasTabs = document.querySelectorAll('.amf-sp-main .buyer-tab-content').length > 0;
    if (hasTabs) {
      var initialTab = getInitialTabFromUrl();
      showTab(initialTab, { updateUrl: false, scrollTop: false });
    }
  });
})();
