<?php
$bp_doc_title = 'My Inquiries — Buyer Portal';
$bp_active_nav = 'interestedpost';
$bp_page_title = 'Interested Opportunities';
$bp_page_desc = 'Track all acquisition, merger, and investment inquiries you have submitted.';
$bp_breadcrumbs = array(
  array('label' => 'Buyer Portal', 'url' => base_url('buyerpanel')),
  array('label' => 'My Inquiries', 'url' => null),
);
$bp_sub_actions = '<a href="' . base_url('Welcome/pagelisting/1') . '" class="btn-bp-primary"><i class="fa-solid fa-compass" aria-hidden="true"></i> Browse Opportunities</a>';
include(APPPATH . 'views/layouts/buyer_head.php');
?>

<section class="amf-bp-card" aria-label="Submitted Inquiries">
  <div class="amf-bp-card-head">
    <div>
      <h2 class="amf-bp-card-title">Submitted Inquiries</h2>
      <p class="amf-bp-card-sub">Review status updates or remove inquiries you no longer wish to pursue.</p>
    </div>
    <span class="amf-bp-count-pill"><?php echo !empty($taxlist) ? count($taxlist) : 0; ?> Total</span>
  </div>

  <?php if (!empty($taxlist)):
    $statusMap = array(
      0 => array('Inactive',   'is-neutral'),
      1 => array('Active',     'is-success'),
      2 => array('Rejected',   'is-danger'),
      3 => array('Completed',  'is-teal'),
      4 => array('In Process', 'is-warning'),
    );
  ?>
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
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($taxlist as $getdata):
            $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
            $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category'] ?? 0));
            $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id'] ?? 0));
            $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id'] ?? 0));
            $st = $statusMap[(int)($getdata['status'] ?? 0)] ?? array('Pending', 'is-neutral');
          ?>
            <tr>
              <td class="fw-semibold text-nowrap">DL<?php echo !empty($getdata['deal_id']) ? (int)$getdata['deal_id'] : 0; ?></td>
              <td><?php echo htmlspecialchars(!empty($category3['category_name']) ? $category3['category_name'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-medium"><?php echo htmlspecialchars(!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><span class="amf-bp-badge <?php echo $st[1]; ?>"><?php echo $st[0]; ?></span></td>
              <td class="text-muted text-nowrap"><?php echo htmlspecialchars(!empty($getdata['created_date']) ? $getdata['created_date'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category4['full_name']) ? $category4['full_name'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
              <td><?php echo htmlspecialchars(!empty($category5['company_name']) ? $category5['company_name'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="fw-semibold text-nowrap"><?php echo htmlspecialchars(!empty($getdata['comment']) ? $getdata['comment'] : '0', ENT_QUOTES, 'UTF-8'); ?> Rs/-</td>
              <td class="text-end">
                <a href="<?php echo base_url('Welcome/deleteinterest/' . (int)$getdata['id']); ?>"
                   title="Remove Inquiry"
                   class="amf-bp-icon-btn is-danger"
                   onclick="return confirm('Are you sure you want to remove this inquiry?');">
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
      <h3 class="amf-bp-empty-title">No Inquiries Submitted Yet</h3>
      <p class="amf-bp-empty-desc mb-3">Browse verified opportunities and express interest to start a confidential conversation.</p>
      <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" class="btn-bp-primary">Browse Opportunities</a>
    </div>
  <?php endif; ?>
</section>

<?php include(APPPATH . 'views/layouts/buyer_footer.php'); ?>
