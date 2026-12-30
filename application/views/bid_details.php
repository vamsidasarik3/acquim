<?php
$is_seller = ($viewer_role === 'seller');
$stage = trim((string)($bid['workflow_stage'] ?? 'pending_review'));
$stage_labels = array(
  'pending_review'        => array('Pending Review', 'bg-warning text-dark'),
  'counter_offered'       => array($is_seller ? 'Counter Offered' : 'Counter Offer Received', 'bg-info text-dark'),
  'buyer_counter_offered' => array($is_seller ? 'Counter Offer Received' : 'Counter Offered', 'bg-info text-dark'),
  'counter_accepted'      => array('Counter Accepted', 'bg-success'),
  'counter_rejected'      => array('Counter Rejected', 'bg-danger'),
  'bid_accepted'          => array('Bid Accepted', 'bg-success'),
  'rejected'              => array('Rejected', 'bg-danger'),
  'withdrawn'             => array('Withdrawn', 'bg-secondary'),
  'pending_documents'     => array('Pending Documents', 'bg-warning text-dark'),
  'under_verification'    => array('Under Verification', 'bg-info text-dark'),
  'ready_to_create_deal'  => array('Ready to Create Deal', 'bg-success'),
  'deal_created'          => array('Deal Created', 'bg-success'),
  'completed'             => array('Completed', 'bg-success'),
);
$badge = $stage_labels[$stage] ?? array(ucwords(str_replace('_', ' ', $stage)), 'bg-secondary');
$back_url = base_url($is_seller ? 'sellerpanel?tab=leads' : 'buyerpanel?tab=interestedpost');
$can_edit_or_withdraw = (!$is_seller && (int)($bid['accept_status'] ?? 0) !== 1 && $stage !== 'withdrawn');
$can_seller_act = ($is_seller && (int)($bid['accept_status'] ?? 0) !== 1 && $stage !== 'withdrawn');

if ($is_seller) {
  $sp_doc_title = 'Bid Details — BID-' . (int)$bid['id'];
  $sp_page_title = 'Bid Details — BID-' . (int)$bid['id'];
  $sp_page_subtitle = 'Proposal PR-' . (int)$bid['deal_id'] . (!empty($bid['deal_code']) ? ' · Deal ' . $bid['deal_code'] : '');
  $sp_active_nav = 'leads';
  $sp_header_actions = '<a href="' . $back_url . '" class="btn-sp-outline"><i class="fa-solid fa-arrow-left"></i> Back to Bids</a>';
  include(APPPATH . 'views/layouts/seller_head.php');
} else {
  $bp_doc_title = 'Bid Details — BID-' . (int)$bid['id'];
  $bp_page_title = 'Bid Details — BID-' . (int)$bid['id'];
  $bp_page_desc = 'Proposal PR-' . (int)$bid['deal_id'] . (!empty($bid['deal_code']) ? ' · Deal ' . $bid['deal_code'] : '');
  $bp_active_nav = 'interestedpost';
  include(APPPATH . 'views/layouts/buyer_head.php');
}
?>

<div class="card shadow-sm border-0 mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
      <div>
        <h4 class="mb-1"><?php echo htmlspecialchars((string)($proposal['opportunity_title'] ?? 'Proposal'), ENT_QUOTES, 'UTF-8'); ?></h4>
        <div class="text-muted small">
          <strong>BID-<?php echo (int)$bid['id']; ?></strong> ·
          Proposal <strong>PR-<?php echo (int)$bid['deal_id']; ?></strong>
          <?php if (!empty($bid['deal_code'])): ?>
            · Deal <strong class="text-success"><?php echo htmlspecialchars((string)$bid['deal_code'], ENT_QUOTES, 'UTF-8'); ?></strong>
          <?php endif; ?>
        </div>
      </div>
      <span class="badge <?php echo $badge[1]; ?> fs-6 px-3 py-2"><?php echo htmlspecialchars($badge[0], ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="p-3 bg-light rounded">
          <div class="text-muted small">Current Bid Amount</div>
          <div class="fs-5 fw-bold"><?php echo htmlspecialchars(am_format_currency($bid['comment'] ?? 0, $proposal['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3 bg-light rounded">
          <div class="text-muted small">Latest Counter Offer</div>
          <div class="fs-5 fw-bold text-primary"><?php echo !empty($bid['counter_amount']) ? htmlspecialchars(am_format_currency($bid['counter_amount'], $proposal['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8') : '—'; ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3 bg-light rounded">
          <div class="text-muted small">Buyer</div>
          <div class="fw-semibold"><?php echo htmlspecialchars((string)($buyer['full_name'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3 bg-light rounded">
          <div class="text-muted small">Seller</div>
          <div class="fw-semibold"><?php echo htmlspecialchars((string)($seller['full_name'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
    </div>

    <div class="text-muted small mb-3">
      Last Updated: <?php echo htmlspecialchars(am_format_datetime($bid['updated_at'] ?: $bid['counter_updated_at'] ?: $bid['created_date']), ENT_QUOTES, 'UTF-8'); ?>
      · Version: <?php echo (int)($bid['version'] ?? 1); ?>
    </div>

    <?php if ($can_edit_or_withdraw || $can_seller_act): ?>
      <div class="border-top pt-3 mt-3 d-flex flex-wrap gap-2 align-items-end">
        <?php if ($can_edit_or_withdraw): ?>
          <div>
            <label class="form-label small mb-1">Revise Bid / Counter Amount</label>
            <input type="number" step="0.01" min="1" id="bdBuyerAmt" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($bid['comment'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div>
            <label class="form-label small mb-1">Note (Optional)</label>
            <input type="text" id="bdBuyerNote" class="form-control form-control-sm" maxlength="500" placeholder="Reason / terms">
          </div>
          <button type="button" class="btn btn-primary btn-sm" id="bdBuyerCounterBtn">Submit Revised Bid / Counter</button>
          <button type="button" class="btn btn-outline-danger btn-sm" id="bdWithdrawBtn">Withdraw Bid</button>
        <?php endif; ?>
        <?php if ($can_seller_act): ?>
          <button type="button" class="btn btn-success btn-sm" id="bdAcceptBtn">Accept Bid</button>
          <button type="button" class="btn btn-danger btn-sm" id="bdRejectBtn">Reject</button>
          <div>
            <input type="number" step="0.01" min="1" id="bdSellerAmt" class="form-control form-control-sm" placeholder="Counter amount">
          </div>
          <div>
            <input type="text" id="bdSellerNote" class="form-control form-control-sm" maxlength="500" placeholder="Note to buyer">
          </div>
          <button type="button" class="btn btn-outline-primary btn-sm" id="bdSellerCounterBtn">Send Counter</button>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card shadow-sm border-0">
  <div class="card-header bg-white fw-semibold">
    <i class="fa-solid fa-clock-rotate-left me-1"></i> Immutable Negotiation History
  </div>
  <div class="card-body p-0">
    <?php if (!empty($history)): ?>
      <div class="table-responsive">
        <table class="table table-hover mb-0 small">
          <thead class="table-light">
            <tr>
              <th>Date &amp; Time (IST)</th>
              <th>Role</th>
              <th>Action</th>
              <th>Status Change</th>
              <th>Amount Change</th>
              <th>Note</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($history as $ev): ?>
              <tr>
                <td class="text-nowrap text-muted" title="<?php echo htmlspecialchars(am_format_datetime($ev['created_at']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(am_format_datetime($ev['created_at'], 'UTC', false), ENT_QUOTES, 'UTF-8'); ?> IST</td>
                <td><span class="badge <?php echo ($ev['actor_role'] === 'seller') ? 'bg-dark' : 'bg-primary'; ?>"><?php echo ucfirst($ev['actor_role']); ?></span></td>
                <td class="fw-semibold"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', (string)$ev['event_type'])), ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)($ev['prev_status'] ?: '—'), ENT_QUOTES, 'UTF-8'); ?> → <?php echo htmlspecialchars((string)($ev['new_status'] ?: '—'), ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo !empty($ev['prev_amount']) ? htmlspecialchars(am_format_currency($ev['prev_amount'], $proposal['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8') : '—'; ?> → <strong><?php echo !empty($ev['amount']) ? htmlspecialchars(am_format_currency($ev['amount'], $proposal['opportunity_currency'] ?? 'INR'), ENT_QUOTES, 'UTF-8') : '—'; ?></strong></td>
                <td><?php echo htmlspecialchars((string)($ev['note'] ?: '—'), ENT_QUOTES, 'UTF-8'); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="p-4 text-center text-muted small">No activity recorded yet.</div>
    <?php endif; ?>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var bidId = <?php echo (int)$bid['id']; ?>;
  var version = <?php echo (int)($bid['version'] ?? 1); ?>;
  function post(path, body) {
    AcquiUI.loading('Updating...');
    fetch("<?php echo base_url(); ?>" + path, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
      body: body
    }).then(function(r){ return r.json(); }).then(function(d){
      AcquiUI.close();
      if (d.status === 'success') {
        AcquiUI.success(d.message || 'Updated').then(function(){ location.reload(); });
      } else {
        AcquiUI.error(d.message || 'Unable to update.');
      }
    }).catch(function(){ AcquiUI.close(); AcquiUI.error('Request failed. Please try again.'); });
  }
  var bc = document.getElementById('bdBuyerCounterBtn');
  if (bc) bc.addEventListener('click', function() {
    post('Welcome/buyer_counter_bid', 'id=' + bidId + '&version=' + version + '&amount=' + encodeURIComponent(document.getElementById('bdBuyerAmt').value) + '&note=' + encodeURIComponent(document.getElementById('bdBuyerNote').value));
  });
  var wb = document.getElementById('bdWithdrawBtn');
  if (wb) wb.addEventListener('click', function() {
    AcquiUI.confirmDelete('Withdraw this bid? This cannot be undone.', 'Withdraw Bid').then(function(ok){
      if (!ok) return;
      post('Welcome/withdraw_bid', 'id=' + bidId + '&note=' + encodeURIComponent(document.getElementById('bdBuyerNote').value));
    });
  });
  var sa = document.getElementById('bdAcceptBtn');
  if (sa) sa.addEventListener('click', function() { post('Welcome/acceptstatus', 'id=' + bidId + '&accept_status=1'); });
  var sr = document.getElementById('bdRejectBtn');
  if (sr) sr.addEventListener('click', function() { post('Welcome/acceptstatus', 'id=' + bidId + '&accept_status=2'); });
  var sc = document.getElementById('bdSellerCounterBtn');
  if (sc) sc.addEventListener('click', function() {
    post('Welcome/counterbid', 'id=' + bidId + '&counter_amount=' + encodeURIComponent(document.getElementById('bdSellerAmt').value) + '&counter_note=' + encodeURIComponent(document.getElementById('bdSellerNote').value));
  });
});
</script>

<?php
if ($is_seller) {
  include(APPPATH . 'views/layouts/seller_footer.php');
} else {
  include(APPPATH . 'views/layouts/buyer_footer.php');
}
?>
