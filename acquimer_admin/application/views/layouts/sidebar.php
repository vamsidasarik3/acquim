<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$CI =& get_instance();
$session_admin = $CI->session->userdata(ADMIN_SESSION);
$admin_id = !empty($session_admin['id']) ? (int)$session_admin['id'] : 1;

// Current route segment for active state & parent auto-expand
$seg1 = strtolower((string)$CI->uri->segment(1));
$seg2 = strtolower((string)$CI->uri->segment(2));
$current_route = ($seg1 === 'welcome' && $seg2 !== '') ? $seg2 : $seg1;
if ($current_route === '') {
    $current_route = 'dashboard';
}

$opp_routes  = array('allopportunities', 'activeopportunitie', 'inactiveopportunitie', 'rejectedopportunitie', 'completedopportunitie', 'assingopportunitie', 'addlisting', 'createperposal', 'oppounityedit');
$emp_routes  = array('allemployee', 'activeemployee', 'inactiveemployee', 'createemployee');
$inv_routes  = array('investorlist', 'userinvestment');
$page_routes = array('contentlist', 'contentcreater', 'dealsdroplist', 'createdealsdrop', 'aboutus', 'termcondition', 'privacypolicy', 'frauddisclaim');
$web_mgmt_routes = array('homepage_settings', 'contactpage_settings');
$deal_routes = array('alldeals', 'assignagreement', 'dealpayment', 'finacialcloser', 'assetscloser', 'completedeal', 'incompliancedeals');
$bid_routes  = array('allbids', 'openbids', 'assingbids', 'rejectedbids', 'createbid');
$user_routes = array('alluserlist', 'activeuserlist', 'deactiveuserlist', 'activeuseredit', 'userdetails', 'createseller');
?>
<aside class="am-sidebar" id="amSidebar">
  <div class="am-sidebar-brand">
    <a href="<?php echo base_url('dashboard'); ?>" class="am-brand-link" title="AcquiMerge Admin">
      <img src="<?php echo base_url('upload/Acuimerge_Logo_V3 (1).png'); ?>" alt="AcquiMerge" class="am-brand-logo">
      <span class="am-brand-icon-only">A</span>
    </a>
  </div>

  <div class="am-sidebar-scroll">
    <!-- DASHBOARD -->
    <div class="am-nav-section-label">Dashboard</div>
    <ul class="am-nav-list">
      <li class="am-nav-item <?php echo ($current_route === 'dashboard') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('dashboard'); ?>" class="am-nav-link" title="Dashboard">
          <span class="am-nav-icon"><i data-lucide="layout-dashboard"></i></span>
          <span class="am-nav-text">Dashboard</span>
        </a>
      </li>
    </ul>

    <!-- USER MANAGEMENT -->
    <div class="am-nav-section-label">User Management</div>
    <ul class="am-nav-list">
      <li class="am-nav-item <?php echo in_array($current_route, $user_routes, true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('alluserlist'); ?>" class="am-nav-link" title="All Users">
          <span class="am-nav-icon"><i data-lucide="users"></i></span>
          <span class="am-nav-text">All Users</span>
        </a>
      </li>
      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $emp_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Employees">
          <span class="am-nav-icon"><i data-lucide="user-cog"></i></span>
          <span class="am-nav-text">Employees</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'allemployee') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('allemployee'); ?>" class="am-nav-link"><span class="am-nav-text">All Employees</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'activeemployee') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('activeemployee'); ?>" class="am-nav-link"><span class="am-nav-text">Active Employees</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'inactiveemployee') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('inactiveemployee'); ?>" class="am-nav-link"><span class="am-nav-text">Inactive Employees</span></a>
          </li>
        </ul>
      </li>
      <li class="am-nav-item <?php echo in_array($current_route, array('brokerlist', 'createbroker'), true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('brokerlist'); ?>" class="am-nav-link" title="Broker List">
          <span class="am-nav-icon"><i data-lucide="user-check"></i></span>
          <span class="am-nav-text">Broker List</span>
        </a>
      </li>
      <li class="am-nav-item <?php echo in_array($current_route, array('subscriberlist', 'editsubscribe'), true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('subscriberlist'); ?>" class="am-nav-link" title="Subscriber User">
          <span class="am-nav-icon"><i data-lucide="mail-check"></i></span>
          <span class="am-nav-text">Subscriber User</span>
        </a>
      </li>
    </ul>

    <!-- MARKETPLACE MANAGEMENT -->
    <div class="am-nav-section-label">Marketplace</div>
    <ul class="am-nav-list">
      <li class="am-nav-item <?php echo in_array($current_route, $opp_routes, true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('allopportunities'); ?>" class="am-nav-link" title="Proposals">
          <span class="am-nav-icon"><i data-lucide="briefcase"></i></span>
          <span class="am-nav-text">Proposals</span>
        </a>
      </li>

      <li class="am-nav-item <?php echo in_array($current_route, array('businesslist', 'addbusiness', 'inactivebusiness'), true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('businesslist'); ?>" class="am-nav-link" title="Business List">
          <span class="am-nav-icon"><i data-lucide="building-2"></i></span>
          <span class="am-nav-text">Business List</span>
        </a>
      </li>

      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $inv_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Investor">
          <span class="am-nav-icon"><i data-lucide="landmark"></i></span>
          <span class="am-nav-text">Investor</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'investorlist') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('investorlist'); ?>" class="am-nav-link"><span class="am-nav-text">Investor List</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'userinvestment') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('userinvestment'); ?>" class="am-nav-link"><span class="am-nav-text">User Investment</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $deal_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Deals">
          <span class="am-nav-icon"><i data-lucide="handshake"></i></span>
          <span class="am-nav-text">Deals</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'alldeals') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('alldeals'); ?>" class="am-nav-link"><span class="am-nav-text">All Deals</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'assignagreement') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('assignagreement'); ?>" class="am-nav-link"><span class="am-nav-text">Agreement</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'dealpayment') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('dealpayment'); ?>" class="am-nav-link"><span class="am-nav-text">Deal Payment</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'finacialcloser') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('finacialcloser'); ?>" class="am-nav-link"><span class="am-nav-text">Financial Closure</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'assetscloser') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('assetscloser'); ?>" class="am-nav-link"><span class="am-nav-text">Asset Closure</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'completedeal') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('completedeal'); ?>" class="am-nav-link"><span class="am-nav-text">Completed Deal</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $bid_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Bids">
          <span class="am-nav-icon"><i data-lucide="gavel"></i></span>
          <span class="am-nav-text">Bids</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'allbids') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('allbids'); ?>" class="am-nav-link"><span class="am-nav-text">All Bids</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'openbids') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('openbids'); ?>" class="am-nav-link"><span class="am-nav-text">Open Bids</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'assingbids') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('assingbids'); ?>" class="am-nav-link"><span class="am-nav-text">Process Bids</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'rejectedbids') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('rejectedbids'); ?>" class="am-nav-link"><span class="am-nav-text">Rejected Bids</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item <?php echo ($current_route === 'document') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('document'); ?>" class="am-nav-link" title="Document">
          <span class="am-nav-icon"><i data-lucide="folder-open"></i></span>
          <span class="am-nav-text">Document</span>
        </a>
      </li>

      <li class="am-nav-item <?php echo in_array($current_route, array('categorylist', 'createcategory', 'subcategorylist', 'createsubcategory'), true) ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('categorylist'); ?>" class="am-nav-link" title="Category">
          <span class="am-nav-icon"><i data-lucide="tags"></i></span>
          <span class="am-nav-text">Category</span>
        </a>
      </li>

      <li class="am-nav-item <?php echo ($current_route === 'taglist') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('taglist'); ?>" class="am-nav-link" title="Proposal Tags">
          <span class="am-nav-icon"><i data-lucide="hash"></i></span>
          <span class="am-nav-text">Proposal Tags</span>
        </a>
      </li>
    </ul>

    <!-- REPORTS & INQUIRIES -->
    <div class="am-nav-section-label">Reports &amp; Inquiries</div>
    <ul class="am-nav-list">
      <li class="am-nav-item <?php echo ($current_route === 'opportunitefee') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('opportunitefee'); ?>" class="am-nav-link" title="Proposal Fees">
          <span class="am-nav-icon"><i data-lucide="receipt"></i></span>
          <span class="am-nav-text">Proposal Fees</span>
        </a>
      </li>
      <li class="am-nav-item <?php echo ($current_route === 'inquiry') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('inquiry'); ?>" class="am-nav-link" title="Inquiry">
          <span class="am-nav-icon"><i data-lucide="message-square"></i></span>
          <span class="am-nav-text">Inquiry</span>
        </a>
      </li>
    </ul>

    <!-- SYSTEM -->
    <div class="am-nav-section-label">System</div>
    <ul class="am-nav-list">
      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $web_mgmt_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Website Management">
          <span class="am-nav-icon"><i data-lucide="globe"></i></span>
          <span class="am-nav-text">Website Management</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'homepage_settings') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('homepage_settings'); ?>" class="am-nav-link"><span class="am-nav-text">Home Page</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'contactpage_settings') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('contactpage_settings'); ?>" class="am-nav-link"><span class="am-nav-text">Contact Us</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item am-nav-group <?php echo in_array($current_route, $page_routes, true) ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Pages and Media">
          <span class="am-nav-icon"><i data-lucide="file-text"></i></span>
          <span class="am-nav-text">Pages and Media</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo in_array($current_route, array('contentlist', 'contentcreater'), true) ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('contentlist'); ?>" class="am-nav-link"><span class="am-nav-text">Content List</span></a>
          </li>
          <li class="am-nav-item <?php echo in_array($current_route, array('dealsdroplist', 'createdealsdrop'), true) ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('dealsdroplist'); ?>" class="am-nav-link"><span class="am-nav-text">Deals Drop Down</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'aboutus') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('Welcome/aboutus/1'); ?>" class="am-nav-link"><span class="am-nav-text">About Us</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'termcondition') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('Welcome/termcondition/1'); ?>" class="am-nav-link"><span class="am-nav-text">Terms &amp; Conditions</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'privacypolicy') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('Welcome/privacypolicy/1'); ?>" class="am-nav-link"><span class="am-nav-text">Privacy Policy</span></a>
          </li>
          <li class="am-nav-item <?php echo ($current_route === 'frauddisclaim') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('Welcome/frauddisclaim/1'); ?>" class="am-nav-link"><span class="am-nav-text">Fraud Disclaimer</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item am-nav-group <?php echo ($current_route === 'email_settings') ? 'is-open' : ''; ?>">
        <a href="#" class="am-nav-link" title="Settings">
          <span class="am-nav-icon"><i data-lucide="settings"></i></span>
          <span class="am-nav-text">Settings</span>
          <span class="am-nav-chevron"><i data-lucide="chevron-right"></i></span>
        </a>
        <ul class="am-submenu">
          <li class="am-nav-item <?php echo ($current_route === 'email_settings') ? 'is-active' : ''; ?>">
            <a href="<?php echo base_url('email_settings'); ?>" class="am-nav-link"><span class="am-nav-text">Email Settings</span></a>
          </li>
        </ul>
      </li>

      <li class="am-nav-item <?php echo ($current_route === 'editprofile') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('Welcome/editprofile/' . $admin_id); ?>" class="am-nav-link" title="Edit Profile">
          <span class="am-nav-icon"><i data-lucide="user-circle"></i></span>
          <span class="am-nav-text">Edit Profile</span>
        </a>
      </li>

      <li class="am-nav-item <?php echo ($current_route === 'changepassword') ? 'is-active' : ''; ?>">
        <a href="<?php echo base_url('Welcome/changepassword/' . $admin_id); ?>" class="am-nav-link" title="Change Password">
          <span class="am-nav-icon"><i data-lucide="key-round"></i></span>
          <span class="am-nav-text">Change Password</span>
        </a>
      </li>

      <li class="am-nav-item">
        <a href="<?php echo base_url('Welcome/logout'); ?>" class="am-nav-link" title="Log Out">
          <span class="am-nav-icon"><i data-lucide="log-out"></i></span>
          <span class="am-nav-text">Log Out</span>
        </a>
      </li>
    </ul>
  </div>
</aside>
