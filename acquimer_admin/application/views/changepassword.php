<?php
$page_title = 'Change Password';
$breadcrumb_parent = 'My Profile';
$admin_id = !empty($edit_data['id']) ? (int)$edit_data['id'] : 1;
$breadcrumb_parent_url = base_url('Welcome/editprofile/' . $admin_id);
$this->load->view('layouts/head', array(
  'page_title' => $page_title,
  'breadcrumb_parent' => $breadcrumb_parent,
  'breadcrumb_parent_url' => $breadcrumb_parent_url
));
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Change Password</h1>
    <p class="am-page-subtitle">Set a new secure password for your administrator account</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Profile
    </a>
  </div>
</div>

<div class="row">
  <div class="col-md-7">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="key-round" style="width:18px;height:18px;color:#3185C5;"></i> Update Password</h3>
      </div>
      <div class="am-card-body">
        <form id="amPasswordForm" method="post" action="<?php echo base_url('Welcome/changepassword/' . $admin_id); ?>">
          <div class="form-group">
            <label for="password" style="font-weight:600;margin-bottom:6px;">New Password <span style="color:#EF4444;">*</span></label>
            <div style="position:relative;">
              <input type="password" class="form-control" id="password" name="password" placeholder="Minimum 8 characters" minlength="8" required>
              <button type="button" class="am-toggle-pw" data-target="#password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#718096;cursor:pointer;">
                <i class="fa fa-eye"></i>
              </button>
            </div>
            <small style="color:#718096;">Use at least 8 characters with a mix of letters, numbers, and symbols.</small>
          </div>

          <div class="form-group">
            <label for="c_password" style="font-weight:600;margin-bottom:6px;">Confirm New Password <span style="color:#EF4444;">*</span></label>
            <div style="position:relative;">
              <input type="password" class="form-control" id="c_password" name="c_password" placeholder="Re-enter new password" minlength="8" required>
              <button type="button" class="am-toggle-pw" data-target="#c_password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#718096;cursor:pointer;">
                <i class="fa fa-eye"></i>
              </button>
            </div>
            <div id="amPwMismatch" style="color:#EF4444;font-size:12px;margin-top:4px;display:none;">Passwords do not match.</div>
          </div>

          <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:16px;border-top:1px solid #E2E8F0;">
            <a href="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" class="am-btn am-btn-secondary">Cancel</a>
            <button type="submit" class="am-btn am-btn-primary">
              <i data-lucide="check" style="width:16px;height:16px;"></i> Update Password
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
  $('.am-toggle-pw').on('click', function () {
    var $input = $($(this).data('target'));
    var isPw = $input.attr('type') === 'password';
    $input.attr('type', isPw ? 'text' : 'password');
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });

  $('#amPasswordForm').on('submit', function (e) {
    var pw = $('#password').val();
    var cpw = $('#c_password').val();
    if (pw !== cpw) {
      e.preventDefault();
      $('#amPwMismatch').show();
      return false;
    }
    $('#amPwMismatch').hide();
  });
})(jQuery);
</script>
