<?php
/**
 * Buyer Portal Master Layout — Header Shell
 * Centered marketplace workspace with compact floating white navigation card.
 *
 * Optional vars before include:
 *   $bp_doc_title   (string): Browser <title> prefix
 *   $bp_active_nav  (string): Active navigation key
 *   $bp_show_banner (bool):   Show Buyer welcome banner (default false on subpages)
 *   $bp_show_stats  (bool):   Show 4 KPI stat cards (default false on subpages)
 *   $bp_page_title  (string): Subpage heading (used when $bp_show_banner is false)
 *   $bp_page_desc   (string): Subpage subtitle
 *   $bp_breadcrumbs (array):  List of ['label' => string, 'url' => string|null]
 *   $bp_sub_actions (string): Optional right-side HTML for subpage header
 */
$ci_bh =& get_instance();
$bp_sess = $ci_bh->session->userdata(USER_SESSION) ?: array();
$bp_uid_h = !empty($bp_sess['id']) ? (int)$bp_sess['id'] : 0;
$bp_name_h = !empty($bp_sess['full_name']) ? $bp_sess['full_name'] : 'Investor';
$bp_avatar_h = !empty($bp_sess['profile_image'])
  ? base_url('upload/channels/' . $bp_sess['profile_image'])
  : base_url('home/assets/img/acnewicon.png');

$bp_full_title = !empty($bp_doc_title)
  ? htmlspecialchars($bp_doc_title, ENT_QUOTES, 'UTF-8') . ' — AcquiMerge®'
  : 'Buyer Portal — AcquiMerge®';
$show_banner = !empty($bp_show_banner);
$show_stats = !empty($bp_show_stats);

$bp_cnt_int = 0; $bp_cnt_assigned = 0; $bp_cnt_pay = 0;
if ($show_stats && $bp_uid_h > 0 && isset($ci_bh->db)) {
  $bp_cnt_int      = (int)$ci_bh->db->where('user_id', $bp_uid_h)->count_all_results('deals_interest');
  $bp_cnt_assigned = (int)$ci_bh->db->where('user_id', $bp_uid_h)->where('accept_status', 1)->count_all_results('deals_interest');
  $bp_cnt_pay      = (int)$ci_bh->db->where('buyer_id', $bp_uid_h)->count_all_results('deal_payment');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $bp_full_title; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-buyer-portal.css'); ?>?v=1.5" />
</head>
<body class="amf-bp-body">
  <?php include(APPPATH . 'views/navbar.php'); ?>

  <div class="amf-bp-shell">
    <div class="amf-bp-container">
      <?php if ($show_banner): ?>
        <header class="amf-bp-banner" id="bpOverviewBanner">
          <div class="amf-bp-banner-id">
            <img src="<?php echo $bp_avatar_h; ?>"
                 alt="<?php echo htmlspecialchars($bp_name_h, ENT_QUOTES, 'UTF-8'); ?>"
                 class="amf-bp-avatar"
                 onerror="this.src='<?php echo base_url('home/assets/img/acnewicon.png'); ?>'">
            <div class="min-w-0">
              <span class="amf-bp-role-pill"><i class="fa-solid fa-chart-line" aria-hidden="true"></i> Buyer &amp; Investor Portal</span>
              <h1 class="amf-bp-welcome-title">Welcome back, <?php echo htmlspecialchars($bp_name_h, ENT_QUOTES, 'UTF-8'); ?>.</h1>
              <p class="amf-bp-welcome-desc">Track your deal interests, assigned transactions, agreements, payments and saved opportunities.</p>
            </div>
          </div>
          <div class="amf-bp-banner-actions">
            <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="btn-bp-primary">
              <i class="fa-solid fa-compass" aria-hidden="true"></i> Browse Opportunities
            </a>
            <a href="<?php echo base_url('favorites'); ?>" class="btn-bp-outline">
              <i class="fa-regular fa-bookmark" aria-hidden="true"></i> Saved Deals
            </a>
            <a href="<?php echo base_url('interested'); ?>" class="btn-bp-outline">
              <i class="fa-regular fa-heart" aria-hidden="true"></i> My Inquiries
            </a>
          </div>
        </header>
      <?php elseif (!empty($bp_page_title)): ?>
        <header class="amf-bp-subhead">
          <div>
            <?php if (!empty($bp_breadcrumbs) && is_array($bp_breadcrumbs)): ?>
              <nav aria-label="Breadcrumb">
                <ol class="amf-bp-breadcrumb">
                  <?php
                  $bc_n = count($bp_breadcrumbs);
                  foreach ($bp_breadcrumbs as $i => $bc):
                    $last = ($i === $bc_n - 1);
                  ?>
                    <li class="<?php echo $last ? 'is-current' : ''; ?>" <?php echo $last ? 'aria-current="page"' : ''; ?>>
                      <?php if (!$last && !empty($bc['url'])): ?>
                        <a href="<?php echo $bc['url']; ?>"><?php echo htmlspecialchars($bc['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                      <?php else: ?>
                        <?php echo htmlspecialchars($bc['label'], ENT_QUOTES, 'UTF-8'); ?>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ol>
              </nav>
            <?php endif; ?>
            <h1 class="amf-bp-welcome-title"><?php echo htmlspecialchars($bp_page_title, ENT_QUOTES, 'UTF-8'); ?></h1>
            <?php if (!empty($bp_page_desc)): ?>
              <p class="amf-bp-welcome-desc"><?php echo htmlspecialchars($bp_page_desc, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
          </div>
          <?php if (!empty($bp_sub_actions)): ?>
            <div class="amf-bp-banner-actions"><?php echo $bp_sub_actions; ?></div>
          <?php endif; ?>
        </header>
      <?php endif; ?>

      <?php if ($show_stats): ?>
        <section class="amf-bp-stats-grid" id="bpOverviewStats" aria-label="Buyer statistics">
          <a href="<?php echo base_url('interested'); ?>" class="amf-bp-stat-card">
            <span class="amf-bp-stat-icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></span>
            <span class="amf-bp-stat-meta">
              <span class="amf-bp-stat-val d-block" data-count="<?php echo $bp_cnt_int; ?>"><?php echo $bp_cnt_int; ?></span>
              <span class="amf-bp-stat-label d-block">Interested Deals</span>
            </span>
            <i class="fa-solid fa-chevron-right amf-bp-stat-arrow" aria-hidden="true"></i>
          </a>
          <a href="<?php echo base_url('buyerpanel?tab=assigneddeal'); ?>" class="amf-bp-stat-card" onclick="if(window.bpShowTab && document.getElementById('assigneddeal')){event.preventDefault();bpShowTab('assigneddeal');}">
            <span class="amf-bp-stat-icon is-navy"><i class="fa-regular fa-handshake" aria-hidden="true"></i></span>
            <span class="amf-bp-stat-meta">
              <span class="amf-bp-stat-val d-block" data-count="<?php echo $bp_cnt_assigned; ?>"><?php echo $bp_cnt_assigned; ?></span>
              <span class="amf-bp-stat-label d-block">Assigned Deals</span>
            </span>
            <i class="fa-solid fa-chevron-right amf-bp-stat-arrow" aria-hidden="true"></i>
          </a>
          <a href="<?php echo base_url('buyerpanel?tab=dealpayment'); ?>" class="amf-bp-stat-card" onclick="if(window.bpShowTab && document.getElementById('dealpayment')){event.preventDefault();bpShowTab('dealpayment');}">
            <span class="amf-bp-stat-icon is-gold"><i class="fa-regular fa-credit-card" aria-hidden="true"></i></span>
            <span class="amf-bp-stat-meta">
              <span class="amf-bp-stat-val d-block" data-count="<?php echo $bp_cnt_pay; ?>"><?php echo $bp_cnt_pay; ?></span>
              <span class="amf-bp-stat-label d-block">Deal Payments</span>
            </span>
            <i class="fa-solid fa-chevron-right amf-bp-stat-arrow" aria-hidden="true"></i>
          </a>
          <a href="<?php echo base_url('favorites'); ?>" class="amf-bp-stat-card">
            <span class="amf-bp-stat-icon"><i class="fa-regular fa-bookmark" aria-hidden="true"></i></span>
            <span class="amf-bp-stat-meta">
              <span class="amf-bp-stat-val d-block" id="bpSavedCount">0</span>
              <span class="amf-bp-stat-label d-block">Saved Opportunities</span>
            </span>
            <i class="fa-solid fa-chevron-right amf-bp-stat-arrow" aria-hidden="true"></i>
          </a>
        </section>
      <?php endif; ?>

      <div class="amf-bp-workspace">
        <?php include(APPPATH . 'views/partials/buyer_nav_card.php'); ?>

        <main class="amf-bp-main" id="amfBpMain">
