<?php
$page_title = 'Users';
$breadcrumb_parent = 'User Management';
$this->load->view('layouts/head', array('page_title' => $page_title, 'breadcrumb_parent' => $breadcrumb_parent));
$default_status = isset($default_status) ? (string)$default_status : '';
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Users</h1>
    <p class="am-page-subtitle">Manage buyers, sellers, account statuses, and user profiles</p>
  </div>
  <div class="am-page-actions">
    <button type="button" class="am-btn am-btn-primary" id="amAddUserBtn">
      <i data-lucide="user-plus" style="width:16px;height:16px;"></i> Add New User
    </button>
  </div>
</div>

<div class="am-card">
  <!-- Filters Bar -->
  <div class="am-filter-bar">
    <div class="am-filter-group is-search">
      <label class="am-filter-label" for="uSearch">Search</label>
      <input type="text" id="uSearch" class="am-input" placeholder="Search by name, email, mobile...">
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="uType">User Type</label>
      <select id="uType" class="am-select">
        <option value="all">All Types</option>
        <option value="seller">Seller</option>
        <option value="buyer">Buyer</option>
      </select>
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="uStatus">Status</label>
      <select id="uStatus" class="am-select">
        <option value="all" <?php echo ($default_status === '') ? 'selected' : ''; ?>>All Statuses</option>
        <option value="1" <?php echo ($default_status === '1') ? 'selected' : ''; ?>>Active</option>
        <option value="0" <?php echo ($default_status === '0') ? 'selected' : ''; ?>>Inactive</option>
      </select>
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="uDateFrom">Registered From</label>
      <input type="date" id="uDateFrom" class="am-input">
    </div>
    <div class="am-filter-group">
      <label class="am-filter-label" for="uDateTo">Registered To</label>
      <input type="date" id="uDateTo" class="am-input">
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      <select id="uPerPage" class="am-select" style="width:90px;">
        <option value="10">10 / pg</option>
        <option value="25">25 / pg</option>
        <option value="50">50 / pg</option>
      </select>
      <button type="button" class="am-btn am-btn-secondary" id="uResetBtn" title="Reset Filters">
        <i data-lucide="rotate-ccw" style="width:15px;height:15px;"></i> Reset
      </button>
    </div>
  </div>

  <!-- Table -->
  <div class="am-table-responsive">
    <table class="am-table" id="amUsersTable">
      <thead>
        <tr>
          <th style="width:60px;">#</th>
          <th class="is-sortable" data-sort="full_name">User <i class="fa fa-sort"></i></th>
          <th class="is-sortable" data-sort="email">Email <i class="fa fa-sort"></i></th>
          <th>Mobile Number</th>
          <th class="is-sortable" data-sort="type">User Type <i class="fa fa-sort"></i></th>
          <th class="is-sortable" data-sort="status">Status <i class="fa fa-sort"></i></th>
          <th class="is-sortable" data-sort="created_at">Registered <i class="fa fa-sort"></i></th>
          <th style="text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody id="amUsersTbody">
        <tr class="am-loading-row"><td colspan="8"><i class="fa fa-spinner fa-spin"></i> Loading users...</td></tr>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="am-pagination-bar">
    <div class="am-pagination-info" id="amUsersInfo">Showing 0 entries</div>
    <ul class="am-pagination-list" id="amUsersPagination"></ul>
  </div>
</div>

<!-- Add / Edit User Modal -->
<div class="modal fade" id="amUserFormModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <form id="amUserForm" enctype="multipart/form-data">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="amUserModalTitle">Add New User</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="uf_id" value="">
          <div id="amUserFormError" class="am-alert am-alert-danger" style="display:none;"></div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label>Full Name <span style="color:#EF4444;">*</span></label>
              <input type="text" name="full_name" id="uf_full_name" class="form-control" required>
            </div>
            <div class="col-sm-6 form-group">
              <label>Email Address <span style="color:#EF4444;">*</span></label>
              <input type="email" name="email" id="uf_email" class="form-control" required>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label>Mobile Number</label>
              <input type="text" name="mobile_no" id="uf_mobile_no" class="form-control" placeholder="+91 9876543210">
            </div>
            <div class="col-sm-6 form-group">
              <label>User Type <span style="color:#EF4444;">*</span></label>
              <select name="type" id="uf_type" class="form-control" required>
                <option value="seller">Seller</option>
                <option value="buyer">Buyer</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label>Company Name</label>
              <input type="text" name="company_name" id="uf_company_name" class="form-control">
            </div>
            <div class="col-sm-6 form-group">
              <label>Status</label>
              <select name="status" id="uf_status" class="form-control">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label id="uf_pw_label">Password <span style="color:#EF4444;">*</span></label>
              <input type="password" name="password" id="uf_password" class="form-control" placeholder="Minimum 6 characters">
              <small id="uf_pw_help" style="color:#718096;display:none;">Leave blank to keep current password.</small>
            </div>
            <div class="col-sm-6 form-group">
              <label>Profile Image</label>
              <input type="file" name="profile_image" id="uf_profile_image" accept="image/*" class="form-control" style="height:auto;padding:5px;">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="am-btn am-btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="am-btn am-btn-primary" id="amUserSaveBtn">Save User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View User Details Modal -->
<div class="modal fade" id="amUserViewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">User Details</h4>
      </div>
      <div class="modal-body" id="amUserViewBody">
        <div style="text-align:center;padding:30px;color:#718096;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="am-btn am-btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  var state = {
    page: 1,
    per_page: 10,
    search: '',
    type: 'all',
    status: $('#uStatus').val() || 'all',
    date_from: '',
    date_to: '',
    sort_by: 'id',
    sort_dir: 'DESC'
  };

  var searchTimer = null;

  function esc(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function formatDate(dt) {
    if (!dt || dt === '0000-00-00 00:00:00') return '-';
    return dt.substring(0, 10);
  }

  function loadUsers() {
    $('#amUsersTbody').html('<tr class="am-loading-row"><td colspan="8"><i class="fa fa-spinner fa-spin"></i> Loading users...</td></tr>');
    $.ajax({
      url: '<?php echo base_url("Welcome/users_data"); ?>',
      type: 'GET',
      dataType: 'json',
      data: state,
      success: function (res) {
        if (!res || res.status !== 1) {
          $('#amUsersTbody').html('<tr><td colspan="8" style="text-align:center;color:#EF4444;padding:30px;">Failed to load users.</td></tr>');
          return;
        }
        renderRows(res.rows || [], res.page, res.per_page);
        renderPagination(res.total, res.page, res.per_page);
      },
      error: function () {
        $('#amUsersTbody').html('<tr><td colspan="8" style="text-align:center;color:#EF4444;padding:30px;">Network error while loading users.</td></tr>');
      }
    });
  }

  function renderRows(rows, page, perPage) {
    if (!rows.length) {
      $('#amUsersTbody').html(
        '<tr><td colspan="8"><div class="am-empty-state">' +
        '<div class="am-empty-state-icon"><i class="fa fa-users fa-lg"></i></div>' +
        '<div style="font-weight:600;color:#263445;margin-bottom:4px;">No users found</div>' +
        '<div style="font-size:13px;">Try adjusting your search or filter criteria.</div>' +
        '</div></td></tr>'
      );
      return;
    }

    var startNo = (page - 1) * perPage + 1;
    var html = '';
    $.each(rows, function (i, r) {
      var name = r.full_name || 'Unnamed User';
      var initial = name.trim().charAt(0).toUpperCase() || 'U';
      var avatarHtml = r.profile_image
        ? '<img src="<?php echo base_url("upload/channels/"); ?>' + encodeURIComponent(r.profile_image) + '" class="am-avatar" onerror="this.style.display=\'none\'">'
        : '<span class="am-avatar">' + esc(initial) + '</span>';

      var statusBadge = (parseInt(r.status, 10) === 1)
        ? '<button type="button" class="am-badge am-badge-success am-status-toggle js-toggle-status" data-id="' + r.id + '" data-next="0" title="Click to deactivate"><span class="am-badge-dot"></span>Active</button>'
        : '<button type="button" class="am-badge am-badge-danger am-status-toggle js-toggle-status" data-id="' + r.id + '" data-next="1" title="Click to activate"><span class="am-badge-dot"></span>Inactive</button>';

      var typeLabel = r.type ? r.type.charAt(0).toUpperCase() + r.type.slice(1) : 'N/A';

      html += '<tr>' +
        '<td>' + (startNo + i) + '</td>' +
        '<td><div class="am-user-cell">' + avatarHtml + '<div><span class="am-user-cell-name">' + esc(name) + '</span>' +
          (r.company_name ? '<span class="am-user-cell-sub">' + esc(r.company_name) + '</span>' : '') +
        '</div></div></td>' +
        '<td>' + esc(r.email || '-') + '</td>' +
        '<td>' + esc(r.mobile_no || '-') + '</td>' +
        '<td><span class="am-badge am-badge-neutral">' + esc(typeLabel) + '</span></td>' +
        '<td>' + statusBadge + '</td>' +
        '<td>' + esc(formatDate(r.created_at)) + '</td>' +
        '<td style="text-align:right;white-space:nowrap;">' +
          '<button type="button" class="am-icon-btn js-view-user" data-id="' + r.id + '" title="View Details"><i class="fa fa-eye"></i></button> ' +
          '<button type="button" class="am-icon-btn js-edit-user" data-id="' + r.id + '" title="Edit User"><i class="fa fa-pencil"></i></button> ' +
          '<button type="button" class="am-icon-btn is-danger js-delete-user" data-id="' + r.id + '" data-name="' + esc(name) + '" title="Delete User"><i class="fa fa-trash"></i></button>' +
        '</td>' +
      '</tr>';
    });

    $('#amUsersTbody').html(html);
  }

  function renderPagination(total, page, perPage) {
    var totalPages = Math.max(1, Math.ceil(total / perPage));
    var from = total === 0 ? 0 : (page - 1) * perPage + 1;
    var to = Math.min(total, page * perPage);
    $('#amUsersInfo').text('Showing ' + from + ' to ' + to + ' of ' + total + ' entries');

    var pHtml = '';
    pHtml += '<li><button type="button" class="am-page-btn" data-page="' + (page - 1) + '" ' + (page <= 1 ? 'disabled' : '') + '>&laquo;</button></li>';
    var startP = Math.max(1, page - 2);
    var endP = Math.min(totalPages, page + 2);
    for (var p = startP; p <= endP; p++) {
      pHtml += '<li><button type="button" class="am-page-btn ' + (p === page ? 'is-active' : '') + '" data-page="' + p + '">' + p + '</button></li>';
    }
    pHtml += '<li><button type="button" class="am-page-btn" data-page="' + (page + 1) + '" ' + (page >= totalPages ? 'disabled' : '') + '>&raquo;</button></li>';
    $('#amUsersPagination').html(pHtml);
  }

  // Filter events
  $('#uSearch').on('input', function () {
    clearTimeout(searchTimer);
    var val = $(this).val();
    searchTimer = setTimeout(function () {
      state.search = val;
      state.page = 1;
      loadUsers();
    }, 300);
  });

  $('#uType, #uStatus, #uDateFrom, #uDateTo, #uPerPage').on('change', function () {
    state.type = $('#uType').val();
    state.status = $('#uStatus').val();
    state.date_from = $('#uDateFrom').val();
    state.date_to = $('#uDateTo').val();
    state.per_page = parseInt($('#uPerPage').val(), 10) || 10;
    state.page = 1;
    loadUsers();
  });

  $('#uResetBtn').on('click', function () {
    $('#uSearch').val('');
    $('#uType').val('all');
    $('#uStatus').val('all');
    $('#uDateFrom').val('');
    $('#uDateTo').val('');
    $('#uPerPage').val('10');
    state = { page: 1, per_page: 10, search: '', type: 'all', status: 'all', date_from: '', date_to: '', sort_by: 'id', sort_dir: 'DESC' };
    loadUsers();
  });

  // Sorting
  $('#amUsersTable').on('click', 'th.is-sortable', function () {
    var col = $(this).data('sort');
    if (state.sort_by === col) {
      state.sort_dir = state.sort_dir === 'ASC' ? 'DESC' : 'ASC';
    } else {
      state.sort_by = col;
      state.sort_dir = 'ASC';
    }
    state.page = 1;
    loadUsers();
  });

  // Pagination click
  $('#amUsersPagination').on('click', '.am-page-btn', function () {
    var p = parseInt($(this).data('page'), 10);
    if (p > 0 && p !== state.page) {
      state.page = p;
      loadUsers();
    }
  });

  // Add User Modal
  $('#amAddUserBtn').on('click', function () {
    $('#amUserForm')[0].reset();
    $('#uf_id').val('');
    $('#amUserModalTitle').text('Add New User');
    $('#uf_pw_label').html('Password <span style="color:#EF4444;">*</span>');
    $('#uf_password').prop('required', true);
    $('#uf_pw_help').hide();
    $('#amUserFormError').hide();
    $('#amUserFormModal').modal('show');
  });

  // Edit User Modal
  $('#amUsersTbody').on('click', '.js-edit-user', function () {
    var id = $(this).data('id');
    $('#amUserFormError').hide();
    $.getJSON('<?php echo base_url("Welcome/user_detail/"); ?>' + id, function (res) {
      if (!res || res.status !== 1) {
        AcquiMerge.toast(res && res.msg ? res.msg : 'Unable to load user.', 'error');
        return;
      }
      var u = res.user;
      $('#uf_id').val(u.id);
      $('#uf_full_name').val(u.full_name || '');
      $('#uf_email').val(u.email || '');
      $('#uf_mobile_no').val(u.mobile_no || '');
      $('#uf_type').val(u.type || 'seller');
      $('#uf_company_name').val(u.company_name || '');
      $('#uf_status').val(String(u.status));
      $('#uf_password').val('').prop('required', false);
      $('#uf_pw_label').text('New Password (Optional)');
      $('#uf_pw_help').show();
      $('#amUserModalTitle').text('Edit User: ' + (u.full_name || ''));
      $('#amUserFormModal').modal('show');
    });
  });

  // Save User (Create / Update) with double-submit prevention
  $('#amUserForm').on('submit', function (e) {
    e.preventDefault();
    var $btn = $('#amUserSaveBtn');
    if ($btn.prop('disabled')) return;
    $btn.prop('disabled', true).text('Saving...');
    $('#amUserFormError').hide();

    var fd = new FormData(this);
    $.ajax({
      url: '<?php echo base_url("Welcome/user_save"); ?>',
      type: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function (res) {
        $btn.prop('disabled', false).text('Save User');
        if (res && res.status === 1) {
          $('#amUserFormModal').modal('hide');
          AcquiMerge.toast(res.msg, 'success');
          loadUsers();
        } else {
          $('#amUserFormError').text(res && res.msg ? res.msg : 'Validation failed.').show();
        }
      },
      error: function () {
        $btn.prop('disabled', false).text('Save User');
        $('#amUserFormError').text('Server error while saving user.').show();
      }
    });
  });

  // View User Details
  $('#amUsersTbody').on('click', '.js-view-user', function () {
    var id = $(this).data('id');
    $('#amUserViewBody').html('<div style="text-align:center;padding:30px;color:#718096;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
    $('#amUserViewModal').modal('show');

    $.getJSON('<?php echo base_url("Welcome/user_detail/"); ?>' + id, function (res) {
      if (!res || res.status !== 1) {
        $('#amUserViewBody').html('<div class="am-alert am-alert-danger">Unable to load user details.</div>');
        return;
      }
      var u = res.user;
      var opps = res.recent_opportunities || [];
      var html = '<div class="row">' +
        '<div class="col-sm-6"><p><strong>Full Name:</strong> ' + esc(u.full_name) + '</p>' +
        '<p><strong>Email:</strong> ' + esc(u.email) + '</p>' +
        '<p><strong>Mobile:</strong> ' + esc(u.mobile_no || '-') + '</p>' +
        '<p><strong>Type:</strong> ' + esc(u.type || '-') + '</p></div>' +
        '<div class="col-sm-6"><p><strong>Company:</strong> ' + esc(u.company_name || '-') + '</p>' +
        '<p><strong>Status:</strong> ' + (parseInt(u.status, 10) === 1 ? 'Active' : 'Inactive') + '</p>' +
        '<p><strong>Registered:</strong> ' + esc(formatDate(u.created_at)) + '</p>' +
        '<p><strong>Linked Records:</strong> ' + res.stats.opportunities + ' Opportunities, ' + res.stats.businesses + ' Businesses</p></div>' +
      '</div>';

      if (opps.length) {
        html += '<hr><h5 style="font-weight:600;margin-bottom:10px;">Recent Opportunities</h5><ul class="list-group">';
        $.each(opps, function (_, o) {
          html += '<li class="list-group-item">' + esc(o.opportunity_title || o.company_name || 'Untitled') +
            ' <span class="pull-right" style="color:#718096;">' + esc(o.opportunity_offer_price || '') + '</span></li>';
        });
        html += '</ul>';
      }
      $('#amUserViewBody').html(html);
    });
  });

  // Toggle Status
  $('#amUsersTbody').on('click', '.js-toggle-status', function () {
    var id = $(this).data('id');
    var nextStatus = $(this).data('next');
    var actionWord = nextStatus === 1 ? 'Activate' : 'Deactivate';

    AcquiMerge.confirm({
      title: actionWord + ' User',
      message: 'Are you sure you want to ' + actionWord.toLowerCase() + ' this user?',
      confirmText: actionWord,
      confirmClass: nextStatus === 1 ? 'am-btn-primary' : 'am-btn-danger',
      onConfirm: function () {
        $.post('<?php echo base_url("Welcome/change_status"); ?>', {
          tablename: 'customerlist',
          id: id,
          status: nextStatus,
          whrcol: 'id',
          whrstatuscol: 'status'
        }, function (res) {
          if (res && res.status === 1) {
            AcquiMerge.toast(res.msg, 'success');
            loadUsers();
          } else {
            AcquiMerge.toast('Failed to update status.', 'error');
          }
        }, 'json');
      }
    });
  });

  // Delete User
  $('#amUsersTbody').on('click', '.js-delete-user', function () {
    var id = $(this).data('id');
    var name = $(this).data('name');
    AcquiMerge.confirm({
      title: 'Delete User',
      message: 'Are you sure you want to delete "' + name + '"? This action cannot be undone.',
      confirmText: 'Delete',
      confirmClass: 'am-btn-danger',
      onConfirm: function () {
        $.post('<?php echo base_url("Welcome/user_delete"); ?>', { id: id }, function (res) {
          if (res && res.status === 1) {
            AcquiMerge.toast(res.msg, 'success');
            loadUsers();
          } else {
            AcquiMerge.toast(res && res.msg ? res.msg : 'Delete failed.', 'error');
          }
        }, 'json');
      }
    });
  });

  // Initial Load
  loadUsers();
})(jQuery);
</script>
