/* AcquiMerge Reusable Dynamic Category -> Subcategory Cascade Helper */
(function (window, document) {
  'use strict';

  var seqMap = new WeakMap();

  function setOptions(selectEl, items, placeholder, selectedValue, disabled) {
    while (selectEl.firstChild) {
      selectEl.removeChild(selectEl.firstChild);
    }
    var defaultOpt = document.createElement('option');
    defaultOpt.value = '';
    defaultOpt.textContent = placeholder;
    selectEl.appendChild(defaultOpt);

    if (Array.isArray(items)) {
      var targetVal = selectedValue !== undefined && selectedValue !== null ? String(selectedValue) : '';
      items.forEach(function (item) {
        var opt = document.createElement('option');
        opt.value = String(item.id);
        opt.textContent = item.subcategory_name || item.name || '';
        if (targetVal !== '' && opt.value === targetVal) {
          opt.selected = true;
        }
        selectEl.appendChild(opt);
      });
    }

    selectEl.disabled = !!disabled;
  }

  function loadSubcategories(catSelect, subSelect, preselectedVal, opts) {
    opts = opts || {};
    var catId = (catSelect.value || '').trim();
    var endpoint = catSelect.getAttribute('data-subcategories-url') || opts.url || '';
    var emptyLabel = subSelect.getAttribute('data-empty-label') || 'No subcategories available';
    var promptLabel = subSelect.getAttribute('data-placeholder') || 'Select Subcategory (Optional)';
    var noParentLabel = subSelect.getAttribute('data-no-parent-label') || 'Select category first';
    var onLoaded = typeof opts.onLoaded === 'function' ? opts.onLoaded : null;

    var seq = (seqMap.get(subSelect) || 0) + 1;
    seqMap.set(subSelect, seq);

    if (!catId || catId === 'all' || !/^\d+$/.test(catId)) {
      setOptions(subSelect, [], noParentLabel, '', true);
      if (onLoaded) onLoaded([], false);
      return Promise.resolve([]);
    }

    if (!endpoint) {
      setOptions(subSelect, [], 'Subcategory endpoint not configured', '', true);
      if (onLoaded) onLoaded([], false);
      return Promise.resolve([]);
    }

    setOptions(subSelect, [], 'Loading subcategories...', '', true);

    var sep = endpoint.indexOf('?') === -1 ? '?' : '&';
    var reqUrl = endpoint + sep + 'category_id=' + encodeURIComponent(catId);

    return fetch(reqUrl, {
      method: 'GET',
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (resp) {
        if (!resp.ok) throw new Error('HTTP ' + resp.status);
        return resp.json();
      })
      .then(function (data) {
        if (seqMap.get(subSelect) !== seq) return [];
        if (!data || Number(data.status) !== 1 || !Array.isArray(data.subcategories)) {
          setOptions(subSelect, [], 'Unable to load subcategories', '', true);
          if (onLoaded) onLoaded([], true);
          return [];
        }
        if (data.subcategories.length === 0) {
          setOptions(subSelect, [], emptyLabel, '', true);
          if (onLoaded) onLoaded([], false);
          return [];
        }
        setOptions(subSelect, data.subcategories, promptLabel, preselectedVal, false);
        if (onLoaded) onLoaded(data.subcategories, false);
        return data.subcategories;
      })
      .catch(function () {
        if (seqMap.get(subSelect) !== seq) return [];
        setOptions(subSelect, [], 'Error loading subcategories', '', true);
        if (onLoaded) onLoaded([], true);
        return [];
      });
  }

  function bindCascade(catSelect, subSelect, opts) {
    if (!catSelect || !subSelect) return;
    if (catSelect.getAttribute('data-am-cascade-bound') === '1') return;
    catSelect.setAttribute('data-am-cascade-bound', '1');

    var initialSub = subSelect.getAttribute('data-selected-subcategory') || subSelect.value || '';

    catSelect.addEventListener('change', function () {
      subSelect.setAttribute('data-selected-subcategory', '');
      loadSubcategories(catSelect, subSelect, '', opts);
    });

    if ((catSelect.value || '').trim() !== '') {
      loadSubcategories(catSelect, subSelect, initialSub, opts);
    } else {
      var noParentLabel = subSelect.getAttribute('data-no-parent-label') || 'Select category first';
      setOptions(subSelect, [], noParentLabel, '', true);
    }
  }

  function initAll(root) {
    root = root || document;
    var selects = root.querySelectorAll('select[data-subcategory-target]');
    selects.forEach(function (catSel) {
      var selector = catSel.getAttribute('data-subcategory-target');
      if (!selector) return;
      var subSel = document.querySelector(selector);
      if (subSel) {
        bindCascade(catSel, subSel);
      }
    });
  }

  window.AcquiMergeCascade = {
    init: initAll,
    bind: bindCascade,
    load: loadSubcategories,
    reset: function (subSelect, placeholder) {
      setOptions(subSelect, [], placeholder || 'Select category first', '', true);
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initAll(document); });
  } else {
    initAll(document);
  }
})(window, document);
