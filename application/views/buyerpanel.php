<?php
$bp_session = $this->session->userdata(USER_SESSION) ?: array();
$bp_uid = !empty($bp_session['id']) ? (int)$bp_session['id'] : 0;
$bp_recs = array();
$bp_activities = array();

if ($bp_uid > 0 && isset($this->db)) {
  $bp_recs = $this->db->where_in('status', array(1, 4))->order_by('id', 'DESC')->limit(3)->get('oppounity')->result_array();

  // Build Recent Activity strictly from real buyer database records
  if (!empty($taxlist1) && is_array($taxlist1)) {
    foreach (array_slice(array_reverse($taxlist1), 0, 5) as $inq) {
      $opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => $inq['deal_id'] ?? 0));
      $opp_name = !empty($opp['opportunity_title']) ? $opp['opportunity_title'] : 'Deal #' . (int)($inq['deal_id'] ?? 0);
      $date = !empty($inq['created_date']) ? (string)$inq['created_date'] : '';
      $st_code = isset($inq['status']) ? (int)$inq['status'] : 0;
      $st_label = ($st_code === 1) ? 'Active' : (($st_code === 2) ? 'Rejected' : (($st_code === 3) ? 'Completed' : (($st_code === 4) ? 'In Process' : 'Pending')));
      $bp_activities[] = array(
        'icon'  => ($st_code === 1 && (int)($inq['accept_status'] ?? 0) === 1) ? 'fa-regular fa-handshake' : 'fa-regular fa-heart',
        'tone'  => ($st_code === 1) ? '' : 'is-navy',
        'title' => 'Inquiry on ' . $opp_name . ' (' . $st_label . ')',
        'label' => ((int)($inq['accept_status'] ?? 0) === 1) ? 'Deal Status Update' : 'Inquiry',
        'date'  => $date,
        'tab'   => ((int)($inq['accept_status'] ?? 0) === 1) ? 'assigneddeal' : 'interestedpost',
        'sort'  => $date !== '' ? (int)strtotime($date) : 0,
      );
    }
  }

  if (!empty($taxlist5) && is_array($taxlist5)) {
    foreach (array_slice($taxlist5, 0, 3) as $ag) {
      $bp_activities[] = array(
        'icon'  => 'fa-solid fa-file-signature',
        'tone'  => 'is-gold',
        'title' => 'Agreement assigned for Deal DL' . (int)($ag['deal_id'] ?? 0),
        'label' => (!empty($ag['seller_status']) && $ag['seller_status'] == 1) ? 'Agreement · Seller Signed' : 'Agreement Update',
        'date'  => !empty($ag['created_date']) ? (string)$ag['created_date'] : '',
        'tab'   => 'agree',
        'sort'  => !empty($ag['created_date']) ? (int)strtotime($ag['created_date']) : 0,
      );
    }
  }

  $bp_pay_rows = $this->db->where('buyer_id', $bp_uid)->order_by('id', 'DESC')->limit(3)->get('deal_payment')->result_array();
  foreach ($bp_pay_rows as $pr) {
    $p_date = !empty($pr['payment_date']) ? (string)$pr['payment_date'] : '';
    $p_st = ((int)($pr['payment_status'] ?? 0) === 2) ? 'Completed' : (((int)($pr['payment_status'] ?? 0) === 3) ? 'Failed' : 'Recorded');
    $bp_activities[] = array(
      'icon'  => 'fa-regular fa-credit-card',
      'tone'  => 'is-gold',
      'title' => 'Payment ' . strtolower($p_st) . ' for Deal DL' . (int)($pr['deal_id'] ?? 0) . ' (' . ($pr['payment_amount'] ?? '0') . ')',
      'label' => 'Payment Update',
      'date'  => $p_date,
      'tab'   => 'dealpayment',
      'sort'  => $p_date !== '' ? (int)strtotime($p_date) : 0,
    );
  }

  if (!empty($taxlist10) && is_array($taxlist10)) {
    foreach (array_slice(array_reverse($taxlist10), 0, 2) as $ac) {
      $c_date = !empty($ac['closure_date']) ? (string)$ac['closure_date'] : '';
      $bp_activities[] = array(
        'icon'  => 'fa-regular fa-circle-check',
        'tone'  => '',
        'title' => 'Asset closure updated for Deal DL' . (int)($ac['deal_id'] ?? 0),
        'label' => 'Asset Closure',
        'date'  => $c_date,
        'tab'   => 'assetclosure',
        'sort'  => $c_date !== '' ? (int)strtotime($c_date) : 0,
      );
    }
  }

  usort($bp_activities, function ($a, $b) {
    return ($b['sort'] ?? 0) <=> ($a['sort'] ?? 0);
  });
  $bp_activities = array_slice($bp_activities, 0, 6);
}

$bp_doc_title = 'Buyer Portal';
$bp_show_banner = true;
$bp_show_stats = true;
include(APPPATH . 'views/layouts/buyer_head.php');
?>

<!-- 1. Dashboard Overview -->
<div id="overview" class="amf-bp-tab-pane active">
  <!-- Recommended Opportunities -->
  <section class="amf-bp-card" aria-label="Recommended Opportunities">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Recommended Opportunities</h2>
        <p class="amf-bp-card-sub">Curated active listings across acquisitions, mergers, and investments.</p>
      </div>
      <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="btn-bp-outline py-1 px-3">
        Explore All <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </a>
    </div>

    <?php if (!empty($bp_recs)): ?>
      <div class="row g-3">
        <?php foreach ($bp_recs as $rec):
          $r_imgs = json_decode((string)($rec['image'] ?? ''), true);
          $r_img = base_url('home/assets/img/theme/cat-acquisition.jpg');
          if (!empty($r_imgs[0])) {
            if (file_exists(FCPATH . 'upload/channels/' . $r_imgs[0])) {
              $r_img = base_url('upload/channels/' . $r_imgs[0]);
            } elseif (file_exists(FCPATH . 'acquimer_admin/upload/channels/' . $r_imgs[0])) {
              $r_img = base_url('acquimer_admin/upload/channels/' . $r_imgs[0]);
            }
          }
          $r_url = base_url('Welcome/viewlisting/' . (int)$rec['id']);
          $r_title = !empty($rec['opportunity_title']) ? $rec['opportunity_title'] : 'Untitled Opportunity';
          $r_price = !empty($rec['opportunity_offer_price']) ? $rec['opportunity_offer_price'] : 'On Request';
          $r_curr = !empty($rec['opportunity_currency']) ? $rec['opportunity_currency'] : '';
        ?>
          <div class="col-md-6 col-xl-4">
            <article class="amf-bp-opp-card">
              <div class="amf-bp-opp-media">
                <a href="<?php echo $r_url; ?>">
                  <img src="<?php echo $r_img; ?>" alt="<?php echo htmlspecialchars($r_title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                </a>
                <span class="amf-bp-opp-tag">Recommended</span>
              </div>
              <div class="amf-bp-opp-body">
                <h3 class="amf-bp-opp-title"><?php echo htmlspecialchars($r_title, ENT_QUOTES, 'UTF-8'); ?></h3>
                <div class="amf-bp-opp-foot">
                  <div class="amf-bp-opp-price">
                    <?php echo htmlspecialchars($r_price, ENT_QUOTES, 'UTF-8'); ?>
                    <?php if ($r_curr !== ''): ?><small><?php echo htmlspecialchars($r_curr, ENT_QUOTES, 'UTF-8'); ?></small><?php endif; ?>
                  </div>
                  <a href="<?php echo $r_url; ?>" class="btn-bp-outline py-1 px-2" style="font-size:12px;">
                    View Details
                  </a>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-solid fa-compass" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No recommended opportunities right now</h3>
        <p class="amf-bp-empty-desc">Browse the marketplace to discover active businesses and investment deals.</p>
      </div>
    <?php endif; ?>
  </section>

  <!-- Recent Activity -->
  <section class="amf-bp-card" aria-label="Recent Activity">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Recent Activity</h2>
        <p class="amf-bp-card-sub">Latest inquiries, deal status changes, agreements, and payment updates.</p>
      </div>
      <button type="button" class="btn-bp-outline py-1 px-3" onclick="showTab('notifications')">View All</button>
    </div>

    <?php if (!empty($bp_activities)): ?>
      <ul class="amf-bp-activity">
        <?php foreach ($bp_activities as $ev): ?>
          <li class="amf-bp-activity-item">
            <span class="amf-bp-activity-icon <?php echo $ev['tone']; ?>">
              <i class="<?php echo htmlspecialchars($ev['icon'], ENT_QUOTES, 'UTF-8'); ?>" aria-hidden="true"></i>
            </span>
            <div class="min-w-0 flex-grow-1">
              <div class="amf-bp-activity-title"><?php echo htmlspecialchars($ev['title'], ENT_QUOTES, 'UTF-8'); ?></div>
              <div class="amf-bp-activity-meta">
                <?php echo htmlspecialchars($ev['label'], ENT_QUOTES, 'UTF-8'); ?>
                <?php if (!empty($ev['date'])): ?> &middot; <?php echo htmlspecialchars($ev['date'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?>
              </div>
            </div>
            <button type="button" class="btn-bp-outline py-1 px-2 flex-shrink-0" style="font-size:12px;" onclick="showTab('<?php echo htmlspecialchars($ev['tab'], ENT_QUOTES, 'UTF-8'); ?>')">Open</button>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No recent activity yet</h3>
        <p class="amf-bp-empty-desc">Your inquiries, agreements, payments, and closure milestones will appear here as they progress.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 2. My Profile (Premium Account Management Interface) -->
<div id="editprofile" class="amf-bp-tab-pane">
  <?php include(APPPATH . 'views/partials/buyer_profile_section.php'); ?>
</div>

<!-- 3. My Inquiries -->
<div id="interestedpost" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="My Inquiries">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">My Inquiries</h2>
        <p class="amf-bp-card-sub">All opportunities where you have submitted interest or a bid.</p>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="amf-bp-count-pill"><?php echo !empty($taxlist1) ? count($taxlist1) : 0; ?> Total</span>
        <a href="<?php echo base_url('interested'); ?>" class="btn-bp-outline py-1 px-3" style="font-size:12px;">Full Page</a>
      </div>
    </div>

    <?php if (!empty($taxlist1)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>Post ID</th>
              <th>Category</th>
              <th>Opportunity Title</th>
              <th>Status</th>
              <th>Date of Interest</th>
              <th>Seller</th>
              <th>Company</th>
              <th>Bid Amount</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $bp_st_map = array(
              0 => array('Inactive', 'is-neutral'),
              1 => array('Active', 'is-success'),
              2 => array('Rejected', 'is-danger'),
              3 => array('Complete', 'is-teal'),
              4 => array('Process', 'is-warning'),
            );
            foreach ($taxlist1 as $getdata):
              $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
              $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category'] ?? 0));
              $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id'] ?? 0));
              $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
              $st = $bp_st_map[(int)($getdata['status'] ?? 0)] ?? array('Unknown', 'is-neutral');
            ?>
              <tr>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?></td>
                <td><?php echo htmlspecialchars(!empty($category3['category_name']) ? $category3['category_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="fw-medium"><?php echo htmlspecialchars(!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><span class="amf-bp-badge <?php echo $st[1]; ?>"><?php echo $st[0]; ?></span></td>
                <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['created_date']) ? $getdata['created_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="fw-semibold text-nowrap"><?php echo htmlspecialchars(!empty($getdata['comment']) ? $getdata['comment'] : '0', ENT_QUOTES, 'UTF-8'); ?> Rs/-</td>
                <td class="text-end">
                  <a href="<?php echo base_url('Welcome/deleteinterest/' . (int)$getdata['id']); ?>" class="amf-bp-icon-btn is-danger" title="Delete Inquiry" onclick="return confirm('Are you sure you want to remove this inquiry?');">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-regular fa-heart" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No inquiries submitted yet</h3>
        <p class="amf-bp-empty-desc mb-3">Explore opportunities and submit your interest to start deal conversations.</p>
        <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="btn-bp-primary">Browse Opportunities</a>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 4. Assigned Deals -->
<div id="assigneddeal" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Assigned Deals">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Assigned Deals</h2>
        <p class="amf-bp-card-sub">Accepted opportunities currently assigned to your buyer account.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist2) ? count($taxlist2) : 0; ?> Assigned</span>
    </div>

    <?php if (!empty($taxlist2)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Deal ID</th>
              <th>Opportunity Title</th>
              <th>Buyer Name</th>
              <th>Buyer Phone</th>
              <th>Seller Name</th>
              <th>Company</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($taxlist2 as $getdata):
              $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
              $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
              $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id'] ?? 0));
              $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
            ?>
              <tr>
                <td><?php echo !empty($getdata['id']) ? (int)$getdata['id'] : '—'; ?></td>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?></td>
                <td class="fw-medium"><?php echo htmlspecialchars(!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category1['full_name']) ? $category1['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-nowrap"><?php echo htmlspecialchars(!empty($category1['mobile_no']) ? $category1['mobile_no'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-end">
                  <a href="<?php echo base_url('Welcome/viewlisting/' . (int)$getdata['deal_id']); ?>" class="amf-bp-icon-btn" title="View Opportunity">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-regular fa-handshake" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No assigned deals yet</h3>
        <p class="amf-bp-empty-desc">Deals accepted by sellers will appear here with seller contact details.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 5. Deal Status -->
<div id="dealstatus" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Deal Status">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Status of Deals</h2>
        <p class="amf-bp-card-sub">Current progress of your active and assigned transactions.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist2) ? count($taxlist2) : 0; ?> Deals</span>
    </div>

    <?php if (!empty($taxlist2)): ?>
      <div class="list-group list-group-flush">
        <?php foreach ($taxlist2 as $getdata):
          $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
          $is_act = ((int)($getdata['status'] ?? 0) === 1);
        ?>
          <div class="list-group-item px-0 py-3 d-flex align-items-center justify-content-between gap-3 border-bottom">
            <div>
              <div class="fw-semibold" style="color:var(--bp-navy);font-size:14px;">
                Deal DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?>
                <?php if (!empty($category2['opportunity_title'])): ?>
                  &middot; <?php echo htmlspecialchars($category2['opportunity_title'], ENT_QUOTES, 'UTF-8'); ?>
                <?php endif; ?>
              </div>
            </div>
            <span class="amf-bp-badge <?php echo $is_act ? 'is-teal' : 'is-neutral'; ?>"><?php echo $is_act ? 'Active' : 'Inactive'; ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No deal statuses to show</h3>
        <p class="amf-bp-empty-desc">Once a deal is assigned to you, its live status will be tracked here.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 6. Agreements -->
<div id="agree" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Agreements">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Agreements</h2>
        <p class="amf-bp-card-sub">Download approved agreements and upload your signed copy.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist5) ? count($taxlist5) : 0; ?> Agreements</span>
    </div>

    <?php if (!empty($taxlist5)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Deal ID</th>
              <th>Agreement File</th>
              <th>Admin Status</th>
              <th>Seller Status</th>
              <th>Upload Signed Copy</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $count = 1;
            foreach ($taxlist5 as $getdata):
              $ag_form_id = 'bpAgreeForm_' . (int)$count;
            ?>
              <tr>
                <td><?php echo $count; ?></td>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?></td>
                <td class="text-nowrap">
                  <?php if (!empty($getdata['document'])): ?>
                    <div class="d-inline-flex align-items-center gap-1">
                      <a href="<?php echo base_url('upload/channels/' . $getdata['document']); ?>" target="_blank" rel="noopener" class="amf-bp-icon-btn" title="View Agreement">
                        <i class="fa-regular fa-eye" aria-hidden="true"></i>
                      </a>
                      <a href="<?php echo base_url('upload/channels/' . $getdata['document']); ?>" download class="amf-bp-icon-btn" title="Download Agreement">
                        <i class="fa-solid fa-download" aria-hidden="true"></i>
                      </a>
                    </div>
                  <?php else: ?>
                    <span class="text-muted">No file</span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="amf-bp-badge <?php echo (!empty($getdata['status']) && $getdata['status'] == 1) ? 'is-success' : 'is-warning'; ?>">
                    <?php echo (!empty($getdata['status']) && $getdata['status'] == 1) ? 'Complete' : 'Pending'; ?>
                  </span>
                </td>
                <td>
                  <span class="amf-bp-badge <?php echo (!empty($getdata['seller_status']) && $getdata['seller_status'] == 1) ? 'is-success' : 'is-warning'; ?>">
                    <?php echo (!empty($getdata['seller_status']) && $getdata['seller_status'] == 1) ? 'Complete' : 'Pending'; ?>
                  </span>
                </td>
                <td style="min-width:220px;">
                  <form id="<?php echo $ag_form_id; ?>" enctype="multipart/form-data" method="post" action="<?php echo base_url('Welcome/assignbuyeragreement'); ?>" class="d-flex flex-column gap-2">
                    <input type="hidden" name="deal_id" value="<?php echo htmlspecialchars($getdata['deal_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="buyer_id" value="<?php echo htmlspecialchars($getdata['user_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="seller_id" value="<?php echo htmlspecialchars($getdata['seller_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? htmlspecialchars($tax_data['id'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <input type="file" class="form-control form-control-sm" name="buyer_assign" required>
                    <button type="submit" name="submit" class="btn-bp-primary py-1 px-3 justify-content-center">
                      <i class="fa-solid fa-upload" aria-hidden="true"></i> Upload Signed
                    </button>
                  </form>
                </td>
              </tr>
            <?php
              $count++;
            endforeach;
            ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No agreements assigned yet</h3>
        <p class="amf-bp-empty-desc">Agreements prepared for your accepted deals will appear here for review and signing.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 7. Payments -->
<div id="dealpayment" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Deal Payments">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Deal Payments</h2>
        <p class="amf-bp-card-sub">Track agreed transaction amounts, paid balances, and payment submissions.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist6) ? count($taxlist6) : 0; ?> Deals</span>
    </div>

    <?php if (!empty($taxlist6)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>Deal ID</th>
              <th>Deal Amount</th>
              <th>Seller</th>
              <th>Buyer</th>
              <th>Agreement</th>
              <th>Paid</th>
              <th>Due</th>
              <th>Status</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($taxlist6 as $getdata):
              $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
              $category3 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id']));
              $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));

              $this->db->select('COALESCE(SUM(payment_amount),0) as total_paid');
              $this->db->from('deal_payment');
              $this->db->where('deal_id', $getdata['deal_id']);
              $totalPayment = $this->db->get()->row_array();
              $deal_amt = !empty($category3['comment']) ? (float)$category3['comment'] : 0;
              $sum = (float)($totalPayment['total_paid'] ?? 0);
              $sum1 = $deal_amt - $sum;
            ?>
              <tr>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?></td>
                <td class="text-nowrap fw-medium"><?php echo htmlspecialchars(!empty($category3['comment']) ? $category3['comment'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category1['full_name']) ? $category1['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                  <?php if (!empty($getdata['seller_assign'])): ?>
                    <a href="<?php echo base_url('upload/channels/' . $getdata['seller_assign']); ?>" target="_blank" rel="noopener" class="amf-bp-icon-btn" title="View Signed Agreement">
                      <i class="fa-regular fa-file-pdf" aria-hidden="true"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No file</span>
                  <?php endif; ?>
                </td>
                <td class="text-nowrap fw-semibold"><?php echo $sum; ?></td>
                <td class="text-nowrap"><?php echo $sum1; ?></td>
                <td><span class="amf-bp-badge is-warning">Pending</span></td>
                <td class="text-end text-nowrap">
                  <a href="<?php echo base_url('welcome/payment/' . $getdata['deal_id']); ?>" class="btn-bp-primary py-1 px-2" style="font-size:12px;">
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Update
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-regular fa-credit-card" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No deal payments available</h3>
        <p class="amf-bp-empty-desc">Once a seller counter-signs your agreement, payment tracking will appear here.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 8. Asset Closure -->
<div id="assetclosure" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Asset Closure">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Asset Closure</h2>
        <p class="amf-bp-card-sub">Review handover documents and confirm completion of your deals.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist10) ? count($taxlist10) : 0; ?> Closures</span>
    </div>

    <?php if (!empty($taxlist10)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>Deal ID</th>
              <th>Asset Name</th>
              <th>Buyer</th>
              <th>Seller</th>
              <th>Asset Value</th>
              <th>Status</th>
              <th>Closure File</th>
              <th>Date</th>
              <th>Comment</th>
              <th>Asset File(s)</th>
              <th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($taxlist10 as $getdata):
              $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
              $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));
              $category4 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
              $category6 = $this->Common_model->getSingleRecordById('assets_closer', array('deal_id' => $getdata['deal_id']));
              $category7 = $this->Common_model->getSingleRecordById('financial_closer', array('deal_id' => $getdata['deal_id']));
            ?>
              <tr>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($category4['id']) ? (int)$category4['id'] : '—'; ?></td>
                <td class="fw-medium"><?php echo htmlspecialchars(!empty($category4['opportunity_title']) ? $category4['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category3['full_name']) ? $category3['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category2['full_name']) ? $category2['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-nowrap"><?php echo htmlspecialchars(!empty($category7['transation_value']) ? $category7['transation_value'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><span class="amf-bp-badge is-success">Complete</span></td>
                <td>
                  <?php if (!empty($category7['agreement_file'])): ?>
                    <a href="<?php echo base_url('upload/channels/' . $category7['agreement_file']); ?>" target="_blank" rel="noopener" class="amf-bp-icon-btn" title="View Closure File">
                      <i class="fa-regular fa-eye" aria-hidden="true"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-muted">No file</span>
                  <?php endif; ?>
                </td>
                <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($category6['closure_date']) ? $category6['closure_date'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category6['comment']) ? $category6['comment'] : 'No comment', ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                  <?php
                  $files = !empty($category6['closer_file']) ? json_decode($category6['closer_file'], true) : array();
                  if (!empty($files) && is_array($files)):
                    foreach ($files as $file):
                  ?>
                      <a href="<?php echo base_url('upload/channels/' . $file); ?>" target="_blank" rel="noopener" class="amf-bp-icon-btn mb-1" title="View Asset File">
                        <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                      </a>
                  <?php
                    endforeach;
                  else:
                    echo '<span class="text-muted">No file</span>';
                  endif;
                  ?>
                </td>
                <td class="text-end text-nowrap">
                  <a href="<?php echo base_url('welcome/buyerassetscloser/' . $getdata['deal_id']); ?>" class="btn-bp-outline py-1 px-2" style="font-size:12px;">
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Update
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-regular fa-circle-check" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">No asset closures pending</h3>
        <p class="amf-bp-empty-desc">Deals ready for final handover and sign-off will appear here.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 9. Notifications -->
<div id="notifications" class="amf-bp-tab-pane">
  <section class="amf-bp-card" aria-label="Notifications">
    <div class="amf-bp-card-head">
      <div>
        <h2 class="amf-bp-card-title">Notifications</h2>
        <p class="amf-bp-card-sub">Assigned opportunity notifications and seller contact updates.</p>
      </div>
      <span class="amf-bp-count-pill"><?php echo !empty($taxlist2) ? count($taxlist2) : 0; ?> Updates</span>
    </div>

    <?php if (!empty($taxlist2)): ?>
      <div class="table-responsive">
        <table class="table amf-bp-table mb-0">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Deal ID</th>
              <th>Opportunity Title</th>
              <th>Buyer</th>
              <th>Phone</th>
              <th>Seller</th>
              <th>Company</th>
              <th class="text-end">View</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($taxlist2 as $getdata):
              $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
              $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
              $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id'] ?? 0));
              $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
            ?>
              <tr>
                <td><?php echo !empty($getdata['id']) ? (int)$getdata['id'] : '—'; ?></td>
                <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : '—'; ?></td>
                <td class="fw-medium"><?php echo htmlspecialchars(!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category1['full_name']) ? $category1['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-nowrap"><?php echo htmlspecialchars(!empty($category1['mobile_no']) ? $category1['mobile_no'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : '—', ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-end">
                  <a href="<?php echo base_url('Welcome/viewlisting/' . (int)$getdata['deal_id']); ?>" class="amf-bp-icon-btn" title="View Deal">
                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="amf-bp-empty">
        <div class="amf-bp-empty-icon"><i class="fa-regular fa-bell" aria-hidden="true"></i></div>
        <h3 class="amf-bp-empty-title">You are all caught up</h3>
        <p class="amf-bp-empty-desc">No deal notifications are waiting for your attention.</p>
      </div>
    <?php endif; ?>
  </section>
</div>

<!-- 10. Logout fallback pane -->
<div id="logout" class="amf-bp-tab-pane">
  <section class="amf-bp-card text-center py-5">
    <div class="amf-bp-empty-icon mx-auto mb-3"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></div>
    <h2 class="amf-bp-card-title mb-2">Ready to sign out?</h2>
    <p class="text-muted mb-4" style="font-size:13.5px;">Sign out securely from your AcquiMerge Buyer &amp; Investor account.</p>
    <a href="<?php echo base_url('Welcome/logout'); ?>" class="btn-bp-navy js-bp-logout">
      <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Sign Out
    </a>
  </section>
</div>

<?php
$bp_extra_scripts = ($this->session->flashdata('show_tab') === 'interestedpost')
  ? "<script>window.BP_INITIAL_TAB = 'interestedpost';</script>"
  : '';
include(APPPATH . 'views/layouts/buyer_footer.php');
?>
