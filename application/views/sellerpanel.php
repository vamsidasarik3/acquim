<?php
$sp_session = $this->session->userdata(USER_SESSION) ?: array();
$sp_uid = !empty($sp_session['id']) ? (int)$sp_session['id'] : 0;
$sp_name = !empty($sp_session['full_name']) ? $sp_session['full_name'] : 'Seller';
$sp_biz = 0; $sp_opps = 0; $sp_bids = 0; $sp_docs = 0;
$sp_recent = array();
$sp_activities = array();

if ($sp_uid > 0 && isset($this->db)) {
  $sp_biz  = (int)$this->db->where('user_id', $sp_uid)->count_all_results('business');
  $sp_opps = (int)$this->db->where('user_id', $sp_uid)->count_all_results('oppounity');
  $sp_docs = (int)$this->db->where('user_id', $sp_uid)->count_all_results('doc_upload');
  $sp_bids = (int)$this->db->where('seller_id', $sp_uid)->count_all_results('deals_interest');

  $sp_recent = $this->db->select('di.id, di.deal_id, di.user_id, di.status, di.accept_status, di.comment, di.created_date, o.opportunity_title, b.company_name, c.full_name AS buyer_name')
    ->from('deals_interest di')
    ->join('oppounity o', 'o.id = di.deal_id', 'left')
    ->join('business b', 'b.id = o.business_id', 'left')
    ->join('customerlist c', 'c.id = di.user_id', 'left')
    ->where('di.seller_id', $sp_uid)
    ->order_by('di.id', 'DESC')
    ->limit(5)
    ->get()->result_array();

  // Build Recent Activity strictly from real existing seller records (no invented records)
  foreach ($sp_recent as $ri) {
    $ri_buyer = !empty($ri['buyer_name']) ? $ri['buyer_name'] : 'A buyer';
    $ri_target = !empty($ri['opportunity_title']) ? $ri['opportunity_title'] : (!empty($ri['company_name']) ? $ri['company_name'] : 'Deal #' . $ri['deal_id']);
    $sp_activities[] = array(
      'icon'  => 'fa-solid fa-gavel',
      'tone'  => 'is-gold',
      'title' => $ri_buyer . ' expressed interest in ' . $ri_target,
      'date'  => !empty($ri['created_date']) ? $ri['created_date'] : '',
      'tab'   => 'leads',
      'label' => 'Buyer Inquiry',
      'sort'  => !empty($ri['created_date']) ? strtotime($ri['created_date']) : 0,
    );
  }

  if (!empty($taxlist21) && is_array($taxlist21)) {
    foreach (array_slice($taxlist21, 0, 5) as $opp_row) {
      $opp_title = !empty($opp_row['opportunity_title']) ? $opp_row['opportunity_title'] : 'Proposal #' . ($opp_row['id'] ?? '');
      $opp_date = !empty($opp_row['created_date']) ? $opp_row['created_date'] : '';
      $sp_activities[] = array(
        'icon'  => 'fa-solid fa-briefcase',
        'tone'  => '',
        'title' => 'Proposal created: ' . $opp_title,
        'date'  => $opp_date,
        'tab'   => 'postoppo',
        'label' => 'Proposal',
        'sort'  => $opp_date !== '' ? strtotime($opp_date) : 0,
      );
    }
  }

  if (!empty($taxlist10) && is_array($taxlist10)) {
    foreach (array_slice($taxlist10, 0, 3) as $fc_row) {
      $fc_date = !empty($fc_row['closer_date']) ? $fc_row['closer_date'] : '';
      $sp_activities[] = array(
        'icon'  => 'fa-solid fa-scale-balanced',
        'tone'  => 'is-gold',
        'title' => 'Financial closure recorded for Deal DL' . ($fc_row['deal_id'] ?? ''),
        'date'  => $fc_date,
        'tab'   => 'financialclosure',
        'label' => 'Financial Closure',
        'sort'  => $fc_date !== '' ? strtotime($fc_date) : 0,
      );
    }
  }

  usort($sp_activities, function ($a, $b) {
    return ($b['sort'] ?? 0) <=> ($a['sort'] ?? 0);
  });
  $sp_activities = array_slice($sp_activities, 0, 6);
}

$sp_status_map = array(
  '0' => array('Pending', 'bg-secondary'),
  '1' => array('Active', 'bg-success'),
  '2' => array('Rejected', 'bg-danger'),
  '3' => array('Completed', 'bg-primary'),
  '4' => array('In Process', 'bg-warning text-dark'),
);

$sp_doc_title = 'Seller Portal';
$sp_page_title = 'Dashboard';
$sp_page_subtitle = 'Overview of your businesses, proposals, buyer inquiries, and deal progress.';
$sp_header_actions = '';
$sp_extra_head = '<style>
.amf-sp-main select.form-control,
.amf-sp-main select.custom-select2 {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-color: #fff;
  background-image: url("https://cdn-icons-png.flaticon.com/512/60/60995.png");
  background-repeat: no-repeat;
  background-position: right 12px center;
  background-size: 14px;
  padding-right: 34px;
  cursor: pointer;
}
.no-data-btn { display: inline-block; margin-top: 12px; position: static; }
.no-data-message { font-size: 14.5px; color: #64748B; padding: 18px 0; }
</style>';
include(APPPATH . 'views/layouts/seller_head.php');
?>

<!-- Overview / Dashboard Tab -->
<div id="overview" class="buyer-tab-content active">
  <!-- 1. Compact Welcome Section -->
  <section class="amf-sp-welcome" aria-label="Welcome">
    <div>
      <h2 class="amf-sp-welcome-title">Welcome back, <?php echo htmlspecialchars($sp_name, ENT_QUOTES, 'UTF-8'); ?>.</h2>
      <p class="amf-sp-welcome-desc">Manage your businesses, proposals, buyer inquiries and deal closures.</p>
    </div>
    <div class="amf-sp-welcome-actions">
      <button type="button" class="btn-sp-accent" onclick="showTab('postdeal')">
        <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Business
      </button>
      <button type="button" class="btn-sp-primary" onclick="showTab('postoppo')">
        <i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i> New Proposal
      </button>
      <button type="button" class="btn-sp-outline" onclick="showTab('leads')">
        <i class="fa-solid fa-gavel" aria-hidden="true"></i> View Bids
      </button>
    </div>
  </section>

  <!-- 2. Dashboard Statistics (Real Backend Counts, Clickable) -->
  <section class="amf-sp-kpi-grid" aria-label="Seller Statistics">
    <button type="button" class="amf-sp-kpi-card" onclick="showTab('postdeal')">
      <span class="amf-sp-kpi-icon"><i class="fa-regular fa-building" aria-hidden="true"></i></span>
      <span class="amf-sp-kpi-meta">
        <span class="amf-sp-kpi-value d-block" data-count="<?php echo (int)$sp_biz; ?>"><?php echo $sp_biz; ?></span>
        <span class="amf-sp-kpi-label d-block">My Businesses</span>
        <span class="amf-sp-kpi-hint d-block">Registered entities</span>
      </span>
      <i class="fa-solid fa-chevron-right amf-sp-kpi-arrow" aria-hidden="true"></i>
    </button>

    <button type="button" class="amf-sp-kpi-card" onclick="showTab('postoppo')">
      <span class="amf-sp-kpi-icon"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></span>
      <span class="amf-sp-kpi-meta">
        <span class="amf-sp-kpi-value d-block" data-count="<?php echo (int)$sp_opps; ?>"><?php echo $sp_opps; ?></span>
        <span class="amf-sp-kpi-label d-block">My Proposals</span>
        <span class="amf-sp-kpi-hint d-block">Submitted listings</span>
      </span>
      <i class="fa-solid fa-chevron-right amf-sp-kpi-arrow" aria-hidden="true"></i>
    </button>

    <button type="button" class="amf-sp-kpi-card" onclick="showTab('leads')">
      <span class="amf-sp-kpi-icon"><i class="fa-solid fa-gavel" aria-hidden="true"></i></span>
      <span class="amf-sp-kpi-meta">
        <span class="amf-sp-kpi-value d-block" data-count="<?php echo (int)$sp_bids; ?>"><?php echo $sp_bids; ?></span>
        <span class="amf-sp-kpi-label d-block">Buyer Bids</span>
        <span class="amf-sp-kpi-hint d-block">Inquiries received</span>
      </span>
      <i class="fa-solid fa-chevron-right amf-sp-kpi-arrow" aria-hidden="true"></i>
    </button>

    <button type="button" class="amf-sp-kpi-card" onclick="showTab('documents')">
      <span class="amf-sp-kpi-icon"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></span>
      <span class="amf-sp-kpi-meta">
        <span class="amf-sp-kpi-value d-block" data-count="<?php echo (int)$sp_docs; ?>"><?php echo $sp_docs; ?></span>
        <span class="amf-sp-kpi-label d-block">Uploaded Documents</span>
        <span class="amf-sp-kpi-hint d-block">Verification files</span>
      </span>
      <i class="fa-solid fa-chevron-right amf-sp-kpi-arrow" aria-hidden="true"></i>
    </button>
  </section>

  <!-- 3. Recent Buyer Interest & 4. Recent Activity -->
  <div class="row g-3">
    <div class="col-xl-7">
      <section class="amf-sp-panel h-100 mb-0" aria-label="Recent Buyer Interest">
        <div class="amf-sp-panel-header">
          <h2 class="amf-sp-panel-title">Recent Buyer Interest</h2>
          <button type="button" class="btn-sp-outline py-1 px-3" onclick="showTab('leads')">View All</button>
        </div>

        <?php if (!empty($sp_recent)): ?>
          <div class="table-responsive">
            <table class="table amf-sp-table">
              <thead>
                <tr>
                  <th>Buyer</th>
                  <th>Business / Proposal</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($sp_recent as $act):
                  $st = $sp_status_map[(string)($act['status'] ?? '0')] ?? array('Pending', 'bg-secondary');
                  $buyer_label = !empty($act['buyer_name']) ? $act['buyer_name'] : 'Buyer #' . (int)($act['user_id'] ?? 0);
                  $item_label = !empty($act['opportunity_title'])
                    ? $act['opportunity_title']
                    : (!empty($act['company_name']) ? $act['company_name'] : 'Deal #' . (int)($act['deal_id'] ?? 0));
                  $date_label = !empty($act['created_date']) ? $act['created_date'] : '—';
                ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($buyer_label, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                      <div class="text-truncate" style="max-width:210px;" title="<?php echo htmlspecialchars($item_label, ENT_QUOTES, 'UTF-8'); ?>">
                        <?php echo htmlspecialchars($item_label, ENT_QUOTES, 'UTF-8'); ?>
                      </div>
                    </td>
                    <td class="text-muted text-nowrap"><?php echo htmlspecialchars($date_label, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="badge <?php echo $st[1]; ?>"><?php echo $st[0]; ?></span></td>
                    <td class="text-end">
                      <button type="button" class="btn-sp-outline py-1 px-2" style="font-size:12px;" onclick="showTab('leads')">View details</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="amf-sp-empty">
            <div class="amf-sp-empty-icon"><i class="fa-regular fa-envelope-open" aria-hidden="true"></i></div>
            <h3 class="amf-sp-empty-title">No buyer inquiries yet</h3>
            <p class="amf-sp-empty-desc">Once buyers express interest in your proposals, their inquiries, dates, and status will appear here.</p>
          </div>
        <?php endif; ?>
      </section>
    </div>

    <div class="col-xl-5">
      <section class="amf-sp-panel h-100 mb-0" aria-label="Recent Activity">
        <div class="amf-sp-panel-header">
          <h2 class="amf-sp-panel-title">Recent Activity</h2>
          <button type="button" class="btn-sp-outline py-1 px-3" onclick="showTab('notifications')">All Updates</button>
        </div>

        <?php if (!empty($sp_activities)): ?>
          <ul class="amf-sp-activity-list">
            <?php foreach ($sp_activities as $ev): ?>
              <li class="amf-sp-activity-item">
                <span class="amf-sp-activity-icon <?php echo $ev['tone']; ?>">
                  <i class="<?php echo htmlspecialchars($ev['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
                </span>
                <div class="amf-sp-activity-body">
                  <div class="amf-sp-activity-text"><?php echo htmlspecialchars($ev['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                  <div class="amf-sp-activity-meta">
                    <?php echo htmlspecialchars($ev['label'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php if (!empty($ev['date'])): ?>
                      &middot; <?php echo htmlspecialchars($ev['date'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php endif; ?>
                  </div>
                </div>
                <button type="button" class="btn-sp-outline py-1 px-2 flex-shrink-0" style="font-size:11.5px;" onclick="showTab('<?php echo htmlspecialchars($ev['tab'], ENT_QUOTES, 'UTF-8'); ?>')">Open</button>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <div class="amf-sp-empty">
            <div class="amf-sp-empty-icon"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></div>
            <h3 class="amf-sp-empty-title">No recent activity</h3>
            <p class="amf-sp-empty-desc">Your proposal submissions, buyer inquiries, and closure updates will be listed here automatically.</p>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </div>
</div>

<!-- My Profile -->
<div id="editprofile" class="buyer-tab-content">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Personal &amp; Company Profile</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Keep your account and organization details up to date for buyers and verification.</p>
      </div>
    </div>
    <?php
    $userdata = $this->session->userdata(USER_SESSION);
    $userdata = $userdata ?? [];
    ?>

    <form method="post" action="<?= base_url('Welcome/editprofile') ?>" enctype="multipart/form-data">

      <div class="amf-sp-form-section mt-0 pt-0 border-top-0">
        <h3 class="amf-sp-form-section-title"><i class="fa-regular fa-user" aria-hidden="true"></i> Account Information</h3>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($userdata['full_name'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Email ID</label>
            <input type="email" disabled value="<?= htmlspecialchars($userdata['email'] ?? '') ?>" class="form-control" readonly>
          </div>
          <div class="col-md-4">
            <label class="form-label">Phone / Mobile Number</label>
            <input type="text" name="mobile_no" value="<?= htmlspecialchars($userdata['mobile_no'] ?? '') ?>" class="form-control" placeholder="Enter mobile number">
          </div>
          <div class="col-md-4">
            <label class="form-label">Position / Designation</label>
            <input type="text" name="person_podition" value="<?= htmlspecialchars($userdata['person_podition'] ?? '') ?>" class="form-control" placeholder="e.g. Founder, Director">
          </div>
          <div class="col-md-4">
            <label class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="password" value="" autocomplete="new-password" class="form-control" placeholder="Min 8 characters">
          </div>
          <div class="col-md-4">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="profile_image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            <?php if (!empty($userdata['profile_image'])):
              $sp_pimg = basename(trim((string)$userdata['profile_image']));
              $sp_pimg_ext = strtolower(pathinfo($sp_pimg, PATHINFO_EXTENSION));
              $sp_pimg_url = in_array($sp_pimg_ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true)
                ? base_url('upload/channels/' . $sp_pimg)
                : base_url('home/assets/img/acnewicon.png');
            ?>
              <div class="amf-sp-media-preview">
                <img src="<?php echo htmlspecialchars($sp_pimg_url, ENT_QUOTES, 'UTF-8'); ?>" alt="Profile Picture" onerror="this.onerror=null;this.src='<?php echo base_url('home/assets/img/acnewicon.png'); ?>'">
                <span class="text-muted" style="font-size:12px;">Current profile photo</span>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="amf-sp-form-section">
        <h3 class="amf-sp-form-section-title"><i class="fa-regular fa-building" aria-hidden="true"></i> Company Details</h3>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Company / Business Name (Legal Entity)</label>
            <input type="text" name="company_name" value="<?= htmlspecialchars($userdata['company_name'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Type (Public, Private, etc.)</label>
            <input type="text" name="company_type" value="<?= htmlspecialchars($userdata['company_type'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Industry / Sector</label>
            <input type="text" name="industary" value="<?= htmlspecialchars($userdata['industary'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Company Category</label>
            <select class="custom-select2 form-control" name="company_category" style="width: 100%;">
              <option value="">Select Category</option>
              <?php
              $sp_cur_cat = (string)($userdata['company_category'] ?? '');
              if (!empty($taxlist)) {
                foreach ($taxlist as $key => $value) {
                  $selected = ($sp_cur_cat !== '' && (string)$value['id'] === $sp_cur_cat) ? 'selected' : '';
              ?>
                <option value="<?php echo $value['id']; ?>" <?php echo $selected; ?>>
                  <?php echo htmlspecialchars($value['category_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php
                }
              }
              ?>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label">Founded Date</label>
            <input type="date" name="founded_date" value="<?= htmlspecialchars($userdata['founded_date'] ?? '') ?>" max="<?= date('Y-m-d'); ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Number of Employees</label>
            <input type="number" min="0" name="no_employees" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Legal Structure</label>
            <input type="text" name="leger_structure" value="<?= htmlspecialchars($userdata['leger_structure'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Company Registration Number / CIN</label>
            <input type="text" name="company_register_no" value="<?= htmlspecialchars($userdata['company_register_no'] ?? '') ?>" class="form-control">
          </div>
        </div>
      </div>

      <div class="amf-sp-form-section">
        <h3 class="amf-sp-form-section-title"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Location &amp; Contact</h3>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Country / Region</label>
            <input type="text" name="country" value="<?= htmlspecialchars($userdata['country'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">State</label>
            <input type="text" name="state" value="<?= htmlspecialchars($userdata['state'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">City</label>
            <input type="text" name="city" value="<?= htmlspecialchars($userdata['city'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">ZIP / Postal Code</label>
            <input type="text" name="zipcode" value="<?= htmlspecialchars($userdata['zipcode'] ?? '') ?>" class="form-control" placeholder="e.g. 500081">
          </div>
          <div class="col-md-6">
            <label class="form-label">Headquarters Address</label>
            <input type="text" name="address" value="<?= htmlspecialchars($userdata['address'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Company Address</label>
            <input type="text" name="company_address" value="<?= htmlspecialchars($userdata['company_address'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Company Email ID</label>
            <input type="email" name="company_email" value="<?= htmlspecialchars($userdata['company_email'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Company Website</label>
            <input type="url" name="company_website" value="<?= htmlspecialchars($userdata['company_website'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Company Logo / Photo</label>
            <input type="file" name="company_logo" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control">
            <?php if (!empty($userdata['company_logo'])):
              $sp_logo = basename(trim((string)$userdata['company_logo']));
              $sp_logo_ext = strtolower(pathinfo($sp_logo, PATHINFO_EXTENSION));
              $sp_logo_url = in_array($sp_logo_ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true)
                ? base_url('upload/channels/' . $sp_logo)
                : base_url('home/assets/img/acnewicon.png');
            ?>
              <div class="amf-sp-media-preview is-logo">
                <img src="<?php echo htmlspecialchars($sp_logo_url, ENT_QUOTES, 'UTF-8'); ?>" alt="Company Logo" onerror="this.onerror=null;this.src='<?php echo base_url('home/assets/img/acnewicon.png'); ?>'">
                <span class="text-muted" style="font-size:12px;">Current logo</span>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-4 pt-3 border-top">
        <button type="submit" class="btn-sp-primary">
          <i class="fa-solid fa-check" aria-hidden="true"></i> Update Profile
        </button>
      </div>
    </form>

    <?php if ($this->session->flashdata('success')): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          title: 'Success!',
          text: '<?= addslashes($this->session->flashdata('success')); ?>',
          icon: 'success',
          confirmButtonColor: '#091D32',
          confirmButtonText: 'OK'
        });
      }
    });
    </script>
    <?php endif; ?>
  </div>
</div>


  <!-- Post Deal -->
<!-- Stepper Form -->



<div id="postdeal" class="buyer-tab-content">
    <div class="amf-sp-panel" id="businessListPanel">

        <div id="tableSection" class="table-container" style="<?php echo empty($taxlist22) ? 'display: none;' : 'display: block;'; ?>">
            <div class="amf-sp-panel-header">
              <div>
                <h2 class="amf-sp-panel-title">Registered Businesses</h2>
                <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Manage your business entities and supporting due-diligence files.</p>
              </div>
              <button type="button" class="btn-sp-primary" id="addBusinessButton" onclick="toggleForm()"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add Business</button>
            </div>
            <div class="table-responsive">
                <table class="table amf-sp-table mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Company Name</th>
                            <th>Type</th>
                            <th>Industry</th>
                            <th>Country</th>
                            <th>Address</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($taxlist22)) {
                            $count = 1;
                            foreach ($taxlist22 as $getdata) {
                        ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars(!empty($getdata['company_name']) ? $getdata['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($getdata['type']) ? $getdata['type'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($getdata['industry']) ? $getdata['industry'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($getdata['country']) ? $getdata['country'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars(!empty($getdata['headquater']) ? $getdata['headquater'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="text-end text-nowrap">
                                    <div class="d-inline-flex align-items-center gap-1">
                                      <a href="<?php echo base_url('Welcome/editbusiness/' . $getdata['id']); ?>" class="amf-sp-icon-btn" title="Edit Business" aria-label="Edit Business">
                                          <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                                      </a>
                                      <a href="<?php echo base_url('Welcome/delete/' . $getdata['id']); ?>" class="amf-sp-icon-btn is-danger" title="Delete Business" aria-label="Delete Business" onclick="return AcquiUI.confirmLink(this, 'Are you sure you want to delete this record?', 'Delete Business');">
                                          <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                      </a>
                                    </div>
                                </td>
                            </tr>
                        <?php
                                $count++;
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- No Data Message -->
        <div id="noDataMessage" class="amf-sp-empty" style="<?php echo !empty($taxlist22) ? 'display: none;' : 'display: block;'; ?>">
            <div class="amf-sp-empty-icon"><i class="fa-regular fa-building" aria-hidden="true"></i></div>
            <h3 class="amf-sp-empty-title">No businesses registered yet</h3>
            <p class="amf-sp-empty-desc mb-3">Add your first business entity to publish proposals and share due-diligence files with buyers.</p>
            <button type="button" class="btn-sp-accent" onclick="toggleForm()"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add Business</button>
        </div>

    </div>

    <!-- Sectioned Single-Page Add Business Form (Initially Hidden) -->
    <div class="amf-sp-panel mb-0" id="businessFormContainer" style="display: none;">
        <div class="amf-sp-panel-header">
          <div>
            <h2 class="amf-sp-panel-title">Add Business</h2>
            <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Fill in the sections below to register a new business entity.</p>
          </div>
          <button type="button" class="btn-sp-outline py-1 px-3" onclick="toggleForm()"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to List</button>
        </div>
        <form id="spAddBusinessForm" method="post" action="<?= base_url('Welcome/sellerpanel') ?>" enctype="multipart/form-data" onsubmit="return handleBusinessFormSubmit(this)">

            <!-- Section 1: Company Info -->
            <section class="border rounded-3 p-3 p-md-4 mb-4 bg-white">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-3 border-bottom">
                    <h6 class="mb-0 fw-semibold" style="color:#0A2035;">
                        <i class="fa-regular fa-building me-2" style="color:#D9A441;" aria-hidden="true"></i>1. Company Information
                    </h6>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="new_status" value="1" id="sameAsSeller" onclick="toggleBusinessForm(this)">
                        <label class="form-check-label small" for="sameAsSeller">
                            Same as my Company Information
                        </label>
                    </div>
                </div>
                <div id="businessForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Business Name (Legal Entity)</label>
                            <input type="text" name="company_name" value="<?= htmlspecialchars($userdata['company_name'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type (Public, Private, etc.)</label>
                            <input type="text" name="type" value="<?= htmlspecialchars($userdata['company_type'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Industry / Sector</label>
                            <input type="text" name="industry" value="<?= htmlspecialchars($userdata['industry'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Country / Region</label>
                            <input type="text" name="country" value="<?= htmlspecialchars($userdata['country'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headquarters Address</label>
                            <input type="text" name="headquater" value="<?= htmlspecialchars($userdata['address'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Legal Structure</label>
                            <input type="text" name="leger_structure" value="<?= htmlspecialchars($userdata['leger_structure'] ?? '') ?>" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Registration / CIN</label>
                            <input type="text" name="cin" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Number of Employees</label>
                            <input type="number" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" name="no_of_employee" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select class="custom-select2 form-control"
                                    id="spAddBizCategory"
                                    name="category"
                                    data-subcategory-target="#spAddBizSubcategory"
                                    data-subcategories-url="<?php echo base_url('get_subcategories'); ?>"
                                    style="width: 100%;">
                                <option value="">Select Category</option>
                                <?php 
                                if (!empty($taxlist)) {
                                    foreach ($taxlist as $key => $value) {
                                        $duration1 = ($value['id'] == ($tax_data['category'] ?? '')) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo (int)$value['id']; ?>" <?php echo $duration1; ?>>
                                        <?php echo htmlspecialchars(trim($value['category_name']), ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Subcategory</label>
                            <select class="form-control form-control-sm"
                                    id="spAddBizSubcategory"
                                    name="subcategory_id"
                                    data-placeholder="Select Subcategory (Optional)"
                                    data-empty-label="No subcategories available"
                                    data-no-parent-label="Select category first"
                                    data-selected-subcategory=""
                                    style="width: 100%;" disabled>
                                <option value="">Select category first</option>
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 2: Basic / Legal Documentation -->
            <section class="border rounded-3 p-3 p-md-4 mb-4 bg-white">
                <h6 class="fw-semibold pb-2 mb-3 border-bottom" style="color:#0A2035;">
                    <i class="fa-regular fa-file-lines me-2" style="color:#D9A441;" aria-hidden="true"></i>2. Basic Documentation
                </h6>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Incorporation Document</label><input type="file" name="article_of_incorporation" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Shareholder Details</label><input type="file" name="shareholder_agree" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Financial Document</label><input type="file" name="ip_registration" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Product and Service Information</label><input type="file" name="litigation_history" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Customer and Market Data</label><input type="file" name="regularity_filings" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Additional Info</label><input type="text" name="additional_info" class="form-control form-control-sm"></div>
                </div>
            </section>

            <!-- Section 3: Financial Documentation -->
            <section class="border rounded-3 p-3 p-md-4 mb-4 bg-white">
                <h6 class="fw-semibold pb-2 mb-3 border-bottom" style="color:#0A2035;">
                    <i class="fa-solid fa-chart-line me-2" style="color:#D9A441;" aria-hidden="true"></i>3. Financial Documentation
                </h6>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Audited Financials</label><input type="file" name="audited_finance" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">P&amp;L Document</label><input type="file" name="p&l_document" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Balance Sheet</label><input type="file" name="balance_sheet" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Tax Returns</label><input type="file" name="tax_return" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Bank Statement</label><input type="file" name="bank_statement" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Financial Projections</label><input type="file" name="financial_projection" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Auditor Report</label><input type="file" name="auditor_report" class="form-control form-control-sm"></div>
                </div>
            </section>

            <!-- Section 4: Commercial Documentation -->
            <section class="border rounded-3 p-3 p-md-4 mb-4 bg-white">
                <h6 class="fw-semibold pb-2 mb-3 border-bottom" style="color:#0A2035;">
                    <i class="fa-solid fa-briefcase me-2" style="color:#D9A441;" aria-hidden="true"></i>4. Commercial Documentation
                </h6>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Market Analysis</label><input type="file" name="market_analysis" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Customer Contracts</label><input type="file" name="customer_contract" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Sales Data / CRM</label><input type="file" name="sales_data_crm" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Competitive Positioning</label><input type="file" name="compititive_podition" class="form-control form-control-sm"></div>
                </div>
            </section>

            <!-- Section 5: Operational Documentation -->
            <section class="border rounded-3 p-3 p-md-4 mb-4 bg-white">
                <h6 class="fw-semibold pb-2 mb-3 border-bottom" style="color:#0A2035;">
                    <i class="fa-solid fa-gears me-2" style="color:#D9A441;" aria-hidden="true"></i>5. Operational Documentation
                </h6>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label">Vendor List</label><input type="file" name="org_chart" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Asset Details</label><input type="file" name="facility_info" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Infrastructure</label><input type="file" name="it_intrastructure" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Vendor Contract</label><input type="file" name="vendor_constract" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label">Industry Data</label><input type="file" name="industry_data" class="form-control form-control-sm"></div>
                </div>
            </section>

            <div class="d-flex justify-content-end gap-2 pt-2 flex-wrap">
                <button type="button" class="btn-sp-outline" onclick="toggleForm()">Cancel</button>
                <button type="submit" class="btn-sp-primary" id="spAddBizSubmitBtn"><i class="fa-solid fa-check" aria-hidden="true"></i> Save Business</button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript for Form Toggle -->
<script>
    function toggleForm() {
        const formContainer = document.getElementById('businessFormContainer');
        const tableSection = document.getElementById('tableSection');
        const noDataMessage = document.getElementById('noDataMessage');
        const addBusinessButton = document.getElementById('addBusinessButton');

        if (formContainer.style.display === 'none') {
            formContainer.style.display = 'block';
            if (tableSection) tableSection.style.display = 'none';
            if (noDataMessage) noDataMessage.style.display = 'none';
            if (addBusinessButton) addBusinessButton.style.display = 'none';
        } else {
            formContainer.style.display = 'none';
            <?php if (!empty($taxlist22)) { ?>
                if (tableSection) tableSection.style.display = 'block';
                if (noDataMessage) noDataMessage.style.display = 'none';
                if (addBusinessButton) addBusinessButton.style.display = 'block';
            <?php } else { ?>
                if (tableSection) tableSection.style.display = 'none';
                if (noDataMessage) noDataMessage.style.display = 'block';
            <?php } ?>
        }
    }

    function toggleBusinessForm(checkbox) {
        const businessForm = document.getElementById('businessForm');
        if (businessForm) {
            businessForm.style.display = checkbox.checked ? 'none' : 'block';
        }
    }

    function handleBusinessFormSubmit(form) {
        const btn = document.getElementById('spAddBizSubmitBtn');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> Saving...';
        }
        return true;
    }
</script>


<!-- My Proposals -->
<div id="postoppo" class="buyer-tab-content">
  <div class="amf-sp-panel">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Submitted Proposals</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Track active, pending, and assigned proposals.</p>
      </div>
      <span class="amf-sp-count-pill"><?php echo !empty($taxlist21) ? count($taxlist21) : 0; ?> Proposals</span>
    </div>

    <?php if (!empty($taxlist21)): ?>
      <div class="table-responsive">
        <table class="table amf-sp-table mb-0">
          <thead>
            <tr>
              <th>Deal ID</th>
              <th>Proposal Title</th>
              <th>Category</th>
              <th>Business</th>
              <th>Description</th>
              <th>Price</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($taxlist21 as $getdata) {
                $category1 = $this->Common_model->getSingleRecordById('category', array('id' => $getdata['category']));
                $category2 = $this->Common_model->getSingleRecordById('business', array('id' => $getdata['business_id']));
            ?>
            <tr>
              <td class="fw-semibold text-nowrap">DL<?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
              <td class="fw-semibold"><?php echo htmlspecialchars(!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category1['category_name']) ? $category1['category_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category2['company_name']) ? $category2['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <div class="text-truncate" style="max-width:200px;" title="<?php echo htmlspecialchars(!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : '', ENT_QUOTES, 'UTF-8'); ?>">
                  <?php echo htmlspecialchars(!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : '—', ENT_QUOTES, 'UTF-8'); ?>
                </div>
              </td>
              <td class="text-nowrap fw-medium"><?php echo htmlspecialchars(!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <?php
                  if (isset($getdata['status'])) {
                      if ($getdata['status'] == 1) {
                          echo '<span class="amf-sp-badge is-success">Active</span>';
                      } elseif ($getdata['status'] == 0) {
                          echo '<span class="amf-sp-badge is-warning">Inactive</span>';
                      } elseif ($getdata['status'] == 4) {
                          echo '<span class="amf-sp-badge is-info">Assigned</span>';
                      } else {
                          echo '<span class="amf-sp-badge is-neutral">Unknown</span>';
                      }
                  } else {
                      echo '<span class="amf-sp-badge is-neutral">N/A</span>';
                  }
                ?>
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  <a href="<?php echo base_url('Welcome/editoppounity/'.$getdata['id']); ?>" class="amf-sp-icon-btn" title="Edit Proposal" aria-label="Edit Proposal">
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
                  </a>
                  <a href="<?php echo base_url('Welcome/deleteoppounity/'.$getdata['id']); ?>" class="amf-sp-icon-btn is-danger" title="Delete Proposal" aria-label="Delete Proposal" onclick="return AcquiUI.confirmLink(this, 'Are you sure you want to delete this proposal?', 'Delete Proposal');">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                  </a>
                </div>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-sp-empty">
        <div class="amf-sp-empty-icon"><i class="fa-solid fa-briefcase" aria-hidden="true"></i></div>
        <h3 class="amf-sp-empty-title">No proposals submitted yet</h3>
        <p class="amf-sp-empty-desc">Use the form below to publish your first acquisition, merger, or equity proposal.</p>
      </div>
    <?php endif; ?>
  </div>

  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Add Proposal</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Complete the details below to submit a new proposal.</p>
      </div>
    </div>
    <div class="alert alert-light border d-flex align-items-center gap-2 py-2 px-3 mb-3" style="font-size:13px;color:#475569;">
      <i class="fa-solid fa-circle-info" style="color:var(--sp-accent);" aria-hidden="true"></i>
      <span>An active seller plan is required before a proposal can be published.</span>
    </div>
 <form id="proposalForm" action="<?= base_url('Welcome/saveoppounity') ?>" method="POST" enctype="multipart/form-data">

  <div class="row mb-3">
    <div class="col-md-4">
      <label>Proposal Title / Name *</label>
      <input type="text" name="opportunity_title" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Proposal Amount *</label>
      <input type="number" name="opportunity_offer_price" class="form-control form-control-sm" min="1" required>
    </div>
   <div class="col-md-4">
  <label>Proposal Currency *</label>
  <div style="display: flex; gap: 8px;">
    <select id="opportunity_currency" 
            name="opportunity_currency" 
            class="form-control" 
            style="border-radius: 8px; width: 50%;">
      <option value="">Select</option>
      <option value="INR">INR</option>
      <option value="USD">USD</option>
      <option value="other">Other</option>
    </select>

    <input type="text" 
           id="custom_currency" 
           name="opportunity_currency" 
           class="form-control" 
           placeholder="Enter custom currency" 
           style="border-radius: 8px; width: 50%; display: none;">
  </div>
</div>

<script>
  const dropdown = document.getElementById('opportunity_currency');
  const customInput = document.getElementById('custom_currency');

  dropdown.addEventListener('change', function() {
    if (this.value === 'other') {
      customInput.style.display = 'block';
      customInput.required = true;
    } else {
      customInput.style.display = 'none';
      customInput.value = '';
      customInput.required = false;
    }
  });
</script>

    <div class="col-md-4">
      <label class="form-label">Number of Employees</label>
      <input type="number" value="<?= htmlspecialchars($userdata['no_employees'] ?? '') ?>" name="no_of_employee" min="1" class="form-control form-control-sm">
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Business Category</label>
      <select class="custom-select2 form-control"
              id="spAddPropCategory"
              name="category"
              data-subcategory-target="#spAddPropSubcategory"
              data-subcategories-url="<?php echo base_url('get_subcategories'); ?>"
              style="width: 100%;" tabindex="-1">
        <option value="">Select Category</option>
        <?php 
        if (!empty($taxlist)) {
          foreach ($taxlist as $key => $value) {
            $duration1 = ($value['id'] == ($tax_data['category'] ?? '')) ? 'selected' : '';
        ?>
            <option value="<?php echo (int)$value['id']; ?>" <?php echo $duration1; ?>><?php echo htmlspecialchars(trim($value['category_name']), ENT_QUOTES, 'UTF-8'); ?></option>
        <?php
          }
        }
        ?>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Subcategory</label>
      <select class="form-control form-control-sm"
              id="spAddPropSubcategory"
              name="subcategory_id"
              data-placeholder="Select Subcategory (Optional)"
              data-empty-label="No subcategories available"
              data-no-parent-label="Select category first"
              data-selected-subcategory=""
              style="width: 100%;" disabled>
        <option value="">Select category first</option>
      </select>
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Business Name *</label>
      <select class="custom-select2 form-control" name="business_id" id="business_id" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1" required>
        <option value="">Select Business</option>
        <?php 
        if (!empty($taxlist11)) {
          foreach ($taxlist11 as $key => $value) {
            $duration1 = ($value['id'] == ($tax_data['name'] ?? '')) ? 'selected' : '';
        ?>
            <option value="<?php echo $value['id']; ?>" <?php echo $duration1; ?> <?php echo !empty($area_data['company_name']) && $area_data['company_name'] == $value['company_name'] ? 'selected' : ''; ?>><?php echo $value['company_name']; ?></option>
        <?php
          }
        }
        ?>
      </select>
      <div id="businessError" class="error-box" style="display: none;">Please select a business.</div>
    </div>
    
    <div class="col-md-4">
      <label class="form-label">Proposal Category</label>
      <select class="custom-select2 form-control" name="oppounity_category" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
        <option value="1">Acquisition</option> 
        <option value="2">Mergers</option> 
        <option value="3">Equity</option> 
      </select>
    </div>
  </div>

  <?php
    $sp_tag_options = array();
    if (isset($this->db) && $this->db->table_exists('tags')) {
      $sp_tag_options = $this->db->select('id, name, slug, status')->from('tags')->where('status', 1)->order_by('name', 'ASC')->get()->result_array();
    }
  ?>
  <div class="row mb-3">
    <div class="col-md-12">
      <label class="form-label">Proposal Tags <small class="text-muted">(optional — search &amp; select multiple)</small></label>
      <div class="am-tag-picker" id="sellerProposalTagPicker" data-input-name="tag_ids[]" data-placeholder="Search and select active tags...">
        <script type="application/json" class="am-tag-options"><?php echo json_encode($sp_tag_options); ?></script>
        <script type="application/json" class="am-tag-selected">[]</script>
      </div>
    </div>
  </div>
  <script src="<?php echo base_url('home/assets/js/acquimer-tag-picker.js?v=1.0'); ?>"></script>
  
  <div class="row mb-3">
    <div class="col-md-4">
      <label>Offer Start Date *</label>
      <input type="date" name="offer_start_date" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
      <label>Offer End Date </label>
      <input type="date" name="offer_end_date" class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label>Brokers Allowed? *</label>
      <select name="brokers_allowed" class="form-control form-control-sm" required>
        <option value="">Select</option>
        <option value="Yes">Yes</option>
        <option value="No">No</option>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label d-block">Commission Type</label>
      <label>
        <input type="radio" name="commission_type" value="fixed" id="fixedCommission"> Fixed Commission
      </label>
      <label>
        <input type="radio" name="commission_type" value="percentage" id="percentageCommission"> Commission on %
      </label>
    </div>
    <div class="col-md-4">
      <label>Commission for Brokers</label>
      <input type="number" min="0" name="commission_percentage" class="form-control form-control-sm">
    </div>
    <div class="col-md-4">
      <label>No. of Brokers Required</label>
      <input type="number" min="0" name="no_of_broker" class="form-control form-control-sm">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label>Deal Manager's Name *</label>
      <input type="text" name="deal_manager_name" class="form-control form-control-sm" required>
    </div>
   <div class="col-md-4">
  <label>Deal Manager's Phone *</label>
  <div class="input-group">
    <!-- Country Code Dropdown -->
    <select name="country_code" class="form-select form-select-sm" style="max-width: 90px;" required>
      <option value="+91" selected>+91 🇮🇳</option>
      <option value="+1">+1 🇺🇸</option>
      <option value="+44">+44 🇬🇧</option>
      <option value="+61">+61 🇦🇺</option>
      <option value="+971">+971 🇦🇪</option>
    </select>

    <!-- 10 Digit Phone Input -->
    <input type="tel"
           name="deal_manager_phone"
           class="form-control form-control-sm"
           placeholder="Enter 10-digit number"
           pattern="[0-9]{10}"
           maxlength="10"
           minlength="10"
           required>
  </div>
  <small class="text-muted">Include only 10 digits (e.g. 9876543210)</small>
</div>

    <div class="col-md-4">
      <label>Deal Manager's Email </label>
      <input type="email" name="deal_manager_email" class="form-control form-control-sm" required>
    </div>
    
  </div>
  
  <div class="row mb-3">
      <div class="col-md-4">
      <label>Location</label>
      <input type="text" name="location" class="form-control form-control-sm" required>
    </div>
    <!-- Proposal Documents -->
    <div class="col-md-4">
      <label class="form-label">Proposal Doc</label>
      <div id="fileInputs">
        <input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">
      </div>
      <button type="button" class="action-btn btn-sm btn-secondary" onclick="addFileInput()">+ Add More</button>
    </div>

    <!-- Opportunity Images -->
    <div class="col-md-4">
  <label class="form-label">Proposal Image</label>
  <div id="imagefileInputs">
    <input type="file" class="form-control form-control-sm mb-2" name="image[]" accept="image/*">
  </div>
  <button type="button" class="action-btn btn-sm btn-secondary" onclick="imageFileInput()">+ Add More</button>
</div>
  </div>
  
  <div class="mb-3">
    <label>Proposal Description *</label>
    <textarea name="opportunity_description" class="form-control form-control-sm" rows="10" required></textarea>
  </div>

  <div class="text-center mt-4">
    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" id="submitButton" class="btn step-btn-yellow">Submit</button>
  </div>
</form>





<style>
.error-box {
  background-color: #f8d7da; /* Red background */
  color: #721c24; /* Dark red text */
  border: 1px solid #f5c6cb; /* Red border */
  padding: 8px 12px;
  border-radius: 4px;
  margin-top: 5px;
  font-size: 0.875rem;
}
</style>

<script>
// Function to add more file inputs for proposal documents
function addFileInput() {
  let div = document.createElement("div");
  div.innerHTML = `<input type="file" class="form-control form-control-sm mb-2" name="perposal_doc[]">`;
  document.getElementById("fileInputs").appendChild(div);
}

// Function to add more file inputs for images
function imageFileInput() {
  const container = document.getElementById('imagefileInputs');

  // Create a new input field
  const input = document.createElement('input');
  input.type = 'file';
  input.name = 'image[]';
  input.className = 'form-control form-control-sm mb-2';
  input.accept = 'image/*'; // restrict to image files only

  // Append new input field
  container.appendChild(input);
}

// Optional: double-check file type (extra safety)
document.addEventListener('change', function(e) {
  if (e.target.type === 'file' && e.target.name === 'image[]') {
    const file = e.target.files[0];
    if (file && !file.type.startsWith('image/')) {
      AcquiUI.warning('Only image files (JPG, PNG, etc.) are allowed.', 'Invalid File');
      e.target.value = ''; // clear invalid file
    }
  }
});
document.getElementById('proposalForm').addEventListener('submit', function(event) {
  event.preventDefault();

  const form = this;
  const submitButton = document.getElementById('submitButton');

  const maxSizeMB = 400; // Each file up to 400MB
  const totalLimitMB = 800; // Total combined limit
  let totalSize = 0;
  let oversizedFiles = [];

  // Check Proposal Docs
  document.querySelectorAll('input[name="perposal_doc[]"]').forEach(input => {
    Array.from(input.files).forEach(file => {
      const sizeMB = file.size / (1024 * 1024);
      totalSize += sizeMB;
      if (sizeMB > maxSizeMB) {
        oversizedFiles.push(file.name + " (" + sizeMB.toFixed(2) + " MB)");
      }
    });
  });

  if (oversizedFiles.length > 0) {
    AcquiUI.warning("These files exceed " + maxSizeMB + " MB: " + oversizedFiles.join(", "), 'File Too Large');
    return;
  }

  if (totalSize > totalLimitMB) {
    AcquiUI.warning("Total upload size exceeds " + totalLimitMB + " MB. Please upload fewer or smaller files.", 'File Too Large');
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = 'Uploading...';

  const formData = new FormData(form);

  fetch(form.action, { method: 'POST', body: formData })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        AcquiUI.success('Proposal submitted successfully!');
        window.location.href = "<?= base_url(); ?>";
      } else {
        AcquiUI.error(data.message || 'Something went wrong. Please try again.');
      }
    })
    .catch(err => {
      console.error(err);
      AcquiUI.warning('Upload failed. Try with smaller files.', 'Upload Failed');
    })
    .finally(() => {
      submitButton.disabled = false;
      submitButton.textContent = 'Submit';
    });
});
</script>
<script>
function addProposalDoc() {
    let wrapper = document.getElementById("proposal-docs-wrapper");
    let input = document.createElement("input");
    input.type = "file";
    input.name = "perposal_doc[]";
    input.className = "form-control form-control-sm mb-2";
    wrapper.appendChild(input);
}

function addImage() {
    let wrapper = document.getElementById("image-wrapper");
    let input = document.createElement("input");
    input.type = "file";
    input.name = "image[]";
    input.className = "form-control form-control-sm mb-2";
    input.accept = "image/*";
    wrapper.appendChild(input);
}
</script>
  

<script>
function addProposalDoc() {
  let wrapper = document.getElementById("proposal-docs-wrapper");
  let input = document.createElement("input");
  input.type = "file";
  input.name = "proposal_documents[]";
  input.classList = "form-control form-control-sm mb-2";
  wrapper.appendChild(input);
}
function addImage() {
  let wrapper = document.getElementById("image-wrapper");
  if (wrapper.querySelectorAll("input").length >= 10) {
    AcquiUI.warning("Maximum 10 images allowed!", 'Limit Reached');
    return;
  }
  let input = document.createElement("input");
  input.type = "file";
  input.name = "opportunity_images[]";
  input.classList = "form-control form-control-sm mb-2";
  input.accept = "image/*";
  wrapper.appendChild(input);
}
</script>



</div>
</div>

<!-- Buyer Bids & Interest -->
<div id="leads" class="buyer-tab-content">
  <?php
  $sp_all_bids_cnt = !empty($taxlist5) ? count($taxlist5) : 0;
  $sp_open_bids_cnt = !empty($taxlist4) ? count($taxlist4) : 0;
  $sp_rej_bids_cnt = !empty($taxlist3) ? count($taxlist3) : 0;
  ?>
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Buyer Bids &amp; Interest</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Review incoming inquiries and accept or reject buyer bids.</p>
      </div>
      <div class="amf-sp-subtabs" role="tablist" aria-label="Filter buyer bids">
        <button type="button" class="amf-sp-subtab-btn is-active" data-bid-pane="spBidsAll">
          All Bids <span class="amf-sp-subtab-count"><?= $sp_all_bids_cnt ?></span>
        </button>
        <button type="button" class="amf-sp-subtab-btn" data-bid-pane="spBidsOpen">
          Open <span class="amf-sp-subtab-count"><?= $sp_open_bids_cnt ?></span>
        </button>
        <button type="button" class="amf-sp-subtab-btn" data-bid-pane="spBidsRejected">
          Rejected <span class="amf-sp-subtab-count"><?= $sp_rej_bids_cnt ?></span>
        </button>
      </div>
    </div>

    <!-- All Bids Pane -->
    <div id="spBidsAll" class="js-sp-bid-pane">
      <?php if (!empty($taxlist5)): ?>
        <div class="table-responsive">
          <table class="table amf-sp-table mb-0">
            <thead>
              <tr>
                <th>Bid / Proposal</th>
                <th>Company Name</th>
                <th>Proposal Title</th>
                <th>Status</th>
                <th>Buyer Name</th>
                <th>Bid Amount</th>
                <th>Created Date</th>
                <th class="text-end">Response</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sp_wf_map = array(
                'pending_review'       => array('Pending Review', 'is-warning'),
                'counter_offered'       => array('Counter Offered', 'is-info'),
                'buyer_counter_offered' => array('Counter Offer Received', 'is-info'),
                'withdrawn'             => array('Withdrawn', 'is-neutral'),
                'counter_accepted'     => array('Counter Accepted', 'is-success'),
                'counter_rejected'     => array('Counter Rejected', 'is-danger'),
                'bid_accepted'         => array('Bid Accepted', 'is-success'),
                'rejected'             => array('Rejected', 'is-danger'),
                'pending_documents'    => array('Pending Documents', 'is-warning'),
                'under_verification'   => array('Under Verification', 'is-info'),
                'documents_approved'   => array('Documents Approved', 'is-success'),
                'ready_to_create_deal' => array('Ready to Create Deal', 'is-success'),
                'deal_created'         => array('Deal Created', 'is-teal'),
                'active'               => array('Active', 'is-success'),
                'completed'            => array('Completed', 'is-info'),
              );
              foreach ($taxlist5 as $getdata):
                $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
                $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
                $stCode = isset($getdata['status']) ? (int)$getdata['status'] : 0;
                $hasCounter = !empty($getdata['counter_amount']);
                $wfStage = trim((string)($getdata['workflow_stage'] ?? ''));
                if ($wfStage !== '' && isset($sp_wf_map[$wfStage])) {
                  $stBadge = $sp_wf_map[$wfStage];
                } elseif ($stCode === 2 && $hasCounter) {
                  $stBadge = array('Counter Offered', 'is-info');
                } else {
                  $stBadgeMap = array(
                    0 => array('Pending Review', 'is-warning'),
                    1 => array('Bid Accepted', 'is-success'),
                    2 => array('Rejected', 'is-danger'),
                    3 => array('Completed', 'is-info'),
                    4 => array('Active', 'is-warning'),
                  );
                  $stBadge = $stBadgeMap[$stCode] ?? array('Unknown', 'is-neutral');
                }
              ?>
                <tr>
                  <td class="text-nowrap">
                    <div class="fw-semibold">BID-<?php echo (int)$getdata['id']; ?></div>
                    <div class="text-muted small">PR-<?php echo (!empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'); ?></div>
                    <?php if (!empty($getdata['deal_code'])): ?>
                      <div class="text-success small fw-semibold"><?php echo htmlspecialchars((string)$getdata['deal_code'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="fw-medium"><?php echo htmlspecialchars(!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><span class="amf-sp-badge <?= $stBadge[1] ?>"><?= $stBadge[0] ?></span></td>
                  <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="fw-semibold text-nowrap">
                    <?php echo !empty($getdata['comment']) ? htmlspecialchars(am_format_currency($getdata['comment'], $category2['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8') : '—'; ?>
                    <?php if (!empty($getdata['counter_amount'])): ?>
                      <div class="text-primary small fw-normal">Counter: <?php echo htmlspecialchars(am_format_currency($getdata['counter_amount'], $category2['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['created_date']) ? $getdata['created_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="text-end text-nowrap">
                    <div class="d-inline-flex align-items-center gap-1">
                      <button type="button" class="amf-sp-btn-accept js-bid-status-btn" data-userid="<?php echo (int)$getdata['id']; ?>" data-status="1">
                        <i class="fa-solid fa-check" aria-hidden="true"></i> Accept
                      </button>
                      <button type="button" class="amf-sp-btn-reject js-bid-status-btn" data-userid="<?php echo (int)$getdata['id']; ?>" data-status="2">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i> Reject
                      </button>
                      <?php if ((int)($getdata['accept_status'] ?? 0) !== 1): ?>
                        <button type="button" class="btn btn-outline-primary btn-sm js-counter-bid-btn"
                          data-bid-id="<?php echo (int)$getdata['id']; ?>"
                          data-buyer-amt="<?php echo htmlspecialchars((string)($getdata['comment'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                          data-counter-amt="<?php echo htmlspecialchars((string)($getdata['counter_amount'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                          data-counter-note="<?php echo htmlspecialchars((string)($getdata['counter_note'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                          <i class="fa-solid fa-reply" aria-hidden="true"></i> Counter
                        </button>
                      <?php endif; ?>
                      <button type="button" class="btn btn-outline-secondary btn-sm js-bid-history-btn" data-bid-id="<?php echo (int)$getdata['id']; ?>" title="View Negotiation History">
                        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
                      </button>
                      <a href="<?php echo base_url('Welcome/bid_details/' . (int)$getdata['id']); ?>" class="btn btn-outline-dark btn-sm" title="Open Bid Details">Details</a>
                      <?php if ((int)($getdata['accept_status'] ?? 0) === 1): ?>
                        <?php if ((int)($getdata['seller_docs_status'] ?? 0) < 1): ?>
                          <button type="button" class="btn btn-outline-primary btn-sm js-sp-wf-btn" data-url="Welcome/mark_docs_submitted" data-bid-id="<?php echo (int)$getdata['id']; ?>">Docs Submitted</button>
                        <?php elseif ((int)($getdata['buyer_docs_status'] ?? 0) >= 1 && (int)($getdata['seller_docs_status'] ?? 0) < 2): ?>
                          <button type="button" class="btn btn-outline-success btn-sm js-sp-wf-btn" data-url="Welcome/verify_deal_docs" data-bid-id="<?php echo (int)$getdata['id']; ?>">Approve Docs</button>
                        <?php elseif ((int)($getdata['seller_docs_status'] ?? 0) === 2 && (int)($getdata['buyer_docs_status'] ?? 0) === 2 && empty($getdata['deal_code'])): ?>
                          <button type="button" class="btn btn-success btn-sm js-sp-wf-btn" data-url="Welcome/create_deal_from_bid" data-bid-id="<?php echo (int)$getdata['id']; ?>">Create Deal</button>
                        <?php endif; ?>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="amf-sp-empty">
          <div class="amf-sp-empty-icon"><i class="fa-solid fa-gavel" aria-hidden="true"></i></div>
          <h3 class="amf-sp-empty-title">No buyer bids received yet</h3>
          <p class="amf-sp-empty-desc">When buyers express interest or place bids on your proposals, they will appear here.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Open Bids Pane -->
    <div id="spBidsOpen" class="js-sp-bid-pane d-none">
      <?php if (!empty($taxlist4)): ?>
        <div class="table-responsive">
          <table class="table amf-sp-table mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Company Name</th>
                <th>Status</th>
                <th>Buyer Name</th>
                <th>Bid Amount</th>
                <th>Created Date</th>
                <th class="text-end">Response</th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($taxlist4 as $getdata):
                $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
                $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
              ?>
                <tr>
                  <td class="fw-semibold text-nowrap">#<?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
                  <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><span class="amf-sp-badge is-warning">Submitted</span></td>
                  <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="fw-semibold text-nowrap">
                    <?php echo !empty($getdata['comment']) ? htmlspecialchars(am_format_currency($getdata['comment'], $category2['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8') : '—'; ?>
                    <?php if (!empty($getdata['counter_amount'])): ?>
                      <div class="text-primary small fw-normal">Counter: <?php echo htmlspecialchars(am_format_currency($getdata['counter_amount'], $category2['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['created_date']) ? $getdata['created_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="text-end text-nowrap">
                    <div class="d-inline-flex align-items-center gap-1">
                      <button type="button" class="amf-sp-btn-accept js-bid-status-btn" data-userid="<?php echo (int)$getdata['id']; ?>" data-status="1">
                        <i class="fa-solid fa-check" aria-hidden="true"></i> Accept
                      </button>
                      <button type="button" class="amf-sp-btn-reject js-bid-status-btn" data-userid="<?php echo (int)$getdata['id']; ?>" data-status="2">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i> Reject
                      </button>
                      <?php if ((int)($getdata['accept_status'] ?? 0) !== 1): ?>
                        <button type="button" class="btn btn-outline-primary btn-sm js-counter-bid-btn"
                          data-bid-id="<?php echo (int)$getdata['id']; ?>"
                          data-buyer-amt="<?php echo htmlspecialchars((string)($getdata['comment'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                          data-counter-amt="<?php echo htmlspecialchars((string)($getdata['counter_amount'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                          data-counter-note="<?php echo htmlspecialchars((string)($getdata['counter_note'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                          <i class="fa-solid fa-reply" aria-hidden="true"></i> Counter
                        </button>
                      <?php endif; ?>
                      <button type="button" class="btn btn-outline-secondary btn-sm js-bid-history-btn" data-bid-id="<?php echo (int)$getdata['id']; ?>" title="View Negotiation History">
                        <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> History
                      </button>
                      <a href="<?php echo base_url('Welcome/bid_details/' . (int)$getdata['id']); ?>" class="btn btn-outline-dark btn-sm" title="Open Bid Details">Details</a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="amf-sp-empty">
          <div class="amf-sp-empty-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></div>
          <h3 class="amf-sp-empty-title">No open bids</h3>
          <p class="amf-sp-empty-desc">All pending buyer inquiries have been reviewed.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Rejected Bids Pane -->
    <div id="spBidsRejected" class="js-sp-bid-pane d-none">
      <?php if (!empty($taxlist3)): ?>
        <div class="table-responsive">
          <table class="table amf-sp-table mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Company Name</th>
                <th>Status</th>
                <th>Buyer Name</th>
                <th>Bid Amount</th>
                <th>Counter Offer</th>
                <th>Created Date</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($taxlist3 as $getdata):
                $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
                $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
              ?>
                <tr>
                  <td class="fw-semibold text-nowrap">#<?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
                  <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <?php if (!empty($getdata['counter_amount'])): ?>
                      <span class="amf-sp-badge is-info">Counter Bid</span>
                    <?php else: ?>
                      <span class="amf-sp-badge is-danger">Rejected</span>
                    <?php endif; ?>
                  </td>
                  <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="fw-semibold text-nowrap"><?php echo htmlspecialchars(!empty($getdata['comment']) ? $getdata['comment'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="text-nowrap">
                    <?php if (!empty($getdata['counter_amount'])): ?>
                      <span class="fw-semibold text-primary"><?php echo htmlspecialchars(am_format_currency($getdata['counter_amount'], $category2['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8'); ?></span>
                      <?php if (!empty($getdata['counter_note'])): ?>
                        <div class="text-muted small"><?php echo htmlspecialchars((string)$getdata['counter_note'], ENT_QUOTES, 'UTF-8'); ?></div>
                      <?php endif; ?>
                    <?php else: ?>
                      <span class="text-muted">—</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['created_date']) ? $getdata['created_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-outline-primary btn-sm js-counter-bid-btn"
                      data-bid-id="<?php echo (int)$getdata['id']; ?>"
                      data-buyer-amt="<?php echo htmlspecialchars((string)($getdata['comment'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                      data-counter-amt="<?php echo htmlspecialchars((string)($getdata['counter_amount'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                      data-counter-note="<?php echo htmlspecialchars((string)($getdata['counter_note'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                      <i class="fa-solid fa-reply" aria-hidden="true"></i> <?php echo !empty($getdata['counter_amount']) ? 'Update Counter' : 'Counter Bid'; ?>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="amf-sp-empty">
          <div class="amf-sp-empty-icon"><i class="fa-regular fa-circle-xmark" aria-hidden="true"></i></div>
          <h3 class="amf-sp-empty-title">No rejected bids</h3>
          <p class="amf-sp-empty-desc">There are no rejected buyer inquiries on your account.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
  // Sub-tab switching inside Buyer Bids & Interest
  document.querySelectorAll('#leads .amf-sp-subtab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var targetId = btn.getAttribute('data-bid-pane');
      document.querySelectorAll('#leads .amf-sp-subtab-btn').forEach(function(b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      document.querySelectorAll('#leads .js-sp-bid-pane').forEach(function(pane) {
        pane.classList.toggle('d-none', pane.id !== targetId);
      });
    });
  });

  // Scoped Accept/Reject listener (prevents firing on unrelated buttons like Update Profile)
  document.querySelectorAll('#leads .js-bid-status-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var userId = this.getAttribute('data-userid');
      var status = this.getAttribute('data-status');
      if (!userId || !status) return;

      fetch("<?php echo base_url('Welcome/acceptstatus'); ?>", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(userId) + "&accept_status=" + encodeURIComponent(status)
      })
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (data.status === "success") {
          if (String(status) === "2" && typeof Swal !== 'undefined') {
            Swal.fire({
              title: 'Bid Rejected',
              text: 'Would you like to send a counter bid to this buyer?',
              icon: 'info',
              showCancelButton: true,
              confirmButtonText: 'Send Counter Bid',
              cancelButtonText: 'Done',
              confirmButtonColor: '#091D32'
            }).then(function(result) {
              if (result.isConfirmed) {
                openCounterModal(userId, '', '', '');
              } else {
                location.reload();
              }
            });
          } else if (typeof Swal !== 'undefined') {
            Swal.fire({ title: 'Updated', text: 'Bid status updated successfully.', icon: 'success', confirmButtonColor: '#091D32' })
              .then(function() { location.reload(); });
          } else {
            AcquiUI.success("Bid status updated successfully.").then(function() { location.reload(); });
          }
        } else {
          AcquiUI.error(data.message || "Failed to update");
        }
      })
      .catch(function(err) {
        AcquiUI.error("Request failed");
        console.error(err);
      });
    });
  });

  function openCounterModal(bidId, buyerAmt, counterAmt, counterNote) {
    document.getElementById('cbBidId').value = bidId || '';
    document.getElementById('cbBuyerAmt').textContent = buyerAmt ? buyerAmt : '—';
    document.getElementById('cbAmount').value = counterAmt || '';
    document.getElementById('cbNote').value = counterNote || '';
    var errEl = document.getElementById('cbError');
    if (errEl) { errEl.classList.add('d-none'); errEl.textContent = ''; }
    var modalEl = document.getElementById('counterBidModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  }

  document.querySelectorAll('#leads .js-sp-wf-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var bidId = btn.getAttribute('data-bid-id');
      var path = btn.getAttribute('data-url');
      fetch("<?php echo base_url(); ?>" + path, {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded", "X-Requested-With": "XMLHttpRequest" },
        body: "id=" + encodeURIComponent(bidId)
      })
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (data.status === 'success') {
          AcquiUI.success(data.message || 'Updated').then(function() { location.reload(); });
        } else {
          AcquiUI.error(data.message || 'Unable to update.');
        }
      });
    });
  });

  document.querySelectorAll('#leads .js-bid-history-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var bidId = btn.getAttribute('data-bid-id');
      var body = document.getElementById('bhModalBody');
      var title = document.getElementById('bhModalLabel');
      if (title) title.textContent = 'Negotiation History — BID-' + bidId;
      if (body) body.innerHTML = '<div class="text-muted small py-3 text-center">Loading history...</div>';
      var modalEl = document.getElementById('bidHistoryModal');
      if (modalEl && typeof bootstrap !== 'undefined') bootstrap.Modal.getOrCreateInstance(modalEl).show();
      fetch("<?php echo base_url('Welcome/bid_history/'); ?>" + encodeURIComponent(bidId), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      }).then(function(r){ return r.json(); }).then(function(d){
        if (!d || d.status !== 'success') {
          body.innerHTML = '<div class="alert alert-danger py-2 small mb-0">' + (d && d.message ? d.message : 'Unable to load history.') + '</div>';
          return;
        }
        if (!d.history || !d.history.length) {
          body.innerHTML = '<div class="text-muted small py-3 text-center">No negotiation history recorded yet.</div>';
          return;
        }
        var labelMap = {
          bid_submitted: 'Bid Submitted',
          counter_offered: 'Counter Offer',
          counter_accepted: 'Counter Accepted',
          counter_rejected: 'Counter Rejected',
          bid_accepted: 'Bid Accepted',
          bid_rejected: 'Bid Rejected'
        };
        var esc = function(s){ var el = document.createElement('div'); el.textContent = s == null ? '' : String(s); return el.innerHTML; };
        var html = '<div class="list-group list-group-flush">';
        d.history.forEach(function(ev) {
          var roleBadge = ev.actor_role === 'seller' ? '<span class="badge bg-dark me-1">Seller</span>' : '<span class="badge bg-primary me-1">Buyer</span>';
          var evLabel = labelMap[ev.event_type] || ev.event_type;
          html += '<div class="list-group-item px-0">'
            + '<div class="d-flex justify-content-between align-items-center">'
            + '<div>' + roleBadge + '<strong>' + esc(evLabel) + '</strong></div>'
            + '<small class="text-muted">' + esc(ev.display_time || ev.created_at) + '</small></div>'
            + (ev.amount ? '<div class="mt-1 small">Amount: <strong>' + esc(ev.display_amount || (window.AcquiUI ? AcquiUI.formatCurrency(ev.amount, d.currency || 'INR') : ev.amount)) + '</strong></div>' : '')
            + (ev.note ? '<div class="mt-1 small text-muted">' + esc(ev.note) + '</div>' : '')
            + '</div>';
        });
        html += '</div>';
        body.innerHTML = html;
      }).catch(function(){
        body.innerHTML = '<div class="alert alert-danger py-2 small mb-0">Failed to load history.</div>';
      });
    });
  });

  document.querySelectorAll('#leads .js-counter-bid-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      openCounterModal(
        btn.getAttribute('data-bid-id'),
        btn.getAttribute('data-buyer-amt'),
        btn.getAttribute('data-counter-amt'),
        btn.getAttribute('data-counter-note')
      );
    });
  });

  var cbForm = document.getElementById('counterBidForm');
  if (cbForm) {
    cbForm.addEventListener('submit', function(e) {
      e.preventDefault();
      var bidId = document.getElementById('cbBidId').value;
      var amt = document.getElementById('cbAmount').value.trim();
      var note = document.getElementById('cbNote').value.trim();
      var errEl = document.getElementById('cbError');
      if (!bidId || amt === '' || isNaN(amt) || Number(amt) <= 0) {
        errEl.textContent = 'Please enter a valid positive counter bid amount.';
        errEl.classList.remove('d-none');
        return;
      }
      fetch("<?php echo base_url('Welcome/counterbid'); ?>", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded", "X-Requested-With": "XMLHttpRequest" },
        body: "id=" + encodeURIComponent(bidId) + "&counter_amount=" + encodeURIComponent(amt) + "&counter_note=" + encodeURIComponent(note)
      })
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (data.status === 'success') {
          var modalEl = document.getElementById('counterBidModal');
          if (modalEl && typeof bootstrap !== 'undefined') {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          }
          if (typeof Swal !== 'undefined') {
            Swal.fire({ title: 'Counter Bid Sent', text: data.message, icon: 'success', confirmButtonColor: '#091D32' })
              .then(function() { location.reload(); });
          } else {
            AcquiUI.success(data.message).then(function() { location.reload(); });
          }
        } else {
          errEl.textContent = data.message || 'Failed to save counter bid.';
          errEl.classList.remove('d-none');
        }
      })
      .catch(function() {
        errEl.textContent = 'Request failed. Please try again.';
        errEl.classList.remove('d-none');
      });
    });
  }
});
</script>

<!-- Bid & Counter-Bid History Modal -->
<div class="modal fade" id="bidHistoryModal" tabindex="-1" aria-labelledby="bhModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bhModalLabel">Negotiation History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="bhModalBody"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Counter Bid Modal -->
<div class="modal fade" id="counterBidModal" tabindex="-1" aria-labelledby="counterBidModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="counterBidForm" method="post" action="<?php echo base_url('Welcome/counterbid'); ?>">
        <div class="modal-header">
          <h5 class="modal-title" id="counterBidModalLabel">Send Counter Bid</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="cbBidId" name="id" value="">
          <p class="text-muted small mb-2">Buyer Bid Amount: <strong id="cbBuyerAmt">—</strong></p>
          <div class="mb-3">
            <label for="cbAmount" class="form-label">Counter Bid Amount *</label>
            <input type="number" step="0.01" min="1" class="form-control" id="cbAmount" name="counter_amount" required>
          </div>
          <div class="mb-2">
            <label for="cbNote" class="form-label">Note to Buyer (Optional)</label>
            <textarea class="form-control" id="cbNote" name="counter_note" rows="3" maxlength="500" placeholder="Optional message or terms..."></textarea>
          </div>
          <div id="cbError" class="alert alert-danger py-2 px-3 small d-none mb-0"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Send Counter Bid</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit/Action Modal -->
<div class="modal fade" id="bidActionModal" tabindex="-1" aria-labelledby="bidActionModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bidActionModalLabel">Bid Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Do you want to accept or reject this bid?</p>
        <input type="hidden" id="selectedBidId" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" id="acceptBidBtn">Accept</button>
        <button type="button" class="btn btn-danger" id="rejectBidBtn">Reject</button>
      </div>
    </div>
  </div>
</div>

<!-- My Plan -->
<div id="assignedplan" class="buyer-tab-content" style="display: none;">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Subscription Plans</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Choose a plan to publish and manage your proposals on AcquiMerge.</p>
      </div>
    </div>

    <div class="row g-3">
      <?php
      if (!empty($taxlist12)) {
          $user_id = $this->session->userdata(USER_SESSION)['id'] ?? 0;
          $currentUser = $this->db->get_where('customerlist', ['id' => $user_id])->row_array();
          $activePlanId = $currentUser['plan_id'] ?? 0;

          foreach ($taxlist12 as $getdata) {
              $is_active_plan = ($getdata['id'] == $activePlanId);
      ?>
          <div class="col-md-6 col-xl-4">
            <div class="amf-sp-plan-card <?= $is_active_plan ? 'is-active-plan' : ''; ?>">
              <div class="d-flex align-items-center justify-content-between gap-2">
                <h3 class="amf-sp-plan-name"><?= htmlspecialchars($getdata['plan_name'] ?? 'Plan', ENT_QUOTES, 'UTF-8'); ?></h3>
                <?php if ($is_active_plan): ?>
                  <span class="amf-sp-badge is-success"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active</span>
                <?php endif; ?>
              </div>

              <div class="amf-sp-plan-price">
                &#8377; <?= htmlspecialchars($getdata['price'] ?? '0', ENT_QUOTES, 'UTF-8'); ?>
                <small>/ plan</small>
              </div>

              <ul class="amf-sp-plan-features">
                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Proposal Limit: <strong><?= htmlspecialchars($getdata['oppounity_limit'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></strong></li>
                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Priority Support</li>
                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Access to Premium Deals</li>
                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Dashboard Reports</li>
              </ul>

              <div class="mt-auto">
                <?php if ($is_active_plan): ?>
                  <button type="button" class="btn-sp-outline w-100 justify-content-center" disabled style="opacity:0.75;cursor:default;">
                    <i class="fa-solid fa-check" aria-hidden="true"></i> Activated
                  </button>
                <?php else: ?>
                  <form method="post" action="<?= base_url('Welcome/planpost'); ?>">
                    <input type="hidden" name="plan_id" value="<?= (int)$getdata['id']; ?>">
                    <button type="submit" class="btn-sp-accent w-100 justify-content-center">
                      Pay &amp; Activate Plan
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
      <?php
          }
      } else {
      ?>
          <div class="col-12">
            <div class="amf-sp-empty">
              <div class="amf-sp-empty-icon"><i class="fa-regular fa-credit-card" aria-hidden="true"></i></div>
              <h3 class="amf-sp-empty-title">No plans available</h3>
              <p class="amf-sp-empty-desc">No subscription plans are currently assigned or available.</p>
            </div>
          </div>
      <?php } ?>
    </div>
  </div>
</div>

<!-- Asset Closure -->
<div id="assetclosure" class="buyer-tab-content">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Asset Closure</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Submit handover comments and final asset closure files for completed deals.</p>
      </div>
      <span class="amf-sp-count-pill"><?php echo !empty($taxlist10) ? count($taxlist10) : 0; ?> Deals</span>
    </div>

    <?php if (!empty($taxlist10)): ?>
      <div class="table-responsive">
        <table class="table amf-sp-table mb-0">
          <thead>
            <tr>
              <th>Deal ID</th>
              <th>Asset Name</th>
              <th>Buyer</th>
              <th>Seller</th>
              <th>Deal Amount</th>
              <th>Asset Value</th>
              <th>Status</th>
              <th>Closure File</th>
              <th>Closure Date</th>
              <th>Comment</th>
              <th>Asset File(s)</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 1;
            foreach ($taxlist10 as $getdata) {
              $ac_form_id = 'spAssetClosureForm_' . (int)$count;
              $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
              $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));
              $category4 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
              $category5 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id'], 'user_id' => $getdata['buyer_id'], 'accept_status' => 1));
              if (empty($category5)) {
                $category5 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id'], 'accept_status' => 1));
              }
            ?>
            <tr>
              <td class="fw-semibold text-nowrap">DL<?php echo (!empty($category4['id']) ? (int)$category4['id'] : '—'); ?></td>
              <td class="fw-medium"><?php echo htmlspecialchars(!empty($category4['opportunity_title']) ? $category4['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category3['full_name']) ? $category3['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category2['full_name']) ? $category2['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="text-nowrap"><?php echo htmlspecialchars(!empty($category5['comment']) ? $category5['comment'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="text-nowrap fw-semibold"><?php echo htmlspecialchars(!empty($getdata['transation_value']) ? $getdata['transation_value'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><span class="amf-sp-badge is-success">Complete</span></td>
              <td class="text-nowrap">
                <?php if (!empty($getdata['agreement_file'])) { ?>
                  <a href="<?php echo base_url('Welcome/file/financial/' . (int)$getdata['id'] . '/agreement_file'); ?>" target="_blank" rel="noopener" class="amf-sp-icon-btn" title="View Closure File">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                  </a>
                <?php } else { echo '<span class="text-muted">No file</span>'; } ?>
              </td>
              <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['closer_date']) ? $getdata['closer_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td style="min-width:190px;">
                <form id="<?php echo $ac_form_id; ?>" enctype="multipart/form-data" method="post" action="<?php echo base_url('Welcome/assetscloser'); ?>">
                  <input type="hidden" name="deal_id" value="<?php echo !empty($getdata['deal_id']) ? htmlspecialchars($getdata['deal_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="buyer_id" value="<?php echo !empty($getdata['user_id']) ? htmlspecialchars($getdata['user_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="seller_id" value="<?php echo !empty($getdata['seller_id']) ? htmlspecialchars($getdata['seller_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? htmlspecialchars($tax_data['id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                </form>
                <textarea form="<?php echo $ac_form_id; ?>" name="comment" class="form-control form-control-sm" rows="2" placeholder="Enter comment..." required></textarea>
              </td>
              <td style="min-width:200px;">
                <div class="js-ac-files-container">
                  <input form="<?php echo $ac_form_id; ?>" type="file" name="closer_file[]" class="form-control form-control-sm mb-2" required>
                </div>
                <button type="button" class="btn-sp-outline py-1 px-2" style="font-size:11.5px;" data-form-id="<?php echo $ac_form_id; ?>" onclick="addMoreFiles(this)">+ Add File</button>
              </td>
              <td class="text-end text-nowrap">
                <button form="<?php echo $ac_form_id; ?>" type="submit" class="btn-sp-primary py-1 px-3">
                  <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Send
                </button>
              </td>
            </tr>
            <?php
              $count++;
            }
            ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-sp-empty">
        <div class="amf-sp-empty-icon"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></div>
        <h3 class="amf-sp-empty-title">No asset closures ready</h3>
        <p class="amf-sp-empty-desc">Deals that complete financial closure will appear here for final asset handover.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function addMoreFiles(btn) {
    var container = btn && btn.parentElement ? btn.parentElement.querySelector('.js-ac-files-container') : null;
    if (!container) return;
    var input = document.createElement("input");
    input.type = "file";
    input.name = "closer_file[]";
    input.className = "form-control form-control-sm mb-2";
    var formId = btn.getAttribute('data-form-id');
    if (formId) input.setAttribute('form', formId);
    container.appendChild(input);
  }
</script>



  <div id="dealstatus" class="buyer-tab-content">
    <div class="section-box">
      <h5>Status of Deals</h5>
      <ul class="list-group">
             <table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Deal ID</th>
      <th>Proposal Title</th>
      <th>Price</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $count = 1; 
    if (!empty($taxlist21)) {
        foreach ($taxlist21 as $getdata) { ?>
          <tr>
            <td><?= $count; ?></td>
            <td><?= !empty($getdata['id']) ? $getdata['id'] : 'none'; ?></td>
            <td><?= !empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'; ?></td>
            <td><?= !empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'; ?></td>
            <td>
              <?php if ($getdata['status'] == 1): ?>
                <span class="badge bg-success">Active</span>
              <?php else: ?>
                <span class="badge bg-danger">Inactive</span>
              <?php endif; ?>
            </td>
          </tr>
    <?php 
          $count++;
        }
    } else { ?>
      <tr>
        <td colspan="4" class="text-center">No Deals Found</td>
      </tr>
    <?php } ?>
  </tbody>
</table>

      </ul>
    </div>
  </div>




  <!-- Notifications -->
  <div id="notifications" class="buyer-tab-content">
    <div class="amf-sp-panel mb-0">
      <div class="amf-sp-panel-header">
        <div>
          <h2 class="amf-sp-panel-title">Proposal Status Updates</h2>
          <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Current status across your submitted proposals.</p>
        </div>
        <span class="amf-sp-count-pill"><?php echo !empty($taxlist21) ? count($taxlist21) : 0; ?> Updates</span>
      </div>
      <?php if (!empty($taxlist21)): ?>
        <div class="table-responsive">
          <table class="table amf-sp-table mb-0">
            <thead>
              <tr>
                <th>Deal ID</th>
                <th>Proposal Title</th>
                <th>Category</th>
                <th>Business Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($taxlist21 as $getdata) {
                  $category1 = $this->Common_model->getSingleRecordById('category', array('id' => $getdata['category']));
                  $category2 = $this->Common_model->getSingleRecordById('business', array('id' => $getdata['business_id']));
              ?>
              <tr>
                <td class="fw-semibold text-nowrap">DEL<?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
                <td class="fw-medium"><?php echo htmlspecialchars(!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category1['category_name']) ? $category1['category_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category2['company_name']) ? $category2['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><div class="text-truncate" style="max-width:200px;"><?php echo htmlspecialchars(!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : '—', ENT_QUOTES, 'UTF-8'); ?></div></td>
                <td class="text-nowrap"><?php echo htmlspecialchars(!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                  <?php
                    if (isset($getdata['status'])) {
                        if ($getdata['status'] == 1) {
                            echo '<span class="amf-sp-badge is-success">Active</span>';
                        } elseif ($getdata['status'] == 0) {
                            echo '<span class="amf-sp-badge is-warning">Inactive</span>';
                        } elseif ($getdata['status'] == 4) {
                            echo '<span class="amf-sp-badge is-info">Assigned</span>';
                        } else {
                            echo '<span class="amf-sp-badge is-neutral">Unknown</span>';
                        }
                    } else {
                        echo '<span class="amf-sp-badge is-neutral">N/A</span>';
                    }
                  ?>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="amf-sp-empty">
          <div class="amf-sp-empty-icon"><i class="fa-regular fa-bell" aria-hidden="true"></i></div>
          <h3 class="amf-sp-empty-title">No updates yet</h3>
          <p class="amf-sp-empty-desc">Proposal status changes will appear here.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

 <!-- Counter-Sign Agreement (existing DOM ID #logout preserved) -->
 <div id="logout" class="buyer-tab-content">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Counter-Sign Agreement</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Review buyer-signed agreements and upload your counter-signed copy.</p>
      </div>
      <span class="amf-sp-count-pill"><?php echo !empty($taxlist7) ? count($taxlist7) : 0; ?> Agreements</span>
    </div>

    <?php if (!empty($taxlist7)): ?>
      <div class="table-responsive">
        <table class="table amf-sp-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Agreement</th>
              <th>Buyer Signed File</th>
              <th>Buyer Status</th>
              <th>Seller Status</th>
              <th>Comment</th>
              <th>Upload Counter-Signed</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 1;
            foreach ($taxlist7 as $getdata) {
              $cs_form_id = 'spCounterSignForm_' . (int)$count;
            ?>
              <tr>
                <td><?php echo $count; ?></td>
                <td class="fw-semibold text-nowrap">DEL<?php echo (!empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'); ?></td>
                <td class="text-nowrap">
                  <?php if (!empty($getdata['buyer_assign'])): ?>
                    <div class="d-inline-flex align-items-center gap-1">
                      <a href="<?php echo base_url('Welcome/file/agreement/' . (int)$getdata['id'] . '/buyer_assign'); ?>" target="_blank" rel="noopener" class="amf-sp-icon-btn" title="View File">
                        <i class="fa-regular fa-eye" aria-hidden="true"></i>
                      </a>
                      <a href="<?php echo base_url('Welcome/file/agreement/' . (int)$getdata['id'] . '/buyer_assign?download=1'); ?>" class="amf-sp-icon-btn" title="Download File">
                        <i class="fa-solid fa-download" aria-hidden="true"></i>
                      </a>
                    </div>
                  <?php else: ?>
                    <span class="text-muted">No file</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($getdata['buyer_status']) && $getdata['buyer_status'] == 1): ?>
                    <span class="amf-sp-badge is-success">Complete</span>
                  <?php else: ?>
                    <span class="amf-sp-badge is-warning">Pending</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($getdata['seller_status']) && $getdata['seller_status'] == 1): ?>
                    <span class="amf-sp-badge is-success">Complete</span>
                  <?php else: ?>
                    <span class="amf-sp-badge is-warning">Pending</span>
                  <?php endif; ?>
                </td>
                <td style="min-width:190px;">
                  <form id="<?php echo $cs_form_id; ?>" enctype="multipart/form-data" method="post" action="<?php echo base_url('Welcome/assignselleragreement'); ?>">
                    <input type="hidden" name="deal_id" value="<?php echo htmlspecialchars($getdata['deal_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="buyer_id" value="<?php echo htmlspecialchars($getdata['buyer_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="seller_id" value="<?php echo htmlspecialchars($getdata['seller_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </form>
                  <textarea form="<?php echo $cs_form_id; ?>" class="form-control form-control-sm" name="comment" rows="2" placeholder="Enter your comment..."><?php echo !empty($getdata['comment']) ? htmlspecialchars($getdata['comment'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                </td>
                <td style="min-width:210px;">
                  <input form="<?php echo $cs_form_id; ?>" type="file" class="form-control form-control-sm mb-2" name="seller_assign" required>
                  <button form="<?php echo $cs_form_id; ?>" type="submit" name="submit" class="btn-sp-primary py-1 px-3 w-100 justify-content-center">
                    <i class="fa-solid fa-upload" aria-hidden="true"></i> Upload
                  </button>
                </td>
              </tr>
            <?php
              $count++;
            }
            ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-sp-empty">
        <div class="amf-sp-empty-icon"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></div>
        <h3 class="amf-sp-empty-title">No agreements awaiting counter-signature</h3>
        <p class="amf-sp-empty-desc">Once buyers sign an uploaded agreement, it will appear here for your counter-signature.</p>
      </div>
    <?php endif; ?>
  </div>
</div>



<?php 
$userdata = $this->session->userdata(USER_SESSION);
?>
<!-- Documents & Verification -->
<div id="documents" class="buyer-tab-content">
  <?php
  $sp_doc_show_view_btn = true;
  include(APPPATH . 'views/partials/seller_documents_section.php');
  ?>
</div>




<!-- payment Tab -->
<div id="payment" class="buyer-tab-content">
  <div class="section-box">
    <h5>Payment</h5>
    <div style="background:#fff; padding:20px; border-radius:8px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1); width:300px;">
      <h2 style="margin-bottom:15px;">Make Payment</h2>
      <input type="number" placeholder="Enter Amount" style="margin:10px 0; width:100%; padding:10px;">
      <button style="display:block; width:100%; margin:8px 0; padding:10px; border:none; border-radius:5px; background:#28a745; color:white;">Pay Now</button>
    </div>
  </div>
</div>

<!-- Financial Closure Tab -->
<div id="financialclosure" class="buyer-tab-content">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Financial Closure Ledger</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Review deal amounts, recorded payments, due balances, and closure status.</p>
      </div>
      <span class="amf-sp-count-pill"><?php echo !empty($taxlist7) ? count($taxlist7) : 0; ?> Deals</span>
    </div>

    <?php if (!empty($taxlist7)): ?>
      <div class="table-responsive">
        <table class="table amf-sp-table mb-0">
          <thead>
            <tr>
              <th>Deal ID</th>
              <th>Deal Amount</th>
              <th>Seller Name</th>
              <th>Buyer Name</th>
              <th>Paid Amount</th>
              <th>Due Amount</th>
              <th>Payment Status</th>
              <th>Payment File</th>
              <th>Date Created</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
          foreach ($taxlist7 as $getdata) {
              $category1 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['seller_id']]);
              $category2 = $this->Common_model->getSingleRecordById('oppounity', ['id' => $getdata['deal_id']]);
              $category3 = $this->Common_model->getSingleRecordById('deals_interest', ['deal_id' => $getdata['deal_id'], 'user_id' => $getdata['buyer_id'], 'accept_status' => 1]);
              if (empty($category3)) {
                $category3 = $this->Common_model->getSingleRecordById('deals_interest', ['deal_id' => $getdata['deal_id'], 'accept_status' => 1]);
              }
              $category4 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['buyer_id']]);
              $dealAmount = !empty($category3['comment']) ? $category3['comment'] : 0;

              $this->db->where('deal_id', $getdata['deal_id']);
              $payments = $this->db->get('deal_payment')->result_array();

              $this->db->select("COALESCE(SUM(payment_amount),0) as total_paid");
              $this->db->from("deal_payment");
              $this->db->where("deal_id", $getdata['deal_id']);
              $totalPayment = $this->db->get()->row_array();
              $totalPaid = $totalPayment['total_paid'];
              $dueAmount = $dealAmount - $totalPaid;

              if ($totalPaid == 0) {
                  $closureStatus = "Incomplete";
                  $closureClass = "is-warning";
              } elseif ($totalPaid < $dealAmount) {
                  $closureStatus = "Partial";
                  $closureClass = "is-info";
              } else {
                  $closureStatus = "Completed";
                  $closureClass = "is-success";
              }
          ?>
            <?php if (!empty($payments)): ?>
              <?php foreach ($payments as $index => $pay): ?>
                <tr>
                  <?php if ($index == 0): ?>
                    <td rowspan="<?= count($payments) ?>" class="fw-semibold text-nowrap"><?= "DL" . (int)$getdata['deal_id']; ?></td>
                    <td rowspan="<?= count($payments) ?>" class="text-nowrap fw-medium"><?= htmlspecialchars((string)$dealAmount, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td rowspan="<?= count($payments) ?>"><?= htmlspecialchars(!empty($category1['full_name']) ? $category1['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td rowspan="<?= count($payments) ?>"><?= htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                  <?php endif; ?>

                  <td class="text-nowrap"><?= htmlspecialchars((string)$pay['payment_amount'], ENT_QUOTES, 'UTF-8'); ?></td>
                  <td class="text-nowrap"><?= htmlspecialchars((string)$dueAmount, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <span class="amf-sp-badge <?= ($pay['payment_status'] == 1) ? 'is-info' : 'is-success'; ?>">
                      <?= ($pay['payment_status'] == 1) ? 'Received' : 'Complete'; ?>
                    </span>
                  </td>
                  <td>
                    <?php
                    $files = json_decode($pay['payment_proof'], true);
                    if (!empty($files[0])) {
                        $fileUrl = base_url("Welcome/file/payment/" . (int)$pay['id'] . "/0");
                        echo "<a href='{$fileUrl}' target='_blank' rel='noopener' class='amf-sp-icon-btn' title='View Payment Proof'><i class='fa-regular fa-eye' aria-hidden='true'></i></a>";
                    } else {
                        echo "<span class='text-muted'>No file</span>";
                    }
                    ?>
                  </td>
                  <td class="text-muted text-nowrap"><?= htmlspecialchars((string)$pay['payment_date'], ENT_QUOTES, 'UTF-8'); ?></td>

                  <?php if ($index == 0): ?>
                    <td rowspan="<?= count($payments) ?>" class="text-end text-nowrap">
                      <a href="<?= base_url("welcome/financialclosureedit/" . $getdata['deal_id']); ?>" class="btn-sp-outline py-1 px-2" style="font-size:12px;" title="Edit Financial Closure">
                        <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit
                      </a>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td class="fw-semibold text-nowrap"><?= "DL" . (int)$getdata['deal_id']; ?></td>
                <td class="text-nowrap fw-medium"><?= htmlspecialchars((string)$dealAmount, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars(!empty($category1['full_name']) ? $category1['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?= htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td>0</td>
                <td><?= htmlspecialchars((string)$dueAmount, ENT_QUOTES, 'UTF-8'); ?></td>
                <td><span class="amf-sp-badge is-neutral">No payments</span></td>
                <td><span class="text-muted">—</span></td>
                <td><span class="text-muted">—</span></td>
                <td class="text-end text-nowrap">
                  <a href="<?= base_url("welcome/financialclosureedit/" . $getdata['deal_id']); ?>" class="btn-sp-outline py-1 px-2" style="font-size:12px;">
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit
                  </a>
                </td>
              </tr>
            <?php endif; ?>

            <tr class="amf-sp-row-summary amf-sp-row-group-end">
              <td colspan="4" class="text-end">Deal DL<?= (int)$getdata['deal_id']; ?> Total Paid</td>
              <td><?= htmlspecialchars((string)$totalPaid, ENT_QUOTES, 'UTF-8'); ?></td>
              <td colspan="5" class="text-end">
                Closure Status: <span class="amf-sp-badge <?= $closureClass; ?> ms-1"><?= $closureStatus; ?></span>
              </td>
            </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-sp-empty">
        <div class="amf-sp-empty-icon"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></div>
        <h3 class="amf-sp-empty-title">No financial closures yet</h3>
        <p class="amf-sp-empty-desc">Accepted deals with signed agreements will appear here to track financial completion.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Upload Agreement Tab -->
<div id="uploadagreement" class="buyer-tab-content">
  <div class="amf-sp-panel mb-0">
    <div class="amf-sp-panel-header">
      <div>
        <h2 class="amf-sp-panel-title">Upload Agreement</h2>
        <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Assign and send deal agreements for accepted buyer bids.</p>
      </div>
      <span class="amf-sp-count-pill"><?php echo !empty($taxlist6) ? count($taxlist6) : 0; ?> Accepted Bids</span>
    </div>

    <?php if (!empty($taxlist6)): ?>
      <div class="table-responsive">
        <table class="table amf-sp-table mb-0">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Deal ID</th>
              <th>Seller Name</th>
              <th>Buyer Name</th>
              <th>Bid Amount</th>
              <th>Status</th>
              <th>Agreement File</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $count = 1;
          foreach ($taxlist6 as $getdata) {
              $ua_form_id = 'spUploadAgreementForm_' . (int)$count;
              $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
              $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
          ?>
            <tr>
              <td><?php echo (!empty($getdata['id']) ? (int)$getdata['id'] : '—'); ?></td>
              <td class="fw-semibold text-nowrap">DEL<?php echo (!empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category2['full_name']) ? $category2['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category3['full_name']) ? $category3['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-medium text-nowrap"><?php echo htmlspecialchars(!empty($getdata['comment']) ? $getdata['comment'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
              <td>
                <?php
                  if (isset($getdata['accept_status'])) {
                      if ($getdata['accept_status'] == 1) {
                          echo '<span class="amf-sp-badge is-success">Accepted</span>';
                      } elseif ($getdata['accept_status'] == 0) {
                          echo '<span class="amf-sp-badge is-danger">Rejected</span>';
                      } else {
                          echo '<span class="amf-sp-badge is-warning">Pending</span>';
                      }
                  } else {
                      echo '<span class="amf-sp-badge is-neutral">N/A</span>';
                  }
                ?>
              </td>
              <td style="min-width:220px;">
                <form id="<?php echo $ua_form_id; ?>" enctype="multipart/form-data" method="post" action="<?php echo base_url('Welcome/assignagreement'); ?>">
                  <input type="hidden" name="deal_id" value="<?php echo !empty($getdata['deal_id']) ? htmlspecialchars($getdata['deal_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="buyer_id" value="<?php echo !empty($getdata['user_id']) ? htmlspecialchars($getdata['user_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="seller_id" value="<?php echo !empty($getdata['seller_id']) ? htmlspecialchars($getdata['seller_id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                  <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? htmlspecialchars($tax_data['id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                </form>
                <input form="<?php echo $ua_form_id; ?>" type="file" class="form-control form-control-sm" value="<?php echo !empty($tax_data['document']) ? htmlspecialchars($tax_data['document'], ENT_QUOTES, 'UTF-8') : ''; ?>" name="document" required>
              </td>
              <td class="text-end text-nowrap">
                <button form="<?php echo $ua_form_id; ?>" type="submit" name="submit" class="btn-sp-primary py-1 px-3">
                  <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Send
                </button>
              </td>
            </tr>
          <?php
              $count++;
          }
          ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-sp-empty">
        <div class="amf-sp-empty-icon"><i class="fa-solid fa-file-arrow-up" aria-hidden="true"></i></div>
        <h3 class="amf-sp-empty-title">No accepted bids ready for agreement</h3>
        <p class="amf-sp-empty-desc">Accept a buyer bid from Buyer Bids &amp; Interest to upload and send a deal agreement.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function sendAgreement() {
    const fileInput = document.getElementById("upload");
    const statusCell = document.getElementById("status");

    if (fileInput.files.length === 0) {
      AcquiUI.warning("Please upload an agreement before sending.", 'Missing File');
      return;
    }

    const fileName = fileInput.files[0].name;

    // Update status
    statusCell.innerHTML = `<span style="color: green; font-weight: bold;">Uploaded: ${fileName}</span>`;

    // Disable send button after click
    event.target.disabled = true;
    event.target.innerText = "Sent ✔";

    AcquiUI.success("Agreement sent successfully!");
  }
</script>



<?php
$sp_extra_scripts = '<script src="' . base_url('home/assets/js/acquimer-category-cascade.js') . '?v=1.0"></script>' . <<<'SPEJS'
<script>
document.addEventListener("DOMContentLoaded", function() {
  // Accept Bid (legacy modal buttons)
  document.querySelectorAll(".acceptBidBtn").forEach(function(btn) {
    btn.addEventListener("click", function() {
      let bidId = this.getAttribute("data-id");
      AcquiUI.success("Bid " + bidId + " accepted.");
    });
  });

  // Reject Bid (legacy modal buttons)
  document.querySelectorAll(".rejectBidBtn").forEach(function(btn) {
    btn.addEventListener("click", function() {
      let bidId = this.getAttribute("data-id");
      AcquiUI.warning("Bid " + bidId + " rejected.", 'Bid Rejected');
    });
  });
});
</script>
SPEJS;
include(APPPATH . 'views/layouts/seller_footer.php');
?>