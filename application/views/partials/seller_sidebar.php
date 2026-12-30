<?php
/**
 * Reusable Seller Portal Sidebar Component
 *
 * Optional variables before include:
 *   $sp_active_nav (string): active tab/route key (auto-detected if omitted)
 */
$ci_sp =& get_instance();
$sp_session_sb = $ci_sp->session->userdata(USER_SESSION) ?: array();
$sp_sb_name = !empty($sp_session_sb['full_name']) ? $sp_session_sb['full_name'] : 'Seller Account';
$sp_sb_email = !empty($sp_session_sb['email']) ? $sp_session_sb['email'] : 'Seller';
$sp_sb_avatar = !empty($sp_session_sb['profile_image'])
  ? base_url('upload/channels/' . $sp_session_sb['profile_image'])
  : base_url('home/assets/img/acnewicon.png');

$seg1_sp = strtolower((string)$ci_sp->uri->segment(1));
$seg2_sp = strtolower((string)$ci_sp->uri->segment(2));
$sp_route = ($seg1_sp === 'welcome' && $seg2_sp !== '') ? $seg2_sp : $seg1_sp;

$sp_route_map = array(
  'sellerpanel'          => 'overview',
  'editbusiness'         => 'postdeal',
  'editoppounity'        => 'postoppo',
  'view_document'        => 'documents',
  'financialclosureedit' => 'financialclosure',
  'editprofile'          => 'editprofile',
);

if (!isset($sp_active_nav) || $sp_active_nav === '') {
  $sp_q_tab = $ci_sp->input->get('tab', true);
  if ($sp_route === 'sellerpanel' && !empty($sp_q_tab)) {
    $sp_active_nav = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$sp_q_tab);
  } else {
    $sp_active_nav = $sp_route_map[$sp_route] ?? 'overview';
  }
}

$sp_nav_groups = array(
  array(
    'id'    => 'overview',
    'label' => 'Overview',
    'items' => array(
      array(
        'key'   => 'overview',
        'label' => 'Dashboard',
        'icon'  => 'fa-solid fa-gauge-high',
        'href'  => base_url('sellerpanel'),
      ),
    ),
  ),
  array(
    'id'    => 'proposals',
    'label' => 'Proposal Management',
    'items' => array(
      array(
        'key'   => 'postoppo',
        'label' => 'My Proposals',
        'icon'  => 'fa-solid fa-briefcase',
        'href'  => base_url('sellerpanel?tab=postoppo'),
      ),
      array(
        'key'   => 'postdeal',
        'label' => 'Create New Proposal',
        'icon'  => 'fa-solid fa-circle-plus',
        'href'  => base_url('sellerpanel?tab=postdeal'),
      ),
    ),
  ),
  array(
    'id'    => 'bids',
    'label' => 'Buyer Interest & Bids',
    'items' => array(
      array(
        'key'   => 'leads',
        'label' => 'Incoming Bids',
        'icon'  => 'fa-solid fa-gavel',
        'href'  => base_url('sellerpanel?tab=leads'),
      ),
      array(
        'key'   => 'counteroffers',
        'label' => 'Counter Offers',
        'icon'  => 'fa-solid fa-reply-all',
        'href'  => base_url('sellerpanel?tab=leads&filter=counter'),
      ),
    ),
  ),
  array(
    'id'    => 'deals',
    'label' => 'Deal Management',
    'items' => array(
      array(
        'key'   => 'uploadagreement',
        'label' => 'My Deals',
        'icon'  => 'fa-regular fa-handshake',
        'href'  => base_url('sellerpanel?tab=uploadagreement'),
      ),
      array(
        'key'   => 'pendingdocs',
        'label' => 'Pending Document Verification',
        'icon'  => 'fa-solid fa-file-shield',
        'href'  => base_url('sellerpanel?tab=uploadagreement&filter=docs'),
      ),
      array(
        'key'   => 'logout',
        'label' => 'Active Deals',
        'icon'  => 'fa-solid fa-chart-line',
        'href'  => base_url('sellerpanel?tab=logout'),
      ),
      array(
        'key'   => 'assetclosure',
        'label' => 'Completed Deals',
        'icon'  => 'fa-regular fa-circle-check',
        'href'  => base_url('sellerpanel?tab=assetclosure'),
      ),
    ),
  ),
  array(
    'id'    => 'documents',
    'label' => 'Documents & Agreements',
    'items' => array(
      array(
        'key'   => 'documents',
        'label' => 'Documents',
        'icon'  => 'fa-regular fa-folder-open',
        'href'  => base_url('sellerpanel?tab=documents'),
      ),
      array(
        'key'   => 'agreements',
        'label' => 'Agreements',
        'icon'  => 'fa-solid fa-file-signature',
        'href'  => base_url('sellerpanel?tab=uploadagreement'),
      ),
    ),
  ),
  array(
    'id'    => 'finance',
    'label' => 'Financial Management',
    'items' => array(
      array(
        'key'   => 'financialclosure',
        'label' => 'Payments',
        'icon'  => 'fa-regular fa-credit-card',
        'href'  => base_url('sellerpanel?tab=financialclosure'),
      ),
      array(
        'key'   => 'transactions',
        'label' => 'Transaction History',
        'icon'  => 'fa-solid fa-clock-rotate-left',
        'href'  => base_url('sellerpanel?tab=financialclosure'),
      ),
    ),
  ),
  array(
    'id'    => 'account',
    'label' => 'Account',
    'items' => array(
      array(
        'key'   => 'editprofile',
        'label' => 'My Profile',
        'icon'  => 'fa-regular fa-user',
        'href'  => base_url('sellerpanel?tab=editprofile'),
      ),
      array(
        'key'   => 'assignedplan',
        'label' => 'My Plan & Subscription',
        'icon'  => 'fa-regular fa-id-badge',
        'href'  => base_url('sellerpanel?tab=assignedplan'),
      ),
      array(
        'key'   => 'notifications',
        'label' => 'Notifications',
        'icon'  => 'fa-regular fa-bell',
        'href'  => base_url('sellerpanel'),
      ),
    ),
  ),
);
?>
<div class="amf-sp-backdrop" id="amfSpBackdrop" aria-hidden="true"></div>

<aside class="amf-sp-sidebar" id="amfSpSidebar" aria-label="Seller Portal Navigation">
  <!-- Mobile Drawer Header -->
  <div class="amf-sp-drawer-head">
    <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-sp-drawer-brand">
      <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge">
      <span>Seller Portal</span>
    </a>
    <button type="button" class="amf-sp-drawer-close" id="amfSpDrawerClose" aria-label="Close navigation menu">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>

  <!-- Desktop / Tablet Workspace Label & Collapse Toggle -->
  <div class="amf-sp-workspace-bar">
    <div class="amf-sp-workspace-label">
      <span class="amf-sp-workspace-dot"><i class="fa-solid fa-store"></i></span>
      <span class="amf-sp-workspace-name">Seller Portal</span>
    </div>
    <button type="button" class="amf-sp-collapse-btn" id="amfSpCollapseBtn" aria-label="Toggle sidebar width" aria-expanded="true" title="Collapse sidebar">
      <i class="fa-solid fa-angles-left"></i>
    </button>
  </div>

  <!-- Grouped Navigation Links -->
  <nav class="amf-sp-nav" aria-label="Seller sections">
    <?php foreach ($sp_nav_groups as $group): ?>
      <div class="amf-sp-group" data-sp-group="<?php echo htmlspecialchars($group['id'], ENT_QUOTES, 'UTF-8'); ?>">
        <button type="button" class="amf-sp-group-toggle" aria-expanded="true">
          <span><?php echo htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8'); ?></span>
          <i class="fa-solid fa-chevron-down amf-sp-group-chevron" aria-hidden="true"></i>
        </button>
        <ul class="amf-sp-group-items">
          <?php foreach ($group['items'] as $item):
            $is_active = ($sp_active_nav === $item['key']);
          ?>
            <li class="amf-sp-nav-item">
              <a href="<?php echo $item['href']; ?>"
                 class="amf-sp-nav-link <?php echo $is_active ? 'is-active' : ''; ?>"
                 data-sp-tab="<?php echo htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8'); ?>"
                 title="<?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>"
                 <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                <i class="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                <span class="amf-sp-nav-text"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </nav>

  <!-- Seller Profile Summary & Logout -->
  <div class="amf-sp-sidebar-footer">
    <div class="amf-sp-user-card">
      <img src="<?php echo $sp_sb_avatar; ?>"
           alt="<?php echo htmlspecialchars($sp_sb_name, ENT_QUOTES, 'UTF-8'); ?>"
           class="amf-sp-user-avatar"
           onerror="this.src='<?php echo base_url('home/assets/img/acnewicon.png'); ?>'">
      <div class="amf-sp-user-meta">
        <div class="amf-sp-user-name"><?php echo htmlspecialchars($sp_sb_name, ENT_QUOTES, 'UTF-8'); ?></div>
        <div class="amf-sp-user-role"><?php echo htmlspecialchars($sp_sb_email, ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
    </div>
    <a href="<?php echo base_url('Welcome/logout'); ?>" class="amf-sp-logout-btn" id="amfSpLogoutBtn" title="Sign out">
      <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
      <span class="amf-sp-logout-text">Sign Out</span>
    </a>
  </div>
</aside>
