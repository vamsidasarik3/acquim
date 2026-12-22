/* ==========================================================================
   AcquiMerge — Buyer & Investor Portal Controller
   Vanilla JS, zero extra dependencies.
   Handles tab switching, floating nav active state, mobile slide-out menu,
   saved opportunities count, and logout confirmation.
   ========================================================================== */
(function () {
  'use strict';

  var MOBILE_MAX = 767;

  function isMobile() {
    return window.innerWidth <= MOBILE_MAX;
  }

  function openMobileMenu() {
    var backdrop = document.getElementById('amfBpBackdrop');
    var btn = document.getElementById('amfBpMobileMenuBtn');
    document.body.classList.add('amf-bp-drawer-open');
    if (backdrop) backdrop.classList.add('is-visible');
    if (btn) btn.setAttribute('aria-expanded', 'true');
  }

  function closeMobileMenu() {
    var backdrop = document.getElementById('amfBpBackdrop');
    var btn = document.getElementById('amfBpMobileMenuBtn');
    document.body.classList.remove('amf-bp-drawer-open');
    if (backdrop) backdrop.classList.remove('is-visible');
    if (btn) btn.setAttribute('aria-expanded', 'false');
  }

  function setActiveNav(tabId) {
    var nav = document.getElementById('amfBpNavCard');
    if (!nav) return;
    nav.querySelectorAll('.amf-bp-nav-link').forEach(function (link) {
      var target = link.getAttribute('data-bp-tab');
      var active = (target === tabId);
      link.classList.toggle('is-active', active);
      if (active) {
        link.setAttribute('aria-current', 'page');
        var labelEl = document.getElementById('amfBpActiveLabel');
        var textEl = link.querySelector('.amf-bp-nav-text');
        if (labelEl && textEl) labelEl.textContent = textEl.textContent.trim();
      } else {
        link.removeAttribute('aria-current');
      }
    });
  }

  function showTab(tabId, opts) {
    opts = opts || {};
    var panes = document.querySelectorAll('.amf-bp-main .amf-bp-tab-pane');
    if (!panes.length) return false;

    var target = document.getElementById(tabId);
    if (!target) {
      target = document.getElementById('overview') || panes[0];
      if (!target) return false;
      tabId = target.id;
    }

    panes.forEach(function (p) {
      p.style.display = 'none';
      p.classList.remove('active');
    });

    target.style.display = 'block';
    target.classList.add('active');

    setActiveNav(tabId);

    // Keep My Profile focused: hide welcome banner & KPI stats when editing profile
    var bannerEl = document.getElementById('bpOverviewBanner');
    var statsEl = document.getElementById('bpOverviewStats');
    var isProfile = (tabId === 'editprofile');
    if (bannerEl) bannerEl.classList.toggle('d-none', isProfile);
    if (statsEl) statsEl.classList.toggle('d-none', isProfile);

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
      closeMobileMenu();
    }

    return true;
  }

  function getInitialTab() {
    if (window.BP_INITIAL_TAB && document.getElementById(window.BP_INITIAL_TAB)) {
      return window.BP_INITIAL_TAB;
    }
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

  function confirmLogout(e, href) {
    if (e) e.preventDefault();
    if (!href) return;
    if (typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function') {
      window.Swal.fire({
        title: 'Sign out?',
        text: 'Are you sure you want to log out of your AcquiMerge Buyer account?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#0A2035',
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

  function updateSavedCount() {
    var el = document.getElementById('bpSavedCount');
    if (!el) return;
    try {
      var list = JSON.parse(localStorage.getItem('favorites')) || [];
      el.textContent = String(list.length);
    } catch (e) {
      el.textContent = '0';
    }
  }

  function bindEvents() {
    var mobileBtn = document.getElementById('amfBpMobileMenuBtn');
    var closeBtn = document.getElementById('amfBpNavClose');
    var backdrop = document.getElementById('amfBpBackdrop');
    var nav = document.getElementById('amfBpNavCard');

    if (mobileBtn) {
      mobileBtn.addEventListener('click', function () {
        if (document.body.classList.contains('amf-bp-drawer-open')) closeMobileMenu();
        else openMobileMenu();
      });
    }
    if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
    if (backdrop) backdrop.addEventListener('click', closeMobileMenu);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('amf-bp-drawer-open')) {
        closeMobileMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (!isMobile()) closeMobileMenu();
    });

    var hasTabs = document.querySelectorAll('.amf-bp-main .amf-bp-tab-pane').length > 0;
    if (nav) {
      nav.querySelectorAll('.amf-bp-nav-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
          if (link.hasAttribute('data-bp-logout')) {
            confirmLogout(e, link.getAttribute('href'));
            return;
          }
          var tabId = link.getAttribute('data-bp-tab');
          if (hasTabs && tabId && document.getElementById(tabId)) {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button === 1) return;
            e.preventDefault();
            showTab(tabId);
          } else if (isMobile()) {
            closeMobileMenu();
          }
        });
      });
    }

    document.querySelectorAll('.js-bp-logout').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        confirmLogout(e, btn.getAttribute('data-href') || btn.getAttribute('href'));
      });
    });
  }

  window.bpShowTab = showTab;
  window.showTab = showTab;

  function initProfilePage() {
    var card = document.getElementById('bpAvatarCard');
    var dropzone = document.getElementById('bpAvDropzone');
    var fileInput = document.getElementById('bpAvFileInput');
    var cameraBtn = document.getElementById('bpProfAvatarTrigger');
    var avatarImg = document.getElementById('bpProfAvatarPreview');
    var initialsEl = document.getElementById('bpProfAvatarInitials');
    var promptEl = document.getElementById('bpAvPrompt');
    var selectedEl = document.getElementById('bpAvSelected');
    var nameEl = document.getElementById('bpAvFileName');
    var sizeEl = document.getElementById('bpAvFileSize');
    var cancelBtn = document.getElementById('bpAvCancelBtn');
    var uploadBtn = document.getElementById('bpAvUploadBtn');
    var progressWrap = document.getElementById('bpAvProgress');
    var progressBar = document.getElementById('bpAvProgressBar');
    var feedbackEl = document.getElementById('bpAvFeedback');

    var profileForm = document.getElementById('bpProfileForm');
    var pwdForm = document.getElementById('bpPasswordForm');
    var pendingFile = null;

    function formatBytes(bytes) {
      if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
      if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
      return bytes + ' B';
    }

    function setFeedback(type, msg) {
      if (!feedbackEl) return;
      feedbackEl.classList.remove('d-none', 'is-success', 'is-error');
      if (!msg) {
        feedbackEl.classList.add('d-none');
        feedbackEl.textContent = '';
        return;
      }
      feedbackEl.classList.add(type === 'success' ? 'is-success' : 'is-error');
      feedbackEl.textContent = msg;
    }

    function restoreOriginalAvatar() {
      if (!avatarImg) return;
      var hasOrig = avatarImg.getAttribute('data-has-original') === '1';
      var origSrc = avatarImg.getAttribute('data-original-src') || '';
      if (hasOrig && origSrc) {
        avatarImg.src = origSrc;
        avatarImg.classList.remove('d-none');
        if (initialsEl) initialsEl.classList.add('d-none');
      } else {
        avatarImg.classList.add('d-none');
        if (initialsEl) initialsEl.classList.remove('d-none');
      }
    }

    function resetSelection(clearMsg) {
      pendingFile = null;
      if (fileInput) fileInput.value = '';
      if (promptEl) promptEl.classList.remove('d-none');
      if (selectedEl) selectedEl.classList.add('d-none');
      if (progressWrap) progressWrap.classList.add('d-none');
      if (progressBar) progressBar.style.width = '0%';
      if (clearMsg) setFeedback('', '');
      restoreOriginalAvatar();
    }

    function selectImageFile(file) {
      setFeedback('', '');
      if (!file) {
        resetSelection(false);
        return;
      }
      var allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
      var ext = (file.name.split('.').pop() || '').toLowerCase();
      if (allowed.indexOf(ext) === -1) {
        resetSelection(false);
        setFeedback('error', 'Unsupported format. Please select a JPG, PNG, GIF, or WEBP image.');
        return;
      }
      if (file.size <= 0) {
        resetSelection(false);
        setFeedback('error', 'The selected file is empty.');
        return;
      }
      if (file.size > 2 * 1024 * 1024) {
        resetSelection(false);
        setFeedback('error', 'Image exceeds the 2 MB maximum size limit.');
        return;
      }

      pendingFile = file;
      var reader = new FileReader();
      reader.onload = function (ev) {
        if (avatarImg) {
          avatarImg.src = ev.target.result;
          avatarImg.classList.remove('d-none');
        }
        if (initialsEl) initialsEl.classList.add('d-none');
        if (nameEl) nameEl.textContent = file.name;
        if (sizeEl) sizeEl.textContent = formatBytes(file.size) + ' · Ready to upload';
        if (promptEl) promptEl.classList.add('d-none');
        if (selectedEl) selectedEl.classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }

    function uploadPendingAvatar() {
      if (!pendingFile || !card) return;
      var uploadUrl = card.getAttribute('data-upload-url');
      if (!uploadUrl) return;

      var formData = new FormData();
      formData.append('profile_image', pendingFile);
      var csrfName = card.getAttribute('data-csrf-name');
      var csrfHash = card.getAttribute('data-csrf-hash');
      if (csrfName && csrfHash) formData.append(csrfName, csrfHash);

      if (uploadBtn) { uploadBtn.disabled = true; uploadBtn.textContent = 'Uploading...'; }
      if (cancelBtn) cancelBtn.disabled = true;
      if (progressWrap) {
        progressWrap.classList.remove('d-none');
        progressWrap.setAttribute('aria-valuenow', '0');
      }
      if (progressBar) progressBar.style.width = '0%';
      setFeedback('', '');

      var xhr = new XMLHttpRequest();
      xhr.open('POST', uploadUrl, true);
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

      xhr.upload.addEventListener('progress', function (ev) {
        if (ev.lengthComputable && progressBar) {
          var pct = Math.round((ev.loaded / ev.total) * 100);
          progressBar.style.width = pct + '%';
          if (progressWrap) progressWrap.setAttribute('aria-valuenow', String(pct));
        }
      });

      xhr.addEventListener('load', function () {
        if (uploadBtn) { uploadBtn.disabled = false; uploadBtn.textContent = 'Upload'; }
        if (cancelBtn) cancelBtn.disabled = false;

        var data = null;
        try { data = JSON.parse(xhr.responseText); } catch (e) { data = null; }

        if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
          var newUrl = data.image_url;
          if (avatarImg && newUrl) {
            avatarImg.setAttribute('data-has-original', '1');
            avatarImg.setAttribute('data-original-src', newUrl);
            avatarImg.src = newUrl;
            avatarImg.classList.remove('d-none');
          }
          if (initialsEl) initialsEl.classList.add('d-none');

          // Sync visible avatars in navbar & overview banner immediately
          document.querySelectorAll('.amf-user-avatar, .amf-bp-avatar').forEach(function (img) {
            img.src = newUrl;
          });

          pendingFile = null;
          if (fileInput) fileInput.value = '';
          if (promptEl) promptEl.classList.remove('d-none');
          if (selectedEl) selectedEl.classList.add('d-none');
          var titleEl = promptEl && promptEl.querySelector('.amf-bp-av-prompt-title');
          if (titleEl) titleEl.textContent = 'Change profile picture';
          if (progressBar) progressBar.style.width = '100%';
          setTimeout(function () { if (progressWrap) progressWrap.classList.add('d-none'); }, 600);
          setFeedback('success', data.message || 'Profile picture updated successfully.');
        } else {
          if (progressWrap) progressWrap.classList.add('d-none');
          setFeedback('error', (data && data.message) ? data.message : 'Upload failed. Please try again.');
        }
      });

      xhr.addEventListener('error', function () {
        if (uploadBtn) { uploadBtn.disabled = false; uploadBtn.textContent = 'Upload'; }
        if (cancelBtn) cancelBtn.disabled = false;
        if (progressWrap) progressWrap.classList.add('d-none');
        setFeedback('error', 'Network error while uploading. Please try again.');
      });

      xhr.send(formData);
    }

    if (cameraBtn && fileInput) {
      cameraBtn.addEventListener('click', function () { fileInput.click(); });
    }

    if (fileInput) {
      fileInput.addEventListener('change', function () {
        selectImageFile(fileInput.files && fileInput.files[0]);
      });
    }

    if (dropzone) {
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
        if (files && files.length) selectImageFile(files[0]);
      });
      dropzone.addEventListener('keydown', function (e) {
        if ((e.key === 'Enter' || e.key === ' ') && e.target === dropzone && fileInput) {
          e.preventDefault();
          fileInput.click();
        }
      });
    }

    if (cancelBtn) {
      cancelBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        resetSelection(true);
      });
    }

    if (uploadBtn) {
      uploadBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        uploadPendingAvatar();
      });
    }

    if (profileForm) {
      var dirtyBadge = document.getElementById('bpProfDirtyBadge');
      var saveBtn = document.getElementById('bpProfSaveBtn');
      var saveSpinner = document.getElementById('bpProfSaveSpinner');
      var saveLabel = document.getElementById('bpProfSaveLabel');
      var isProfileSubmitting = false;

      function snapshotForm(form) {
        var vals = {};
        form.querySelectorAll('input:not([disabled]):not([type="file"]):not([type="hidden"]), textarea').forEach(function (el) {
          vals[el.id || el.name] = el.value;
        });
        return JSON.stringify(vals);
      }

      var initialSnapshot = snapshotForm(profileForm);
      var isDirty = false;

      function updateDirtyState() {
        isDirty = (snapshotForm(profileForm) !== initialSnapshot);
        if (dirtyBadge) dirtyBadge.classList.toggle('d-none', !isDirty);
      }

      function setFieldError(inputEl, errEl, msg) {
        if (inputEl) {
          inputEl.classList.toggle('is-invalid', !!msg);
          inputEl.setAttribute('aria-invalid', msg ? 'true' : 'false');
        }
        if (errEl) {
          errEl.textContent = msg || '';
          errEl.classList.toggle('d-none', !msg);
        }
      }

      var profErrMap = {
        bpFullName: 'bpFullNameErr',
        bpPhoneInput: 'bpPhoneErr',
        bpStreetAddress: 'bpAddressErr',
        bpCityInput: 'bpCityErr',
        bpStateInput: 'bpStateErr',
        bpZipInput: 'bpZipErr',
        bpCountryInput: 'bpCountryErr'
      };

      profileForm.addEventListener('input', function (e) {
        updateDirtyState();
        var t = e.target;
        if (t && t.id && profErrMap[t.id]) {
          setFieldError(t, document.getElementById(profErrMap[t.id]), '');
        }
      });

      window.addEventListener('beforeunload', function (e) {
        if (isDirty && !isProfileSubmitting) {
          e.preventDefault();
          e.returnValue = '';
        }
      });

      profileForm.addEventListener('reset', function () {
        setTimeout(function () {
          Object.keys(profErrMap).forEach(function (id) {
            setFieldError(document.getElementById(id), document.getElementById(profErrMap[id]), '');
          });
          updateDirtyState();
        }, 0);
      });

      profileForm.addEventListener('submit', function (e) {
        if (isProfileSubmitting) {
          e.preventDefault();
          return;
        }
        var ok = true;
        var nameInput = document.getElementById('bpFullName');
        var nameErr = document.getElementById('bpFullNameErr');
        var phoneInput = document.getElementById('bpPhoneInput');
        var phoneErr = document.getElementById('bpPhoneErr');
        var zipInput = document.getElementById('bpZipInput');
        var zipErr = document.getElementById('bpZipErr');

        setFieldError(nameInput, nameErr, '');
        setFieldError(phoneInput, phoneErr, '');
        setFieldError(zipInput, zipErr, '');

        if (nameInput && nameInput.value.trim().length < 2) {
          setFieldError(nameInput, nameErr, 'Please enter your full name (at least 2 characters).');
          ok = false;
        }
        if (phoneInput && phoneInput.value.trim() !== '' && !/^[0-9+\-\s()]{7,20}$/.test(phoneInput.value.trim())) {
          setFieldError(phoneInput, phoneErr, 'Please enter a valid phone number (7–20 digits, optional + or -).');
          ok = false;
        }
        if (zipInput && zipInput.value.trim() !== '' && !/^[A-Za-z0-9\s\-]{3,12}$/.test(zipInput.value.trim())) {
          setFieldError(zipInput, zipErr, 'Please enter a valid ZIP / postal code (3–12 characters).');
          ok = false;
        }

        if (!ok) {
          e.preventDefault();
          return;
        }

        isProfileSubmitting = true;
        if (saveBtn) saveBtn.disabled = true;
        if (saveSpinner) saveSpinner.classList.remove('d-none');
        if (saveLabel) saveLabel.textContent = 'Saving...';
      });
    }

    // Show / hide password toggles inside Account Security
    document.querySelectorAll('.amf-bp-pwd-toggle').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.getAttribute('data-target'));
        var icon = btn.querySelector('i');
        if (!input) return;
        var show = (input.type === 'password');
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        if (icon) {
          icon.classList.toggle('fa-eye', !show);
          icon.classList.toggle('fa-eye-slash', show);
        }
      });
    });

    // Inline validation + loading state for separate password update form
    if (pwdForm) {
      var pwdBtn = document.getElementById('bpPwdSaveBtn');
      var pwdSpinner = document.getElementById('bpPwdSaveSpinner');
      var pwdLabel = document.getElementById('bpPwdSaveLabel');
      var isPwdSubmitting = false;

      function setPwdErr(inputEl, errEl, msg) {
        if (inputEl) {
          inputEl.classList.toggle('is-invalid', !!msg);
          inputEl.setAttribute('aria-invalid', msg ? 'true' : 'false');
        }
        if (errEl) {
          errEl.textContent = msg || '';
          errEl.classList.toggle('d-none', !msg);
        }
      }

      var pwdErrMap = {
        bpCurrPwd: 'bpCurrPwdErr',
        bpNewPwd: 'bpNewPwdErr',
        bpConfirmPwd: 'bpConfirmPwdErr'
      };

      pwdForm.addEventListener('input', function (e) {
        var t = e.target;
        if (t && t.id && pwdErrMap[t.id]) {
          setPwdErr(t, document.getElementById(pwdErrMap[t.id]), '');
        }
      });

      pwdForm.addEventListener('submit', function (e) {
        if (isPwdSubmitting) {
          e.preventDefault();
          return;
        }
        var currPwd = document.getElementById('bpCurrPwd');
        var newPwd = document.getElementById('bpNewPwd');
        var confirmPwd = document.getElementById('bpConfirmPwd');
        var currErr = document.getElementById('bpCurrPwdErr');
        var newErr = document.getElementById('bpNewPwdErr');
        var confirmErr = document.getElementById('bpConfirmPwdErr');
        var ok = true;

        setPwdErr(currPwd, currErr, '');
        setPwdErr(newPwd, newErr, '');
        setPwdErr(confirmPwd, confirmErr, '');

        if (currPwd && currPwd.value === '') {
          setPwdErr(currPwd, currErr, 'Please enter your current password.');
          ok = false;
        }
        if (newPwd && newPwd.value.length < 8) {
          setPwdErr(newPwd, newErr, 'New password must be at least 8 characters long.');
          ok = false;
        } else if (currPwd && newPwd && currPwd.value !== '' && newPwd.value === currPwd.value) {
          setPwdErr(newPwd, newErr, 'New password must be different from your current password.');
          ok = false;
        }
        if (confirmPwd && confirmPwd.value === '') {
          setPwdErr(confirmPwd, confirmErr, 'Please confirm your new password.');
          ok = false;
        } else if (newPwd && confirmPwd && newPwd.value !== confirmPwd.value) {
          setPwdErr(confirmPwd, confirmErr, 'New password and confirmation do not match.');
          ok = false;
        }

        if (!ok) {
          e.preventDefault();
          return;
        }

        isPwdSubmitting = true;
        if (pwdBtn) pwdBtn.disabled = true;
        if (pwdSpinner) pwdSpinner.classList.remove('d-none');
        if (pwdLabel) pwdLabel.textContent = 'Updating...';
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    updateSavedCount();
    bindEvents();
    initProfilePage();
    if (document.querySelectorAll('.amf-bp-main .amf-bp-tab-pane').length > 0) {
      showTab(getInitialTab(), { updateUrl: false });
    }
  });
})();
