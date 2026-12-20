<?php
$page_title = 'My Profile';
$breadcrumb_parent = 'System';
$this->load->view('layouts/head', array('page_title' => $page_title, 'breadcrumb_parent' => $breadcrumb_parent));

$admin_id   = !empty($edit_data['id']) ? (int)$edit_data['id'] : 1;
$full_name  = !empty($edit_data['full_name']) ? $edit_data['full_name'] : '';
$email      = !empty($edit_data['email']) ? $edit_data['email'] : '';
$mobile_no  = !empty($edit_data['mobile_no']) ? $edit_data['mobile_no'] : '';
$photo      = !empty($edit_data['profile_image']) ? $edit_data['profile_image'] : '';
$photo_url  = ($photo !== '' && file_exists(FCPATH . 'upload/admin/' . $photo))
  ? base_url('upload/admin/' . rawurlencode($photo))
  : '';
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">My Profile</h1>
    <p class="am-page-subtitle">Manage your administrator account details and profile photo</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('Welcome/changepassword/' . $admin_id); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="key-round" style="width:16px;height:16px;"></i> Change Password
    </a>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="user" style="width:18px;height:18px;color:#3185C5;"></i> Personal Information</h3>
      </div>
      <div class="am-card-body">
        <form id="amProfileForm" method="post" action="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?php echo $admin_id; ?>">

          <div class="row" style="margin-bottom:20px;">
            <div class="col-sm-12">
              <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;padding:16px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;">
                <div id="amAvatarPreviewWrap" style="width:80px;height:80px;border-radius:50%;overflow:hidden;background:#3185C5;color:#fff;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;flex-shrink:0;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                  <?php if ($photo_url !== ''): ?>
                    <img id="amAvatarPreview" src="<?php echo $photo_url; ?>" alt="Profile" style="width:100%;height:100%;object-fit:cover;">
                  <?php else: ?>
                    <span id="amAvatarInitials"><?php echo strtoupper(substr($full_name !== '' ? $full_name : 'A', 0, 1)); ?></span>
                    <img id="amAvatarPreview" src="" alt="Profile" style="display:none;width:100%;height:100%;object-fit:cover;">
                  <?php endif; ?>
                </div>
                <div style="flex:1;min-width:200px;">
                  <label class="am-filter-label" style="display:block;margin-bottom:6px;">Profile Photo</label>
                  <input type="file" name="profile_image" id="amProfileImageInput" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control" style="height:auto;padding:6px;">
                  <small style="color:#718096;display:block;margin-top:5px;">Allowed: JPG, PNG, GIF, WEBP. Max size: 2 MB.</small>
                  <div id="amPhotoError" style="color:#EF4444;font-size:12px;margin-top:4px;display:none;"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label for="full_name" style="font-weight:600;margin-bottom:6px;">Full Name <span style="color:#EF4444;">*</span></label>
              <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-sm-6 form-group">
              <label for="email" style="font-weight:600;margin-bottom:6px;">Email Address <span style="color:#EF4444;">*</span></label>
              <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6 form-group">
              <label for="mobile_no" style="font-weight:600;margin-bottom:6px;">Mobile Number</label>
              <input type="text" class="form-control" id="mobile_no" name="mobile_no" value="<?php echo htmlspecialchars($mobile_no, ENT_QUOTES, 'UTF-8'); ?>" placeholder="+91 98765 43210">
            </div>
            <div class="col-sm-6 form-group">
              <label style="font-weight:600;margin-bottom:6px;">Account Role</label>
              <input type="text" class="form-control" value="Administrator" disabled style="background:#F1F5F9;">
            </div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:10px;padding-top:16px;border-top:1px solid #E2E8F0;">
            <a href="<?php echo base_url('dashboard'); ?>" class="am-btn am-btn-secondary">Cancel</a>
            <button type="submit" class="am-btn am-btn-primary" id="amSaveProfileBtn">
              <i data-lucide="save" style="width:16px;height:16px;"></i> Save Profile
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="shield-check" style="width:18px;height:18px;color:#10B981;"></i> Account Security</h3>
      </div>
      <div class="am-card-body">
        <p style="color:#718096;font-size:13.5px;margin-bottom:16px;">
          Keep your administrator account secure by using a strong, unique password and updating it periodically.
        </p>
        <a href="<?php echo base_url('Welcome/changepassword/' . $admin_id); ?>" class="am-btn am-btn-secondary" style="width:100%;">
          <i data-lucide="lock" style="width:16px;height:16px;"></i> Update Password
        </a>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $('#amProfileImageInput').on('change', function () {
    var file = this.files && this.files[0];
    var $err = $('#amPhotoError');
    $err.hide().text('');
    if (!file) return;

    var allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (allowed.indexOf(file.type) === -1) {
      $err.text('Invalid file type. Please choose JPG, PNG, GIF, or WEBP.').show();
      this.value = '';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      $err.text('File size exceeds 2 MB limit.').show();
      this.value = '';
      return;
    }

    var reader = new FileReader();
    reader.onload = function (e) {
      $('#amAvatarInitials').hide();
      $('#amAvatarPreview').attr('src', e.target.result).show();
    };
    reader.readAsDataURL(file);
  });
})(jQuery);
</script>
