<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$is_unassigned  = !empty($is_unassigned);
$category       = !empty($category) ? $category : array();
$subcategories  = !empty($subcategories) ? $subcategories : array();
$all_categories = !empty($all_categories) ? $all_categories : array();

$cat_id    = isset($category['id']) ? (int)$category['id'] : 0;
$cat_name  = isset($category['category_name']) ? trim((string)$category['category_name']) : '';
$cat_note  = trim((string)(isset($category['note']) ? $category['note'] : ''));
$cat_image = trim((string)(isset($category['images']) ? $category['images'] : ''));
$has_img   = ($cat_image !== '' && is_file(FCPATH . 'upload/channels/' . basename($cat_image)));
$img_url   = $has_img ? base_url('upload/channels/' . rawurlencode(basename($cat_image))) : '';
$sub_total = count($subcategories);

$page_title = $is_unassigned ? 'Unassigned Subcategories' : ($cat_name !== '' ? $cat_name . ' — Subcategories' : 'Subcategories');
$this->load->view('layouts/head', array(
    'page_title'            => $page_title,
    'breadcrumb_parent'     => 'Categories',
    'breadcrumb_parent_url' => base_url('categorylist')
));
?>

<div class="am-page-header">
  <div style="display:flex;align-items:center;gap:14px;">
    <?php if ($img_url !== ''): ?>
      <img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>"
           style="width:48px;height:48px;border-radius:10px;object-fit:cover;border:1px solid #E2E8F0;flex-shrink:0;">
    <?php else: ?>
      <span style="display:flex;width:48px;height:48px;border-radius:10px;background:#EFF6FF;color:#3185C5;align-items:center;justify-content:center;flex-shrink:0;">
        <i data-lucide="folder" style="width:22px;height:22px;"></i>
      </span>
    <?php endif; ?>
    <div>
      <h1 class="am-page-title"><?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?></h1>
      <p class="am-page-subtitle">
        Manage subcategories belonging to this category<?php echo $cat_note !== '' ? ' &middot; ' . htmlspecialchars($cat_note, ENT_QUOTES, 'UTF-8') : ''; ?>
      </p>
    </div>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('categorylist'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Categories
    </a>
    <?php if (!$is_unassigned): ?>
      <a href="<?php echo base_url('createcategory/' . $cat_id); ?>" class="am-btn am-btn-secondary">
        <i data-lucide="pencil" style="width:15px;height:15px;"></i> Edit Category
      </a>
      <a href="<?php echo base_url('createsubcategory?category_id=' . $cat_id); ?>" class="am-btn am-btn-primary">
        <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Subcategory
      </a>
    <?php else: ?>
      <a href="<?php echo base_url('createsubcategory'); ?>" class="am-btn am-btn-primary">
        <i data-lucide="plus" style="width:16px;height:16px;"></i> Add Subcategory
      </a>
    <?php endif; ?>
  </div>
</div>

<div class="am-card">
  <div class="am-card-header">
    <h3 class="am-card-title">
      <i data-lucide="layers" style="width:18px;height:18px;color:#3185C5;"></i>
      Subcategories
      <span class="am-badge am-badge-info" style="margin-left:6px;"><?php echo $sub_total; ?> <?php echo $sub_total === 1 ? 'item' : 'items'; ?></span>
    </h3>
    <?php if (count($all_categories) > 1): ?>
      <div style="display:flex;align-items:center;gap:8px;">
        <label for="amCategorySwitcher" style="margin:0;font-size:12.5px;font-weight:600;color:#718096;white-space:nowrap;">Switch Category:</label>
        <select id="amCategorySwitcher" class="am-select" style="width:auto;min-width:190px;height:34px;padding:4px 10px;">
          <?php if ($is_unassigned): ?>
            <option value="unassigned" selected>Unassigned / Legacy</option>
          <?php endif; ?>
          <?php foreach ($all_categories as $opt):
            $oid = (int)$opt['id'];
          ?>
            <option value="<?php echo $oid; ?>" <?php echo (!$is_unassigned && $oid === $cat_id) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars(trim($opt['category_name']), ENT_QUOTES, 'UTF-8'); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    <?php endif; ?>
  </div>

  <div class="am-card-body" style="padding:0;">
    <?php if (!empty($subcategories)): ?>
      <div class="am-table-responsive" style="padding:16px 20px;">
        <table id="amSubcategoryTable" class="table am-table">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>Subcategory Name</th>
              <?php if ($is_unassigned): ?>
                <th style="width:165px;">Current Parent ID</th>
              <?php endif; ?>
              <th>Description</th>
              <th style="width:160px;text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $count = 1; foreach ($subcategories as $sub):
              $sub_id    = (int)$sub['id'];
              $sub_name  = trim((string)$sub['subcategory_name']);
              $sub_note  = trim((string)(isset($sub['note']) ? $sub['note'] : ''));
              $sub_image = trim((string)(isset($sub['image']) ? $sub['image'] : ''));
              $has_simg  = ($sub_image !== '' && is_file(FCPATH . 'upload/channels/' . basename($sub_image)));
              $simg_url  = $has_simg ? base_url('upload/channels/' . rawurlencode(basename($sub_image))) : '';
              $edit_url  = base_url('createsubcategory/' . $sub_id);
            ?>
              <tr id="am-sub-row-<?php echo $sub_id; ?>">
                <td style="color:#718096;font-weight:500;"><?php echo $count; ?></td>
                <td>
                  <div class="am-user-cell">
                    <?php if ($simg_url !== ''): ?>
                      <img src="<?php echo $simg_url; ?>" alt="<?php echo htmlspecialchars($sub_name, ENT_QUOTES, 'UTF-8'); ?>"
                           style="width:38px;height:38px;border-radius:8px;object-fit:cover;border:1px solid #E2E8F0;flex-shrink:0;"
                           onerror="this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='flex';">
                      <span style="display:none;width:38px;height:38px;border-radius:8px;background:#F1F5F9;color:#64748B;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="tag" style="width:16px;height:16px;"></i>
                      </span>
                    <?php else: ?>
                      <span style="display:flex;width:38px;height:38px;border-radius:8px;background:#F8FAFC;color:#64748B;border:1px solid #E2E8F0;align-items:center;justify-content:center;flex-shrink:0;">
                        <i data-lucide="tag" style="width:16px;height:16px;"></i>
                      </span>
                    <?php endif; ?>
                    <div>
                      <span class="am-user-cell-name"><?php echo htmlspecialchars($sub_name, ENT_QUOTES, 'UTF-8'); ?></span>
                      <span class="am-user-cell-sub">ID #<?php echo $sub_id; ?></span>
                    </div>
                  </div>
                </td>
                <?php if ($is_unassigned): ?>
                  <td>
                    <span class="am-badge am-badge-warning">Legacy #<?php echo htmlspecialchars(trim((string)$sub['category_name']), ENT_QUOTES, 'UTF-8'); ?></span>
                  </td>
                <?php endif; ?>
                <td style="color:#475569;">
                  <?php if ($sub_note !== ''): ?>
                    <?php echo htmlspecialchars($sub_note, ENT_QUOTES, 'UTF-8'); ?>
                  <?php else: ?>
                    <span style="color:#94A3B8;">&mdash;</span>
                  <?php endif; ?>
                </td>
                <td style="text-align:right;white-space:nowrap;">
                  <div style="display:inline-flex;align-items:center;gap:6px;">
                    <a href="<?php echo $edit_url; ?>" class="am-icon-btn" title="Edit Subcategory" aria-label="Edit Subcategory">
                      <i data-lucide="pencil" style="width:15px;height:15px;"></i>
                    </a>
                    <button type="button"
                            class="am-icon-btn is-danger js-delete-subcategory"
                            data-id="<?php echo $sub_id; ?>"
                            data-name="<?php echo htmlspecialchars($sub_name, ENT_QUOTES, 'UTF-8'); ?>"
                            title="Delete Subcategory"
                            aria-label="Delete Subcategory">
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
          <i data-lucide="layers" style="width:24px;height:24px;"></i>
        </div>
        <h4 style="margin:0 0 6px;color:#263445;font-weight:600;">No subcategories yet</h4>
        <p style="margin:0 0 18px;font-size:13.5px;">
          There are no subcategories under <strong><?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?></strong> yet. Add one to organize this category.
        </p>
        <a href="<?php echo base_url('createsubcategory?category_id=' . $cat_id); ?>" class="am-btn am-btn-primary">
          <i data-lucide="plus" style="width:16px;height:16px;"></i> Add First Subcategory
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $(function () {
    if ($('#amSubcategoryTable').length) {
      $('#amSubcategoryTable').DataTable({
        paging: true,
        lengthChange: true,
        searching: true,
        ordering: false,
        info: true,
        autoWidth: false,
        pageLength: 25
      });
    }

    $('#amCategorySwitcher').on('change', function () {
      var targetId = $(this).val();
      if (targetId) {
        window.location.href = '<?php echo base_url("subcategorylist"); ?>/' + targetId;
      }
    });

    $(document).on('click', '.js-delete-subcategory', function () {
      var id   = $(this).data('id');
      var name = $(this).data('name') || 'this subcategory';

      AcquiMerge.confirm({
        title: 'Delete Subcategory',
        message: 'Are you sure you want to permanently delete the subcategory "' + name + '"?',
        confirmText: 'Delete',
        confirmClass: 'am-btn-danger',
        onConfirm: function () {
          $.ajax({
            type: 'POST',
            url: '<?php echo base_url("Welcome/deleteRecord"); ?>',
            data: { table: 'subcategory', id: id, colwhr: 'id' },
            dataType: 'json',
            success: function (response) {
              if (response && response.status == 1) {
                AcquiMerge.toast(response.msg || 'Subcategory deleted successfully.', 'success');
                setTimeout(function () { window.location.reload(); }, 600);
              } else {
                AcquiMerge.toast((response && response.msg) ? response.msg : 'Unable to delete subcategory.', 'error');
              }
            },
            error: function (xhr) {
              var msg = 'Request failed while deleting subcategory.';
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
