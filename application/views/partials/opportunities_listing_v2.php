<?php
/**
 * Shared Opportunities Listing V2 Template
 * Works for pagelisting (1=Acq, 2=Merger, 3=Invest), listingpage (industry), and filterpage (search).
 */
$ci_l =& get_instance();
$seg1_l = strtolower((string)$ci_l->uri->segment(1));
$seg2_l = strtolower((string)$ci_l->uri->segment(2));
$seg3_l = (string)$ci_l->uri->segment(3);

$mode = $listing_mode ?? 'type'; // 'type' | 'industry' | 'search'
$raw_rows = $taxlist1 ?? array();
$sel_cat_ids = !empty($selected_category_ids) && is_array($selected_category_ids) ? array_map('intval', $selected_category_ids) : array();
$sel_sub_ids = !empty($selected_subcategory_ids) && is_array($selected_subcategory_ids) ? array_map('intval', $selected_subcategory_ids) : array();
$sel_sub_single = !empty($selected_subcategory_id) ? (int)$selected_subcategory_id : (count($sel_sub_ids) === 1 ? $sel_sub_ids[0] : 0);
$avail_subs = !empty($available_subcategories) ? $available_subcategories : (!empty($subcategories) ? $subcategories : array());
$active_cat_id = !empty($active_category['id']) ? (int)$active_category['id'] : (count($sel_cat_ids) === 1 ? $sel_cat_ids[0] : 0);
$sort_by = !empty($sort_by) && in_array($sort_by, array('newest', 'oldest', 'price_asc', 'price_desc'), true) ? $sort_by : 'newest';
$cur_ads_posted = trim((string)$this->input->get('ads_posted'));

// Detect variant & page metadata
$variant = 'acquisition';
$page_heading = 'Acquisition Opportunities';
$page_desc = 'Discover established businesses and verified acquisition targets across India.';
$crumb_label = 'Acquisition';
$price_filter_lbl = 'Asking Price (INR)';
$cta_title = 'Have a Business to Sell?';
$cta_desc = 'List your company confidentially and connect with serious, verified acquirers.';
$cta_btn = 'List Your Business';

if ($mode === 'type') {
  $cname = strtolower((string)($category_name ?? ''));
  if ($seg3_l === '2' || strpos($cname, 'merger') !== false) {
    $variant = 'merger';
    $page_heading = 'Merger Opportunities';
    $page_desc = 'Find strategic merger partners to accelerate market reach, capabilities, and scale.';
    $crumb_label = 'Merger';
    $price_filter_lbl = 'Deal Value / Turnover (INR)';
    $cta_title = 'Looking for a Strategic Merger Partner?';
    $cta_desc = 'Present your business to compatible companies seeking synergies and joint growth.';
    $cta_btn = 'Propose a Merger';
  } elseif ($seg3_l === '3' || strpos($cname, 'equity') !== false || strpos($cname, 'invest') !== false) {
    $variant = 'investment';
    $page_heading = 'Investment Opportunities';
    $page_desc = 'Explore high-potential equity offerings and growth capital proposals across industries.';
    $crumb_label = 'Investment';
    $price_filter_lbl = 'Funding Required (INR)';
    $cta_title = 'Have an Investment Opportunity?';
    $cta_desc = 'Connect directly with registered investors seeking promising equity partnerships.';
    $cta_btn = 'List Your Investment Opportunity';
  }
} elseif ($mode === 'industry') {
  $ind_name = 'Industry';
  if (!empty($raw_rows[0]['category'])) {
    $ind_row = $this->Common_model->getSingleRecordById('category', array('id' => $raw_rows[0]['category']));
    if (!empty($ind_row['category_name'])) $ind_name = $ind_row['category_name'];
  } elseif (!empty($seg3_l)) {
    $ind_row = $this->Common_model->getSingleRecordById('category', array('id' => (int)$seg3_l));
    if (!empty($ind_row['category_name'])) $ind_name = $ind_row['category_name'];
  }
  $page_heading = $ind_name . ' Opportunities';
  $page_desc = 'Browse active acquisitions, mergers, and investment opportunities in ' . $ind_name . '.';
  $crumb_label = $ind_name;
} elseif ($mode === 'search') {
  $page_heading = 'Search Results';
  $page_desc = 'Filtered marketplace opportunities matching your criteria.';
  $crumb_label = 'Search Results';
}

// Remove obvious garbage test title rows from display
$rows = array_values(array_filter($raw_rows, function ($o) {
  $t = strtolower(trim((string)($o['opportunity_title'] ?? '')));
  return ($t !== 'testing test' && $t !== '');
}));

// Pagination (preserves all existing query params including subcategory filters & sort)
$total_rows = count($rows);
$per_page = 12;
$total_pages = max(1, (int)ceil($total_rows / $per_page));
$current_page = max(1, min($total_pages, (int)$this->input->get('page')));
$offset = ($current_page - 1) * $per_page;
$paged_rows = array_slice($rows, $offset, $per_page);
$base_query = $this->input->get() ?: array();
if (!function_exists('amf_build_listing_url')) {
  function amf_build_listing_url($base_url_str, $params, $overrides = array()) {
    $merged = array_merge($params, $overrides);
    $qs = http_build_query($merged);
    return $base_url_str . ($qs !== '' ? '?' . $qs : '');
  }
}

// Real counts for tabs & summary strip
$cnt_acq = 0; $cnt_mrg = 0; $cnt_inv = 0; $cnt_all = 0;
if (isset($this->db)) {
  $cnt_acq = (int)$this->db->where('oppounity_category', 1)->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity');
  $cnt_mrg = (int)$this->db->where('oppounity_category', 2)->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity');
  $cnt_inv = (int)$this->db->where('oppounity_category', 3)->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity');
  $cnt_all = $cnt_acq + $cnt_mrg + $cnt_inv;
}

$loc_set = array();
$ind_set = array();
$recent_cnt = 0;
$thirty_ago = strtotime('-30 days');
foreach ($rows as $r) {
  if (!empty($r['location'])) $loc_set[strtolower(trim($r['location']))] = true;
  if (!empty($r['category'])) $ind_set[(int)$r['category']] = true;
  if (!empty($r['created_date']) && strtotime($r['created_date']) >= $thirty_ago) $recent_cnt++;
}

$hero_cls = ($variant === 'merger') ? 'is-merger' : (($variant === 'investment') ? 'is-investment' : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_heading, ENT_QUOTES, 'UTF-8'); ?> &mdash; AcquiMerge&reg;</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>">
</head>
<body>
<?php include(APPPATH . 'views/navbar.php'); ?>

<!-- Contextual Navy Page Header -->
<div class="amf-list-hero <?php echo $hero_cls; ?>">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('index'); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('Welcome/pagelisting/1'); ?>">Opportunities</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($crumb_label, ENT_QUOTES, 'UTF-8'); ?></li>
      </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
      <div>
        <h1><?php echo htmlspecialchars($page_heading, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p><?php echo htmlspecialchars($page_desc, ENT_QUOTES, 'UTF-8'); ?></p>
      </div>
      <div class="amf-chip <?php echo ($variant === 'merger') ? 'amf-chip-teal' : (($variant === 'investment') ? 'amf-chip-blue' : 'amf-chip-gold'); ?>" style="font-size:12px;padding:7px 14px;">
        <?php echo count($rows); ?> Live <?php echo (count($rows) === 1) ? 'Proposal' : 'Proposals'; ?>
      </div>
    </div>
  </div>
</div>

<!-- Opportunity Type Navigation Tabs -->
<div class="amf-type-tabs-wrap">
  <div class="container">
    <div class="amf-type-tabs">
      <a href="<?php echo base_url('welcome/filterpage1'); ?>" class="amf-type-tab <?php echo ($mode === 'search' || $mode === 'industry') ? 'is-active' : ''; ?>">
        <i class="fa-solid fa-layer-group"></i> All Opportunities <span class="amf-tab-count"><?php echo $cnt_all; ?></span>
      </a>
      <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="amf-type-tab <?php echo ($mode === 'type' && $variant === 'acquisition') ? 'is-active' : ''; ?>">
        <i class="fa-solid fa-building-columns"></i> Acquisition <span class="amf-tab-count"><?php echo $cnt_acq; ?></span>
      </a>
      <a href="<?php echo base_url('Welcome/pagelisting/2'); ?>" class="amf-type-tab is-merger <?php echo ($mode === 'type' && $variant === 'merger') ? 'is-active' : ''; ?>">
        <i class="fa-regular fa-handshake"></i> Merger <span class="amf-tab-count"><?php echo $cnt_mrg; ?></span>
      </a>
      <a href="<?php echo base_url('Welcome/pagelisting/3'); ?>" class="amf-type-tab is-investment <?php echo ($mode === 'type' && $variant === 'investment') ? 'is-active' : ''; ?>">
        <i class="fa-solid fa-chart-line"></i> Investment <span class="amf-tab-count"><?php echo $cnt_inv; ?></span>
      </a>
    </div>
  </div>
</div>

<div class="container pb-5">
  <!-- Compact Real-Data Summary Strip -->
  <div class="amf-list-summary">
    <div class="amf-sum-tile">
      <i class="fa-solid fa-briefcase"></i>
      <div><div class="amf-sum-val"><?php echo count($rows); ?></div><div class="amf-sum-lbl">Available Proposals</div></div>
    </div>
    <div class="amf-sum-tile">
      <i class="fa-solid fa-industry"></i>
      <div><div class="amf-sum-val"><?php echo count($ind_set); ?></div><div class="amf-sum-lbl">Industries Represented</div></div>
    </div>
    <div class="amf-sum-tile">
      <i class="fa-solid fa-location-dot"></i>
      <div><div class="amf-sum-val"><?php echo max(count($loc_set), count($rows) > 0 ? 1 : 0); ?></div><div class="amf-sum-lbl">Locations</div></div>
    </div>
    <div class="amf-sum-tile">
      <i class="fa-regular fa-clock"></i>
      <div><div class="amf-sum-val"><?php echo $recent_cnt; ?></div><div class="amf-sum-lbl">Added Last 30 Days</div></div>
    </div>
  </div>

  <?php if ($mode === 'industry' && $active_cat_id > 0 && !empty($avail_subs)): ?>
    <div class="mb-4 d-flex flex-wrap align-items-center gap-2" aria-label="Filter by Subcategory">
      <span class="small fw-semibold text-muted me-1"><i class="fa-solid fa-layer-group me-1"></i>Subcategories:</span>
      <a href="<?php echo base_url('Welcome/listingpage/' . $active_cat_id); ?>"
         class="amf-chip <?php echo ($sel_sub_single === 0) ? 'amf-chip-gold' : ''; ?>"
         style="<?php echo ($sel_sub_single !== 0) ? 'background:#fff;border:1px solid #cbd5e1;color:#334155;' : ''; ?>text-decoration:none;">
        All
      </a>
      <?php foreach ($avail_subs as $sub_chip):
        $sc_id = (int)$sub_chip['id'];
        $sc_cnt = isset($this->db) ? (int)$this->db->where('category', $active_cat_id)->where('subcategory_id', $sc_id)->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity') : 0;
        $sc_active = ($sel_sub_single === $sc_id);
      ?>
        <a href="<?php echo base_url('Welcome/listingpage/' . $active_cat_id . '?subcategory=' . $sc_id); ?>"
           class="amf-chip <?php echo $sc_active ? 'amf-chip-gold' : ''; ?>"
           style="<?php echo !$sc_active ? 'background:#fff;border:1px solid #cbd5e1;color:#334155;' : ''; ?>text-decoration:none;">
          <?php echo htmlspecialchars(trim($sub_chip['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?>
          <span style="opacity:0.75;margin-left:4px;">(<?php echo $sc_cnt; ?>)</span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Mobile Filter Drawer Trigger -->
  <div class="d-lg-none mb-3">
    <button class="amf-btn amf-btn-navy w-100" type="button" data-bs-toggle="offcanvas" data-bs-target="#amfMobileFilters">
      <i class="fa-solid fa-sliders"></i> Filter Opportunities
    </button>
  </div>

  <div class="row g-4">
    <!-- Desktop Sticky Filter Sidebar -->
    <aside class="col-lg-3 d-none d-lg-block">
      <div class="amf-filter-sticky">
        <div class="amf-filter-card" id="amfDesktopFilterBody">
          <h5>
            <span><i class="fa-solid fa-sliders me-2" style="color:var(--am-gold-dark);"></i>Filters</span>
            <a href="<?php echo current_url(); ?>" style="font-family:var(--am-font-sans);font-size:12px;font-weight:600;color:var(--am-muted);">Clear All</a>
          </h5>

          <div class="amf-filter-sec">
            <label class="amf-filter-sec-lbl" for="fSearch">Keyword</label>
            <input type="text" id="fSearch" name="search" class="form-control" placeholder="Search title or sector..." value="<?php echo htmlspecialchars((string)$this->input->get('search'), ENT_QUOTES, 'UTF-8'); ?>">
          </div>

          <div class="amf-filter-sec">
            <label class="amf-filter-sec-lbl">Industry / Vertical</label>
            <div style="max-height:210px;overflow-y:auto;padding-right:4px;">
              <?php if (!empty($taxlist)): foreach ($taxlist as $cat_opt):
                $c_id = (int)$cat_opt['id'];
                $c_cnt = isset($this->db) ? (int)$this->db->where('category', $c_id)->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity') : 0;
                $c_checked = in_array($c_id, $sel_cat_ids, true) ? 'checked' : '';
              ?>
                <label class="amf-cat-check">
                  <span><input type="checkbox" name="categories[]" value="<?php echo $c_id; ?>" <?php echo $c_checked; ?>> <?php echo htmlspecialchars(trim($cat_opt['category_name']), ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="badge"><?php echo $c_cnt; ?></span>
                </label>
              <?php endforeach; endif; ?>
            </div>
          </div>

          <div class="amf-filter-sec" id="amfSubcategoryFilterSec">
            <label class="amf-filter-sec-lbl">Subcategory</label>
            <div id="amfSubcategoryFilterList" style="max-height:190px;overflow-y:auto;padding-right:4px;">
              <?php if (!empty($avail_subs)): foreach ($avail_subs as $sub_opt):
                $s_id = (int)$sub_opt['id'];
                if (isset($sub_opt['listing_count'])) {
                  $s_cnt = (int)$sub_opt['listing_count'];
                } elseif (isset($this->db)) {
                  $this->db->where('subcategory_id', $s_id)->where('payment', 1)->where_in('status', array(1, 4));
                  if (!empty($sel_cat_ids)) {
                    $this->db->where_in('category', $sel_cat_ids);
                  }
                  $s_cnt = (int)$this->db->count_all_results('oppounity');
                } else {
                  $s_cnt = 0;
                }
                $s_checked = in_array($s_id, $sel_sub_ids, true) ? 'checked' : '';
              ?>
                <label class="amf-cat-check">
                  <span><input type="checkbox" name="subcategories[]" value="<?php echo $s_id; ?>" <?php echo $s_checked; ?>> <?php echo htmlspecialchars(trim($sub_opt['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="badge"><?php echo $s_cnt; ?></span>
                </label>
              <?php endforeach; else: ?>
                <div class="small text-muted py-1">No subcategories available.</div>
              <?php endif; ?>
            </div>
          </div>

          <div class="amf-filter-sec">
            <label class="amf-filter-sec-lbl"><?php echo $price_filter_lbl; ?></label>
            <div class="row g-2">
              <div class="col-6"><input type="number" min="0" name="min_price" class="form-control form-control-sm" placeholder="Min" value="<?php echo htmlspecialchars((string)$this->input->get('min_price'), ENT_QUOTES, 'UTF-8'); ?>"></div>
              <div class="col-6"><input type="number" min="0" name="max_price" class="form-control form-control-sm" placeholder="Max" value="<?php echo htmlspecialchars((string)$this->input->get('max_price'), ENT_QUOTES, 'UTF-8'); ?>"></div>
            </div>
          </div>

          <div class="amf-filter-sec">
            <label class="amf-filter-sec-lbl" for="fPosted">Posted Date</label>
            <select id="fPosted" name="ads_posted" class="form-select form-select-sm">
              <option value="" <?php echo ($cur_ads_posted === '') ? 'selected' : ''; ?>>Anytime</option>
              <option value="today" <?php echo ($cur_ads_posted === 'today') ? 'selected' : ''; ?>>Today</option>
              <option value="24h" <?php echo ($cur_ads_posted === '24h') ? 'selected' : ''; ?>>Within 24 hours</option>
              <option value="7d" <?php echo ($cur_ads_posted === '7d') ? 'selected' : ''; ?>>Within 7 days</option>
              <option value="15d" <?php echo ($cur_ads_posted === '15d') ? 'selected' : ''; ?>>Within 15 days</option>
              <option value="30d" <?php echo ($cur_ads_posted === '30d') ? 'selected' : ''; ?>>Within 30 days</option>
            </select>
          </div>

          <button type="button" class="amf-btn amf-btn-gold w-100" onclick="amfApplyFilters()">
            <i class="fa-solid fa-filter"></i> Apply Filters
          </button>
        </div>
      </div>
    </aside>

    <!-- Results Column -->
    <div class="col-lg-9">
      <!-- Results Toolbar -->
      <div class="amf-toolbar">
        <div class="small fw-semibold" style="color:var(--am-text);">
          <?php if ($total_rows > 0): ?>
            Showing <?php echo ($offset + 1); ?>&ndash;<?php echo min($offset + count($paged_rows), $total_rows); ?> of <?php echo $total_rows; ?> Proposals
          <?php else: ?>
            0 Proposals Found
          <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <select id="amfSortSelect" class="form-select form-select-sm" style="width:auto;min-width:170px;">
            <option value="newest" <?php echo ($sort_by === 'newest') ? 'selected' : ''; ?>>Sort: Newest First</option>
            <option value="oldest" <?php echo ($sort_by === 'oldest') ? 'selected' : ''; ?>>Sort: Oldest First</option>
            <option value="price_asc" <?php echo ($sort_by === 'price_asc') ? 'selected' : ''; ?>>Price: Low to High</option>
            <option value="price_desc" <?php echo ($sort_by === 'price_desc') ? 'selected' : ''; ?>>Price: High to Low</option>
          </select>
          <div class="amf-view-toggle" role="group" aria-label="View Layout">
            <button type="button" class="amf-view-btn is-active" id="viewGridBtn" title="Grid View"><i class="fa-solid fa-grip"></i></button>
            <button type="button" class="amf-view-btn" id="viewListBtn" title="List View"><i class="fa-solid fa-list"></i></button>
          </div>
        </div>
      </div>

      <!-- Cards Grid -->
      <div class="row g-4" id="amfResultsGrid">
        <?php if (!empty($paged_rows)):
          foreach ($paged_rows as $i => $opp):
            $row_var = $variant;
            if ($mode !== 'type') {
              $oc = (int)($opp['oppounity_category'] ?? 1);
              $row_var = ($oc === 2) ? 'merger' : (($oc === 3) ? 'investment' : 'acquisition');
            }
            $price_num = (float)preg_replace('/[^0-9.]/', '', (string)($opp['opportunity_offer_price'] ?? '0'));
        ?>
          <div class="col-md-6 col-xl-4 amf-list-col" data-id="<?php echo (int)$opp['id']; ?>" data-price="<?php echo $price_num; ?>">
            <?php $this->load->view('partials/opportunity_card', array('opp' => $opp, 'variant' => $row_var, 'card_idx' => $i)); ?>
          </div>
        <?php endforeach; ?>

          <?php if ($total_rows < 3): ?>
            <div class="col-md-6 col-xl-4">
              <div class="amf-cta-slot">
                <span class="amf-cat-tag is-gold mb-3" style="width:fit-content;">For Owners</span>
                <h3 style="font-size:22px;"><?php echo $cta_title; ?></h3>
                <p style="font-size:13.5px;"><?php echo $cta_desc; ?></p>
                <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-btn amf-btn-gold" style="width:fit-content;padding:9px 18px;font-size:13px;">
                  <?php echo $cta_btn; ?> <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          <?php endif; ?>
        <?php else: ?>
          <div class="col-12">
            <div class="amf-empty">
              <i class="fa-solid fa-magnifying-glass"></i>
              <h5>No Matching Proposals Found</h5>
              <p class="text-muted mb-3">Try broadening your filters or check another opportunity category.</p>
              <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="amf-btn amf-btn-gold">Clear Filters</a>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <?php if ($total_pages > 1): ?>
        <nav class="mt-4 d-flex justify-content-center" aria-label="Listing pagination">
          <ul class="pagination">
            <li class="page-item <?php echo ($current_page <= 1) ? 'disabled' : ''; ?>">
              <a class="page-link" href="<?php echo htmlspecialchars(amf_build_listing_url(current_url(), $base_query, array('page' => max(1, $current_page - 1))), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Previous">&laquo;</a>
            </li>
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
              <li class="page-item <?php echo ($p === $current_page) ? 'active' : ''; ?>">
                <a class="page-link" href="<?php echo htmlspecialchars(amf_build_listing_url(current_url(), $base_query, array('page' => $p)), ENT_QUOTES, 'UTF-8'); ?>"><?php echo $p; ?></a>
              </li>
            <?php endfor; ?>
            <li class="page-item <?php echo ($current_page >= $total_pages) ? 'disabled' : ''; ?>">
              <a class="page-link" href="<?php echo htmlspecialchars(amf_build_listing_url(current_url(), $base_query, array('page' => min($total_pages, $current_page + 1))), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Next">&raquo;</a>
            </li>
          </ul>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Mobile Filter Offcanvas Drawer -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="amfMobileFilters" aria-labelledby="amfMobileFiltersLabel">
  <div class="offcanvas-header" style="background:var(--am-navy);color:#fff;">
    <h5 class="offcanvas-title" id="amfMobileFiltersLabel" style="color:#fff;font-family:var(--am-font-serif);">Filter Opportunities</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body" id="amfMobileFilterTarget"></div>
</div>

<?php include(APPPATH . 'views/footer.php'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
function amfApplyFilters(rootEl) {
  var scope = rootEl || document.getElementById('amfDesktopFilterBody');
  var params = new URLSearchParams();
  var searchEl = scope.querySelector('input[name="search"]');
  if (searchEl && searchEl.value.trim()) params.append('search', searchEl.value.trim());

  scope.querySelectorAll('input[name="categories[]"]:checked').forEach(function (cb) {
    params.append('categories[]', cb.value);
  });

  scope.querySelectorAll('input[name="subcategories[]"]:checked').forEach(function (cb) {
    params.append('subcategories[]', cb.value);
  });

  var minP = scope.querySelector('input[name="min_price"]');
  var maxP = scope.querySelector('input[name="max_price"]');
  if (minP && minP.value) params.append('min_price', minP.value);
  if (maxP && maxP.value) params.append('max_price', maxP.value);

  var posted = scope.querySelector('select[name="ads_posted"]');
  if (posted && posted.value) params.append('ads_posted', posted.value);

  var sortSel = document.getElementById('amfSortSelect');
  if (sortSel && sortSel.value && sortSel.value !== 'newest') {
    params.append('sort', sortSel.value);
  }

  window.location.href = "<?php echo base_url('welcome/filterpage'); ?>?" + params.toString();
}

function amfRefreshFilterSubcategories(scope) {
  var subSec = scope.querySelector('#amfSubcategoryFilterSec');
  var subList = scope.querySelector('#amfSubcategoryFilterList');
  if (!subSec || !subList) return;

  var previouslyChecked = {};
  scope.querySelectorAll('input[name="subcategories[]"]:checked').forEach(function (cb) {
    previouslyChecked[String(cb.value)] = true;
  });

  var checkedCats = Array.prototype.slice.call(scope.querySelectorAll('input[name="categories[]"]:checked')).map(function (c) { return c.value; });
  var endpoint = '<?php echo base_url("get_subcategories"); ?>';
  if (checkedCats.length > 0) {
    endpoint += '?category_ids=' + encodeURIComponent(checkedCats.join(','));
  }

  fetch(endpoint, {
    headers: { 'Accept': 'application/json' }
  })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      subSec.style.display = '';
      subList.innerHTML = '';
      if (!data || Number(data.status) !== 1 || !Array.isArray(data.subcategories) || data.subcategories.length === 0) {
        var emptyMsg = document.createElement('div');
        emptyMsg.className = 'small text-muted py-1';
        emptyMsg.textContent = 'No subcategories available.';
        subList.appendChild(emptyMsg);
        return;
      }
      data.subcategories.forEach(function (s) {
        var lbl = document.createElement('label');
        lbl.className = 'amf-cat-check';
        var span = document.createElement('span');
        var cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.name = 'subcategories[]';
        cb.value = String(s.id);
        if (previouslyChecked[String(s.id)]) {
          cb.checked = true;
        }
        span.appendChild(cb);
        span.appendChild(document.createTextNode(' ' + (s.subcategory_name || '')));
        var badge = document.createElement('span');
        badge.className = 'badge';
        badge.textContent = String(typeof s.listing_count !== 'undefined' ? s.listing_count : 0);
        lbl.appendChild(span);
        lbl.appendChild(badge);
        subList.appendChild(lbl);
      });
    })
    .catch(function () {
      subSec.style.display = '';
      subList.innerHTML = '<div class="small text-muted py-1">Unable to load subcategories.</div>';
    });
}

document.addEventListener('DOMContentLoaded', function () {
  var desktopScope = document.getElementById('amfDesktopFilterBody');
  if (desktopScope) {
    desktopScope.addEventListener('change', function (e) {
      if (e.target && e.target.name === 'categories[]') {
        amfRefreshFilterSubcategories(desktopScope);
      }
    });
  }

  // Clone filter card into mobile offcanvas safely on open
  var offEl = document.getElementById('amfMobileFilters');
  if (offEl) {
    offEl.addEventListener('show.bs.offcanvas', function () {
      var target = document.getElementById('amfMobileFilterTarget');
      var src = document.getElementById('amfDesktopFilterBody');
      if (target && src && !target.innerHTML.trim()) {
        target.innerHTML = src.innerHTML;
        var applyBtn = target.querySelector('button[onclick]');
        if (applyBtn) {
          applyBtn.removeAttribute('onclick');
          applyBtn.addEventListener('click', function () { amfApplyFilters(target); });
        }
        target.addEventListener('change', function (e) {
          if (e.target && e.target.name === 'categories[]') {
            amfRefreshFilterSubcategories(target);
          }
        });
      }
    });
  }

  // Server-side sort preserving all active filters (subcategory, categories, search, price, date)
  var sortSel = document.getElementById('amfSortSelect');
  var grid = document.getElementById('amfResultsGrid');
  if (sortSel) {
    sortSel.addEventListener('change', function () {
      var url = new URL(window.location.href);
      url.searchParams.set('sort', sortSel.value);
      url.searchParams.delete('page');
      window.location.href = url.toString();
    });
  }

  // Grid / List View Toggle
  var gBtn = document.getElementById('viewGridBtn');
  var lBtn = document.getElementById('viewListBtn');
  if (gBtn && lBtn && grid) {
    gBtn.addEventListener('click', function () {
      grid.classList.remove('is-list-view');
      gBtn.classList.add('is-active');
      lBtn.classList.remove('is-active');
    });
    lBtn.addEventListener('click', function () {
      grid.classList.add('is-list-view');
      lBtn.classList.add('is-active');
      gBtn.classList.remove('is-active');
    });
  }
});
</script>
</body>
</html>
