<?php
$is_edit = !empty($tax_data['id']);
$page_title = $is_edit ? 'Edit Proposal' : 'Create Proposal';
$breadcrumb_parent = 'Proposals';
$this->load->view('layouts/head', array('page_title' => $page_title, 'breadcrumb_parent' => $breadcrumb_parent));

$h = function ($v) {
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
};

$cur_currency = !empty($tax_data['opportunity_currency']) ? strtoupper(trim((string)$tax_data['opportunity_currency'])) : 'INR';
$cur_opp_cat  = (string)($tax_data['oppounity_category'] ?? '1');
$cur_brokers  = !empty($tax_data['brokers_allowed']) ? (string)$tax_data['brokers_allowed'] : 'No';
$cp_sel_cat   = !empty($tax_data['category']) ? (int)$tax_data['category'] : 0;
$cp_sel_sub   = !empty($tax_data['subcategory_id']) ? (int)$tax_data['subcategory_id'] : 0;
$cp_sel_user  = !empty($tax_data['user_id']) ? (int)$tax_data['user_id'] : 0;
$cp_tag_options   = !empty($available_tags) ? $available_tags : array();
$cp_selected_tags = !empty($selected_tag_ids) ? array_map('intval', $selected_tag_ids) : array();
?>

<style>
  .am-pf-wrap { max-width: 1120px; }
  .am-pf-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 1px 3px rgba(10, 32, 53, 0.04);
    overflow: visible;
  }
  .am-pf-card-head {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 22px;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfd;
    border-radius: 12px 12px 0 0;
  }
  .am-pf-step {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #0a2035;
    color: #d9a441;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
  }
  .am-pf-card-head h3 {
    margin: 0;
    font-size: 15.5px;
    font-weight: 700;
    color: #0a2035;
  }
  .am-pf-card-head p {
    margin: 2px 0 0;
    font-size: 12.5px;
    color: #64748b;
  }
  .am-pf-card-body { padding: 20px 22px 8px; }
  .am-pf-card-body .form-group { margin-bottom: 16px; }
  .am-pf-card-body label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #263445;
    margin-bottom: 6px;
  }
  .am-pf-card-body .form-control {
    height: 40px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 13.5px;
    color: #1e293b;
    box-shadow: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .am-pf-card-body textarea.form-control {
    height: auto;
    min-height: 112px;
    padding: 10px 12px;
    resize: vertical;
  }
  .am-pf-card-body .form-control:focus {
    border-color: #0a2035;
    box-shadow: 0 0 0 3px rgba(10, 32, 53, 0.1);
  }
  .am-pf-req { color: #dc2626; font-weight: 700; }
  .am-pf-hint { display: block; margin-top: 5px; font-size: 12px; color: #64748b; }
  .am-pf-upload {
    border: 1.5px dashed #cbd5e1;
    border-radius: 10px;
    padding: 16px;
    background: #f8fafc;
    transition: border-color 0.15s ease, background 0.15s ease;
  }
  .am-pf-upload:hover {
    border-color: #0a2035;
    background: #f1f5f9;
  }
  .am-pf-upload input[type="file"] {
    width: 100%;
    font-size: 13px;
    color: #334155;
  }
  .am-pf-preview {
    margin-top: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
  }
  .am-pf-preview img {
    width: 72px;
    height: 54px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
  }
  .am-pf-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 22px;
    margin-bottom: 28px;
    box-shadow: 0 2px 6px rgba(10, 32, 53, 0.05);
  }
  .am-pf-btn-save {
    background: #d9a441;
    color: #0a2035;
    border: 1px solid #c99432;
    font-weight: 700;
    font-size: 14px;
    padding: 10px 26px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s ease, transform 0.1s ease;
  }
  .am-pf-btn-save:hover { background: #c5902f; color: #fff; }
  .am-pf-btn-save:disabled { opacity: 0.65; cursor: not-allowed; }
</style>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title"><?php echo $h($page_title); ?></h1>
    <p class="am-page-subtitle">
      <?php echo $is_edit ? 'Update proposal details, classification, pricing, tags, and documents.' : 'Fill out the sections below to publish a new proposal on the AcquiMerge marketplace.'; ?>
    </p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('activeopportunitie'); ?>" class="am-btn am-btn-outline">
      <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Back to Proposals
    </a>
  </div>
</div>

<?php if ($this->session->flashdata('error')): ?>
  <div class="am-alert am-alert-danger" style="margin-bottom:18px;">
    <?php echo $h($this->session->flashdata('error')); ?>
  </div>
<?php endif; ?>
<?php if ($this->session->flashdata('success')): ?>
  <div class="am-alert am-alert-success" style="margin-bottom:18px;">
    <?php echo $h($this->session->flashdata('success')); ?>
  </div>
<?php endif; ?>

<form role="form" id="amCreateProposalForm" enctype="multipart/form-data" method="post" action="" class="am-pf-wrap">
  <input type="hidden" name="id" value="<?php echo $is_edit ? (int)$tax_data['id'] : ''; ?>">

  <!-- Section 1: Basic Proposal Information -->
  <div class="am-pf-card">
    <div class="am-pf-card-head">
      <span class="am-pf-step">1</span>
      <div>
        <h3>Basic Proposal Information</h3>
        <p>Core title, business name, location, currency, and overview summary.</p>
      </div>
    </div>
    <div class="am-pf-card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="opportunity_title">Proposal Title <span class="am-pf-req">*</span></label>
          <input type="text" class="form-control" id="opportunity_title" name="opportunity_title"
                 value="<?php echo $h($tax_data['opportunity_title'] ?? ''); ?>"
                 placeholder="e.g. Profitable B2B SaaS Platform for Acquisition" required>
        </div>
        <div class="col-md-6 form-group">
          <label for="business_id">Business Name <span class="am-pf-req">*</span></label>
          <input type="text" class="form-control" id="business_id" name="business_id"
                 value="<?php echo $h($tax_data['business_id'] ?? ''); ?>"
                 placeholder="Enter registered or display business name" required>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 form-group">
          <label for="location">Location <span class="am-pf-req">*</span></label>
          <input type="text" class="form-control" id="location" name="location"
                 value="<?php echo $h($tax_data['location'] ?? ''); ?>"
                 placeholder="e.g. Hyderabad, Telangana" required>
        </div>
        <div class="col-md-6 form-group">
          <label for="opportunity_currency">Proposal Currency <span class="am-pf-req">*</span></label>
          <select id="opportunity_currency" class="form-control custom-select2" name="opportunity_currency" required>
            <option value="INR" <?php echo ($cur_currency === 'INR') ? 'selected' : ''; ?>>INR (&#8377;)</option>
            <option value="USD" <?php echo ($cur_currency === 'USD') ? 'selected' : ''; ?>>USD ($)</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="opportunity_description">Proposal Description</label>
        <textarea class="form-control" id="opportunity_description" name="opportunity_description"
                  rows="4" placeholder="Describe the business highlights, revenue model, growth potential, and key terms..."><?php echo $h($tax_data['opportunity_description'] ?? ''); ?></textarea>
        <span class="am-pf-hint">A clear, concise summary improves buyer interest and search visibility.</span>
      </div>
    </div>
  </div>

  <!-- Section 2: Classification, Seller & Tags -->
  <div class="am-pf-card">
    <div class="am-pf-card-head">
      <span class="am-pf-step">2</span>
      <div>
        <h3>Classification, Seller &amp; Tags</h3>
        <p>Assign industry vertical, subcategory, deal type, owning seller, and marketplace tags.</p>
      </div>
    </div>
    <div class="am-pf-card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="cpCategory">Category / Vertical</label>
          <select id="cpCategory"
                  class="form-control custom-select2"
                  name="category"
                  data-subcategory-target="#cpSubcategory"
                  data-subcategories-url="<?php echo base_url('get_subcategories'); ?>">
            <option value="">Select Category</option>
            <?php if (!empty($taxlist)): foreach ($taxlist as $value):
              $selected = ($cp_sel_cat === (int)$value['id']) ? 'selected' : '';
            ?>
              <option value="<?php echo (int)$value['id']; ?>" <?php echo $selected; ?>>
                <?php echo $h(trim($value['category_name'])); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label for="cpSubcategory">Subcategory</label>
          <select id="cpSubcategory"
                  class="form-control"
                  name="subcategory_id"
                  data-placeholder="Select Subcategory (Optional)"
                  data-empty-label="No subcategories available"
                  data-no-parent-label="Select category first"
                  data-selected-subcategory="<?php echo $cp_sel_sub > 0 ? $cp_sel_sub : ''; ?>"
                  disabled>
            <option value="">Select category first</option>
          </select>
        </div>

        <div class="col-md-4 form-group">
          <label for="user_id">Seller Name</label>
          <select id="user_id" class="form-control custom-select2" name="user_id">
            <option value="">Select Seller</option>
            <?php if (!empty($taxlist2)): foreach ($taxlist2 as $value):
              $selected = ($cp_sel_user > 0 && (int)$value['id'] === $cp_sel_user) ? 'selected' : '';
            ?>
              <option value="<?php echo (int)$value['id']; ?>" <?php echo $selected; ?>>
                <?php echo $h($value['full_name']); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-5 form-group">
          <label for="oppounity_category">Proposal Category</label>
          <select id="oppounity_category" class="form-control custom-select2" name="oppounity_category">
            <option value="1" <?php echo ($cur_opp_cat === '1') ? 'selected' : ''; ?>>Acquisition</option>
            <option value="2" <?php echo ($cur_opp_cat === '2') ? 'selected' : ''; ?>>Mergers</option>
            <option value="3" <?php echo ($cur_opp_cat === '3') ? 'selected' : ''; ?>>Equity</option>
          </select>
        </div>

        <div class="col-md-7 form-group">
          <label>Proposal Tags <small style="font-weight:400;color:#64748b;">(optional &mdash; search, select, or type to create new)</small></label>
          <div class="am-tag-picker" id="adminCreateProposalTagPicker" data-input-name="tag_ids[]" data-allow-create="1" data-create-url="<?php echo base_url('tag_save'); ?>" data-placeholder="Search or type a new tag name...">
            <script type="application/json" class="am-tag-options"><?php echo json_encode($cp_tag_options); ?></script>
            <script type="application/json" class="am-tag-selected"><?php echo json_encode($cp_selected_tags); ?></script>
          </div>
          <span class="am-pf-hint">If a tag doesn&rsquo;t exist yet, type its name and click <strong>+ Create &amp; add</strong> (or press Enter).</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Section 3: Pricing, Timeline & Brokers -->
  <div class="am-pf-card">
    <div class="am-pf-card-head">
      <span class="am-pf-step">3</span>
      <div>
        <h3>Pricing, Timeline &amp; Broker Terms</h3>
        <p>Asking price, offer validity window, and broker commission configuration.</p>
      </div>
    </div>
    <div class="am-pf-card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="opportunity_offer_price">Proposal Amount</label>
          <input type="text" class="form-control" id="opportunity_offer_price" name="opportunity_offer_price"
                 value="<?php echo $h($tax_data['opportunity_offer_price'] ?? ''); ?>"
                 placeholder="e.g. 5000000">
        </div>

        <div class="col-md-4 form-group">
          <label for="offer_start_date">Offer Start Date</label>
          <input type="date" class="form-control" id="offer_start_date" name="offer_start_date"
                 value="<?php echo $h($tax_data['offer_start_date'] ?? ''); ?>">
        </div>

        <div class="col-md-4 form-group">
          <label for="offer_end_date">Offer End Date</label>
          <input type="date" class="form-control" id="offer_end_date" name="offer_end_date"
                 value="<?php echo $h($tax_data['offer_end_date'] ?? ''); ?>">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 form-group">
          <label for="brokers_allowed">Brokers Allowed</label>
          <select name="brokers_allowed" id="brokers_allowed" class="form-control">
            <option value="Yes" <?php echo ($cur_brokers === 'Yes') ? 'selected' : ''; ?>>Yes</option>
            <option value="No" <?php echo ($cur_brokers === 'No') ? 'selected' : ''; ?>>No</option>
          </select>
        </div>

        <div class="col-md-6 form-group">
          <label for="commission_percentage">Commission Percentage (%)</label>
          <input type="number" step="0.01" min="0" max="100" class="form-control" id="commission_percentage" name="commission_percentage"
                 value="<?php echo $h($tax_data['commission_percentage'] ?? ''); ?>"
                 placeholder="e.g. 2.5">
        </div>
      </div>
    </div>
  </div>

  <!-- Section 4: Deal Manager Details -->
  <div class="am-pf-card">
    <div class="am-pf-card-head">
      <span class="am-pf-step">4</span>
      <div>
        <h3>Deal Manager Details</h3>
        <p>Primary point of contact for inquiries and coordination on this proposal.</p>
      </div>
    </div>
    <div class="am-pf-card-body">
      <div class="row">
        <div class="col-md-4 form-group">
          <label for="deal_manager_name">Name</label>
          <input type="text" class="form-control" id="deal_manager_name" name="deal_manager_name"
                 value="<?php echo $h($tax_data['deal_manager_name'] ?? ''); ?>"
                 placeholder="Full name">
        </div>

        <div class="col-md-4 form-group">
          <label for="deal_manager_phone">Phone</label>
          <input type="text" class="form-control" id="deal_manager_phone" name="deal_manager_phone"
                 value="<?php echo $h($tax_data['deal_manager_phone'] ?? ''); ?>"
                 placeholder="Contact number">
        </div>

        <div class="col-md-4 form-group">
          <label for="deal_manager_email">Email</label>
          <input type="email" class="form-control" id="deal_manager_email" name="deal_manager_email"
                 value="<?php echo $h($tax_data['deal_manager_email'] ?? ''); ?>"
                 placeholder="manager@company.com">
        </div>
      </div>
    </div>
  </div>

  <!-- Section 5: Media & Documents -->
  <div class="am-pf-card">
    <div class="am-pf-card-head">
      <span class="am-pf-step">5</span>
      <div>
        <h3>Upload Files</h3>
        <p>Attach a cover image and supporting PDF proposal document.</p>
      </div>
    </div>
    <div class="am-pf-card-body">
      <div class="row">
        <div class="col-md-6 form-group">
          <label for="image">Proposal Cover Image</label>
          <div class="am-pf-upload">
            <input type="file" name="image" id="image" accept="image/*">
            <span class="am-pf-hint">Recommended: JPG, PNG, or WEBP (landscape ratio).</span>
            <?php
              $existing_img = '';
              if (!empty($tax_data['image'])) {
                $images = json_decode((string)$tax_data['image'], true);
                if (!empty($images) && is_array($images) && !empty($images[0])) {
                  $existing_img = (string)$images[0];
                }
              }
            ?>
            <div class="am-pf-preview" id="amImagePreview" style="<?php echo $existing_img !== '' ? '' : 'display:none;'; ?>">
              <img id="amImagePreviewImg"
                   src="<?php echo $existing_img !== '' ? $h(base_url('upload/channels/' . $existing_img)) : ''; ?>"
                   alt="Cover preview">
              <div style="min-width:0;">
                <div id="amImagePreviewName" style="font-size:12.5px;font-weight:600;color:#0a2035;word-break:break-all;">
                  <?php echo $h($existing_img); ?>
                </div>
                <div style="font-size:11.5px;color:#64748b;">Current / Selected Image</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 form-group">
          <label for="perposal_doc">Proposal Document (PDF)</label>
          <div class="am-pf-upload">
            <input type="file" name="perposal_doc" id="perposal_doc" accept=".pdf,application/pdf">
            <span class="am-pf-hint">Upload the executive summary or teaser in PDF format.</span>
            <?php
              $existing_doc = '';
              if (!empty($tax_data['perposal_doc'])) {
                $docs = json_decode((string)$tax_data['perposal_doc'], true);
                if (!empty($docs) && is_array($docs) && !empty($docs[0])) {
                  $existing_doc = (string)$docs[0];
                }
              }
            ?>
            <div class="am-pf-preview" id="amDocPreview" style="<?php echo $existing_doc !== '' ? '' : 'display:none;'; ?>">
              <i class="fa fa-file-pdf-o" style="font-size:28px;color:#dc2626;flex-shrink:0;"></i>
              <div style="min-width:0;">
                <div id="amDocPreviewName" style="font-size:12.5px;font-weight:600;color:#0a2035;word-break:break-all;">
                  <?php if ($existing_doc !== ''): ?>
                    <a href="<?php echo $h(base_url('upload/channels/' . $existing_doc)); ?>" target="_blank" rel="noopener">
                      <?php echo $h($existing_doc); ?>
                    </a>
                  <?php endif; ?>
                </div>
                <div style="font-size:11.5px;color:#64748b;">PDF Document</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Action Bar -->
  <div class="am-pf-actions">
    <span style="font-size:12.5px;color:#64748b;">
      Fields marked with <span class="am-pf-req">*</span> are required.
    </span>
    <div style="display:flex;gap:10px;align-items:center;">
      <a href="<?php echo base_url('activeopportunitie'); ?>" class="am-btn am-btn-outline">Cancel</a>
      <button type="submit" name="submit" id="amCreateProposalSubmit" class="am-pf-btn-save">
        <?php echo $is_edit ? 'Update Proposal' : 'Publish Proposal'; ?>
      </button>
    </div>
  </div>
</form>

<script src="/home/assets/js/acquimer-category-cascade.js?v=1.0"></script>
<script src="/home/assets/js/acquimer-tag-picker.js?v=1.1"></script>
<script>
(function () {
  var imgInput = document.getElementById('image');
  var imgWrap = document.getElementById('amImagePreview');
  var imgEl = document.getElementById('amImagePreviewImg');
  var imgName = document.getElementById('amImagePreviewName');
  if (imgInput && imgWrap && imgEl && imgName) {
    imgInput.addEventListener('change', function () {
      var file = imgInput.files && imgInput.files[0];
      if (!file) return;
      imgName.textContent = file.name;
      if (file.type && file.type.indexOf('image/') === 0) {
        var reader = new FileReader();
        reader.onload = function (e) {
          imgEl.src = e.target.result;
          imgWrap.style.display = 'flex';
        };
        reader.readAsDataURL(file);
      }
    });
  }

  var docInput = document.getElementById('perposal_doc');
  var docWrap = document.getElementById('amDocPreview');
  var docName = document.getElementById('amDocPreviewName');
  if (docInput && docWrap && docName) {
    docInput.addEventListener('change', function () {
      var file = docInput.files && docInput.files[0];
      if (!file) return;
      docName.textContent = file.name;
      docWrap.style.display = 'flex';
    });
  }

  var form = document.getElementById('amCreateProposalForm');
  var btn = document.getElementById('amCreateProposalSubmit');
  if (form && btn) {
    form.addEventListener('submit', function () {
      btn.disabled = true;
      btn.textContent = 'Saving...';
    });
  }
})();
</script>

<?php $this->load->view('layouts/footer'); ?>
