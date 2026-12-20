<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$CI =& get_instance();
$session_admin = $CI->session->userdata(ADMIN_SESSION);
$admin_id = !empty($session_admin['id']) ? (int)$session_admin['id'] : 1;

// Refresh current admin profile from DB if available so avatar/name stay in sync
$admin_row = $CI->Common_model->getSingleRecordById('admin', array('id' => $admin_id));
$admin_name = !empty($admin_row['full_name']) ? $admin_row['full_name'] : (!empty($session_admin['full_name']) ? $session_admin['full_name'] : 'Administrator');
$admin_email = !empty($admin_row['email']) ? $admin_row['email'] : (!empty($session_admin['email']) ? $session_admin['email'] : '');
$admin_avatar = !empty($admin_row['profile_image']) ? $admin_row['profile_image'] : '';
$admin_avatar_path = ($admin_avatar !== '' && file_exists(FCPATH . 'upload/admin/' . $admin_avatar))
  ? base_url('upload/admin/' . rawurlencode($admin_avatar))
  : '';

$initials = '';
foreach (preg_split('/\s+/', trim($admin_name)) as $part) {
  if ($part !== '') {
    $initials .= strtoupper(substr($part, 0, 1));
    if (strlen($initials) >= 2) break;
  }
}
if ($initials === '') $initials = 'A';
?>
<header class="am-topbar">
  <div class="am-topbar-left">
    <button type="button" class="am-sidebar-toggle-btn" id="amSidebarToggle" title="Toggle Navigation">
      <i data-lucide="menu" style="width:18px;height:18px;"></i>
    </button>
    <div class="am-topbar-breadcrumb">
      <a href="<?php echo base_url('dashboard'); ?>">Home</a>
      <?php if (!empty($breadcrumb_parent)): ?>
        <span>/</span>
        <?php if (!empty($breadcrumb_parent_url)): ?>
          <a href="<?php echo $breadcrumb_parent_url; ?>"><?php echo htmlspecialchars($breadcrumb_parent, ENT_QUOTES, 'UTF-8'); ?></a>
        <?php else: ?>
          <span><?php echo htmlspecialchars($breadcrumb_parent, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
      <?php endif; ?>
      <span>/</span>
      <span class="am-bc-current"><?php echo isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') : 'Dashboard'; ?></span>
    </div>
  </div>

  <div class="am-topbar-right">
    <div class="am-account-dropdown">
      <button type="button" class="am-account-trigger" id="amAccountTrigger">
        <?php if ($admin_avatar_path !== ''): ?>
          <img src="<?php echo $admin_avatar_path; ?>" alt="<?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>" class="am-avatar">
        <?php else: ?>
          <span class="am-avatar"><?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
        <div class="am-account-info">
          <span class="am-account-name"><?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="am-account-role">Administrator</span>
        </div>
        <i data-lucide="chevron-down" style="width:15px;height:15px;color:#718096;"></i>
      </button>

      <div class="am-account-menu">
        <div class="am-account-menu-header">
          <strong><?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?></strong>
          <?php if ($admin_email !== ''): ?>
            <small><?php echo htmlspecialchars($admin_email, ENT_QUOTES, 'UTF-8'); ?></small>
          <?php endif; ?>
        </div>
        <a href="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" class="am-account-menu-item">
          <i data-lucide="user" style="width:16px;height:16px;"></i>
          <span>My Profile</span>
        </a>
        <a href="<?php echo base_url('Welcome/changepassword/' . $admin_id); ?>" class="am-account-menu-item">
          <i data-lucide="lock" style="width:16px;height:16px;"></i>
          <span>Change Password</span>
        </a>
        <div style="height:1px;background:#E2E8F0;margin:6px 0;"></div>
        <a href="<?php echo base_url('Welcome/logout'); ?>" class="am-account-menu-item is-danger">
          <i data-lucide="log-out" style="width:16px;height:16px;"></i>
          <span>Sign Out</span>
        </a>
      </div>
    </div>
  </div>
</header>
