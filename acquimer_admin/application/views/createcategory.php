<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tax_data   = !empty($tax_data) ? $tax_data : array();
$is_edit    = !empty($tax_data['id']);
$cat_id     = $is_edit ? (int)$tax_data['id'] : 0;
$cat_name   = isset($tax_data['category_name']) ? (string)$tax_data['category_name'] : '';
$cat_note   = isset($tax_data['note']) ? (string)$tax_data['note'] : '';
$cat_image  = isset($tax_data['images']) ? trim((string)$tax_data['images']) : '';
$has_img    = ($cat_image !== '' && is_file(FCPATH . 'upload/channels/' . basename($cat_image)));
$img_url    = $has_img ? base_url('upload/channels/' . rawurlencode(basename($cat_image))) : '';
$form_error = !empty($form_error) ? (string)$form_error : '';

$page_title = $is_edit ? 'Edit Category' : 'Add Category';
$this->load->view('layouts/head', array(
    'page_title'            => $page_title,
    'breadcrumb_parent'     => 'Categories',
    'breadcrumb_parent_url' => base_url('categorylist')
));
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title"><?php echo $is_edit ? 'Edit Category' : 'Add Category'; ?></h1>
    <p class="am-page-subtitle"><?php echo $is_edit ? 'Update category details and image' : 'Create a new marketplace category'; ?></p>
  </div>
  <div class="am-page-actions">
    <?php if ($is_edit): ?>
      <a href="<?php echo base_url('subcategorylist/' . $cat_id); ?>" class="am-btn am-btn-secondary">
        <i data-lucide="layers" style="width:16px;height:16px;"></i> Manage Subcategories
      </a>
    <?php endif; ?>
    <a href="<?php echo base_url('categorylist'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Categories
    </a>
  </div>
</div>

<?php if ($form_error !== ''): ?>
  <div class="am-alert am-alert-danger">
    <span><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($form_error, ENT_QUOTES, 'UTF-8'); ?></span>
    <button type="button" class="close" onclick="this.parentElement.remove();" style="opacity:0.7;">&times;</button>
  </div>
<?php endif; ?>

<div class="row">
  <div class="col-md-8">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title">
          <i data-lucide="tags" style="width:18px;height:18px;color:#3185C5;"></i>
          Category Details
        </h3>
      </div>
      <div class="am-card-body">
        <form id="amCategoryForm" method="post" action="<?php echo $is_edit ? base_url('createcategory/' . $cat_id) : base_url('createcategory'); ?>" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $is_edit ? $cat_id : ''; ?>">

          <div class="form-group">
            <label for="category_name" style="font-weight:600;margin-bottom:6px;">
              Category Name <span style="color:#EF4444;">*</span>
            </label>
            <input type="text"
                   class="form-control"
                   id="category_name"
                   name="category_name"
                   maxlength="255"
                   value="<?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="e.g. Information Technology, Healthcare, Retail"
                   required>
          </div>

          <div class="form-group">
            <label for="note" style="font-weight:600;margin-bottom:6px;">Description</label>
            <textarea class="form-control"
                      id="note"
                      name="note"
                      rows="3"
                      maxlength="255"
                      placeholder="Optional short description (max 255 characters)"><?php echo htmlspecialchars($cat_note, ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div>

          <div class="form-group">
            <label for="images" style="font-weight:600;margin-bottom:6px;">Category Image</label>
            <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:14px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;">
              <div style="width:72px;height:72px;border-radius:8px;overflow:hidden;background:#FFFFFF;border:1px solid #E2E8F0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <?php if ($img_url !== ''): ?>
                  <img id="amCatImgPreview" src="<?php echo $img_url; ?>" alt="Category image" style="width:100%;height:100%;object-fit:cover;">
                  <i id="amCatImgPlaceholder" data-lucide="image" style="display:none;width:24px;height:24px;color:#94A3B8;"></i>
                <?php else: ?>
                  <img id="amCatImgPreview" src="" alt="Category image" style="display:none;width:100%;height:100%;object-fit:cover;">
                  <i id="amCatImgPlaceholder" data-lucide="image" style="width:24px;height:24px;color:#94A3B8;"></i>
                <?php endif; ?>
              </div>
              <div style="flex:1;min-width:200px;">
                <input type="file" class="form-control" name="images" id="images" accept="image/jpeg,image/png,image/gif,image/webp" style="height:auto;padding:6px;">
                <small style="color:#718096;display:block;margin-top:5px;">
                  Allowed formats: JPG, JPEG, PNG, GIF, WEBP. Max size: 2 MB.<?php echo $is_edit ? ' Leave empty to keep current image.' : ''; ?>
                </small>
                <div id="amCatImgError" style="color:#EF4444;font-size:12px;margin-top:4px;display:none;"></div>
              </div>
            </div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:16px;border-top:1px solid #E2E8F0;">
            <a href="<?php echo base_url('categorylist'); ?>" class="am-btn am-btn-secondary">Cancel</a>
            <button type="submit" name="submit" class="am-btn am-btn-primary">
              <i data-lucide="save" style="width:16px;height:16px;"></i>
              <?php echo $is_edit ? 'Update Category' : 'Create Category'; ?>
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
  $('#images').on('change', function () {
    var file = this.files && this.files[0];
    var $err = $('#amCatImgError');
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
      $('#amCatImgPlaceholder').hide();
      $('#amCatImgPreview').attr('src', ev.target.result).show();
    };
    reader.readAsDataURL(file);
  });
})(jQuery);
</script>
