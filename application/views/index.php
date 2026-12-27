<?php
// Live platform stats from database
$stat_opps  = isset($taxlist5) ? count($taxlist5) : 0;
$stat_cats  = isset($taxlist) ? count($taxlist) : 0;
$stat_users = 0;
$stat_deals = 0;
if (isset($this->db)) {
  $stat_users = (int)$this->db->count_all('customerlist');
  $stat_deals = (int)$this->db->where_in('status', array(1, 3, 4))->count_all_results('oppounity');
}

// Separate live opportunity arrays by category (filter out obvious garbage test titles in spotlight)
$acq_list = $taxlist2 ?? array();
$mrg_list = array_values(array_filter($taxlist3 ?? array(), function ($o) {
  $t = strtolower(trim((string)($o['opportunity_title'] ?? '')));
  return ($t !== 'testing test' && $t !== 'test' && $t !== '');
}));
$inv_list = $taxlist4 ?? array();

// Map industry names to clean Font Awesome line icons (no clip-art!)
function amf_vertical_icon($name) {
  $n = strtolower((string)$name);
  if (strpos($n, 'it') !== false || strpos($n, 'tech') !== false) return 'fa-microchip';
  if (strpos($n, 'manufact') !== false) return 'fa-industry';
  if (strpos($n, 'financ') !== false) return 'fa-landmark';
  if (strpos($n, 'real') !== false) return 'fa-city';
  if (strpos($n, 'engineer') !== false) return 'fa-gears';
  if (strpos($n, 'health') !== false) return 'fa-heart-pulse';
  if (strpos($n, 'bio') !== false) return 'fa-dna';
  if (strpos($n, 'educat') !== false) return 'fa-graduation-cap';
  if (strpos($n, 'retail') !== false) return 'fa-bag-shopping';
  return 'fa-building';
}
// Home Page CMS content (loaded from `site_content` with exact fallback defaults)
if (!function_exists('am_sc_home_defaults')) {
  $sc_def = rtrim(FCPATH, '/\\') . '/site_content_defaults.php';
  if (is_file($sc_def)) { require_once $sc_def; }
}
$hc = (!empty($hc) && is_array($hc))
  ? $hc
  : (function_exists('am_sc_home_defaults') ? am_sc_home_defaults() : array());

$hc_e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$hc_url = function ($u, $fb = '#') {
  return function_exists('am_sc_safe_url') ? am_sc_safe_url($u, $fb) : $fb;
};
$hc_icon = function ($i, $fb = 'fa-solid fa-circle-check') {
  return function_exists('am_sc_safe_icon') ? am_sc_safe_icon($i, $fb) : $fb;
};
$hc_color = function ($c, $fb = '') {
  return function_exists('am_sc_safe_color') ? am_sc_safe_color($c, $fb) : $fb;
};

$hc_hero = $hc['hero'] ?? array();
$hc_hero_bg_img = (!empty($hc_hero['bg_image']) && function_exists('am_sc_media_url')) ? am_sc_media_url($hc_hero['bg_image']) : '';
$hc_hero_bg_col = $hc_color($hc_hero['bg_color'] ?? '');
$hc_hero_style_parts = array();
if ($hc_hero_bg_col !== '') {
  $hc_hero_style_parts[] = 'background-color:' . $hc_hero_bg_col;
}
if ($hc_hero_bg_img !== '') {
  $hc_hero_style_parts[] = "background-image:linear-gradient(100deg, rgba(7,27,48,0.96) 0%, rgba(7,27,48,0.88) 42%, rgba(7,27,48,0.42) 68%, rgba(7,27,48,0.18) 100%), url('" . $hc_e($hc_hero_bg_img) . "')";
}
$hc_hero_style = !empty($hc_hero_style_parts) ? ' style="' . implode('; ', $hc_hero_style_parts) . ';"' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $hc_e($hc['seo']['meta_title'] ?? 'AcquiMerge® — Buy, Sell or Invest in Businesses'); ?></title>
  <?php if (!empty($hc['seo']['meta_description'])): ?>
    <meta name="description" content="<?php echo $hc_e($hc['seo']['meta_description']); ?>" />
  <?php endif; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
</head>
<body>
  <?php include('navbar.php'); ?>

  <!-- 1. HERO SECTION (V2) -->
  <?php if (!empty($hc_hero['enabled'])): ?>
  <section class="amf-hero amf-hero-v2"<?php echo $hc_hero_style; ?>>
    <div class="amf-hero-bg" aria-hidden="true"></div>
    <div class="amf-hero-grid-overlay" aria-hidden="true"></div>
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <?php if (!empty($hc_hero['eyebrow'])): ?>
            <span class="amf-hero-eyebrow amf-anim amf-anim-1"><?php echo $hc_e($hc_hero['eyebrow']); ?></span>
          <?php endif; ?>
          <h1 class="amf-hero-title amf-anim amf-anim-2"><?php echo nl2br($hc_e($hc_hero['title'] ?? "Buy, Sell or Invest\nin Businesses")); ?></h1>
          <?php if (!empty($hc_hero['subtitle'])): ?>
            <p class="amf-hero-subtitle amf-anim amf-anim-3"><?php echo $hc_e($hc_hero['subtitle']); ?></p>
          <?php endif; ?>
          <div class="amf-hero-cta amf-anim amf-anim-4">
            <?php if (!empty($hc_hero['primary_btn_text'])): ?>
              <a href="<?php echo $hc_e($hc_url($hc_hero['primary_btn_url'] ?? '#businessesForSale', '#businessesForSale')); ?>" class="amf-btn amf-btn-gold">
                <?php echo $hc_e($hc_hero['primary_btn_text']); ?> <i class="fa-solid fa-arrow-right"></i>
              </a>
            <?php endif; ?>
            <?php if (!empty($hc_hero['secondary_btn_text'])): ?>
              <a href="<?php echo $hc_e($hc_url($hc_hero['secondary_btn_url'] ?? 'sellerpanel', base_url('sellerpanel'))); ?>" class="amf-btn amf-btn-outline-light">
                <?php echo $hc_e($hc_hero['secondary_btn_text']); ?>
              </a>
            <?php endif; ?>
          </div>
          <?php if (!empty($hc_hero['trust_items'])): ?>
            <div class="amf-hero-trust amf-anim amf-anim-4">
              <?php foreach ($hc_hero['trust_items'] as $hti): if (empty($hti['text'])) continue; ?>
                <span class="amf-hero-trust-item"><i class="<?php echo $hc_e($hc_icon($hti['icon'] ?? 'fa-solid fa-circle-check')); ?>"></i> <?php echo $hc_e($hti['text']); ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-lg-5 d-none d-lg-block amf-anim amf-anim-4">
          <div class="amf-floating-deal">
            <div class="amf-floating-live"><span class="amf-live-dot"></span> <?php echo $hc_e($hc_hero['floating_card_label'] ?? 'Live Marketplace'); ?></div>
            <div class="amf-floating-row">
              <span>Businesses for Sale</span>
              <strong><?php echo count($acq_list); ?> Live</strong>
            </div>
            <div class="amf-floating-row">
              <span>Merger Proposals</span>
              <strong style="color:#5EEAD4;"><?php echo count($mrg_list); ?> Live</strong>
            </div>
            <div class="amf-floating-row">
              <span>Investment Deals</span>
              <strong style="color:#93C5FD;"><?php echo count($inv_list); ?> Live</strong>
            </div>
            <div class="amf-floating-row">
              <span>Industry Verticals</span>
              <strong><?php echo (int)$stat_cats; ?> Sectors</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 2. ELEVATED OPPORTUNITY SEARCH (Default: All Opportunities) -->
  <?php if (!empty($hc['search']['enabled'])): $hc_s = $hc['search']; ?>
  <div class="amf-search-wrap">
    <div class="container">
      <form action="<?php echo base_url('welcome/filterpage1'); ?>" method="get" id="proposalForm" class="amf-search-card">
        <input type="hidden" name="deal_type" id="deal_type" value="">

        <div class="amf-search-tabs" role="tablist" aria-label="Proposal Type">
          <button type="button" class="amf-search-tab is-active" data-deal="">
            <i class="fa-solid fa-layer-group"></i><span><?php echo $hc_e($hc_s['tab_all'] ?? 'All Opportunities'); ?></span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="1">
            <i class="fa-solid fa-bullseye"></i><span><?php echo $hc_e($hc_s['tab_acq'] ?? 'Acquisition'); ?></span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="2">
            <i class="fa-regular fa-handshake"></i><span><?php echo $hc_e($hc_s['tab_mrg'] ?? 'Merger'); ?></span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="3">
            <i class="fa-solid fa-chart-column"></i><span><?php echo $hc_e($hc_s['tab_inv'] ?? 'Investment'); ?></span>
          </button>
        </div>

        <div class="amf-search-row">
          <div class="amf-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" class="form-control" name="search" id="search" placeholder="<?php echo $hc_e($hc_s['keyword_placeholder'] ?? 'Keyword, business or industry'); ?>" autocomplete="off">
            <div id="suggestions" class="amf-suggestions-box"></div>
          </div>

          <div class="amf-input-wrap">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" class="form-control" name="location" id="location" placeholder="<?php echo $hc_e($hc_s['location_placeholder'] ?? 'Location (Any)'); ?>" autocomplete="off">
          </div>

          <div class="amf-input-wrap">
            <i class="fa-solid fa-building"></i>
            <select class="form-select"
                    name="categories[]"
                    id="selectedCategory"
                    data-subcategory-target="#selectedSubcategory"
                    data-subcategories-url="<?php echo base_url('get_subcategories'); ?>">
              <option value="">Industry (Any)</option>
              <?php if (!empty($taxlist)): foreach ($taxlist as $getdata): ?>
                <option value="<?php echo (int)$getdata['id']; ?>">
                  <?php echo htmlspecialchars(trim($getdata['category_name']), ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; endif; ?>
            </select>
          </div>

          <div class="amf-input-wrap" id="selectedSubcategoryWrap" style="display:none;">
            <i class="fa-solid fa-layer-group"></i>
            <select class="form-select"
                    name="subcategory"
                    id="selectedSubcategory"
                    data-placeholder="Subcategory (Any)"
                    data-empty-label="No subcategories"
                    data-no-parent-label="Subcategory (Any)"
                    disabled>
              <option value="">Subcategory (Any)</option>
            </select>
          </div>

          <button type="submit" class="amf-btn amf-btn-gold" style="height:48px; padding:0 28px;">
            <i class="fa-solid fa-magnifying-glass"></i> <?php echo $hc_e($hc['search']['button_text'] ?? 'Search'); ?>
          </button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <!-- 3. PLATFORM STATISTICS (Live DB Values) -->
  <?php if (!empty($hc['stats']['enabled'])): $hc_st = $hc['stats']; ?>
  <section class="amf-stats-section">
    <div class="container">
      <div class="amf-stats-grid">
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_opps; ?>"><?php echo number_format($stat_opps); ?></div>
            <div class="amf-stat-label"><?php echo $hc_e($hc_st['label_opps'] ?? 'Business Opportunities'); ?></div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_users; ?>"><?php echo number_format($stat_users); ?></div>
            <div class="amf-stat-label"><?php echo $hc_e($hc_st['label_users'] ?? 'Registered Investors & Users'); ?></div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_deals; ?>"><?php echo number_format($stat_deals); ?></div>
            <div class="amf-stat-label"><?php echo $hc_e($hc_st['label_deals'] ?? 'Active & Closed Deals'); ?></div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_cats; ?>"><?php echo number_format($stat_cats); ?></div>
            <div class="amf-stat-label"><?php echo $hc_e($hc_st['label_cats'] ?? 'Industry Verticals'); ?></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 4. BROWSE OPPORTUNITIES BY INDUSTRY (Moved immediately after stats) -->
  <?php if (!empty($taxlist) && !empty($hc['industries']['enabled'])):
    $hc_ind_sub = str_replace('{count}', (string)(int)$stat_cats, (string)($hc['industries']['subtitle'] ?? 'Explore curated deals across all {count} active industry verticals'));
  ?>
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title"><?php echo $hc_e($hc['industries']['heading'] ?? 'Browse Opportunities by Industry'); ?></h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub"><?php echo $hc_e($hc_ind_sub); ?></p>
      </div>

      <div class="amf-vertical-grid">
        <?php foreach ($taxlist as $cat_item):
          $v_cat_id = (int)$cat_item['id'];
          $v_cnt = isset($this->db) ? (int)$this->db->where('category', $v_cat_id)->where_in('status', array(1, 4))->count_all_results('oppounity') : 0;
          $v_subs = isset($this->db) ? $this->db->select('id, subcategory_name')->where('TRIM(category_name) =', (string)$v_cat_id)->order_by('subcategory_name', 'ASC')->limit(3)->get('subcategory')->result_array() : array();
          $v_icon = amf_vertical_icon($cat_item['category_name']);
        ?>
          <div class="amf-v2-vertical" style="flex-direction:column;align-items:stretch;gap:8px;">
            <a href="<?php echo base_url('Welcome/listingpage/' . $v_cat_id); ?>" style="display:flex;align-items:center;gap:14px;text-decoration:none;color:inherit;">
              <span class="amf-v2-vertical-icon"><i class="fa-solid <?php echo $v_icon; ?>"></i></span>
              <div>
                <div class="amf-v2-vertical-name"><?php echo htmlspecialchars(trim($cat_item['category_name']), ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="amf-v2-vertical-count"><?php echo $v_cnt; ?> <?php echo ($v_cnt === 1) ? 'Opportunity' : 'Opportunities'; ?></div>
              </div>
            </a>
            <?php if (!empty($v_subs)): ?>
              <div style="display:flex;flex-wrap:wrap;gap:6px;padding-left:56px;">
                <?php foreach ($v_subs as $vs): ?>
                  <a href="<?php echo base_url('Welcome/listingpage/' . $v_cat_id . '?subcategory=' . (int)$vs['id']); ?>"
                     style="font-size:11.5px;padding:2px 8px;border-radius:999px;background:#F1F5F9;color:#334155;text-decoration:none;border:1px solid #E2E8F0;">
                    <?php echo htmlspecialchars(trim($vs['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php
    $home_cloud_tags = isset($this->Tag_model) ? $this->Tag_model->get_active_tags_with_counts() : array();
    if (!empty($home_cloud_tags)):
  ?>
  <section class="amf-section" style="padding-top:28px;padding-bottom:28px;background:#F4F6F9;">
    <div class="container">
      <?php $this->load->view('partials/tag_cloud', array(
        'tc_mode'     => 'home',
        'tc_tags'     => $home_cloud_tags,
        'tc_base_url' => base_url('welcome/filterpage'),
        'tc_title'    => 'Explore by Tags',
        'tc_subtitle' => 'Search or click any tag to discover matching proposals across the marketplace.',
      )); ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5A. SECTION A: BUSINESSES FOR SALE (Gold Theme) -->
  <?php if (!empty($hc['deals_acq']['enabled'])): $da = $hc['deals_acq']; ?>
  <section class="amf-section amf-section-white" id="businessesForSale">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-gold"><i class="fa-solid fa-building-columns"></i> <?php echo $hc_e($da['tag'] ?? 'Acquisitions'); ?> &middot; <?php echo count($acq_list); ?> Live</span>
          <h2 class="amf-heading-title"><?php echo $hc_e($da['heading'] ?? 'Businesses for Sale'); ?></h2>
          <p class="amf-heading-sub mb-0"><?php echo $hc_e($da['subtitle'] ?? 'Discover established businesses and acquisition opportunities.'); ?></p>
        </div>
        <a href="<?php echo $hc_e($hc_url($da['view_all_url'] ?? 'Welcome/pagelisting/1', base_url('Welcome/pagelisting/1'))); ?>" class="amf-btn amf-btn-outline-gold">
          <?php echo $hc_e($da['view_all_text'] ?? 'View All'); ?> <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="row g-4">
        <?php if (!empty($acq_list)):
          foreach (array_slice($acq_list, 0, 3) as $i => $opp): ?>
            <div class="col-md-6 col-lg-4 amf-featured-col">
              <?php $this->load->view('partials/opportunity_card', array('opp' => $opp, 'variant' => 'acquisition', 'card_idx' => $i)); ?>
            </div>
        <?php endforeach; endif; ?>
        <?php if (count($acq_list) < 3): ?>
          <div class="col-md-6 col-lg-4">
            <div class="amf-cta-slot" style="background:linear-gradient(145deg,#071B30 0%,#1A2F49 100%);border-color:rgba(216,173,99,0.4);">
              <span class="amf-cat-tag is-gold mb-3" style="width:fit-content;"><?php echo $hc_e($da['promo_tag'] ?? 'For Sellers'); ?></span>
              <h3><?php echo $hc_e($da['promo_heading'] ?? 'Ready to Sell Your Business?'); ?></h3>
              <p><?php echo $hc_e($da['promo_text'] ?? 'Connect confidentially with vetted acquirers looking for established businesses in your sector.'); ?></p>
              <a href="<?php echo $hc_e($hc_url($da['promo_btn_url'] ?? 'sellerpanel', base_url('sellerpanel'))); ?>" class="amf-btn amf-btn-gold" style="width:fit-content;"><?php echo $hc_e($da['promo_btn_text'] ?? 'List Your Business'); ?> <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5B. SECTION B: MERGER OPPORTUNITIES (Teal Theme) -->
  <?php if (!empty($hc['deals_mrg']['enabled'])): $dm = $hc['deals_mrg']; ?>
  <section class="amf-section amf-section-light" id="mergerOpportunities">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-teal"><i class="fa-regular fa-handshake"></i> <?php echo $hc_e($dm['tag'] ?? 'Strategic Mergers'); ?> &middot; <?php echo count($mrg_list); ?> Live</span>
          <h2 class="amf-heading-title"><?php echo $hc_e($dm['heading'] ?? 'Merger Opportunities'); ?></h2>
          <p class="amf-heading-sub mb-0"><?php echo $hc_e($dm['subtitle'] ?? 'Find strategic merger partners and build stronger, scalable businesses.'); ?></p>
        </div>
        <a href="<?php echo $hc_e($hc_url($dm['view_all_url'] ?? 'Welcome/pagelisting/2', base_url('Welcome/pagelisting/2'))); ?>" class="amf-btn-teal-outline">
          <?php echo $hc_e($dm['view_all_text'] ?? 'View All'); ?> <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row g-4">
        <?php if (!empty($mrg_list)):
          foreach (array_slice($mrg_list, 0, 6) as $i => $opp): ?>
            <div class="col-md-6 col-lg-4 amf-featured-col">
              <?php $this->load->view('partials/opportunity_card', array('opp' => $opp, 'variant' => 'merger', 'card_idx' => $i)); ?>
            </div>
        <?php endforeach; else: ?>
          <div class="col-12">
            <div class="amf-empty">
              <i class="fa-regular fa-handshake" style="color:var(--am-teal);"></i>
              <h5><?php echo $hc_e($dm['empty_heading'] ?? 'No Active Merger Proposals'); ?></h5>
              <p class="text-muted mb-3"><?php echo $hc_e($dm['empty_text'] ?? 'Submit your company to connect with strategic merger partners.'); ?></p>
              <a href="<?php echo $hc_e($hc_url($dm['empty_btn_url'] ?? 'sellerpanel', base_url('sellerpanel'))); ?>" class="amf-btn-teal-outline"><?php echo $hc_e($dm['empty_btn_text'] ?? 'Propose a Merger'); ?></a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5C. SECTION C: INVESTMENT OPPORTUNITIES (Blue / Emerald Theme + CTA Slot) -->
  <?php if (!empty($hc['deals_inv']['enabled'])): $di = $hc['deals_inv']; ?>
  <section class="amf-section amf-section-white" id="investmentOpportunities">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-invest"><i class="fa-solid fa-chart-line"></i> <?php echo $hc_e($di['tag'] ?? 'Equity & Growth'); ?> &middot; <?php echo count($inv_list); ?> Live</span>
          <h2 class="amf-heading-title"><?php echo $hc_e($di['heading'] ?? 'Investment Opportunities'); ?></h2>
          <p class="amf-heading-sub mb-0"><?php echo $hc_e($di['subtitle'] ?? 'Explore promising equity and growth capital opportunities across emerging sectors.'); ?></p>
        </div>
        <a href="<?php echo $hc_e($hc_url($di['view_all_url'] ?? 'Welcome/pagelisting/3', base_url('Welcome/pagelisting/3'))); ?>" class="amf-btn-blue-outline">
          <?php echo $hc_e($di['view_all_text'] ?? 'View All'); ?> <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
      </div>

      <div class="row g-4">
        <?php foreach (array_slice($inv_list, 0, 3) as $i => $opp): ?>
          <div class="col-md-6 col-lg-4 amf-featured-col">
            <?php $this->load->view('partials/opportunity_card', array('opp' => $opp, 'variant' => 'investment', 'card_idx' => $i)); ?>
          </div>
        <?php endforeach; ?>
        <?php if (count($inv_list) < 3): ?>
          <div class="col-md-6 <?php echo (count($inv_list) === 1) ? 'col-lg-8' : 'col-lg-4'; ?>">
            <div class="amf-cta-slot">
              <span class="amf-cat-tag is-invest mb-3" style="width:fit-content;background:rgba(21,150,107,0.22);color:#6EE7B7;"><?php echo $hc_e($di['promo_tag'] ?? 'Capital Raising'); ?></span>
              <h3><?php echo $hc_e($di['promo_heading'] ?? 'Have an Investment Opportunity?'); ?></h3>
              <p><?php echo $hc_e($di['promo_text'] ?? 'Connect directly with registered investors and institutional buyers seeking high-potential growth businesses and equity partnerships.'); ?></p>
              <a href="<?php echo $hc_e($hc_url($di['promo_btn_url'] ?? 'sellerpanel', base_url('sellerpanel'))); ?>" class="amf-btn amf-btn-gold" style="width:fit-content;">
                <?php echo $hc_e($di['promo_btn_text'] ?? 'List Your Investment Opportunity'); ?> <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 6. HOW ACQUIMERGE WORKS -->
  <?php if (!empty($hc['how_it_works']['enabled'])): $hiw = $hc['how_it_works']; ?>
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title"><?php echo $hc_e($hiw['heading'] ?? 'How AcquiMerge Works'); ?></h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub"><?php echo $hc_e($hiw['subtitle'] ?? 'A structured four-step workflow designed for confidentiality and clarity'); ?></p>
      </div>

      <div class="amf-timeline">
        <?php foreach (($hiw['steps'] ?? array()) as $si => $step): ?>
          <div class="amf-step">
            <div class="amf-step-num"><?php echo ($si + 1); ?></div>
            <div>
              <h5><?php echo $hc_e($step['title'] ?? ''); ?></h5>
              <p><?php echo $hc_e($step['description'] ?? ''); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 7. WHY CHOOSE ACQUIMERGE -->
  <?php if (!empty($hc['why_choose']['enabled'])): $wc = $hc['why_choose']; ?>
  <section class="amf-section amf-section-white">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title"><?php echo $hc_e($wc['heading'] ?? 'Why Choose AcquiMerge'); ?></h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub"><?php echo $hc_e($wc['subtitle'] ?? 'Built for serious business owners, corporate buyers, and investors'); ?></p>
      </div>

      <div class="row g-4">
        <?php foreach (($wc['items'] ?? array()) as $witem): ?>
          <div class="col-md-6 col-lg-3">
            <div class="amf-why-card">
              <div class="amf-why-icon"><i class="<?php echo $hc_e($hc_icon($witem['icon'] ?? 'fa-solid fa-star')); ?>"></i></div>
              <h5><?php echo $hc_e($witem['title'] ?? ''); ?></h5>
              <p class="text-muted mb-0 small"><?php echo $hc_e($witem['description'] ?? ''); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 8. HOW WE VERIFY (Trust Band) -->
  <?php if (!empty($hc['trust_band']['enabled'])):
    $tb = $hc['trust_band'];
    $tb_bg = $hc_color($tb['bg_color'] ?? '');
  ?>
  <section class="amf-trust-band"<?php echo $tb_bg !== '' ? ' style="background:' . $hc_e($tb_bg) . ';"' : ''; ?>>
    <div class="container">
      <div class="amf-heading-center mb-4">
        <?php if (!empty($tb['eyebrow'])): ?>
          <span class="amf-hero-eyebrow mb-2"><?php echo $hc_e($tb['eyebrow']); ?></span>
        <?php endif; ?>
        <h2 class="amf-heading-title"><?php echo $hc_e($tb['heading'] ?? 'A More Trusted Way to Discover Opportunities'); ?></h2>
        <p class="mb-0" style="color:rgba(255,255,255,0.74);"><?php echo $hc_e($tb['subtitle'] ?? 'Every listing and account moves through structured administrative checks.'); ?></p>
      </div>
      <div class="row g-3">
        <?php foreach (($tb['items'] ?? array()) as $titem): ?>
          <div class="col-md-6 col-lg-3">
            <div class="amf-trust-item">
              <i class="<?php echo $hc_e($hc_icon($titem['icon'] ?? 'fa-solid fa-lock')); ?>"></i>
              <h6><?php echo $hc_e($titem['title'] ?? ''); ?></h6>
              <p><?php echo $hc_e($titem['description'] ?? ''); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 9. REDESIGNED REFERRAL BANNER -->
  <?php if (!empty($hc['referral']['enabled'])):
    $rf = $hc['referral'];
    $rf_bg = $hc_color($rf['bg_color'] ?? '');
    $rf_img = (!empty($rf['banner_image']) && function_exists('am_sc_media_url')) ? am_sc_media_url($rf['banner_image']) : '';
    $rf_desc = function_exists('am_sc_sanitize_richtext')
      ? am_sc_sanitize_richtext($rf['description'] ?? '')
      : $hc_e($rf['description'] ?? '');
  ?>
  <section class="amf-section amf-section-white">
    <div class="container">
      <div class="amf-cta-banner"<?php echo $rf_bg !== '' ? ' style="background:' . $hc_e($rf_bg) . ';"' : ''; ?>>
        <div>
          <?php if (!empty($rf['eyebrow'])): ?>
            <span class="amf-hero-eyebrow mb-2"><?php echo $hc_e($rf['eyebrow']); ?></span>
          <?php endif; ?>
          <h2><?php echo $hc_e($rf['heading'] ?? 'Build Your Income With AcquiMerge'); ?></h2>
          <p><?php echo $rf_desc; ?></p>
          <?php if (!empty($rf['btn_text'])): ?>
            <a href="<?php echo $hc_e($hc_url($rf['btn_url'] ?? 'contactus', base_url('contactus'))); ?>" class="amf-btn amf-btn-gold"><?php echo $hc_e($rf['btn_text']); ?> <i class="fa-solid fa-arrow-right"></i></a>
          <?php endif; ?>
        </div>
        <div class="d-none d-md-flex align-items-center justify-content-center" style="width:180px;height:150px;border-radius:14px;background:rgba(216,173,99,0.1);border:1px solid rgba(216,173,99,0.35);flex-shrink:0;overflow:hidden;">
          <?php if ($rf_img !== ''): ?>
            <img src="<?php echo $hc_e($rf_img); ?>" alt="<?php echo $hc_e($rf['heading'] ?? 'Partner Referral'); ?>" style="width:100%;height:100%;object-fit:cover;">
          <?php else: ?>
            <svg viewBox="0 0 64 64" width="84" height="84" fill="none" stroke="#D8AD63" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 52h40"/>
              <path d="M18 44v-10M30 44V24M42 44V16"/>
              <polyline points="14 26 28 16 36 22 50 10"/>
              <polyline points="42 10 50 10 50 18"/>
            </svg>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 10. ADVISORY & PARTNER NETWORK -->
  <?php if (!empty($hc['partner_network']['enabled'])): $pn = $hc['partner_network']; ?>
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title"><?php echo $hc_e($pn['heading'] ?? 'Advisory & Partner Network'); ?></h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub"><?php echo $hc_e($pn['subtitle'] ?? 'Connecting business leaders, advisors, and investment stakeholders across India'); ?></p>
      </div>
      <div class="row g-4 text-center">
        <?php foreach (($pn['items'] ?? array()) as $pitem):
          $pcol = !empty($pitem['color']) && preg_match('/^(#[0-9a-fA-F]{3,6}|var\(--[a-z0-9\-]+\))$/', $pitem['color']) ? $pitem['color'] : 'var(--am-gold-dark)';
        ?>
          <div class="col-md-4">
            <div class="amf-why-card py-4">
              <i class="<?php echo $hc_e($hc_icon($pitem['icon'] ?? 'fa-solid fa-briefcase')); ?> fa-2x mb-3" style="color:<?php echo $hc_e($pcol); ?>;"></i>
              <h6><?php echo $hc_e($pitem['title'] ?? ''); ?></h6>
              <p class="small text-muted mb-0"><?php echo $hc_e($pitem['description'] ?? ''); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 11. FAQ SECTION (Accordion) -->
  <?php if (!empty($hc['faqs']['enabled']) && !empty($hc['faqs']['items'])): $fq_sec = $hc['faqs']; ?>
  <section class="amf-section amf-section-white">
    <div class="container" style="max-width:920px;">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title"><?php echo $hc_e($fq_sec['heading'] ?? 'Frequently Asked Questions'); ?></h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub"><?php echo $hc_e($fq_sec['subtitle'] ?? 'Clear answers on listing, verification, and closing deals on AcquiMerge'); ?></p>
      </div>

      <div class="accordion amf-faq" id="amfFaqAccordion">
        <?php foreach ($fq_sec['items'] as $idx => $faq):
          $open = ($idx === 0);
        ?>
          <div class="accordion-item">
            <h3 class="accordion-header" id="faqH<?php echo $idx; ?>">
              <button class="accordion-button <?php echo $open ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqC<?php echo $idx; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faqC<?php echo $idx; ?>">
                <?php echo $hc_e($faq['q'] ?? ''); ?>
              </button>
            </h3>
            <div id="faqC<?php echo $idx; ?>" class="accordion-collapse collapse <?php echo $open ? 'show' : ''; ?>" aria-labelledby="faqH<?php echo $idx; ?>" data-bs-parent="#amfFaqAccordion">
              <div class="accordion-body"><?php echo $hc_e($faq['a'] ?? ''); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <?php include('footer.php'); ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url('home/assets/js/acquimer-category-cascade.js'); ?>?v=1.0"></script>
  <script>
    (function () {
      // Show compact subcategory selector on home search only when selected industry has subcategories
      var catSel = document.getElementById('selectedCategory');
      var subSel = document.getElementById('selectedSubcategory');
      var subWrap = document.getElementById('selectedSubcategoryWrap');
      if (catSel && subSel && subWrap && window.AcquiMergeCascade) {
        catSel.addEventListener('change', function () {
          if (!catSel.value) {
            subWrap.style.display = 'none';
            return;
          }
          window.AcquiMergeCascade.load(catSel, subSel, '', {
            onLoaded: function (items, hasErr) {
              subWrap.style.display = (!hasErr && items && items.length > 0) ? '' : 'none';
            }
          });
        });
      }

      // Search type tabs — default is All Opportunities (empty deal_type)
      document.querySelectorAll('.amf-search-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
          document.querySelectorAll('.amf-search-tab').forEach(function (t) { t.classList.remove('is-active'); });
          tab.classList.add('is-active');
          document.getElementById('deal_type').value = tab.getAttribute('data-deal') || '';
        });
      });
    })();

    // Live keyword autocomplete
    $(document).ready(function () {
      $("#search").on("keyup", function () {
        var keyword = $(this).val().trim();
        if (keyword.length > 1) {
          $.ajax({
            url: "<?php echo base_url('welcome/search_suggestions'); ?>",
            method: "GET",
            data: { keyword: keyword },
            success: function (response) {
              try {
                var data = typeof response === 'string' ? JSON.parse(response) : response;
                var box = $("#suggestions").empty();
                if (data && data.length > 0) {
                  $.each(data, function (_, item) {
                    var title = $('<div>').text(item.opportunity_title || '').html();
                    var desc = $('<div>').text((item.opportunity_description || '').substring(0, 60)).html();
                    box.append('<div class="amf-suggest-item"><strong>' + title + '</strong><br><small class="text-muted">' + desc + '</small></div>');
                  });
                  box.show();
                } else {
                  box.hide();
                }
              } catch (e) {
                $("#suggestions").hide();
              }
            }
          });
        } else {
          $("#suggestions").hide();
        }
      });

      $(document).on("click", ".amf-suggest-item", function () {
        $("#search").val($(this).find("strong").text());
        $("#suggestions").hide();
        $("#proposalForm").submit();
      });

      $(document).on("click", function (e) {
        if (!$(e.target).closest("#search, #suggestions").length) {
          $("#suggestions").hide();
        }
      });
    });
  </script>
</body>
</html>
