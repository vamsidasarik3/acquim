<?php
/**
 * Reusable Buyer Portal Floating White Navigation Card
 * Strictly distinct from the Seller Portal dark fixed sidebar.
 *
 * Optional var before include:
 *   $bp_active_nav (string): active tab/route key
 */
$ci_bp =& get_instance();
$seg1_bp = strtolower((string)$ci_bp->uri->segment(1));
$seg2_bp = strtolower((string)$ci_bp->uri->segment(2));
$bp_route = ($seg1_bp === 'welcome' && $seg2_bp !== '') ? $seg2_bp : $seg1_bp;

$bp_route_map = array(
  'buyerpanel'        => 'overview',
  'interested'        => 'interestedpost',
  'payment'           => 'dealpayment',
  'buyerassetscloser' => 'assetclosure',
  'buyerprofile'      => 'editprofile',
);

if (!isset($bp_active_nav) || $bp_active_nav === '') {
  $bp_q_tab = $ci_bp->input->get('tab', true);
  if ($bp_route === 'buyerpanel' && !empty($bp_q_tab)) {
    $bp_active_nav = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$bp_q_tab);
  } else {
    $bp_active_nav = $bp_route_map[$bp_route] ?? 'overview';
  }
}

$bp_groups = array(
  array(
    'label' => 'Overview',
    'items' => array(
      array('key' => 'overview', 'label' => 'Dashboard', 'icon' => 'fa-solid fa-gauge-high', 'href' => base_url('buyerpanel')),
    ),
  ),
  array(
    'label' => 'Proposals',
    'items' => array(
      array('key' => 'browse', 'label' => 'Browse Proposals', 'icon' => 'fa-solid fa-compass', 'href' => base_url('Welcome/pagelisting/1')),
      array('key' => 'favorites', 'label' => 'Saved Proposals', 'icon' => 'fa-regular fa-bookmark', 'href' => base_url('favorites')),
    ),
  ),
  array(
    'label' => 'Bids',
    'items' => array(
      array('key' => 'interestedpost', 'label' => 'My Bids', 'icon' => 'fa-solid fa-gavel', 'href' => base_url('buyerpanel?tab=interestedpost')),
    ),
  ),
  array(
    'label' => 'Deal Management',
    'items' => array(
      array('key' => 'assigneddeal', 'label' => 'My Deals', 'icon' => 'fa-regular fa-handshake', 'href' => base_url('buyerpanel?tab=assigneddeal')),
      array('key' => 'pendingdocs', 'label' => 'Pending Document Submission', 'icon' => 'fa-solid fa-file-arrow-up', 'href' => base_url('buyerpanel?tab=dealstatus')),
      array('key' => 'dealstatus', 'label' => 'Active Deals', 'icon' => 'fa-solid fa-chart-simple', 'href' => base_url('buyerpanel?tab=dealstatus')),
      array('key' => 'assetclosure', 'label' => 'Completed Deals', 'icon' => 'fa-regular fa-circle-check', 'href' => base_url('buyerpanel?tab=assetclosure')),
    ),
  ),
  array(
    'label' => 'Documents & Agreements',
    'items' => array(
      array('key' => 'mydocs', 'label' => 'My Documents', 'icon' => 'fa-regular fa-folder-open', 'href' => base_url('buyerpanel?tab=agree')),
      array('key' => 'agree', 'label' => 'Agreements', 'icon' => 'fa-solid fa-file-signature', 'href' => base_url('buyerpanel?tab=agree')),
    ),
  ),
  array(
    'label' => 'Financial Management',
    'items' => array(
      array('key' => 'dealpayment', 'label' => 'Payments', 'icon' => 'fa-regular fa-credit-card', 'href' => base_url('buyerpanel?tab=dealpayment')),
      array('key' => 'transactions', 'label' => 'Transaction History', 'icon' => 'fa-solid fa-clock-rotate-left', 'href' => base_url('buyerpanel?tab=dealpayment')),
    ),
  ),
  array(
    'label' => 'Account',
    'items' => array(
      array('key' => 'editprofile', 'label' => 'My Profile', 'icon' => 'fa-regular fa-user', 'href' => base_url('buyerpanel?tab=editprofile')),
      array('key' => 'notifications', 'label' => 'Notifications', 'icon' => 'fa-regular fa-bell', 'href' => base_url('buyerpanel?tab=notifications')),
      array('key' => 'logout', 'label' => 'Logout', 'icon' => 'fa-solid fa-right-from-bracket', 'href' => base_url('Welcome/logout'), 'logout' => true),
    ),
  ),
);

$bp_active_label = 'Menu';
foreach ($bp_groups as $g) {
  foreach ($g['items'] as $it) {
    if ($it['key'] === $bp_active_nav) {
      $bp_active_label = $it['label'];
      break 2;
    }
  }
}
?>
<div class="amf-bp-mobile-bar">
  <button type="button" class="amf-bp-mobile-menu-btn" id="amfBpMobileMenuBtn" aria-controls="amfBpNavCard" aria-expanded="false">
    <span><i class="fa-solid fa-bars me-2" style="color:var(--bp-teal);" aria-hidden="true"></i> <span id="amfBpActiveLabel"><?php echo htmlspecialchars($bp_active_label, ENT_QUOTES, 'UTF-8'); ?></span></span>
    <span class="text-muted" style="font-size:12px;font-weight:500;">Menu</span>
  </button>
</div>

<div class="amf-bp-backdrop" id="amfBpBackdrop" aria-hidden="true"></div>

<aside class="amf-bp-nav-card" id="amfBpNavCard" aria-label="Buyer Portal Navigation">
  <div class="amf-bp-nav-card-head">
    <span>Buyer Navigation</span>
    <button type="button" class="amf-bp-nav-close" id="amfBpNavClose" aria-label="Close navigation menu">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
  </div>

  <?php foreach ($bp_groups as $group): ?>
    <div class="amf-bp-nav-group">
      <p class="amf-bp-nav-label"><?php echo htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8'); ?></p>
      <ul class="amf-bp-nav-list">
        <?php foreach ($group['items'] as $item):
          $is_active = ($bp_active_nav === $item['key']);
          $is_logout = !empty($item['logout']);
        ?>
          <li>
            <a href="<?php echo $item['href']; ?>"
               class="amf-bp-nav-link <?php echo $is_active ? 'is-active' : ''; ?> <?php echo $is_logout ? 'is-danger' : ''; ?>"
               data-bp-tab="<?php echo htmlspecialchars($item['key'], ENT_QUOTES, 'UTF-8'); ?>"
               <?php echo $is_logout ? 'data-bp-logout="1"' : ''; ?>
               <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
              <i class="<?php echo htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
              <span class="amf-bp-nav-text"><?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
</aside>
