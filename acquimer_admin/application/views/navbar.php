<?php
$CI =& get_instance();
$session_admin = $CI->session->userdata(ADMIN_SESSION);
$admin_id = !empty($session_admin['id']) ? (int)$session_admin['id'] : 1;
$admin_row = $CI->Common_model->getSingleRecordById('admin', array('id' => $admin_id));
$admin_name = !empty($admin_row['full_name']) ? $admin_row['full_name'] : (!empty($session_admin['full_name']) ? $session_admin['full_name'] : 'Administrator');
$admin_email = !empty($admin_row['email']) ? $admin_row['email'] : '';
$admin_avatar = !empty($admin_row['profile_image']) ? $admin_row['profile_image'] : '';
$avatar_url = ($admin_avatar !== '' && file_exists(FCPATH . 'upload/admin/' . $admin_avatar))
  ? base_url('upload/admin/' . rawurlencode($admin_avatar))
  : base_url('home/assets/dist/img/user2-160x160.jpg');
?>
<nav class="navbar navbar-static-top" role="navigation" style="background:#FFFFFF;border-bottom:1px solid #E2E8F0;">
  <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button" style="color:#263445;">
    <span class="sr-only">Toggle navigation</span>
  </a>
  <div class="navbar-custom-menu">
    <ul class="nav navbar-nav">
      <li class="dropdown user user-menu">
        <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#263445;">
          <img src="<?php echo $avatar_url; ?>" class="user-image" alt="<?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>" style="object-fit:cover;"/>
          <span class="hidden-xs"><?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
        <ul class="dropdown-menu">
          <li class="user-header" style="background:#172536;">
            <img src="<?php echo $avatar_url; ?>" class="img-circle" alt="<?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>" style="object-fit:cover;" />
            <p>
              <?php echo htmlspecialchars($admin_name, ENT_QUOTES, 'UTF-8'); ?>
              <small><?php echo htmlspecialchars($admin_email !== '' ? $admin_email : 'Administrator', ENT_QUOTES, 'UTF-8'); ?></small>
            </p>
          </li>
          <li class="user-footer">
            <div class="pull-left">
              <a href="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" class="btn btn-default btn-flat">My Profile</a>
            </div>
            <div class="pull-right">
              <a href="<?php echo base_url('Welcome/logout'); ?>" class="btn btn-default btn-flat">Sign out</a>
            </div>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>
