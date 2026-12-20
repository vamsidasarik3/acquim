<?php
$page_title = 'Dashboard';
$this->load->view('layouts/head', array('page_title' => $page_title));

$total_listings  = (int)$this->Common_model->getRecordCount('oppounity', array('status' => '1'));
$total_deals     = (int)$this->Common_model->getRecordCount('deals_interest', array('accept_status' => '1'));
$total_users     = (int)$this->Common_model->getRecordCount('customerlist', array('status' => '1', 'verify_otp' => '1'));
$total_business  = (int)$this->Common_model->getRecordCount('business', array('1' => '1'));

$recent_users = $this->db->where('verify_otp', 1)->order_by('id', 'DESC')->limit(5)->get('customerlist')->result_array();
$recent_opps  = $this->db->order_by('id', 'DESC')->limit(5)->get('oppounity')->result_array();
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Dashboard</h1>
    <p class="am-page-subtitle">Overview of AcquiMerge marketplace activity, users, and opportunities</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('alluserlist'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="users" style="width:16px;height:16px;"></i> Manage Users
    </a>
    <a href="<?php echo base_url('activeopportunitie'); ?>" class="am-btn am-btn-primary">
      <i data-lucide="briefcase" style="width:16px;height:16px;"></i> View Opportunities
    </a>
  </div>
</div>

<!-- KPI Stat Grid -->
<div class="am-stat-grid">
  <div class="am-stat-card">
    <div>
      <div class="am-stat-label">Active Opportunities</div>
      <div class="am-stat-value"><?php echo number_format($total_listings); ?></div>
      <a href="<?php echo base_url('activeopportunitie'); ?>" class="am-stat-link">View listings <i class="fa fa-arrow-right"></i></a>
    </div>
    <div class="am-stat-icon is-blue">
      <i data-lucide="briefcase" style="width:22px;height:22px;"></i>
    </div>
  </div>

  <div class="am-stat-card">
    <div>
      <div class="am-stat-label">Accepted Deals</div>
      <div class="am-stat-value"><?php echo number_format($total_deals); ?></div>
      <a href="<?php echo base_url('alldeals'); ?>" class="am-stat-link">Manage deals <i class="fa fa-arrow-right"></i></a>
    </div>
    <div class="am-stat-icon is-green">
      <i data-lucide="handshake" style="width:22px;height:22px;"></i>
    </div>
  </div>

  <div class="am-stat-card">
    <div>
      <div class="am-stat-label">Active Users</div>
      <div class="am-stat-value"><?php echo number_format($total_users); ?></div>
      <a href="<?php echo base_url('alluserlist'); ?>?status=1" class="am-stat-link">View users <i class="fa fa-arrow-right"></i></a>
    </div>
    <div class="am-stat-icon is-amber">
      <i data-lucide="users" style="width:22px;height:22px;"></i>
    </div>
  </div>

  <div class="am-stat-card">
    <div>
      <div class="am-stat-label">Registered Businesses</div>
      <div class="am-stat-value"><?php echo number_format($total_business); ?></div>
      <a href="<?php echo base_url('businesslist'); ?>" class="am-stat-link">View businesses <i class="fa fa-arrow-right"></i></a>
    </div>
    <div class="am-stat-icon is-indigo">
      <i data-lucide="building-2" style="width:22px;height:22px;"></i>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="user-check" style="width:17px;height:17px;color:#3185C5;"></i> Recent Users</h3>
        <a href="<?php echo base_url('alluserlist'); ?>" class="am-btn am-btn-secondary am-btn-sm">View All</a>
      </div>
      <div class="am-table-responsive">
        <table class="am-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Type</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recent_users)): foreach ($recent_users as $u): ?>
              <tr>
                <td>
                  <span class="am-user-cell-name"><?php echo htmlspecialchars(!empty($u['full_name']) ? $u['full_name'] : 'N/A', ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="am-user-cell-sub"><?php echo htmlspecialchars(!empty($u['email']) ? $u['email'] : '-', ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
                <td><span class="am-badge am-badge-neutral"><?php echo htmlspecialchars(!empty($u['type']) ? ucfirst($u['type']) : '-', ENT_QUOTES, 'UTF-8'); ?></span></td>
                <td>
                  <?php if ((int)$u['status'] === 1): ?>
                    <span class="am-badge am-badge-success"><span class="am-badge-dot"></span>Active</span>
                  <?php else: ?>
                    <span class="am-badge am-badge-danger"><span class="am-badge-dot"></span>Inactive</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="3" style="text-align:center;color:#718096;padding:24px;">No users found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="trending-up" style="width:17px;height:17px;color:#3185C5;"></i> Recent Opportunities</h3>
        <a href="<?php echo base_url('activeopportunitie'); ?>" class="am-btn am-btn-secondary am-btn-sm">View All</a>
      </div>
      <div class="am-table-responsive">
        <table class="am-table">
          <thead>
            <tr>
              <th>Opportunity</th>
              <th>Price</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $status_map = array(
              '0' => array('Inactive', 'am-badge-warning'),
              '1' => array('Active', 'am-badge-success'),
              '2' => array('Rejected', 'am-badge-danger'),
              '3' => array('Completed', 'am-badge-info'),
              '4' => array('Assigned', 'am-badge-neutral'),
            );
            if (!empty($recent_opps)): foreach ($recent_opps as $o):
              $st = isset($status_map[(string)$o['status']]) ? $status_map[(string)$o['status']] : array('Unknown', 'am-badge-neutral');
            ?>
              <tr>
                <td>
                  <span class="am-user-cell-name"><?php echo htmlspecialchars(!empty($o['opportunity_title']) ? $o['opportunity_title'] : (!empty($o['company_name']) ? $o['company_name'] : 'Untitled'), ENT_QUOTES, 'UTF-8'); ?></span>
                  <span class="am-user-cell-sub"><?php echo htmlspecialchars(!empty($o['company_name']) ? $o['company_name'] : '', ENT_QUOTES, 'UTF-8'); ?></span>
                </td>
                <td><?php echo htmlspecialchars(!empty($o['opportunity_offer_price']) ? $o['opportunity_offer_price'] : '-', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><span class="am-badge <?php echo $st[1]; ?>"><span class="am-badge-dot"></span><?php echo $st[0]; ?></span></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="3" style="text-align:center;color:#718096;padding:24px;">No opportunities found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
