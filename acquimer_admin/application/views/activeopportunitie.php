<?php
$page_title = 'All Proposals';
$breadcrumb_parent = 'Proposals';
$this->load->view('layouts/head', array('page_title' => $page_title, 'breadcrumb_parent' => $breadcrumb_parent));
$default_status = isset($default_status) ? (string)$default_status : 'all';
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">All Proposals</h1>
    <p class="am-page-subtitle">Manage investment proposals, approvals, and deal statuses</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('createperposal'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="file-plus" style="width:16px;height:16px;"></i> Create Proposal
    </a>
    <button type="button" class="am-btn am-btn-primary" id="amAddOppBtn">
      <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Proposal
    </button>
  </div>
</div>

<div class="am-card">
  <!-- Status Filter Tabs -->
  <div class="am-status-tabs" id="oStatusTabs" role="tablist" aria-label="Proposal Status Filters">
    <button type="button" class="am-status-tab <?php echo ($default_status === 'all') ? 'is-active' : ''; ?>" data-status="all">All</button>
    <button type="button" class="am-status-tab <?php echo ($default_status === '1') ? 'is-active' : ''; ?>" data-status="1">Active</button>
    <button type="button" class="am-status-tab <?php echo ($default_status === '0') ? 'is-active' : ''; ?>" data-status="0">Inactive</button>
    <button type="button" class="am-status-tab <?php echo ($default_status === '2') ? 'is-active' : ''; ?>" data-status="2">Rejected</button>
    <button type="button" class="am-status-tab <?php echo ($default_status === '3') ? 'is-active' : ''; ?>" data-status="3">Completed</button>
    <button type="button" class="am-status-tab <?php echo ($default_status === '4') ? 'is-active' : ''; ?>" data-status="4">Assigned</button>
  </div>

  <!-- Filters Bar -->
  <div class="am-filter-bar">
    <div class="am-filter-group is-search">
      <label class="am-filter-label" for="oSearch">Search</label>
      <input type="text" id="oSearch" class="am-input" placeholder="Search title, company, owner, ID...">
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="oStatus">Status</label>
      <select id="oStatus" class="am-select">
        <option value="all" <?php echo ($default_status === 'all') ? 'selected' : ''; ?>>All Statuses</option>
        <option value="1" <?php echo ($default_status === '1') ? 'selected' : ''; ?>>Active</option>
        <option value="0" <?php echo ($default_status === '0') ? 'selected' : ''; ?>>Inactive</option>
        <option value="4" <?php echo ($default_status === '4') ? 'selected' : ''; ?>>Assigned</option>
        <option value="3" <?php echo ($default_status === '3') ? 'selected' : ''; ?>>Completed</option>
        <option value="2" <?php echo ($default_status === '2') ? 'selected' : ''; ?>>Rejected</option>
      </select>
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="oCategory">Category</label>
      <select id="oCategory" class="am-select">
        <option value="all">All Categories</option>
        <?php if (!empty($categories)): foreach ($categories as $cat): ?>
          <option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8'); ?></option>
        <?php endforeach; endif; ?>
      </select>
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="oDateFrom">Start From</label>
      <input type="date" id="oDateFrom" class="am-input">
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="oDateTo">End By</label>
      <input type="date" id="oDateTo" class="am-input">
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      <select id="oPerPage" class="am-select" style="width:90px;">
        <option value="10">10 / pg</option>
        <option value="25">25 / pg</option>
        <option value="50">50 / pg</option>
      </select>
      <button type="button" class="am-btn am-btn-secondary" id="oResetBtn" title="Reset Filters">
        <i data-lucide="rotate-ccw" style="width:15px;height:15px;"></i> Reset
      </button>
    </div>
  </div>

  <!-- Table -->
  <div class="am-table-responsive">
    <table class="am-table" id="amOppsTable">
      <thead>
        <tr>
          <th style="width:60px;">#</th>
          <th class="is-sortable" data-sort="opportunity_title">Proposal <i class="fa fa-sort"></i></th>
          <th>Seller / Owner</th>
          <th>Category</th>
          <th class="is-sortable" data-sort="opportunity_offer_price">Offer Price <i class="fa fa-sort"></i></th>
          <th class="is-sortable" data-sort="offer_start_date">Dates <i class="fa fa-sort"></i></th>
          <th class="is-sortable" data-sort="status">Status <i class="fa fa-sort"></i></th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody id="amOppsTbody">
        <tr class="am-loading-row"><td colspan="8"><i class="fa fa-spinner fa-spin"></i> Loading proposals...</td></tr>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="am-pagination-bar">
    <div class="am-pagination-info" id="amOppsInfo">Showing 0 entries</div>
    <ul class="am-pagination-list" id="amOppsPagination"></ul>
  </div>
</div>

<!-- Add / Edit Opportunity Modal -->
<div class="modal fade" id="amOppFormModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="amOppForm">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="amOppModalTitle">Add Proposal</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="of_id" value="">
          <div id="amOppFormError" class="am-alert am-alert-danger" style="display:none;"></div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label>Proposal Title <span style="color:#EF4444;">*</span></label>
              <input type="text" name="opportunity_title" id="of_title" class="form-control" required>
            </div>
            <div class="col-sm-6 form-group">
              <label>Company Name</label>
              <input type="text" name="company_name" id="of_company" class="form-control">
            </div>
          </div>

          <div class="row">
            <div class="col-sm-4 form-group">
              <label>Category <span style="color:#EF4444;">*</span></label>
              <select name="category"
                      id="of_category"
                      class="form-control"
                      data-subcategories-url="<?php echo base_url('get_subcategories'); ?>"
                      required>
                <option value="">Select Category</option>
                <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                  <option value="<?php echo (int)$cat['id']; ?>"><?php echo htmlspecialchars(trim($cat['category_name']), ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; endif; ?>
              </select>
            </div>
            <div class="col-sm-4 form-group">
              <label>Subcategory</label>
              <select name="subcategory_id"
                      id="of_subcategory"
                      class="form-control"
                      data-placeholder="Select Subcategory (Optional)"
                      data-empty-label="No subcategories available"
                      data-no-parent-label="Select category first"
                      disabled>
                <option value="">Select category first</option>
              </select>
            </div>
            <div class="col-sm-4 form-group">
              <label>Owner / Seller</label>
              <select name="user_id" id="of_user_id" class="form-control">
                <option value="0">Admin / Unassigned</option>
                <?php if (!empty($sellers)): foreach ($sellers as $s): ?>
                  <option value="<?php echo (int)$s['id']; ?>"><?php echo htmlspecialchars($s['full_name'] . ' (' . $s['email'] . ')', ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; endif; ?>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-3 form-group">
              <label>Offer Price</label>
              <input type="text" name="opportunity_offer_price" id="of_price" class="form-control" placeholder="e.g. 500000">
            </div>
            <div class="col-sm-3 form-group">
              <label>Offer Start Date</label>
              <input type="date" name="offer_start_date" id="of_start_date" class="form-control">
            </div>
            <div class="col-sm-3 form-group">
              <label>Offer End Date</label>
              <input type="date" name="offer_end_date" id="of_end_date" class="form-control">
            </div>
            <div class="col-sm-3 form-group">
              <label>Status</label>
              <select name="status" id="of_status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
                <option value="4">Assigned</option>
                <option value="3">Completed</option>
                <option value="2">Rejected</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="opportunity_description" id="of_description" class="form-control" rows="3"></textarea>
          </div>

          <?php
            $ao_tag_options = array();
            if (isset($this->db) && $this->db->table_exists('tags')) {
              $ao_tag_options = $this->db->select('id, name, slug, status')->from('tags')->where('status', 1)->order_by('name', 'ASC')->get()->result_array();
            }
          ?>
          <div class="form-group">
            <label>Proposal Tags <small class="text-muted">(optional)</small></label>
            <div class="am-tag-picker" id="adminModalTagPicker" data-input-name="tag_ids[]" data-allow-create="1" data-create-url="<?php echo base_url('tag_save'); ?>" data-placeholder="Search or type a new tag name...">
              <script type="application/json" class="am-tag-options"><?php echo json_encode($ao_tag_options); ?></script>
              <script type="application/json" class="am-tag-selected">[]</script>
            </div>
          </div>
          <script src="/home/assets/js/acquimer-tag-picker.js?v=1.1"></script>
        </div>
        <div class="modal-footer">
          <button type="button" class="am-btn am-btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="am-btn am-btn-primary" id="amOppSaveBtn">Save Proposal</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Opportunity Modal -->
<div class="modal fade" id="amOppViewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Proposal Details</h4>
      </div>
      <div class="modal-body" id="amOppViewBody"></div>
      <div class="modal-footer">
        <button type="button" class="am-btn am-btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script src="/home/assets/js/acquimer-category-cascade.js?v=1.0"></script>
<script>
(function ($) {
  var state = {
    page: 1,
    per_page: 10,
    search: '',
    status: $('#oStatus').val() || 'all',
    category: 'all',
    date_from: '',
    date_to: '',
    sort_by: 'id',
    sort_dir: 'DESC'
  };
  var searchTimer = null;

  var statusBadges = {
    '1': { label: 'Active', cls: 'am-badge-success' },
    '0': { label: 'Inactive', cls: 'am-badge-warning' },
    '2': { label: 'Rejected', cls: 'am-badge-danger' },
    '3': { label: 'Completed', cls: 'am-badge-info' },
    '4': { label: 'Assigned', cls: 'am-badge-neutral' }
  };

  function esc(str) {
    if (str === null || str === undefined) return '';
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function loadOpps() {
    $('#amOppsTbody').html('<tr class="am-loading-row"><td colspan="8"><i class="fa fa-spinner fa-spin"></i> Loading proposals...</td></tr>');
    $.ajax({
      url: '<?php echo base_url("Welcome/opportunities_data"); ?>',
      type: 'GET',
      dataType: 'json',
      data: state,
      success: function (res) {
        if (!res || res.status !== 1) {
          $('#amOppsTbody').html('<tr><td colspan="8" style="text-align:center;color:#EF4444;padding:30px;">Failed to load proposals.</td></tr>');
          return;
        }
        renderRows(res.rows || [], res.page, res.per_page);
        renderPagination(res.total, res.page, res.per_page);
      },
      error: function () {
        $('#amOppsTbody').html('<tr><td colspan="8" style="text-align:center;color:#EF4444;padding:30px;">Network error while loading proposals.</td></tr>');
      }
    });
  }

  function renderRows(rows, page, perPage) {
    if (!rows.length) {
      $('#amOppsTbody').html(
        '<tr><td colspan="8"><div class="am-empty-state">' +
        '<div class="am-empty-state-icon"><i class="fa fa-briefcase fa-lg"></i></div>' +
        '<div style="font-weight:600;color:#263445;margin-bottom:4px;">No proposals found</div>' +
        '<div style="font-size:13px;">Try adjusting your filters or create a new proposal.</div>' +
        '</div></td></tr>'
      );
      return;
    }

    var startNo = (page - 1) * perPage + 1;
    var html = '';
    $.each(rows, function (i, r) {
      var stKey = (r.status !== null && r.status !== '') ? String(r.status) : '0';
      var stInfo = statusBadges[stKey] || { label: 'Unknown', cls: 'am-badge-neutral' };
      var title = r.opportunity_title || r.company_name || 'Untitled Proposal';
      var dates = (r.offer_start_date || '-') + ' to ' + (r.offer_end_date || '-');

      var nextToggle = stKey === '1' ? '0' : '1';
      var toggleTitle = stKey === '1' ? 'Click to deactivate' : 'Click to activate';

      html += '<tr>' +
        '<td>' + (startNo + i) + '</td>' +
        '<td><span class="am-user-cell-name">' + esc(title) + '</span>' +
          (r.company_name ? '<span class="am-user-cell-sub">' + esc(r.company_name) + '</span>' : '') +
        '</td>' +
        '<td>' + esc(r.user_name || 'Admin / Unassigned') + '</td>' +
        '<td><span class="am-badge am-badge-neutral">' + esc(r.category_name || '-') + '</span></td>' +
        '<td><strong>' + esc(r.opportunity_offer_price || '-') + '</strong></td>' +
        '<td style="font-size:12.5px;color:#718096;">' + esc(dates) + '</td>' +
        '<td><button type="button" class="am-badge ' + stInfo.cls + ' am-status-toggle js-opp-status" data-id="' + r.id + '" data-next="' + nextToggle + '" title="' + toggleTitle + '"><span class="am-badge-dot"></span>' + stInfo.label + '</button></td>' +
        '<td style="text-align:right;white-space:nowrap;">' +
          '<button type="button" class="am-icon-btn js-view-opp" data-id="' + r.id + '" title="View Details"><i class="fa fa-eye"></i></button> ' +
          '<button type="button" class="am-icon-btn js-edit-opp" data-id="' + r.id + '" title="Quick Edit"><i class="fa fa-pencil"></i></button> ' +
          '<a href="<?php echo base_url("Welcome/addlisting/"); ?>' + r.id + '" class="am-icon-btn" title="Full Document Edit"><i class="fa fa-file-text-o"></i></a> ' +
          '<button type="button" class="am-icon-btn is-danger js-delete-opp" data-id="' + r.id + '" data-title="' + esc(title) + '" title="Delete"><i class="fa fa-trash"></i></button>' +
        '</td>' +
      '</tr>';
    });

    $('#amOppsTbody').html(html);
  }

  function renderPagination(total, page, perPage) {
    var totalPages = Math.max(1, Math.ceil(total / perPage));
    var from = total === 0 ? 0 : (page - 1) * perPage + 1;
    var to = Math.min(total, page * perPage);
    $('#amOppsInfo').text('Showing ' + from + ' to ' + to + ' of ' + total + ' entries');

    var pHtml = '<li><button type="button" class="am-page-btn" data-page="' + (page - 1) + '" ' + (page <= 1 ? 'disabled' : '') + '>&laquo;</button></li>';
    var startP = Math.max(1, page - 2);
    var endP = Math.min(totalPages, page + 2);
    for (var p = startP; p <= endP; p++) {
      pHtml += '<li><button type="button" class="am-page-btn ' + (p === page ? 'is-active' : '') + '" data-page="' + p + '">' + p + '</button></li>';
    }
    pHtml += '<li><button type="button" class="am-page-btn" data-page="' + (page + 1) + '" ' + (page >= totalPages ? 'disabled' : '') + '>&raquo;</button></li>';
    $('#amOppsPagination').html(pHtml);
  }

  $('#oSearch').on('input', function () {
    clearTimeout(searchTimer);
    var val = $(this).val();
    searchTimer = setTimeout(function () {
      state.search = val;
      state.page = 1;
      loadOpps();
    }, 300);
  });

  function syncStatusTabs(statusVal) {
    $('#oStatusTabs .am-status-tab').removeClass('is-active');
    $('#oStatusTabs .am-status-tab[data-status="' + statusVal + '"]').addClass('is-active');
  }

  $('#oStatusTabs').on('click', '.am-status-tab', function () {
    var st = String($(this).data('status'));
    $('#oStatus').val(st);
    state.status = st;
    state.page = 1;
    syncStatusTabs(st);
    loadOpps();
  });

  $('#oStatus, #oCategory, #oDateFrom, #oDateTo, #oPerPage').on('change', function () {
    state.status = $('#oStatus').val();
    state.category = $('#oCategory').val();
    state.date_from = $('#oDateFrom').val();
    state.date_to = $('#oDateTo').val();
    state.per_page = parseInt($('#oPerPage').val(), 10) || 10;
    state.page = 1;
    syncStatusTabs(state.status);
    loadOpps();
  });

  $('#oResetBtn').on('click', function () {
    $('#oSearch').val('');
    $('#oStatus').val('all');
    $('#oCategory').val('all');
    $('#oDateFrom').val('');
    $('#oDateTo').val('');
    $('#oPerPage').val('10');
    syncStatusTabs('all');
    state = { page: 1, per_page: 10, search: '', status: 'all', category: 'all', date_from: '', date_to: '', sort_by: 'id', sort_dir: 'DESC' };
    loadOpps();
  });

  $('#amOppsTable').on('click', 'th.is-sortable', function () {
    var col = $(this).data('sort');
    if (state.sort_by === col) {
      state.sort_dir = state.sort_dir === 'ASC' ? 'DESC' : 'ASC';
    } else {
      state.sort_by = col;
      state.sort_dir = 'ASC';
    }
    state.page = 1;
    loadOpps();
  });

  $('#amOppsPagination').on('click', '.am-page-btn', function () {
    var p = parseInt($(this).data('page'), 10);
    if (p > 0 && p !== state.page) {
      state.page = p;
      loadOpps();
    }
  });

  $('#of_category').on('change', function () {
    if (window.AcquiMergeCascade) {
      window.AcquiMergeCascade.load(
        document.getElementById('of_category'),
        document.getElementById('of_subcategory'),
        ''
      );
    }
  });

  $('#amAddOppBtn').on('click', function () {
    $('#amOppForm')[0].reset();
    $('#of_id').val('');
    $('#of_status').val('1');
    if (window.AcquiMergeCascade) {
      window.AcquiMergeCascade.reset(document.getElementById('of_subcategory'), 'Select category first');
    }
    $('#amOppModalTitle').text('Add Proposal');
    if (window.AcquiMergeTagPicker) {
      window.AcquiMergeTagPicker.setSelected(document.getElementById('adminModalTagPicker'), []);
    }
    $('#amOppFormError').hide();
    $('#amOppFormModal').modal('show');
  });

  $('#amOppsTbody').on('click', '.js-edit-opp', function () {
    var id = $(this).data('id');
    $('#amOppFormError').hide();
    $.getJSON('<?php echo base_url("Welcome/opportunity_detail/"); ?>' + id, function (res) {
      if (!res || res.status !== 1) {
        AcquiMerge.toast('Unable to load proposal.', 'error');
        return;
      }
      var o = res.opportunity;
      $('#of_id').val(o.id);
      $('#of_title').val(o.opportunity_title || '');
      $('#of_company').val(o.company_name || '');
      $('#of_category').val(o.category || '');
      if (window.AcquiMergeCascade) {
        window.AcquiMergeCascade.load(
          document.getElementById('of_category'),
          document.getElementById('of_subcategory'),
          o.subcategory_id || ''
        );
      }
      $('#of_user_id').val(o.user_id || '0');
      $('#of_price').val(o.opportunity_offer_price || '');
      $('#of_start_date').val(o.offer_start_date || '');
      $('#of_end_date').val(o.offer_end_date || '');
      $('#of_status').val(o.status !== '' ? String(o.status) : '0');
      $('#of_description').val(o.opportunity_description || '');
      if (window.AcquiMergeTagPicker) {
        var tIds = Array.isArray(o.tag_ids) ? o.tag_ids : [];
        var tExtra = Array.isArray(o.tags) ? o.tags : [];
        window.AcquiMergeTagPicker.setSelected(document.getElementById('adminModalTagPicker'), tIds, tExtra);
      }
      $('#amOppModalTitle').text('Edit Proposal');
      $('#amOppFormModal').modal('show');
    });
  });

  $('#amOppForm').on('submit', function (e) {
    e.preventDefault();
    var $btn = $('#amOppSaveBtn');
    if ($btn.prop('disabled')) return;
    $btn.prop('disabled', true).text('Saving...');
    $('#amOppFormError').hide();

    $.post('<?php echo base_url("Welcome/opportunity_save"); ?>', $(this).serialize(), function (res) {
      $btn.prop('disabled', false).text('Save Proposal');
      if (res && res.status === 1) {
        $('#amOppFormModal').modal('hide');
        AcquiMerge.toast(res.msg, 'success');
        loadOpps();
      } else {
        $('#amOppFormError').text(res && res.msg ? res.msg : 'Failed to save proposal.').show();
      }
    }, 'json').fail(function () {
      $btn.prop('disabled', false).text('Save Proposal');
      $('#amOppFormError').text('Server error while saving proposal.').show();
    });
  });

  $('#amOppsTbody').on('click', '.js-view-opp', function () {
    var id = $(this).data('id');
    $('#amOppViewBody').html('<div style="text-align:center;padding:30px;color:#718096;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
    $('#amOppViewModal').modal('show');

    $.getJSON('<?php echo base_url("Welcome/opportunity_detail/"); ?>' + id, function (res) {
      if (!res || res.status !== 1) {
        $('#amOppViewBody').html('<div class="am-alert am-alert-danger">Unable to load opportunity.</div>');
        return;
      }
      var o = res.opportunity;
      var stInfo = statusBadges[String(o.status)] || { label: 'Unknown', cls: 'am-badge-neutral' };
      var html = '<div class="row">' +
        '<div class="col-sm-6">' +
          '<p><strong>Title:</strong> ' + esc(o.opportunity_title || '-') + '</p>' +
          '<p><strong>Company:</strong> ' + esc(o.company_name || '-') + '</p>' +
          '<p><strong>Category:</strong> ' + esc(o.category_name || '-') + '</p>' +
          '<p><strong>Subcategory:</strong> ' + esc(o.subcategory_name || '-') + '</p>' +
          '<p><strong>Owner:</strong> ' + esc(o.user_name || 'Admin') + '</p>' +
        '</div>' +
        '<div class="col-sm-6">' +
          '<p><strong>Offer Price:</strong> ' + esc(o.opportunity_offer_price || '-') + '</p>' +
          '<p><strong>Start Date:</strong> ' + esc(o.offer_start_date || '-') + '</p>' +
          '<p><strong>End Date:</strong> ' + esc(o.offer_end_date || '-') + '</p>' +
          '<p><strong>Status:</strong> <span class="am-badge ' + stInfo.cls + '">' + stInfo.label + '</span></p>' +
        '</div>' +
      '</div>' +
      '<hr><p><strong>Description:</strong></p><p style="color:#475569;">' + esc(o.opportunity_description || 'No description provided.') + '</p>';
      $('#amOppViewBody').html(html);
    });
  });

  $('#amOppsTbody').on('click', '.js-opp-status', function () {
    var id = $(this).data('id');
    var nextStatus = $(this).data('next');
    var label = nextStatus === 1 || nextStatus === '1' ? 'Activate' : 'Deactivate';

    AcquiMerge.confirm({
      title: label + ' Proposal',
      message: 'Are you sure you want to ' + label.toLowerCase() + ' this proposal?',
      confirmText: label,
      confirmClass: nextStatus == 1 ? 'am-btn-primary' : 'am-btn-danger',
      onConfirm: function () {
        $.post('<?php echo base_url("Welcome/change_status"); ?>', {
          tablename: 'oppounity',
          id: id,
          status: nextStatus,
          whrcol: 'id',
          whrstatuscol: 'status'
        }, function (res) {
          if (res && res.status === 1) {
            AcquiMerge.toast(res.msg, 'success');
            loadOpps();
          } else {
            AcquiMerge.toast('Failed to update status.', 'error');
          }
        }, 'json');
      }
    });
  });

  $('#amOppsTbody').on('click', '.js-delete-opp', function () {
    var id = $(this).data('id');
    var title = $(this).data('title');
    AcquiMerge.confirm({
      title: 'Delete Proposal',
      message: 'Are you sure you want to delete "' + title + '"?',
      confirmText: 'Delete',
      confirmClass: 'am-btn-danger',
      onConfirm: function () {
        $.post('<?php echo base_url("Welcome/opportunity_delete"); ?>', { id: id }, function (res) {
          if (res && res.status === 1) {
            AcquiMerge.toast(res.msg, 'success');
            loadOpps();
          } else {
            AcquiMerge.toast(res && res.msg ? res.msg : 'Delete failed.', 'error');
          }
        }, 'json');
      }
    });
  });

  loadOpps();
})(jQuery);
</script>
