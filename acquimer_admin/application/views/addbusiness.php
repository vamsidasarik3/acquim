<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tax_data   = !empty($tax_data) ? $tax_data : array();
$categories = !empty($categories) ? $categories : array();
$is_edit    = !empty($tax_data['id']);
$biz_id     = $is_edit ? (int)$tax_data['id'] : 0;
$sel_cat    = !empty($tax_data['category']) ? (int)$tax_data['category'] : 0;
$sel_sub    = !empty($tax_data['subcategory_id']) ? (int)$tax_data['subcategory_id'] : 0;

$page_title = $is_edit ? 'Edit Business' : 'Add Business';
$this->load->view('layouts/head', array(
    'page_title'            => $page_title,
    'breadcrumb_parent'     => 'Business List',
    'breadcrumb_parent_url' => base_url('businesslist')
));

if (!function_exists('am_biz_h')) {
    function am_biz_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

if (!function_exists('am_biz_file_preview')) {
    function am_biz_file_preview($filename, $label = 'File') {
        $f = basename(trim((string)$filename));
        if ($f === '') return '';
        $admin_root = rtrim(FCPATH, '/\\');
        $url = '';
        if (is_file($admin_root . '/upload/channels/' . $f)) {
            $url = base_url('upload/channels/' . rawurlencode($f));
        } elseif (is_file(dirname($admin_root) . '/upload/channels/' . $f)) {
            $url = '/upload/channels/' . rawurlencode($f);
        } else {
            $url = '/upload/channels/' . rawurlencode($f);
        }
        $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
        $is_img = in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true);
        $out = '<div style="margin-top:8px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">';
        if ($is_img) {
            $out .= '<a href="' . am_biz_h($url) . '" target="_blank" rel="noopener"><img src="' . am_biz_h($url) . '" alt="' . am_biz_h($label) . '" style="width:64px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #CBD5E1;" onerror="this.style.display=\'none\';"></a>';
        }
        $out .= '<a href="' . am_biz_h($url) . '" target="_blank" rel="noopener" class="am-btn am-btn-secondary am-btn-sm" style="padding:3px 9px;font-size:12px;"><i class="fa fa-eye"></i> View</a>';
        $out .= '<a href="' . am_biz_h($url) . '" download class="am-btn am-btn-secondary am-btn-sm" style="padding:3px 9px;font-size:12px;"><i class="fa fa-download"></i> Download</a>';
        $out .= '</div>';
        return $out;
    }
}

$doc_sections = array(
    array(
        'num'    => '2',
        'title'  => 'Legal Documentation',
        'icon'   => 'file-text',
        'fields' => array(
            array('name' => 'article_of_incorporation', 'label' => 'Articles of Incorporation'),
            array('name' => 'shareholder_agree',        'label' => 'Shareholder Agreements'),
            array('name' => 'ip_registration',          'label' => 'IP Registrations'),
            array('name' => 'litigation_history',       'label' => 'Litigation History'),
            array('name' => 'regularity_filings',       'label' => 'Regulatory Filings'),
        ),
        'extra_text' => array('name' => 'additional_info', 'label' => 'Additional Info'),
    ),
    array(
        'num'    => '3',
        'title'  => 'Financial Documentation',
        'icon'   => 'bar-chart-2',
        'fields' => array(
            array('name' => 'audited_finance',      'label' => 'Audited Financials'),
            array('name' => 'p&l_document',         'label' => 'P&L Document'),
            array('name' => 'balance_sheet',        'label' => 'Balance Sheet'),
            array('name' => 'tax_return',           'label' => 'Tax Returns'),
            array('name' => 'bank_statement',       'label' => 'Bank Statements'),
            array('name' => 'financial_projection', 'label' => 'Financial Projections'),
            array('name' => 'auditor_report',       'label' => 'Auditor Reports'),
        ),
    ),
    array(
        'num'    => '4',
        'title'  => 'Commercial Documentation',
        'icon'   => 'briefcase',
        'fields' => array(
            array('name' => 'market_analysis',      'label' => 'Market Analysis'),
            array('name' => 'customer_contract',    'label' => 'Customer Contracts'),
            array('name' => 'sales_data_crm',       'label' => 'Sales Data & CRM'),
            array('name' => 'compititive_podition', 'label' => 'Competitive Positioning'),
        ),
    ),
    array(
        'num'    => '5',
        'title'  => 'Operational Documentation',
        'icon'   => 'settings',
        'fields' => array(
            array('name' => 'org_chart',         'label' => 'Org Chart'),
            array('name' => 'facility_info',     'label' => 'Facility Info'),
            array('name' => 'it_intrastructure', 'label' => 'IT Infrastructure'),
            array('name' => 'vendor_constract',  'label' => 'Vendor Contracts'),
            array('name' => 'industry_data',     'label' => 'Industry Data'),
        ),
    ),
);
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title"><?php echo $is_edit ? 'Edit Business' : 'Add Business'; ?></h1>
    <p class="am-page-subtitle">
      <?php echo $is_edit ? 'Review and update company profile details and due-diligence documents in one form.' : 'Create a new business profile with all company and documentation sections below.'; ?>
    </p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('businesslist'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Business List
    </a>
  </div>
</div>

<form id="amBusinessForm" role="form" enctype="multipart/form-data" method="post" action="<?php echo $is_edit ? base_url('Welcome/addbusiness/' . $biz_id) : base_url('Welcome/addbusiness'); ?>">
  <input type="hidden" name="id" value="<?php echo $is_edit ? $biz_id : ''; ?>">

  <!-- Section 1: Company Profile Information -->
  <div class="am-card">
    <div class="am-card-header">
      <h3 class="am-card-title">
        <i data-lucide="building-2" style="width:18px;height:18px;color:#3185C5;"></i>
        1. Company Profile Information
      </h3>
    </div>
    <div class="am-card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="company_name">Company Name (Legal Entity) <span style="color:#EF4444;">*</span></label>
          <input type="text" id="company_name" name="company_name" value="<?php echo am_biz_h($tax_data['company_name'] ?? ''); ?>" class="form-control" required>
        </div>
        <div class="col-md-4 form-group">
          <label for="type">Type</label>
          <input type="text" id="type" name="type" value="<?php echo am_biz_h($tax_data['type'] ?? ''); ?>" class="form-control" placeholder="e.g. Private, Public">
        </div>
        <div class="col-md-4 form-group">
          <label for="industry">Industry / Sector</label>
          <input type="text" id="industry" name="industry" value="<?php echo am_biz_h($tax_data['industry'] ?? ''); ?>" class="form-control">
        </div>

        <div class="col-md-4 form-group">
          <label for="country">Country / Region</label>
          <input type="text" id="country" name="country" value="<?php echo am_biz_h($tax_data['country'] ?? ''); ?>" class="form-control">
        </div>
        <div class="col-md-4 form-group">
          <label for="headquater">Headquarters Address</label>
          <input type="text" id="headquater" name="headquater" value="<?php echo am_biz_h($tax_data['headquater'] ?? ''); ?>" class="form-control">
        </div>
        <div class="col-md-4 form-group">
          <label for="leger_structure">Legal Structure</label>
          <input type="text" id="leger_structure" name="leger_structure" value="<?php echo am_biz_h($tax_data['leger_structure'] ?? ''); ?>" class="form-control">
        </div>

        <div class="col-md-4 form-group">
          <label for="cin">CIN / Tax ID</label>
          <input type="text" id="cin" name="cin" value="<?php echo am_biz_h($tax_data['cin'] ?? ''); ?>" class="form-control">
        </div>
        <div class="col-md-4 form-group">
          <label for="no_of_employee">No. of Employees</label>
          <input type="number" id="no_of_employee" name="no_of_employee" value="<?php echo am_biz_h($tax_data['no_of_employee'] ?? ''); ?>" class="form-control" min="0">
        </div>
        <div class="col-md-4 form-group">
          <label for="abCategory">Category</label>
          <select id="abCategory"
                  name="category"
                  class="form-control"
                  data-subcategory-target="#abSubcategory"
                  data-subcategories-url="<?php echo base_url('get_subcategories'); ?>">
            <option value="">Select Category</option>
            <?php foreach ($categories as $cat):
              $cid = (int)$cat['id'];
            ?>
              <option value="<?php echo $cid; ?>" <?php echo ($cid === $sel_cat) ? 'selected' : ''; ?>>
                <?php echo am_biz_h(trim($cat['category_name'])); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label for="abSubcategory">Subcategory</label>
          <select id="abSubcategory"
                  name="subcategory_id"
                  class="form-control"
                  data-placeholder="Select Subcategory (Optional)"
                  data-empty-label="No subcategories available"
                  data-no-parent-label="Select category first"
                  data-selected-subcategory="<?php echo $sel_sub > 0 ? $sel_sub : ''; ?>"
                  disabled>
            <option value="">Select category first</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <!-- Sections 2–5: Documentation -->
  <?php foreach ($doc_sections as $sec): ?>
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title">
          <i data-lucide="<?php echo am_biz_h($sec['icon']); ?>" style="width:18px;height:18px;color:#3185C5;"></i>
          <?php echo am_biz_h($sec['num'] . '. ' . $sec['title']); ?>
        </h3>
      </div>
      <div class="am-card-body">
        <div class="row">
          <?php foreach ($sec['fields'] as $fld):
            $fname = $fld['name'];
            $flabel = $fld['label'];
            $existing_file = !empty($tax_data[$fname]) ? $tax_data[$fname] : '';
          ?>
            <div class="col-md-4 form-group">
              <label><?php echo am_biz_h($flabel); ?></label>
              <input type="file" class="form-control" name="<?php echo am_biz_h($fname); ?>" style="height:auto;padding:6px;">
              <?php if ($existing_file !== '') echo am_biz_file_preview($existing_file, $flabel); ?>
            </div>
          <?php endforeach; ?>

          <?php if (!empty($sec['extra_text'])):
            $en = $sec['extra_text']['name'];
          ?>
            <div class="col-md-12 form-group">
              <label><?php echo am_biz_h($sec['extra_text']['label']); ?></label>
              <textarea class="form-control" name="<?php echo am_biz_h($en); ?>" rows="2"><?php echo am_biz_h($tax_data[$en] ?? ''); ?></textarea>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="am-card">
    <div class="am-card-body" style="display:flex;justify-content:flex-end;align-items:center;gap:10px;flex-wrap:wrap;">
      <a href="<?php echo base_url('businesslist'); ?>" class="am-btn am-btn-secondary">Cancel</a>
      <button type="submit" class="am-btn am-btn-primary" id="amBizSaveBtn">
        <i data-lucide="save" style="width:16px;height:16px;"></i>
        <?php echo $is_edit ? 'Save Business Changes' : 'Save Business'; ?>
      </button>
    </div>
  </div>
</form>

<?php $this->load->view('layouts/footer'); ?>
<script src="/home/assets/js/acquimer-category-cascade.js?v=1.0"></script>
<script>
(function ($) {
  $('#amBusinessForm').on('submit', function () {
    var $btn = $('#amBizSaveBtn');
    if ($btn.prop('disabled')) return false;
    $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
    return true;
  });
})(jQuery);
</script>
