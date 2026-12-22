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
                $c_cnt = isset($this->db) ? (int)$this->db->where('category', (int)$cat_opt['id'])->where('payment', 1)->where_in('status', array(1, 4))->count_all_results('oppounity') : 0;
              ?>
                <label class="amf-cat-check">
                  <span><input type="checkbox" name="categories[]" value="<?php echo (int)$cat_opt['id']; ?>"> <?php echo htmlspecialchars($cat_opt['category_name'], ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="badge"><?php echo $c_cnt; ?></span>
                </label>
              <?php endforeach; endif; ?>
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
              <option value="">Anytime</option>
              <option value="today">Today</option>
              <option value="24h">Within 24 hours</option>
              <option value="7d">Within 7 days</option>
              <option value="15d">Within 15 days</option>
              <option value="30d">Within 30 days</option>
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
          <?php if (count($rows) > 0): ?>
            Showing 1&ndash;<?php echo count($rows); ?> of <?php echo count($rows); ?> Proposals
          <?php else: ?>
            0 Proposals Found
          <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <select id="amfSortSelect" class="form-select form-select-sm" style="width:auto;min-width:170px;">
            <option value="newest">Sort: Newest First</option>
            <option value="oldest">Sort: Oldest First</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
          </select>
          <div class="amf-view-toggle" role="group" aria-label="View Layout">
            <button type="button" class="amf-view-btn is-active" id="viewGridBtn" title="Grid View"><i class="fa-solid fa-grip"></i></button>
            <button type="button" class="amf-view-btn" id="viewListBtn" title="List View"><i class="fa-solid fa-list"></i></button>
          </div>
        </div>
      </div>

      <!-- Cards Grid -->
      <div class="row g-4" id="amfResultsGrid">
        <?php if (!empty($rows)):
          foreach ($rows as $i => $opp):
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

          <?php if (count($rows) < 3): ?>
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
function amfApplyFilters() {
  var params = new URLSearchParams();
  var searchEl = document.querySelector('#amfDesktopFilterBody input[name="search"]');
  if (searchEl && searchEl.value.trim()) params.append('search', searchEl.value.trim());

  document.querySelectorAll('#amfDesktopFilterBody input[name="categories[]"]:checked').forEach(function (cb) {
    params.append('categories[]', cb.value);
  });

  var minP = document.querySelector('#amfDesktopFilterBody input[name="min_price"]');
  var maxP = document.querySelector('#amfDesktopFilterBody input[name="max_price"]');
  if (minP && minP.value) params.append('min_price', minP.value);
  if (maxP && maxP.value) params.append('max_price', maxP.value);

  var posted = document.querySelector('#amfDesktopFilterBody select[name="ads_posted"]');
  if (posted && posted.value) params.append('ads_posted', posted.value);

  window.location.href = "<?php echo base_url('welcome/filterpage'); ?>?" + params.toString();
}

document.addEventListener('DOMContentLoaded', function () {
  // Clone filter card into mobile offcanvas safely on open
  var offEl = document.getElementById('amfMobileFilters');
  if (offEl) {
    offEl.addEventListener('show.bs.offcanvas', function () {
      var target = document.getElementById('amfMobileFilterTarget');
      var src = document.getElementById('amfDesktopFilterBody');
      if (target && src && !target.innerHTML.trim()) {
        target.innerHTML = src.innerHTML;
      }
    });
  }

  // Client-side sort (Newest, Oldest, Price Low/High)
  var sortSel = document.getElementById('amfSortSelect');
  var grid = document.getElementById('amfResultsGrid');
  if (sortSel && grid) {
    sortSel.addEventListener('change', function () {
      var mode = sortSel.value;
      var cols = Array.prototype.slice.call(grid.querySelectorAll('.amf-list-col'));
      cols.sort(function (a, b) {
        var ida = parseInt(a.getAttribute('data-id'), 10) || 0;
        var idb = parseInt(b.getAttribute('data-id'), 10) || 0;
        var pa = parseFloat(a.getAttribute('data-price')) || 0;
        var pb = parseFloat(b.getAttribute('data-price')) || 0;
        if (mode === 'oldest') return ida - idb;
        if (mode === 'price_asc') return pa - pb;
        if (mode === 'price_desc') return pb - pa;
        return idb - ida;
      });
      cols.forEach(function (c) { grid.insertBefore(c, grid.querySelector('.amf-cta-slot')?.parentElement || null); });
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
