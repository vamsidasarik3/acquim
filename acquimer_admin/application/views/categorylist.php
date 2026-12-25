<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$page_title = 'Categories';
$breadcrumb_parent = 'Marketplace';
$this->load->view('layouts/head', array(
    'page_title'        => $page_title,
    'breadcrumb_parent' => $breadcrumb_parent
));

$categories = !empty($categories) ? $categories : array();
$unassigned_count = isset($unassigned_count) ? (int)$unassigned_count : 0;
$total_cats = count($categories);
$total_subs = 0;
foreach ($categories as $cat_item) {
    $total_subs += (int)(!empty($cat_item['subcategory_count']) ? $cat_item['subcategory_count'] : 0);
}
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Categories</h1>
    <p class="am-page-subtitle">Manage marketplace categories and their associated subcategories</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('createcategory'); ?>" class="am-btn am-btn-primary">
      <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Category
    </a>
  </div>
</div>

<div class="am-card">
  <div class="am-card-header">
    <h3 class="am-card-title">
      <i data-lucide="tags" style="width:18px;height:18px;color:#3185C5;"></i>
      Category Directory
      <span class="am-badge am-badge-info" style="margin-left:6px;"><?php echo $total_cats; ?> <?php echo $total_cats === 1 ? 'category' : 'categories'; ?></span>
      <span class="am-badge am-badge-neutral"><?php echo $total_subs; ?> <?php echo $total_subs === 1 ? 'subcategory' : 'subcategories'; ?></span>
      <?php if ($unassigned_count > 0): ?>
        <a href="<?php echo base_url('subcategorylist/unassigned'); ?>" class="am-badge am-badge-warning" style="text-decoration:none;">
          <?php echo $unassigned_count; ?> unassigned
        </a>
      <?php endif; ?>
    </h3>
  </div>

  <?php if ($unassigned_count > 0): ?>
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:14px 20px;background:#FFFBEB;border-bottom:1px solid #FDE68A;">
      <div style="display:flex;align-items:center;gap:10px;color:#92400E;font-size:13.5px;">
        <i data-lucide="alert-triangle" style="width:18px;height:18px;flex-shrink:0;"></i>
        <span>
          <strong><?php echo $unassigned_count; ?> existing subcategor<?php echo $unassigned_count === 1 ? 'y is' : 'ies are'; ?> not linked</strong>
          to any current category (their database <code>category_name</code> points to removed legacy IDs).
        </span>
      </div>
      <a href="<?php echo base_url('subcategorylist/unassigned'); ?>" class="am-btn am-btn-secondary am-btn-sm">
        <i data-lucide="layers" style="width:14px;height:14px;"></i> View &amp; Assign Unassigned (<?php echo $unassigned_count; ?>)
      </a>
    </div>
  <?php endif; ?>

  <div class="am-card-body" style="padding:0;">
    <?php if (!empty($categories)): ?>
      <div class="am-table-responsive" style="padding:16px 20px;">
        <table id="amCategoryTable" class="table am-table">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>Category</th>
              <th style="width:165px;">Subcategories</th>
              <th style="width:190px;">Linked Records</th>
              <th style="width:270px;text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $count = 1; foreach ($categories as $row):
              $cat_id     = (int)$row['id'];
              $cat_name   = trim((string)$row['category_name']);
              $cat_note   = trim((string)(isset($row['note']) ? $row['note'] : ''));
              $cat_image  = trim((string)(isset($row['images']) ? $row['images'] : ''));
              $sub_count  = (int)(isset($row['subcategory_count']) ? $row['subcategory_count'] : 0);
              $prop_count = (int)(isset($row['proposal_count']) ? $row['proposal_count'] : 0);
              $bus_count  = (int)(isset($row['business_count']) ? $row['business_count'] : 0);
              $has_img    = ($cat_image !== '' && is_file(FCPATH . 'upload/channels/' . basename($cat_image)));
              $img_url    = $has_img ? base_url('upload/channels/' . rawurlencode(basename($cat_image))) : '';
              $sub_url    = base_url('subcategorylist/' . $cat_id);
              $edit_url   = base_url('createcategory/' . $cat_id);
              $dep_total  = $sub_count + $prop_count + $bus_count;
            ?>
              <tr id="am-cat-row-<?php echo $cat_id; ?>">
                <td style="color:#718096;font-weight:500;"><?php echo $count; ?></td>
                <td>
                  <div class="am-user-cell">
                    <?php if ($img_url !== ''): ?>
                      <img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>"
                           style="width:42px;height:42px;border-radius:8px;object-fit:cover;border:1px solid #E2E8F0;flex-shrink:0;"
                           onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';">
                      <span style="display:none;width:42px;height:42px;border-radius:8px;background:#F1F5F9;color:#64748B;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="folder" style="width:18px;height:18px;"></i>
                      </span>
                    <?php else: ?>
                      <span style="display:flex;width:42px;height:42px;border-radius:8px;background:#EFF6FF;color:#3185C5;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="folder" style="width:18px;height:18px;"></i>
                      </span>
                    <?php endif; ?>
                    <div>
                      <a href="<?php echo $sub_url; ?>" class="am-user-cell-name" style="color:#0F172A;">
                        <?php echo htmlspecialchars($cat_name !== '' ? $cat_name : 'Untitled Category', ENT_QUOTES, 'UTF-8'); ?>
                      </a>
                      <?php if ($cat_note !== ''): ?>
                        <span class="am-user-cell-sub" title="<?php echo htmlspecialchars($cat_note, ENT_QUOTES, 'UTF-8'); ?>">
                          <?php echo htmlspecialchars(strlen($cat_note) > 60 ? substr($cat_note, 0, 57) . '...' : $cat_note, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                      <?php else: ?>
                        <span class="am-user-cell-sub">ID #<?php echo $cat_id; ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td>
                  <a href="<?php echo $sub_url; ?>" class="am-badge <?php echo $sub_count > 0 ? 'am-badge-info' : 'am-badge-neutral'; ?>" title="View and manage subcategories">
                    <i data-lucide="layers" style="width:12px;height:12px;"></i>
                    <?php echo $sub_count; ?> <?php echo $sub_count === 1 ? 'subcategory' : 'subcategories'; ?>
                  </a>
                </td>
                <td>
                  <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    <span class="am-badge <?php echo $prop_count > 0 ? 'am-badge-success' : 'am-badge-neutral'; ?>" title="Proposals linked to this category">
                      <?php echo $prop_count; ?> proposal<?php echo $prop_count === 1 ? '' : 's'; ?>
                    </span>
                    <span class="am-badge <?php echo $bus_count > 0 ? 'am-badge-warning' : 'am-badge-neutral'; ?>" title="Businesses linked to this category">
                      <?php echo $bus_count; ?> business<?php echo $bus_count === 1 ? '' : 'es'; ?>
                    </span>
                  </div>
                </td>
                <td style="text-align:right;white-space:nowrap;">
                  <div style="display:inline-flex;align-items:center;gap:6px;">
                    <a href="<?php echo $sub_url; ?>" class="am-btn am-btn-secondary am-btn-sm" title="Manage Subcategories">
                      <i data-lucide="layers" style="width:14px;height:14px;"></i> Manage Subcategories
                    </a>
                    <a href="<?php echo $edit_url; ?>" class="am-icon-btn" title="Edit Category" aria-label="Edit Category">
                      <i data-lucide="pencil" style="width:15px;height:15px;"></i>
                    </a>
                    <button type="button"
                            class="am-icon-btn is-danger js-delete-category"
                            data-id="<?php echo $cat_id; ?>"
                            data-name="<?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>"
                            data-deps="<?php echo $dep_total; ?>"
                            title="<?php echo $dep_total > 0 ? 'Delete blocked while linked records exist' : 'Delete Category'; ?>"
                            aria-label="Delete Category">
                      <i data-lucide="trash-2" style="width:15px;height:15px;"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php $count++; endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="am-empty-state">
        <div class="am-empty-state-icon">
          <i data-lucide="tags" style="width:24px;height:24px;"></i>
        </div>
        <h4 style="margin:0 0 6px;color:#263445;font-weight:600;">No categories found</h4>
        <p style="margin:0 0 18px;font-size:13.5px;">Create your first marketplace category to start organizing subcategories and listings.</p>
        <a href="<?php echo base_url('createcategory'); ?>" class="am-btn am-btn-primary">
          <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Category
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $(function () {
    if ($('#amCategoryTable').length) {
      $('#amCategoryTable').DataTable({
        paging: true,
        lengthChange: true,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false,
        pageLength: 25
      });
    }

    $(document).on('click', '.js-delete-category', function () {
      var id   = $(this).data('id');
      var name = $(this).data('name') || 'this category';
      var deps = parseInt($(this).data('deps'), 10) || 0;
      var msg  = deps > 0
        ? 'This category ("' + name + '") currently has linked records. Deleting it will be blocked until those records are removed or reassigned. Check now?'
        : 'Are you sure you want to permanently delete the category "' + name + '"?';

      AcquiMerge.confirm({
        title: 'Delete Category',
        message: msg,
        confirmText: deps > 0 ? 'Check & Delete' : 'Delete',
        confirmClass: 'am-btn-danger',
        onConfirm: function () {
          $.ajax({
            type: 'POST',
            url: '<?php echo base_url("Welcome/deleteRecord"); ?>',
            data: { table: 'category', id: id, colwhr: 'id' },
            dataType: 'json',
            success: function (response) {
              if (response && response.status == 1) {
                AcquiMerge.toast(response.msg || 'Category deleted successfully.', 'success');
                setTimeout(function () { window.location.reload(); }, 600);
              } else {
                AcquiMerge.toast((response && response.msg) ? response.msg : 'Unable to delete category.', 'error');
              }
            },
            error: function (xhr) {
              var msg = 'Request failed while deleting category.';
              try {
                var parsed = JSON.parse(xhr.responseText);
                if (parsed && parsed.msg) msg = parsed.msg;
              } catch (e) {}
              AcquiMerge.toast(msg, 'error');
            }
          });
        }
      });
    });
  });
})(jQuery);
</script>
