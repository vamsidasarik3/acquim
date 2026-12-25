<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tax_data             = !empty($tax_data) ? $tax_data : array();
$all_categories       = !empty($all_categories) ? $all_categories : array();
$selected_category_id = isset($selected_category_id) ? (int)$selected_category_id : 0;
$parent_category      = !empty($parent_category) ? $parent_category : null;
$form_error           = !empty($form_error) ? (string)$form_error : '';

$is_edit   = !empty($tax_data['id']);
$sub_id    = $is_edit ? (int)$tax_data['id'] : 0;
$sub_name  = isset($tax_data['subcategory_name']) ? (string)$tax_data['subcategory_name'] : '';
$sub_note  = isset($tax_data['note']) ? (string)$tax_data['note'] : '';
$sub_image = isset($tax_data['image']) ? trim((string)$tax_data['image']) : '';
$has_img   = ($sub_image !== '' && is_file(FCPATH . 'upload/channels/' . basename($sub_image)));
$img_url   = $has_img ? base_url('upload/channels/' . rawurlencode(basename($sub_image))) : '';

$back_url = ($selected_category_id > 0 && !empty($parent_category))
    ? base_url('subcategorylist/' . $selected_category_id)
    : base_url('categorylist');
$parent_label = !empty($parent_category['category_name'])
    ? trim($parent_category['category_name'])
    : 'Categories';

$page_title = $is_edit ? 'Edit Subcategory' : 'Add Subcategory';
$this->load->view('layouts/head', array(
    'page_title'            => $page_title,
    'breadcrumb_parent'     => $parent_label,
    'breadcrumb_parent_url' => $back_url
));
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title"><?php echo $is_edit ? 'Edit Subcategory' : 'Add Subcategory'; ?></h1>
    <p class="am-page-subtitle">
      <?php if (!empty($parent_category['category_name'])): ?>
        <?php echo $is_edit ? 'Update subcategory under ' : 'Create a new subcategory under '; ?>
        <strong><?php echo htmlspecialchars(trim($parent_category['category_name']), ENT_QUOTES, 'UTF-8'); ?></strong>
      <?php else: ?>
        Assign this subcategory to an existing parent category
      <?php endif; ?>
    </p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo $back_url; ?>" class="am-btn am-btn-secondary">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back
    </a>
  </div>
</div>

<?php if ($form_error !== ''): ?>
  <div class="am-alert am-alert-danger">
    <span><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($form_error, ENT_QUOTES, 'UTF-8'); ?></span>
    <button type="button" class="close" onclick="this.parentElement.remove();" style="opacity:0.7;">&times;</button>
  </div>
<?php endif; ?>

<?php if ($is_edit && $selected_category_id > 0 && empty($parent_category)): ?>
  <div class="am-alert" style="background:#FFFBEB;color:#92400E;border-color:#FDE68A;">
    <span><i class="fa fa-exclamation-triangle"></i> This subcategory currently points to removed legacy category <strong>#<?php echo $selected_category_id; ?></strong>. Select a current parent category below to assign it.</span>
  </div>
<?php endif; ?>

<div class="row">
  <div class="col-md-8">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title">
          <i data-lucide="layers" style="width:18px;height:18px;color:#3185C5;"></i>
          Subcategory Details
        </h3>
      </div>
      <div class="am-card-body">
        <form id="amSubcategoryForm" method="post" action="<?php echo $is_edit ? base_url('createsubcategory/' . $sub_id) : base_url('createsubcategory'); ?>" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $is_edit ? $sub_id : ''; ?>">

          <div class="form-group">
            <label for="category_name" style="font-weight:600;margin-bottom:6px;">
              Parent Category <span style="color:#EF4444;">*</span>
            </label>
            <select class="form-control" id="category_name" name="category_name" required>
              <option value="">-- Select Parent Category --</option>
              <?php foreach ($all_categories as $cat):
                $cid = (int)$cat['id'];
              ?>
                <option value="<?php echo $cid; ?>" <?php echo ($cid === $selected_category_id) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars(trim($cat['category_name']), ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="subcategory_name" style="font-weight:600;margin-bottom:6px;">
              Subcategory Name <span style="color:#EF4444;">*</span>
            </label>
            <input type="text"
                   class="form-control"
                   id="subcategory_name"
                   name="subcategory_name"
                   maxlength="255"
                   value="<?php echo htmlspecialchars($sub_name, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="e.g. SaaS & Cloud, FinTech, Diagnostics"
                   required>
          </div>

          <div class="form-group">
            <label for="note" style="font-weight:600;margin-bottom:6px;">Description</label>
            <textarea class="form-control"
                      id="note"
                      name="note"
                      rows="3"
                      maxlength="255"
                      placeholder="Optional short description (max 255 characters)"><?php echo htmlspecialchars($sub_note, ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div>

          <div class="form-group">
            <label for="image" style="font-weight:600;margin-bottom:6px;">Subcategory Image</label>
            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:14px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;">
              <div style="width:72px;height:72px;border-radius:8px;overflow:hidden;background:#FFFFFF;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <?php if ($img_url !== ''): ?>
                  <img id="amSubImgPreview" src="<?php echo $img_url; ?>" alt="Subcategory image" style="width:100%;height:100%;object-fit:cover;">
                  <i id="amSubImgPlaceholder" data-lucide="image" style="display:none;width:24px;height:24px;color:#94A3B8;"></i>
                <?php else: ?>
                  <img id="amSubImgPreview" src="" alt="Subcategory image" style="display:none;width:100%;height:100%;object-fit:cover;">
                  <i id="amSubImgPlaceholder" data-lucide="image" style="width:24px;height:24px;color:#94A3B8;"></i>
                <?php endif; ?>
              </div>
              <div style="flex:1;min-width:200px;">
                <input type="file" class="form-control" name="image" id="image" accept="image/jpeg,image/png,image/gif,image/webp" style="height:auto;padding:6px;">
                <small style="color:#718096;display:block;margin-top:5px;">
                  Allowed formats: JPG, JPEG, PNG, GIF, WEBP. Max size: 2 MB.<?php echo $is_edit ? ' Leave empty to keep current image.' : ''; ?>
                </small>
                <div id="amSubImgError" style="color:#EF4444;font-size:12px;margin-top:4px;display:none;"></div>
              </div>
            </div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #E2E8F0;">
            <a href="<?php echo $back_url; ?>" class="am-btn am-btn-secondary">Cancel</a>
            <button type="submit" name="submit" class="am-btn am-btn-primary">
              <i data-lucide="save" style="width:16px;height:16px;"></i>
              <?php echo $is_edit ? 'Update Subcategory' : 'Create Subcategory'; ?>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $('#image').on('change', function () {
    var file = this.files && this.files[0];
    var $err = $('#amSubImgError');
    $err.hide().text('');
    if (!file) return;

    var allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (allowed.indexOf(file.type) === -1) {
      $err.text('Invalid file format. Please choose JPG, PNG, GIF, or WEBP.').show();
      this.value = '';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      $err.text('Image must be 2 MB or smaller.').show();
      this.value = '';
      return;
    }
    var reader = new FileReader();
    reader.onload = function (ev) {
      $('#amSubImgPlaceholder').hide();
      $('#amSubImgPreview').attr('src', ev.target.result).show();
    };
    reader.readAsDataURL(file);
  });
})(jQuery);
</script>
