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
      '.am-tag-create{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;font-size:13.5px;color:#0a2035;font-weight:600;background:#fffbeb;border-top:1px solid #fde68a;cursor:pointer;}',
      '.am-tag-create:hover{background:#fef3c7;}',
      '.am-tag-error{padding:7px 12px;font-size:12.5px;color:#b91c1c;background:#fef2f2;border-top:1px solid #fecaca;}',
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
    var allowCreate = root.getAttribute('data-allow-create') === '1';
    var createUrl = root.getAttribute('data-create-url') || '';
    var options = parseJson(root.querySelector('.am-tag-options'), []);
    var selectedIds = parseJson(root.querySelector('.am-tag-selected'), []).map(function (id) {
      return Number(id);
    }).filter(function (id) { return id > 0; });

    var state = {
      options: options,
      selected: Array.from(new Set(selectedIds)),
      creating: false,
      errorMsg: ''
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

    function hasExactName(name) {
      var target = String(name || '').trim().toLowerCase();
      if (!target) return false;
      for (var i = 0; i < state.options.length; i++) {
        if (String(state.options[i].name || '').trim().toLowerCase() === target) return true;
      }
      return false;
    }

    function makeSlug(name) {
      return String(name || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
    }

    function createNewTag(rawName) {
      var name = String(rawName || '').trim();
      if (!name || !allowCreate || !createUrl || state.creating) return;
      state.creating = true;
      state.errorMsg = '';
      renderDropdown();

      var body = new URLSearchParams();
      body.append('name', name);
      body.append('status', '1');

      fetch(createUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'Accept': 'application/json'
        },
        body: body.toString()
      })
        .then(function (r) {
          return r.json().catch(function () { return null; }).then(function (data) {
            return { ok: r.ok, status: r.status, data: data };
          });
        })
        .then(function (res) {
          state.creating = false;
          if (res.data && Number(res.data.status) === 1 && Number(res.data.id) > 0) {
            var newId = Number(res.data.id);
            var opt = findOption(newId);
            if (!opt) {
              opt = { id: newId, name: name, slug: makeSlug(name), status: 1 };
              state.options.push(opt);
            }
            if (state.selected.indexOf(newId) === -1) {
              state.selected.push(newId);
            }
            searchInput.value = '';
            state.errorMsg = '';
            render();
            searchInput.focus();
          } else {
            state.errorMsg = (res.data && res.data.msg) ? res.data.msg : 'Could not create tag.';
            renderDropdown();
          }
        })
        .catch(function () {
          state.creating = false;
          state.errorMsg = 'Network error while creating tag.';
          renderDropdown();
        });
    }

    function renderDropdown() {
      var rawQ = searchInput.value.trim();
      var q = rawQ.toLowerCase();
      dropdown.innerHTML = '';
      var matches = state.options.filter(function (opt) {
        if (!q) return true;
        return String(opt.name || '').toLowerCase().indexOf(q) !== -1 ||
               String(opt.slug || '').toLowerCase().indexOf(q) !== -1;
      });
      if (matches.length === 0 && !(allowCreate && createUrl && rawQ !== '')) {
        var empty = document.createElement('div');
        empty.className = 'am-tag-empty';
        empty.textContent = state.options.length === 0 ? 'No active tags available.' : 'No matching tags found.';
        dropdown.appendChild(empty);
      } else {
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
            state.errorMsg = '';
            render();
            searchInput.focus();
          });
          dropdown.appendChild(row);
        });
      }

      if (allowCreate && createUrl && rawQ !== '' && !hasExactName(rawQ)) {
        var createRow = document.createElement('div');
        createRow.className = 'am-tag-create';
        var labelSpan = document.createElement('span');
        labelSpan.textContent = state.creating ? ('Creating "' + rawQ + '"...') : ('+ Create & add "' + rawQ + '"');
        var hintSpan = document.createElement('span');
        hintSpan.style.fontSize = '11.5px';
        hintSpan.style.color = '#92400e';
        hintSpan.textContent = state.creating ? '' : 'Enter';
        createRow.appendChild(labelSpan);
        createRow.appendChild(hintSpan);
        createRow.addEventListener('click', function (e) {
          e.stopPropagation();
          createNewTag(rawQ);
        });
        dropdown.appendChild(createRow);
      }

      if (state.errorMsg) {
        var errRow = document.createElement('div');
        errRow.className = 'am-tag-error';
        errRow.textContent = state.errorMsg;
        dropdown.appendChild(errRow);
      }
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
      } else if (e.key === 'Enter') {
        var rawQ = searchInput.value.trim();
        if (allowCreate && createUrl && rawQ !== '') {
          e.preventDefault();
          var exact = null;
          for (var i = 0; i < state.options.length; i++) {
            if (String(state.options[i].name || '').trim().toLowerCase() === rawQ.toLowerCase()) {
              exact = state.options[i];
              break;
            }
          }
          if (exact) {
            var eid = Number(exact.id);
            if (Number(exact.status) !== 0 && state.selected.indexOf(eid) === -1) {
              state.selected.push(eid);
            }
            searchInput.value = '';
            render();
          } else {
            createNewTag(rawQ);
          }
        }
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
