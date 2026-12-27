<?php
$page_title = 'Proposal Tags';
$breadcrumb_parent = 'Marketplace';
$this->load->view('layouts/head', array('page_title' => $page_title, 'breadcrumb_parent' => $breadcrumb_parent));

$tags_list = !empty($tags) ? $tags : array();
$total_tags = count($tags_list);
$active_tags = 0;
$inactive_tags = 0;
$used_tags = 0;
foreach ($tags_list as $tg) {
  if ((int)$tg['status'] === 1) $active_tags++; else $inactive_tags++;
  if ((int)$tg['proposal_count'] > 0) $used_tags++;
}
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Proposal Tags</h1>
    <p class="am-page-subtitle">Create, edit, activate, and manage tags for categorizing proposals across the marketplace</p>
  </div>
  <div class="am-page-actions">
    <button type="button" class="am-btn am-btn-primary" id="amAddTagBtn">
      <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Tag
    </button>
  </div>
</div>

<!-- Summary Cards -->
<div class="row" style="margin-bottom:20px;">
  <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
    <div class="am-stat-card">
      <div class="am-stat-value"><?php echo $total_tags; ?></div>
      <div class="am-stat-label">Total Tags</div>
    </div>
  </div>
  <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
    <div class="am-stat-card">
      <div class="am-stat-value" style="color:#0f766e;"><?php echo $active_tags; ?></div>
      <div class="am-stat-label">Active Tags</div>
    </div>
  </div>
  <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
    <div class="am-stat-card">
      <div class="am-stat-value" style="color:#64748b;"><?php echo $inactive_tags; ?></div>
      <div class="am-stat-label">Inactive Tags</div>
    </div>
  </div>
  <div class="col-sm-6 col-md-3" style="margin-bottom:12px;">
    <div class="am-stat-card">
      <div class="am-stat-value" style="color:#b45309;"><?php echo $used_tags; ?></div>
      <div class="am-stat-label">Tags In Use</div>
    </div>
  </div>
</div>

<div class="am-card">
  <div class="am-card-header" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <h3 class="am-card-title"><i data-lucide="hash" style="width:17px;height:17px;color:#3185C5;"></i> All Tags</h3>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      <input type="text" id="amTagSearchInput" class="form-control" style="width:220px;height:36px;" placeholder="Search tags...">
      <select id="amTagStatusFilter" class="form-control" style="width:140px;height:36px;">
        <option value="">All Status</option>
        <option value="1">Active</option>
        <option value="0">Inactive</option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table class="am-table" id="amTagsTable">
      <thead>
        <tr>
          <th style="width:60px;">#</th>
          <th>Tag Name</th>
          <th>Slug</th>
          <th>Description</th>
          <th style="width:120px;text-align:center;">Proposals</th>
          <th style="width:110px;">Status</th>
          <th style="width:210px;text-align:right;">Actions</th>
        </tr>
      </thead>
      <tbody id="amTagsTbody">
        <?php if (!empty($tags_list)): foreach ($tags_list as $idx => $tag):
          $tid = (int)$tag['id'];
          $is_active = ((int)$tag['status'] === 1);
          $pcount = (int)$tag['proposal_count'];
        ?>
          <tr data-name="<?php echo htmlspecialchars(strtolower($tag['name'] . ' ' . $tag['slug'] . ' ' . ($tag['description'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>"
              data-status="<?php echo $is_active ? '1' : '0'; ?>">
            <td><?php echo $idx + 1; ?></td>
            <td><strong><?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
            <td><code><?php echo htmlspecialchars($tag['slug'], ENT_QUOTES, 'UTF-8'); ?></code></td>
            <td style="max-width:260px;color:#64748b;"><?php echo !empty($tag['description']) ? htmlspecialchars($tag['description'], ENT_QUOTES, 'UTF-8') : '&mdash;'; ?></td>
            <td style="text-align:center;">
              <span class="am-badge am-badge-info"><?php echo $pcount; ?></span>
            </td>
            <td>
              <?php if ($is_active): ?>
                <span class="am-badge am-badge-success">Active</span>
              <?php else: ?>
                <span class="am-badge am-badge-secondary">Inactive</span>
              <?php endif; ?>
            </td>
            <td style="text-align:right;white-space:nowrap;">
              <button type="button" class="am-btn am-btn-outline am-btn-sm am-edit-tag-btn"
                      data-id="<?php echo $tid; ?>"
                      data-name="<?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-slug="<?php echo htmlspecialchars($tag['slug'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-description="<?php echo htmlspecialchars((string)($tag['description'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                      data-status="<?php echo $is_active ? '1' : '0'; ?>">
                Edit
              </button>
              <button type="button" class="am-btn am-btn-outline am-btn-sm am-toggle-tag-btn"
                      data-id="<?php echo $tid; ?>"
                      data-status="<?php echo $is_active ? '0' : '1'; ?>">
                <?php echo $is_active ? 'Deactivate' : 'Activate'; ?>
              </button>
              <button type="button" class="am-btn am-btn-danger am-btn-sm am-delete-tag-btn"
                      data-id="<?php echo $tid; ?>"
                      data-name="<?php echo htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8'); ?>"
                      data-count="<?php echo $pcount; ?>">
                Delete
              </button>
            </td>
          </tr>
        <?php endforeach; else: ?>
          <tr>
            <td colspan="7" style="text-align:center;color:#718096;padding:36px;">
              <div style="font-weight:600;color:#263445;margin-bottom:4px;">No tags created yet</div>
              <div style="font-size:13px;">Click <strong>Add Tag</strong> to create your first proposal tag.</div>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Add / Edit Tag Modal -->
<div class="modal fade" id="amTagModal" tabindex="-1" role="dialog" aria-labelledby="amTagModalTitle">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="amTagForm" autocomplete="off">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="amTagModalTitle">Add Tag</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="tf_id" name="id" value="0">
          <div id="amTagFormError" class="am-alert am-alert-danger" style="display:none;margin-bottom:14px;"></div>

          <div class="form-group">
            <label for="tf_name">Tag Name <span style="color:#EF4444;">*</span></label>
            <input type="text" class="form-control" id="tf_name" name="name" maxlength="100" required placeholder="e.g. High Growth, SaaS, Profitable">
          </div>

          <div class="form-group">
            <label for="tf_slug">Slug <small class="text-muted">(auto-generated if left blank)</small></label>
            <input type="text" class="form-control" id="tf_slug" name="slug" maxlength="120" placeholder="e.g. high-growth">
          </div>

          <div class="form-group">
            <label for="tf_description">Description <small class="text-muted">(optional)</small></label>
            <textarea class="form-control" id="tf_description" name="description" rows="3" placeholder="Brief note about when to use this tag"></textarea>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label for="tf_status">Status</label>
            <select class="form-control" id="tf_status" name="status">
              <option value="1">Active (available for new assignments)</option>
              <option value="0">Inactive (hidden from new assignments)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="am-btn am-btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="am-btn am-btn-primary" id="amTagSaveBtn">Save Tag</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

<script>
(function ($) {
  var saveUrl = "<?php echo base_url('tag_save'); ?>";
  var statusUrl = "<?php echo base_url('tag_status'); ?>";
  var deleteUrl = "<?php echo base_url('tag_delete'); ?>";

  function applyLocalFilter() {
    var q = ($('#amTagSearchInput').val() || '').trim().toLowerCase();
    var st = $('#amTagStatusFilter').val() || '';
    $('#amTagsTbody tr[data-status]').each(function () {
      var $tr = $(this);
      var okQ = !q || ($tr.attr('data-name') || '').indexOf(q) !== -1;
      var okS = !st || $tr.attr('data-status') === st;
      $tr.toggle(okQ && okS);
    });
  }

  $('#amTagSearchInput').on('input', applyLocalFilter);
  $('#amTagStatusFilter').on('change', applyLocalFilter);

  $('#amAddTagBtn').on('click', function () {
    $('#tf_id').val('0');
    $('#tf_name').val('');
    $('#tf_slug').val('');
    $('#tf_description').val('');
    $('#tf_status').val('1');
    $('#amTagFormError').hide().text('');
    $('#amTagModalTitle').text('Add Tag');
    $('#amTagModal').modal('show');
  });

  $(document).on('click', '.am-edit-tag-btn', function () {
    var $b = $(this);
    $('#tf_id').val($b.attr('data-id'));
    $('#tf_name').val($b.attr('data-name'));
    $('#tf_slug').val($b.attr('data-slug'));
    $('#tf_description').val($b.attr('data-description'));
    $('#tf_status').val(String($b.attr('data-status')));
    $('#amTagFormError').hide().text('');
    $('#amTagModalTitle').text('Edit Tag');
    $('#amTagModal').modal('show');
  });

  $('#amTagForm').on('submit', function (e) {
    e.preventDefault();
    var $btn = $('#amTagSaveBtn');
    $('#amTagFormError').hide().text('');
    $btn.prop('disabled', true).text('Saving...');
    $.ajax({
      url: saveUrl,
      type: 'POST',
      dataType: 'json',
      data: $(this).serialize(),
      success: function (res) {
        $btn.prop('disabled', false).text('Save Tag');
        if (res && Number(res.status) === 1) {
          window.location.reload();
        } else {
          $('#amTagFormError').text(res && res.msg ? res.msg : 'Failed to save tag.').show();
        }
      },
      error: function (xhr) {
        $btn.prop('disabled', false).text('Save Tag');
        var msg = 'Server error while saving tag.';
        if (xhr.responseJSON && xhr.responseJSON.msg) {
          msg = xhr.responseJSON.msg;
        } else if (xhr.status === 401) {
          msg = 'Your session has expired. Please refresh and log in again.';
        }
        $('#amTagFormError').text(msg).show();
      }
    });
  });

  $(document).on('click', '.am-toggle-tag-btn', function () {
    var $b = $(this);
    var id = $b.attr('data-id');
    var newStatus = $b.attr('data-status');
    var label = Number(newStatus) === 1 ? 'activate' : 'deactivate';
    if (!window.confirm('Are you sure you want to ' + label + ' this tag?')) return;
    $.ajax({
      url: statusUrl,
      type: 'POST',
      dataType: 'json',
      data: { id: id, status: newStatus },
      success: function (res) {
        if (res && Number(res.status) === 1) {
          window.location.reload();
        } else {
          alert(res && res.msg ? res.msg : 'Failed to update tag status.');
        }
      },
      error: function (xhr) {
        var msg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'Server error while updating tag status.';
        alert(msg);
      }
    });
  });

  $(document).on('click', '.am-delete-tag-btn', function () {
    var $b = $(this);
    var id = $b.attr('data-id');
    var name = $b.attr('data-name');
    var cnt = Number($b.attr('data-count') || 0);
    if (cnt > 0) {
      alert('Cannot delete tag "' + name + '" because it is assigned to ' + cnt + ' proposal(s). Deactivate it or remove it from those proposals first.');
      return;
    }
    if (!window.confirm('Permanently delete tag "' + name + '"?')) return;
    $.ajax({
      url: deleteUrl,
      type: 'POST',
      dataType: 'json',
      data: { id: id },
      success: function (res) {
        if (res && Number(res.status) === 1) {
          window.location.reload();
        } else {
          alert(res && res.msg ? res.msg : 'Failed to delete tag.');
        }
      },
      error: function (xhr) {
        var msg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'Server error while deleting tag.';
        alert(msg);
      }
    });
  });
})(jQuery);
</script>
