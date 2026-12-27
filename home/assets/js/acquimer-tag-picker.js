/**
 * Reusable Searchable Multi-Select Tag Picker (AcquiMerge)
 * Zero external dependencies. Works with standard form submits & FormData AJAX.
 *
 * Usage:
 *   <div class="am-tag-picker" data-input-name="tag_ids[]">
 *     <script type="application/json" class="am-tag-options">[...]</script>
 *     <script type="application/json" class="am-tag-selected">[...]</script>
 *   </div>
 *
 * Or programmatically via window.AcquiMergeTagPicker.setSelected(el, [1, 2]);
 */
(function () {
  function injectStyles() {
    if (document.getElementById('am-tag-picker-styles')) return;
    var style = document.createElement('style');
    style.id = 'am-tag-picker-styles';
    style.textContent = [
      '.am-tag-picker{position:relative;font-family:inherit;}',
      '.am-tag-control{display:flex;flex-wrap:wrap;align-items:center;gap:6px;min-height:42px;padding:6px 10px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:text;transition:border-color .15s,box-shadow .15s;}',
      '.am-tag-control:focus-within{border-color:#0a2035;box-shadow:0 0 0 3px rgba(10,32,53,.1);}',
      '.am-tag-chip{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#0a2035;color:#fff;font-size:12.5px;font-weight:500;line-height:1.2;}',
      '.am-tag-chip.is-inactive{background:#64748b;}',
      '.am-tag-chip button{border:none;background:transparent;color:#fbbf24;font-size:14px;line-height:1;padding:0;cursor:pointer;font-weight:700;}',
      '.am-tag-chip button:hover{color:#fff;}',
      '.am-tag-search{flex:1 1 140px;min-width:120px;border:none;outline:none;font-size:13.5px;padding:3px 2px;background:transparent;color:#1e293b;}',
      '.am-tag-dropdown{display:none;position:absolute;left:0;right:0;top:calc(100% + 4px);z-index:1060;background:#fff;border:1px solid #cbd5e1;border-radius:8px;box-shadow:0 10px 24px rgba(10,32,53,.12);max-height:220px;overflow-y:auto;}',
      '.am-tag-picker.is-open .am-tag-dropdown{display:block;}',
      '.am-tag-opt{display:flex;align-items:center;justify-content:space-between;padding:8px 12px;font-size:13.5px;color:#1e293b;cursor:pointer;border-bottom:1px solid #f1f5f9;}',
      '.am-tag-opt:last-child{border-bottom:none;}',
      '.am-tag-opt:hover{background:#f1f5f9;}',
      '.am-tag-opt.is-selected{background:#eff6ff;color:#0a2035;font-weight:600;}',
      '.am-tag-opt.is-disabled{opacity:.55;cursor:not-allowed;background:#f8fafc;}',
      '.am-tag-empty{padding:10px 12px;font-size:13px;color:#64748b;}'
    ].join('\n');
    document.head.appendChild(style);
  }

  function parseJson(el, fallback) {
    if (!el) return fallback;
    try {
      var parsed = JSON.parse(el.textContent || '[]');
      return Array.isArray(parsed) ? parsed : fallback;
    } catch (e) {
      return fallback;
    }
  }

  function initPicker(root) {
    if (!root || root.dataset.amTagInit === '1') return;
    root.dataset.amTagInit = '1';

    var inputName = root.getAttribute('data-input-name') || 'tag_ids[]';
    var placeholder = root.getAttribute('data-placeholder') || 'Search and select tags...';
    var options = parseJson(root.querySelector('.am-tag-options'), []);
    var selectedIds = parseJson(root.querySelector('.am-tag-selected'), []).map(function (id) {
      return Number(id);
    }).filter(function (id) { return id > 0; });

    var state = {
      options: options,
      selected: Array.from(new Set(selectedIds))
    };

    var hiddenWrap = document.createElement('div');
    hiddenWrap.className = 'am-tag-hidden-inputs';

    var control = document.createElement('div');
    control.className = 'am-tag-control';

    var chipsWrap = document.createElement('span');
    chipsWrap.style.display = 'contents';

    var searchInput = document.createElement('input');
    searchInput.type = 'text';
    searchInput.className = 'am-tag-search';
    searchInput.placeholder = placeholder;
    searchInput.autocomplete = 'off';

    var dropdown = document.createElement('div');
    dropdown.className = 'am-tag-dropdown';

    control.appendChild(chipsWrap);
    control.appendChild(searchInput);
    root.appendChild(hiddenWrap);
    root.appendChild(control);
    root.appendChild(dropdown);

    function findOption(id) {
      for (var i = 0; i < state.options.length; i++) {
        if (Number(state.options[i].id) === Number(id)) return state.options[i];
      }
      return null;
    }

    function renderHidden() {
      hiddenWrap.innerHTML = '';
      state.selected.forEach(function (id) {
        var inp = document.createElement('input');
        inp.type = 'hidden';
        inp.name = inputName;
        inp.value = String(id);
        hiddenWrap.appendChild(inp);
      });
    }

    function renderChips() {
      chipsWrap.innerHTML = '';
      state.selected.forEach(function (id) {
        var opt = findOption(id);
        if (!opt) return;
        var chip = document.createElement('span');
        chip.className = 'am-tag-chip' + (Number(opt.status) === 0 ? ' is-inactive' : '');
        chip.appendChild(document.createTextNode(opt.name + (Number(opt.status) === 0 ? ' (Inactive)' : '')));
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('aria-label', 'Remove ' + opt.name);
        btn.innerHTML = '&times;';
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          state.selected = state.selected.filter(function (x) { return Number(x) !== Number(id); });
          render();
        });
        chip.appendChild(btn);
        chipsWrap.appendChild(chip);
      });
      searchInput.placeholder = state.selected.length > 0 ? 'Add another tag...' : placeholder;
    }

    function renderDropdown() {
      var q = searchInput.value.trim().toLowerCase();
      dropdown.innerHTML = '';
      var matches = state.options.filter(function (opt) {
        if (!q) return true;
        return String(opt.name || '').toLowerCase().indexOf(q) !== -1 ||
               String(opt.slug || '').toLowerCase().indexOf(q) !== -1;
      });
      if (matches.length === 0) {
        var empty = document.createElement('div');
        empty.className = 'am-tag-empty';
        empty.textContent = state.options.length === 0 ? 'No active tags available.' : 'No matching tags found.';
        dropdown.appendChild(empty);
        return;
      }
      matches.forEach(function (opt) {
        var id = Number(opt.id);
        var isSel = state.selected.indexOf(id) !== -1;
        var isInactive = Number(opt.status) === 0;
        var row = document.createElement('div');
        row.className = 'am-tag-opt' + (isSel ? ' is-selected' : '') + (isInactive && !isSel ? ' is-disabled' : '');
        var nameSpan = document.createElement('span');
        nameSpan.textContent = opt.name + (isInactive ? ' (Inactive)' : '');
        var statusSpan = document.createElement('span');
        statusSpan.style.fontSize = '12px';
        statusSpan.textContent = isSel ? 'Selected ✓' : (isInactive ? 'Inactive' : '+ Add');
        row.appendChild(nameSpan);
        row.appendChild(statusSpan);
        row.addEventListener('click', function (e) {
          e.stopPropagation();
          if (isInactive && !isSel) return;
          if (isSel) {
            state.selected = state.selected.filter(function (x) { return Number(x) !== id; });
          } else {
            state.selected.push(id);
          }
          searchInput.value = '';
          render();
          searchInput.focus();
        });
        dropdown.appendChild(row);
      });
    }

    function render() {
      renderHidden();
      renderChips();
      renderDropdown();
    }

    control.addEventListener('click', function () {
      root.classList.add('is-open');
      searchInput.focus();
      renderDropdown();
    });

    searchInput.addEventListener('focus', function () {
      root.classList.add('is-open');
      renderDropdown();
    });

    searchInput.addEventListener('input', function () {
      root.classList.add('is-open');
      renderDropdown();
    });

    searchInput.addEventListener('keydown', function (e) {
      if (e.key === 'Backspace' && searchInput.value === '' && state.selected.length > 0) {
        state.selected.pop();
        render();
      } else if (e.key === 'Escape') {
        root.classList.remove('is-open');
      }
    });

    document.addEventListener('click', function (e) {
      if (!root.contains(e.target)) {
        root.classList.remove('is-open');
      }
    });

    root._amTagApi = {
      setSelected: function (ids, extraOptions) {
        if (Array.isArray(extraOptions)) {
          extraOptions.forEach(function (eo) {
            if (!findOption(eo.id)) state.options.push(eo);
          });
        }
        state.selected = Array.from(new Set((ids || []).map(Number).filter(function (n) { return n > 0; })));
        render();
      },
      setOptions: function (opts) {
        state.options = Array.isArray(opts) ? opts : [];
        render();
      },
      getSelected: function () {
        return state.selected.slice();
      }
    };

    render();
  }

  function initAll() {
    injectStyles();
    document.querySelectorAll('.am-tag-picker').forEach(initPicker);
  }

  window.AcquiMergeTagPicker = {
    initAll: initAll,
    init: initPicker,
    setSelected: function (el, ids, extraOptions) {
      if (!el) return;
      initPicker(el);
      if (el._amTagApi) el._amTagApi.setSelected(ids, extraOptions);
    },
    setOptions: function (el, opts) {
      if (!el) return;
      initPicker(el);
      if (el._amTagApi) el._amTagApi.setOptions(opts);
    },
    getSelected: function (el) {
      return el && el._amTagApi ? el._amTagApi.getSelected() : [];
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
