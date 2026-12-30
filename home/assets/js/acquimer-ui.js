/**
 * AcquiMerge Global UI Helper (SweetAlert2, Currency, Date/Time in IST)
 */
(function (window) {
  'use strict';

  var CURRENCY_SYMBOLS = {
    INR: '₹',
    RS: '₹',
    USD: '$',
    EUR: '€',
    GBP: '£',
    AED: 'AED ',
    SGD: 'S$',
    AUD: 'A$',
    CAD: 'C$'
  };

  function getSymbol(currency) {
    var code = String(currency || 'INR').trim().toUpperCase();
    if (!code || code === 'RS' || code === 'RS/-') code = 'INR';
    return CURRENCY_SYMBOLS[code] || (code + ' ');
  }

  function formatIndianNumber(absNum, decimals) {
    var parts = absNum.toFixed(decimals).split('.');
    var intPart = parts[0];
    if (intPart.length > 3) {
      var lastThree = intPart.slice(-3);
      var rest = intPart.slice(0, -3).replace(/\B(?=(\d{2})+(?!\d))/g, ',');
      intPart = rest + ',' + lastThree;
    }
    return decimals > 0 ? (intPart + '.' + parts[1]) : intPart;
  }

  function formatCurrency(amount, currency, decimals) {
    var dec = (typeof decimals === 'number') ? decimals : 2;
    var code = String(currency || 'INR').trim().toUpperCase();
    if (!code || code === 'RS' || code === 'RS/-') code = 'INR';
    var symbol = getSymbol(code);
    var num = Number(amount);
    if (amount === null || amount === undefined || amount === '' || isNaN(num)) {
      return symbol + (0).toFixed(dec);
    }
    var neg = num < 0;
    var abs = Math.abs(num);
    var formatted = (code === 'INR')
      ? formatIndianNumber(abs, dec)
      : abs.toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec });
    return (neg ? '-' : '') + symbol + formatted;
  }

  function parseDate(value) {
    if (!value) return null;
    var s = String(value).trim();
    if (!s || s === '0000-00-00' || s === '0000-00-00 00:00:00') return null;
    if (/^\d{4}-\d{2}-\d{2}$/.test(s)) {
      return new Date(s + 'T00:00:00+05:30');
    }
    if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/.test(s)) {
      return new Date(s.replace(' ', 'T') + 'Z');
    }
    var d = new Date(s);
    return isNaN(d.getTime()) ? null : d;
  }

  function formatDate(value) {
    var d = parseDate(value);
    if (!d) return '—';
    return new Intl.DateTimeFormat('en-GB', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      timeZone: 'Asia/Kolkata'
    }).format(d);
  }

  function formatDateTime(value, withTz) {
    var d = parseDate(value);
    if (!d) return '—';
    var datePart = formatDate(d);
    var timePart = new Intl.DateTimeFormat('en-US', {
      hour: 'numeric',
      minute: '2-digit',
      hour12: true,
      timeZone: 'Asia/Kolkata'
    }).format(d);
    return datePart + ', ' + timePart + (withTz === false ? '' : ' IST');
  }

  function relativeTime(value) {
    var d = parseDate(value);
    if (!d) return '—';
    var diff = Math.floor((Date.now() - d.getTime()) / 1000);
    if (diff < 0) return formatDateTime(d, false);
    if (diff < 60) return 'Just now';
    if (diff < 3600) {
      var m = Math.floor(diff / 60);
      return m === 1 ? '1 minute ago' : (m + ' minutes ago');
    }
    if (diff < 86400) {
      var h = Math.floor(diff / 3600);
      return h === 1 ? '1 hour ago' : (h + ' hours ago');
    }
    if (diff < 172800) return 'Yesterday';
    if (diff < 604800) return Math.floor(diff / 86400) + ' days ago';
    if (diff < 2592000) {
      var w = Math.floor(diff / 604800);
      return w === 1 ? '1 week ago' : (w + ' weeks ago');
    }
    return formatDate(d);
  }

  function hasSwal() {
    return typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function';
  }

  function show(icon, title, text, opts) {
    var cfg = Object.assign({
      icon: icon,
      title: title || '',
      text: text || '',
      confirmButtonColor: '#091D32'
    }, opts || {});
    if (hasSwal()) {
      return window.Swal.fire(cfg);
    }
    window.console && console.warn('[AcquiUI]', title, text);
    return Promise.resolve({ isConfirmed: true });
  }

  function success(text, title, opts) {
    return show('success', title || 'Success', text, opts);
  }

  function error(text, title, opts) {
    return show('error', title || 'Error', text, opts);
  }

  function warning(text, title, opts) {
    return show('warning', title || 'Notice', text, opts);
  }

  function info(text, title, opts) {
    return show('info', title || 'Information', text, opts);
  }

  function confirmAction(text, title, opts) {
    var cfg = Object.assign({
      icon: 'question',
      title: title || 'Are you sure?',
      text: text || '',
      showCancelButton: true,
      confirmButtonText: 'Confirm',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#091D32',
      cancelButtonColor: '#6c757d'
    }, opts || {});
    if (hasSwal()) {
      return window.Swal.fire(cfg).then(function (r) { return !!r.isConfirmed; });
    }
    return Promise.resolve(false);
  }

  function confirmDelete(text, title) {
    return confirmAction(text || 'This action cannot be undone.', title || 'Confirm Delete', {
      icon: 'warning',
      confirmButtonText: 'Yes, Delete',
      confirmButtonColor: '#dc3545'
    });
  }

  function promptInput(title, inputLabel, opts) {
    if (!hasSwal()) {
      return Promise.resolve(null);
    }
    var cfg = Object.assign({
      title: title || 'Enter value',
      input: 'text',
      inputLabel: inputLabel || '',
      showCancelButton: true,
      confirmButtonColor: '#091D32'
    }, opts || {});
    return window.Swal.fire(cfg).then(function (r) { return r.isConfirmed ? r.value : null; });
  }

  function loading(title) {
    if (hasSwal()) {
      window.Swal.fire({
        title: title || 'Processing...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: function () { window.Swal.showLoading(); }
      });
    }
  }

  function close() {
    if (hasSwal()) {
      window.Swal.close();
    }
  }

  function confirmLink(el, text, title) {
    var href = el && el.getAttribute ? el.getAttribute('href') : '';
    if (!href) return false;
    confirmDelete(text, title).then(function (ok) {
      if (ok) { window.location.href = href; }
    });
    return false;
  }

  window.AcquiUI = {
    currencySymbol: getSymbol,
    formatCurrency: formatCurrency,
    formatDate: formatDate,
    formatDateTime: formatDateTime,
    relativeTime: relativeTime,
    success: success,
    error: error,
    warning: warning,
    info: info,
    confirm: confirmAction,
    confirmDelete: confirmDelete,
    confirmLink: confirmLink,
    prompt: promptInput,
    loading: loading,
    close: close
  };
})(window);
