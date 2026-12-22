/* ==========================================================================
   AcquiMerge — Contact Us Page Interactions
   Vanilla JS, zero extra dependencies.
   Handles inline validation, error clearing, drag/drop attachment preview,
   keyboard accessibility, live character counter, real XHR upload progress,
   and confirmed backend-only success notifications.
   ========================================================================== */
(function () {
  'use strict';

  function formatBytes(bytes) {
    if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return bytes + ' B';
  }

  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('ctEnquiryForm');
    if (!form) return;

    var alertBox = document.getElementById('ctFormAlert');
    var alertIcon = document.getElementById('ctFormAlertIcon');
    var alertText = document.getElementById('ctFormAlertText');

    var dropzone = document.getElementById('ctDropzone');
    var fileInput = document.getElementById('ctAttachment');
    var promptEl = document.getElementById('ctDropPrompt');
    var selectedEl = document.getElementById('ctDropSelected');
    var fileNameEl = document.getElementById('ctFileName');
    var fileSizeEl = document.getElementById('ctFileSize');
    var clearBtn = document.getElementById('ctClearFileBtn');
    var fileErrEl = document.getElementById('ctAttachmentErr');

    var msgEl = document.getElementById('ctMessage');
    var charCountEl = document.getElementById('ctCharCount');

    var progressWrap = document.getElementById('ctProgressWrap');
    var progressTrack = document.getElementById('ctProgressTrack');
    var progressBar = document.getElementById('ctProgressBar');
    var progressLabel = document.getElementById('ctProgressLabel');
    var progressPct = document.getElementById('ctProgressPct');

    var submitBtn = document.getElementById('ctSubmitBtn');
    var spinner = document.getElementById('ctSubmitSpinner');
    var submitLabel = document.getElementById('ctSubmitLabel');
    var isSubmitting = false;

    var ALLOWED_EXT = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'doc', 'docx'];
    var MAX_BYTES = 5 * 1024 * 1024;
    var MAX_MSG = 5000;

    var errMap = {
      ctName: 'ctNameErr',
      ctEmail: 'ctEmailErr',
      ctPhone: 'ctPhoneErr',
      ctBestTime: 'ctBestTimeErr',
      ctMessage: 'ctMessageErr'
    };

    var serverKeyToId = {
      name: 'ctName',
      email: 'ctEmail',
      phone_no: 'ctPhone',
      best_time: 'ctBestTime',
      attachment: 'ctAttachment',
      message: 'ctMessage'
    };

    function showBanner(type, message) {
      if (!alertBox || !alertText) return;
      if (!message) {
        alertBox.classList.add('d-none');
        alertText.textContent = '';
        return;
      }
      alertBox.classList.remove('d-none', 'is-success', 'is-danger');
      alertBox.classList.add(type === 'success' ? 'is-success' : 'is-danger');
      alertBox.setAttribute('role', type === 'success' ? 'status' : 'alert');
      if (alertIcon) {
        alertIcon.className = 'fa-solid ' + (type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation');
      }
      alertText.textContent = message;
      alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function setErr(inputEl, errEl, msg) {
      if (inputEl) {
        inputEl.classList.toggle('is-invalid', !!msg);
        inputEl.setAttribute('aria-invalid', msg ? 'true' : 'false');
      }
      if (errEl) {
        errEl.textContent = msg || '';
        errEl.classList.toggle('d-none', !msg);
      }
    }

    function setProgress(pct, label) {
      if (!progressWrap) return;
      var clamped = Math.max(0, Math.min(100, Math.round(pct)));
      progressWrap.classList.remove('d-none');
      if (progressBar) progressBar.style.width = clamped + '%';
      if (progressTrack) progressTrack.setAttribute('aria-valuenow', String(clamped));
      if (progressPct) progressPct.textContent = clamped + '%';
      if (progressLabel && label) progressLabel.textContent = label;
    }

    function hideProgress() {
      if (!progressWrap) return;
      progressWrap.classList.add('d-none');
      if (progressBar) progressBar.style.width = '0%';
      if (progressTrack) progressTrack.setAttribute('aria-valuenow', '0');
      if (progressPct) progressPct.textContent = '0%';
    }

    function setSubmitting(active) {
      isSubmitting = active;
      if (submitBtn) submitBtn.disabled = active;
      if (spinner) spinner.classList.toggle('d-none', !active);
      if (submitLabel) submitLabel.textContent = active ? 'Submitting...' : 'Submit Enquiry';
    }

    function updateCharCount() {
      if (!msgEl || !charCountEl) return;
      var len = msgEl.value.length;
      charCountEl.textContent = len.toLocaleString() + ' / ' + MAX_MSG.toLocaleString();
      charCountEl.classList.toggle('is-near-limit', len >= 4800);
    }

    function resetFile() {
      if (fileInput) fileInput.value = '';
      if (promptEl) promptEl.classList.remove('d-none');
      if (selectedEl) selectedEl.classList.add('d-none');
      if (fileNameEl) fileNameEl.textContent = '';
      if (fileSizeEl) fileSizeEl.textContent = '';
    }

    function handleFile(file) {
      setErr(fileInput, fileErrEl, '');
      if (!file) {
        resetFile();
        return;
      }
      var ext = (file.name.split('.').pop() || '').toLowerCase();
      if (ALLOWED_EXT.indexOf(ext) === -1) {
        resetFile();
        setErr(fileInput, fileErrEl, 'Unsupported file type. Allowed: PDF, DOC, DOCX, JPG, PNG, GIF, WEBP.');
        return;
      }
      if (file.size <= 0) {
        resetFile();
        setErr(fileInput, fileErrEl, 'The selected file is empty.');
        return;
      }
      if (file.size > MAX_BYTES) {
        resetFile();
        setErr(fileInput, fileErrEl, 'Attachment exceeds the 5 MB size limit.');
        return;
      }
      if (fileNameEl) fileNameEl.textContent = file.name;
      if (fileSizeEl) fileSizeEl.textContent = formatBytes(file.size) + ' · Ready to send';
      if (promptEl) promptEl.classList.add('d-none');
      if (selectedEl) selectedEl.classList.remove('d-none');
    }

    updateCharCount();

    if (fileInput) {
      fileInput.addEventListener('change', function () {
        handleFile(fileInput.files && fileInput.files[0]);
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        resetFile();
        setErr(fileInput, fileErrEl, '');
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
        if (files && files.length) {
          if (fileInput && typeof DataTransfer !== 'undefined') {
            try {
              var dt = new DataTransfer();
              dt.items.add(files[0]);
              fileInput.files = dt.files;
            } catch (err) {}
          }
          handleFile(files[0]);
        }
      });
      dropzone.addEventListener('keydown', function (e) {
        if ((e.key === 'Enter' || e.key === ' ') && e.target === dropzone && fileInput) {
          e.preventDefault();
          fileInput.click();
        }
      });
    }

    form.addEventListener('input', function (e) {
      var t = e.target;
      if (t && t.id && errMap[t.id]) {
        setErr(t, document.getElementById(errMap[t.id]), '');
      }
      if (t === msgEl) updateCharCount();
    });

    function validateClient() {
      var nameEl = document.getElementById('ctName');
      var emailEl = document.getElementById('ctEmail');
      var phoneEl = document.getElementById('ctPhone');
      var timeEl = document.getElementById('ctBestTime');
      var ok = true;

      Object.keys(errMap).forEach(function (id) {
        setErr(document.getElementById(id), document.getElementById(errMap[id]), '');
      });
      setErr(fileInput, fileErrEl, '');

      if (nameEl && nameEl.value.trim().length < 2) {
        setErr(nameEl, document.getElementById('ctNameErr'), 'Please enter your full name (at least 2 characters).');
        ok = false;
      }

      var emailVal = emailEl ? emailEl.value.trim() : '';
      if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(emailVal)) {
        setErr(emailEl, document.getElementById('ctEmailErr'), 'Please enter a valid business email address.');
        ok = false;
      }

      var phoneVal = phoneEl ? phoneEl.value.trim() : '';
      if (phoneVal !== '' && !/^[0-9+\-\s()]{7,20}$/.test(phoneVal)) {
        setErr(phoneEl, document.getElementById('ctPhoneErr'), 'Please enter a valid phone number (7–20 digits, optional + or -).');
        ok = false;
      }

      if (timeEl && timeEl.value.trim().length > 120) {
        setErr(timeEl, document.getElementById('ctBestTimeErr'), 'Best time must be 120 characters or fewer.');
        ok = false;
      }

      var msgVal = msgEl ? msgEl.value.trim() : '';
      if (msgVal.length < 10) {
        setErr(msgEl, document.getElementById('ctMessageErr'), 'Please include a brief message (at least 10 characters).');
        ok = false;
      } else if (msgEl && msgEl.value.length > MAX_MSG) {
        setErr(msgEl, document.getElementById('ctMessageErr'), 'Message must be 5,000 characters or fewer.');
        ok = false;
      }

      return ok;
    }

    form.addEventListener('submit', function (e) {
      if (isSubmitting) {
        e.preventDefault();
        return;
      }

      showBanner('', '');

      if (!validateClient()) {
        e.preventDefault();
        var firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      // Progressive enhancement: real XHR submission with upload progress.
      // Only displays success after backend returns HTTP 200 JSON { success: true }.
      if (!window.XMLHttpRequest || !window.FormData) {
        setSubmitting(true);
        return;
      }

      e.preventDefault();
      setSubmitting(true);
      setProgress(10, 'Submitting enquiry...');

      var xhr = new XMLHttpRequest();
      xhr.open('POST', form.getAttribute('action') || window.location.href, true);
      xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

      xhr.upload.addEventListener('progress', function (ev) {
        if (ev.lengthComputable) {
          var pct = Math.min(92, Math.max(10, Math.round((ev.loaded / ev.total) * 100)));
          setProgress(pct, fileInput && fileInput.files && fileInput.files.length ? 'Uploading attachment...' : 'Submitting enquiry...');
        }
      });

      xhr.addEventListener('load', function () {
        setSubmitting(false);
        var data = null;
        try { data = JSON.parse(xhr.responseText); } catch (err) { data = null; }

        if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
          setProgress(100, 'Enquiry received');
          form.reset();
          resetFile();
          updateCharCount();
          showBanner('success', data.message || 'Your enquiry has been submitted.');
          setTimeout(hideProgress, 900);
          return;
        }

        hideProgress();

        if (xhr.status === 422 && data && data.errors) {
          Object.keys(data.errors).forEach(function (fieldKey) {
            var inputId = serverKeyToId[fieldKey];
            var inputEl = inputId ? document.getElementById(inputId) : null;
            var errEl = fieldKey === 'attachment' ? fileErrEl : (inputId && errMap[inputId] ? document.getElementById(errMap[inputId]) : null);
            setErr(inputEl, errEl, data.errors[fieldKey]);
            if (fieldKey === 'attachment' && fileSizeEl) {
              fileSizeEl.textContent = 'Attachment rejected — please remove or replace';
            }
          });
          showBanner('danger', data.message || 'Please review the highlighted fields and try again.');
          var firstInvalid = form.querySelector('.is-invalid');
          if (firstInvalid) firstInvalid.focus();
          return;
        }

        showBanner('danger', (data && data.message) ? data.message : 'Unable to submit your enquiry right now. Please try again.');
      });

      xhr.addEventListener('error', function () {
        setSubmitting(false);
        hideProgress();
        showBanner('danger', 'Network error while submitting your enquiry. Please check your connection and try again.');
      });

      xhr.send(new FormData(form));
    });
  });
})();
