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
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AcquiMerge&reg; &mdash; Buy, Sell or Invest in Businesses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
</head>
<body>
  <?php include('navbar.php'); ?>

  <!-- 1. HERO SECTION (V2) -->
  <section class="amf-hero amf-hero-v2">
    <div class="amf-hero-bg" aria-hidden="true"></div>
    <div class="amf-hero-grid-overlay" aria-hidden="true"></div>
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <span class="amf-hero-eyebrow amf-anim amf-anim-1">Mergers &bull; Acquisitions &bull; Investments</span>
          <h1 class="amf-hero-title amf-anim amf-anim-2">Buy, Sell or Invest<br>in Businesses</h1>
          <p class="amf-hero-subtitle amf-anim amf-anim-3">
            A confidential marketplace connecting business owners, acquirers, strategic merger partners, and investors across diverse industries.
          </p>
          <div class="amf-hero-cta amf-anim amf-anim-4">
            <a href="#businessesForSale" class="amf-btn amf-btn-gold">
              Explore Opportunities <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-btn amf-btn-outline-light">
              List Your Business
            </a>
          </div>
          <div class="amf-hero-trust amf-anim amf-anim-4">
            <span class="amf-hero-trust-item"><i class="fa-solid fa-circle-check"></i> Verified Sellers</span>
            <span class="amf-hero-trust-item"><i class="fa-solid fa-lock"></i> Confidential Listings</span>
            <span class="amf-hero-trust-item"><i class="fa-solid fa-file-shield"></i> Structured Deal Docs</span>
          </div>
        </div>

        <div class="col-lg-5 d-none d-lg-block amf-anim amf-anim-4">
          <div class="amf-floating-deal">
            <div class="amf-floating-live"><span class="amf-live-dot"></span> Live Marketplace</div>
            <div class="amf-floating-row">
              <span>Businesses for Sale</span>
              <strong><?php echo count($acq_list); ?> Live</strong>
            </div>
            <div class="amf-floating-row">
              <span>Merger Opportunities</span>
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

  <!-- 2. ELEVATED OPPORTUNITY SEARCH (Default: All Opportunities) -->
  <div class="amf-search-wrap">
    <div class="container">
      <form action="<?php echo base_url('welcome/filterpage1'); ?>" method="get" id="proposalForm" class="amf-search-card">
        <input type="hidden" name="deal_type" id="deal_type" value="">

        <div class="amf-search-tabs" role="tablist" aria-label="Opportunity Type">
          <button type="button" class="amf-search-tab is-active" data-deal="">
            <i class="fa-solid fa-layer-group"></i><span>All Opportunities</span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="1">
            <i class="fa-solid fa-bullseye"></i><span>Acquisition</span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="2">
            <i class="fa-regular fa-handshake"></i><span>Merger</span>
          </button>
          <button type="button" class="amf-search-tab" data-deal="3">
            <i class="fa-solid fa-chart-column"></i><span>Investment</span>
          </button>
        </div>

        <div class="amf-search-row">
          <div class="amf-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" class="form-control" name="search" id="search" placeholder="Keyword, business or industry" autocomplete="off">
            <div id="suggestions" class="amf-suggestions-box"></div>
          </div>

          <div class="amf-input-wrap">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" class="form-control" name="location" id="location" placeholder="Location (Any)" autocomplete="off">
          </div>

          <div class="amf-input-wrap">
            <i class="fa-solid fa-building"></i>
            <select class="form-select" name="categories[]" id="selectedCategory">
              <option value="">Industry (Any)</option>
              <?php if (!empty($taxlist)): foreach ($taxlist as $getdata): ?>
                <option value="<?php echo htmlspecialchars($getdata['category_name'], ENT_QUOTES, 'UTF-8'); ?>">
                  <?php echo htmlspecialchars($getdata['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; endif; ?>
            </select>
          </div>

          <button type="submit" class="amf-btn amf-btn-gold" style="height:48px; padding:0 28px;">
            <i class="fa-solid fa-magnifying-glass"></i> Search
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- 3. PLATFORM STATISTICS (Live DB Values) -->
  <section class="amf-stats-section">
    <div class="container">
      <div class="amf-stats-grid">
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_opps; ?>"><?php echo number_format($stat_opps); ?></div>
            <div class="amf-stat-label">Business Opportunities</div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_users; ?>"><?php echo number_format($stat_users); ?></div>
            <div class="amf-stat-label">Registered Investors &amp; Users</div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_deals; ?>"><?php echo number_format($stat_deals); ?></div>
            <div class="amf-stat-label">Active &amp; Closed Deals</div>
          </div>
        </div>
        <div class="amf-stat-item">
          <div class="amf-stat-icon-line" aria-hidden="true">
            <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          </div>
          <div>
            <div class="amf-stat-num" data-count="<?php echo (int)$stat_cats; ?>"><?php echo number_format($stat_cats); ?></div>
            <div class="amf-stat-label">Industry Verticals</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. BROWSE OPPORTUNITIES BY INDUSTRY (Moved immediately after stats) -->
  <?php if (!empty($taxlist)): ?>
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title">Browse Opportunities by Industry</h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub">Explore curated deals across all <?php echo (int)$stat_cats; ?> active industry verticals</p>
      </div>

      <div class="amf-vertical-grid">
        <?php foreach ($taxlist as $cat_item):
          $v_cnt = isset($this->db) ? (int)$this->db->where('category', (int)$cat_item['id'])->where_in('status', array(1, 4))->count_all_results('oppounity') : 0;
          $v_icon = amf_vertical_icon($cat_item['category_name']);
        ?>
          <a class="amf-v2-vertical" href="<?php echo base_url('Welcome/listingpage/' . (int)$cat_item['id']); ?>">
            <span class="amf-v2-vertical-icon"><i class="fa-solid <?php echo $v_icon; ?>"></i></span>
            <div>
              <div class="amf-v2-vertical-name"><?php echo htmlspecialchars($cat_item['category_name'], ENT_QUOTES, 'UTF-8'); ?></div>
              <div class="amf-v2-vertical-count"><?php echo $v_cnt; ?> <?php echo ($v_cnt === 1) ? 'Opportunity' : 'Opportunities'; ?></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- 5A. SECTION A: BUSINESSES FOR SALE (Gold Theme) -->
  <section class="amf-section amf-section-white" id="businessesForSale">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-gold"><i class="fa-solid fa-building-columns"></i> Acquisitions &middot; <?php echo count($acq_list); ?> Live</span>
          <h2 class="amf-heading-title">Businesses for Sale</h2>
          <p class="amf-heading-sub mb-0">Discover established businesses and acquisition opportunities.</p>
        </div>
        <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="amf-btn amf-btn-outline-gold">
          View All <i class="fa-solid fa-arrow-right"></i>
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
              <span class="amf-cat-tag is-gold mb-3" style="width:fit-content;">For Sellers</span>
              <h3>Ready to Sell Your Business?</h3>
              <p>Connect confidentially with vetted acquirers looking for established businesses in your sector.</p>
              <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-btn amf-btn-gold" style="width:fit-content;">List Your Business <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 5B. SECTION B: MERGER OPPORTUNITIES (Teal Theme) -->
  <section class="amf-section amf-section-light" id="mergerOpportunities">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-teal"><i class="fa-regular fa-handshake"></i> Strategic Mergers &middot; <?php echo count($mrg_list); ?> Live</span>
          <h2 class="amf-heading-title">Merger Opportunities</h2>
          <p class="amf-heading-sub mb-0">Find strategic merger partners and build stronger, scalable businesses.</p>
        </div>
        <a href="<?php echo base_url('Welcome/pagelisting/2'); ?>" class="amf-btn-teal-outline">
          View All <i class="fa-solid fa-arrow-right ms-1"></i>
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
              <h5>No Active Merger Proposals</h5>
              <p class="text-muted mb-3">Submit your company to connect with strategic merger partners.</p>
              <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-btn-teal-outline">Propose a Merger</a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 5C. SECTION C: INVESTMENT OPPORTUNITIES (Blue / Emerald Theme + CTA Slot) -->
  <section class="amf-section amf-section-white" id="investmentOpportunities">
    <div class="container">
      <div class="amf-cat-head">
        <div>
          <span class="amf-cat-tag is-invest"><i class="fa-solid fa-chart-line"></i> Equity &amp; Growth &middot; <?php echo count($inv_list); ?> Live</span>
          <h2 class="amf-heading-title">Investment Opportunities</h2>
          <p class="amf-heading-sub mb-0">Explore promising equity and growth capital opportunities across emerging sectors.</p>
        </div>
        <a href="<?php echo base_url('Welcome/pagelisting/3'); ?>" class="amf-btn-blue-outline">
          View All <i class="fa-solid fa-arrow-right ms-1"></i>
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
              <span class="amf-cat-tag is-invest mb-3" style="width:fit-content;background:rgba(21,150,107,0.22);color:#6EE7B7;">Capital Raising</span>
              <h3>Have an Investment Opportunity?</h3>
              <p>Connect directly with registered investors and institutional buyers seeking high-potential growth businesses and equity partnerships.</p>
              <a href="<?php echo base_url('sellerpanel'); ?>" class="amf-btn amf-btn-gold" style="width:fit-content;">
                List Your Investment Opportunity <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- 6. HOW ACQUIMERGE WORKS -->
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title">How AcquiMerge Works</h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub">A structured four-step workflow designed for confidentiality and clarity</p>
      </div>

      <div class="amf-timeline">
        <div class="amf-step">
          <div class="amf-step-num">1</div>
          <div>
            <h5>List Your Business</h5>
            <p>Submit business details, financials, and deal goals through your private Seller Portal.</p>
          </div>
        </div>
        <div class="amf-step">
          <div class="amf-step-num">2</div>
          <div>
            <h5>Verify Your Opportunity</h5>
            <p>Our team reviews submitted records and approves qualified listings before going live.</p>
          </div>
        </div>
        <div class="amf-step">
          <div class="amf-step-num">3</div>
          <div>
            <h5>Connect With Buyers</h5>
            <p>Engage interested buyers, merger partners, or investors under structured oversight.</p>
          </div>
        </div>
        <div class="amf-step">
          <div class="amf-step-num">4</div>
          <div>
            <h5>Complete Your Transaction</h5>
            <p>Manage agreements, financial closure, and asset handover inside one workspace.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. WHY CHOOSE ACQUIMERGE -->
  <section class="amf-section amf-section-white">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title">Why Choose AcquiMerge</h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub">Built for serious business owners, corporate buyers, and investors</p>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="amf-why-card">
            <div class="amf-why-icon"><i class="fa-solid fa-layer-group"></i></div>
            <h5>More Deal Choices</h5>
            <p class="text-muted mb-0 small">Curated acquisitions, mergers, and equity opportunities across diverse verticals.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-why-card">
            <div class="amf-why-icon"><i class="fa-solid fa-bolt"></i></div>
            <h5>Streamlined Closing</h5>
            <p class="text-muted mb-0 small">Structured agreements, payment tracking, and closure milestones in one portal.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-why-card">
            <div class="amf-why-icon"><i class="fa-solid fa-globe"></i></div>
            <h5>Cross-Industry Reach</h5>
            <p class="text-muted mb-0 small">From IT &amp; SaaS to manufacturing, healthcare, education, and retail.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-why-card">
            <div class="amf-why-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <h5>Confidential Process</h5>
            <p class="text-muted mb-0 small">Controlled document access and admin-approved onboarding for every member.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 8. HOW WE VERIFY (Trust Band) -->
  <section class="amf-trust-band">
    <div class="container">
      <div class="amf-heading-center mb-4">
        <span class="amf-hero-eyebrow mb-2">Trust &amp; Governance</span>
        <h2 class="amf-heading-title">A More Trusted Way to Discover Opportunities</h2>
        <p class="mb-0" style="color:rgba(255,255,255,0.74);">Every listing and account moves through structured administrative checks.</p>
      </div>
      <div class="row g-3">
        <div class="col-md-6 col-lg-3">
          <div class="amf-trust-item">
            <i class="fa-solid fa-user-check"></i>
            <h6>Account Verification</h6>
            <p>Email OTP verification and manual admin approval before portal activation.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-trust-item">
            <i class="fa-solid fa-clipboard-check"></i>
            <h6>Listing Review</h6>
            <p>Proposals are reviewed by the AcquiMerge team prior to public visibility.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-trust-item">
            <i class="fa-solid fa-lock"></i>
            <h6>Confidential Handling</h6>
            <p>Sensitive documents are uploaded directly inside secured user workspaces.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="amf-trust-item">
            <i class="fa-solid fa-file-signature"></i>
            <h6>Structured Agreements</h6>
            <p>Digital assignment, agreement uploads, and counter-sign tracking built in.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 9. REDESIGNED REFERRAL BANNER (No cartoon megaphone clip-art) -->
  <section class="amf-section amf-section-white">
    <div class="container">
      <div class="amf-cta-banner">
        <div>
          <span class="amf-hero-eyebrow mb-2">Partner Referral Programme</span>
          <h2>Build Your Income With AcquiMerge</h2>
          <p>Introduce buyers, sellers, or business owners to AcquiMerge and earn <strong style="color:var(--am-gold);">20%</strong> commission on qualifying deposits from referred clients.</p>
          <a href="<?php echo base_url('contactus'); ?>" class="amf-btn amf-btn-gold">Get Started <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="d-none d-md-flex align-items-center justify-content-center" style="width:180px;height:150px;border-radius:14px;background:rgba(216,173,99,0.1);border:1px solid rgba(216,173,99,0.35);flex-shrink:0;">
          <svg viewBox="0 0 64 64" width="84" height="84" fill="none" stroke="#D8AD63" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 52h40"/>
            <path d="M18 44v-10M30 44V24M42 44V16"/>
            <polyline points="14 26 28 16 36 22 50 10"/>
            <polyline points="42 10 50 10 50 18"/>
          </svg>
        </div>
      </div>
    </div>
  </section>

  <!-- 10. TESTIMONIALS & PARTNERS (Reusable Institutional Placeholder — No Fake Reviews) -->
  <section class="amf-section amf-section-light">
    <div class="container">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title">Advisory &amp; Partner Network</h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub">Connecting business leaders, advisors, and investment stakeholders across India</p>
      </div>
      <div class="row g-4 text-center">
        <div class="col-md-4">
          <div class="amf-why-card py-4">
            <i class="fa-solid fa-briefcase fa-2x mb-3" style="color:var(--am-gold-dark);"></i>
            <h6>M&amp;A Advisors</h6>
            <p class="small text-muted mb-0">Independent dealmakers supporting valuations, structuring, and buyer outreach.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="amf-why-card py-4">
            <i class="fa-solid fa-building-columns fa-2x mb-3" style="color:var(--am-teal);"></i>
            <h6>Corporate Acquirers</h6>
            <p class="small text-muted mb-0">Growing enterprises seeking bolt-on acquisitions and strategic market entry.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="amf-why-card py-4">
            <i class="fa-solid fa-chart-pie fa-2x mb-3" style="color:var(--am-blue);"></i>
            <h6>Private Investors</h6>
            <p class="small text-muted mb-0">Qualified investors evaluating equity opportunities across core growth sectors.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 11. FAQ SECTION (Accordion) -->
  <section class="amf-section amf-section-white">
    <div class="container" style="max-width:920px;">
      <div class="amf-heading-center">
        <div class="amf-heading-line-wrap">
          <span class="amf-heading-line"></span>
          <h2 class="amf-heading-title">Frequently Asked Questions</h2>
          <span class="amf-heading-line"></span>
        </div>
        <p class="amf-heading-sub">Clear answers on listing, verification, and closing deals on AcquiMerge</p>
      </div>

      <div class="accordion amf-faq" id="amfFaqAccordion">
        <?php
        $faqs = array(
          array('q' => 'How do I list my business on AcquiMerge?', 'a' => 'Register as a Seller, verify your email via OTP, and wait for account approval. Inside your Seller Portal, add your business profile, upload supporting documents, and publish your acquisition, merger, or investment proposal.'),
          array('q' => 'How are accounts and opportunities verified?', 'a' => 'All newly registered members complete email OTP verification and remain inactive until approved by the AcquiMerge administration team. Submitted listings are reviewed before appearing live on the marketplace.'),
          array('q' => 'How do buyers contact sellers?', 'a' => 'Buyers can express interest directly from any Opportunity Details page. Interested inquiries appear inside the Seller Portal where bids, assignments, and next-step agreements are managed centrally.'),
          array('q' => 'What types of businesses can be listed?', 'a' => 'AcquiMerge supports opportunities across IT Companies, Manufacturing, Finance, Real Estate, Engineering, Health Care, Biotech, Education, Retail, and related industries.'),
          array('q' => 'How do investment opportunities work?', 'a' => 'Founders seeking equity or strategic capital can list under Investment Opportunities. Prospective investors browse available deals, review high-level metrics, and submit inquiries through their Buyer Portal.'),
          array('q' => 'How is confidentiality maintained?', 'a' => 'Sensitive business records and agreements are handled exclusively inside authenticated Seller and Buyer portals rather than exposed publicly, with controlled document upload and assignment workflows.'),
        );
        foreach ($faqs as $idx => $faq):
          $open = ($idx === 0);
        ?>
          <div class="accordion-item">
            <h3 class="accordion-header" id="faqH<?php echo $idx; ?>">
              <button class="accordion-button <?php echo $open ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqC<?php echo $idx; ?>" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="faqC<?php echo $idx; ?>">
                <?php echo htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8'); ?>
              </button>
            </h3>
            <div id="faqC<?php echo $idx; ?>" class="accordion-collapse collapse <?php echo $open ? 'show' : ''; ?>" aria-labelledby="faqH<?php echo $idx; ?>" data-bs-parent="#amfFaqAccordion">
              <div class="accordion-body"><?php echo htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php include('footer.php'); ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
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
