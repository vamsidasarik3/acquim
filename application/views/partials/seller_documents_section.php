<?php
/**
 * Reusable Seller Document Verification Component
 *
 * Shared by:
 *   - application/views/sellerpanel.php (#documents tab)
 *   - application/views/view_document.php (Welcome/view_document)
 *
 * Optional vars before include:
 *   $documents          (array): Preloaded doc_upload rows (queried if not passed)
 *   $sp_doc_show_view_btn (bool): Show "View All Documents" link to Welcome/view_document
 */
$ci_doc =& get_instance();
$doc_session = $ci_doc->session->userdata(USER_SESSION) ?: array();
$doc_uid = !empty($doc_session['id']) ? (int)$doc_session['id'] : 0;

if (!isset($documents) || !is_array($documents)) {
  $doc_rows = array();
  if ($doc_uid > 0 && isset($ci_doc->db)) {
    $doc_rows = $ci_doc->db->where('user_id', $doc_uid)->order_by('id', 'DESC')->get('doc_upload')->result_array();
  }
} else {
  $doc_rows = $documents;
}

$doc_type_labels = array(
  'pan'                   => 'PAN Card',
  'aadhaar'               => 'Aadhaar Card',
  'voter_id'              => 'Voter ID',
  'driving_license'       => 'Driving License',
  'passport'              => 'Passport',
  'ration_card'           => 'Ration Card',
  'birth_certificate'     => 'Birth Certificate',
  'gst'                   => 'GST Certificate',
  'msme'                  => 'MSME Certificate',
  'udyog_aadhaar'         => 'Udyog Aadhaar',
  'company_incorporation' => 'Company Incorporation Certificate',
  'tan'                   => 'TAN Certificate',
  'other'                 => 'Other',
);

$doc_status_meta = array(
  0 => array('label' => 'Pending',                'class' => 'is-pending',      'icon' => 'fa-regular fa-clock'),
  1 => array('label' => 'Approved',               'class' => 'is-approved',     'icon' => 'fa-solid fa-circle-check'),
  2 => array('label' => 'Rejected',               'class' => 'is-rejected',     'icon' => 'fa-solid fa-circle-xmark'),
  3 => array('label' => 'Requires Resubmission',  'class' => 'is-resubmission', 'icon' => 'fa-solid fa-rotate-right'),
);

$doc_total = count($doc_rows);
$doc_pending = 0;
$doc_approved = 0;
$doc_rejected = 0;

foreach ($doc_rows as $dr) {
  $st_code = isset($dr['status']) ? (int)$dr['status'] : 0;
  if ($st_code === 1) {
    $doc_approved++;
  } elseif ($st_code === 2) {
    $doc_rejected++;
  } else {
    // 0 (Pending) and 3 (Requires Resubmission) count as awaiting verification
    $doc_pending++;
  }
}

$show_view_btn = isset($sp_doc_show_view_btn) ? (bool)$sp_doc_show_view_btn : true;
$flash_upload_err = $ci_doc->session->flashdata('error_fileupload');
$flash_doc_err = $ci_doc->session->flashdata('error');
$flash_doc_ok = $ci_doc->session->flashdata('success');
?>

<!-- 1. Verification Summary -->
<section class="amf-sp-kpi-grid amf-sp-doc-summary" aria-label="Document Verification Summary">
  <div class="amf-sp-doc-stat">
    <span class="amf-sp-kpi-icon"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></span>
    <div>
      <div class="amf-sp-kpi-value" data-count="<?php echo (int)$doc_total; ?>"><?php echo $doc_total; ?></div>
      <div class="amf-sp-kpi-label">Total Documents</div>
    </div>
  </div>
  <div class="amf-sp-doc-stat">
    <span class="amf-sp-kpi-icon is-pending"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
    <div>
      <div class="amf-sp-kpi-value" data-count="<?php echo (int)$doc_pending; ?>"><?php echo $doc_pending; ?></div>
      <div class="amf-sp-kpi-label">Pending Verification</div>
    </div>
  </div>
  <div class="amf-sp-doc-stat">
    <span class="amf-sp-kpi-icon is-approved"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
    <div>
      <div class="amf-sp-kpi-value" data-count="<?php echo (int)$doc_approved; ?>"><?php echo $doc_approved; ?></div>
      <div class="amf-sp-kpi-label">Approved Documents</div>
    </div>
  </div>
  <div class="amf-sp-doc-stat">
    <span class="amf-sp-kpi-icon is-rejected"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i></span>
    <div>
      <div class="amf-sp-kpi-value" data-count="<?php echo (int)$doc_rejected; ?>"><?php echo $doc_rejected; ?></div>
      <div class="amf-sp-kpi-label">Rejected Documents</div>
    </div>
  </div>
</section>

<!-- Flash Feedback Messages -->
<?php if (!empty($flash_upload_err)): ?>
  <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3" role="alert">
    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
    <span><?php echo htmlspecialchars((string)$flash_upload_err, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
<?php endif; ?>
<?php if (!empty($flash_doc_err)): ?>
  <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3 mb-3" role="alert">
    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
    <span><?php echo htmlspecialchars((string)$flash_doc_err, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
<?php endif; ?>
<?php if (!empty($flash_doc_ok) && !$show_view_btn): ?>
  <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3 mb-3" role="alert">
    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
    <span><?php echo htmlspecialchars((string)$flash_doc_ok, ENT_QUOTES, 'UTF-8'); ?></span>
  </div>
<?php endif; ?>

<!-- 2. Upload Document Card -->
<section class="amf-sp-panel" id="spDocUploadCard" aria-label="Upload Verification Document">
  <div class="amf-sp-panel-header">
    <div>
      <h2 class="amf-sp-panel-title">Upload Document</h2>
      <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Select a document type and attach your verification file.</p>
    </div>
    <?php if ($show_view_btn): ?>
      <a href="<?php echo base_url('Welcome/view_document'); ?>" class="btn-sp-outline py-1 px-3">
        <i class="fa-regular fa-eye" aria-hidden="true"></i> View Document Page
      </a>
    <?php endif; ?>
  </div>

  <!-- Replace Mode Notice (shown when clicking Replace on an existing row) -->
  <div class="amf-sp-replace-banner d-none" id="spDocReplaceBanner" role="status">
    <div class="d-flex align-items-center gap-2">
      <i class="fa-solid fa-rotate" aria-hidden="true"></i>
      <span>Replacing <strong id="spDocReplaceLabel">document</strong>. Upload a new file below to update this record.</span>
    </div>
    <button type="button" class="btn-sp-outline py-1 px-2" id="spDocCancelReplace" style="font-size:12px;">Cancel</button>
  </div>

  <form method="post"
        action="<?php echo base_url('Welcome/document'); ?>"
        enctype="multipart/form-data"
        id="spDocUploadForm"
        class="amf-sp-doc-form">
    <?php if (config_item('csrf_protection') && isset($ci_doc->security) && $ci_doc->security->get_csrf_token_name()): ?>
      <input type="hidden"
             name="<?php echo htmlspecialchars($ci_doc->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8'); ?>"
             value="<?php echo htmlspecialchars($ci_doc->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <input type="hidden" name="id" id="spDocReplaceId" value="">

    <div class="row g-3 align-items-start">
      <div class="col-lg-5">
        <label class="form-label" for="spDocTypeSelect">Select Document Type <span class="text-danger">*</span></label>
        <select name="document_type" id="spDocTypeSelect" class="form-select" required>
          <option value="" disabled selected>Choose document</option>
          <option value="pan">PAN Card</option>
          <option value="aadhaar">Aadhaar Card</option>
          <option value="voter_id">Voter ID</option>
          <option value="driving_license">Driving License</option>
          <option value="passport">Passport</option>
          <option value="ration_card">Ration Card</option>
          <option value="birth_certificate">Birth Certificate</option>

          <!-- Business / Tax Documents -->
          <option value="gst">GST Certificate</option>
          <option value="msme">MSME Certificate</option>
          <option value="udyog_aadhaar">Udyog Aadhaar</option>
          <option value="company_incorporation">Company Incorporation Certificate</option>
          <option value="tan">TAN Certificate</option>

          <!-- Other -->
          <option value="other">Other</option>
        </select>
        <div class="form-text mt-2" style="font-size:12px;">
          Accepted formats: PDF, JPG, JPEG, PNG, GIF, or MP4. Maximum size: 100 MB.
        </div>
      </div>

      <div class="col-lg-7">
        <label class="form-label" for="spDocFileInput">Upload Document <span class="text-danger">*</span></label>
        <div class="amf-sp-dropzone" id="spDocDropzone" tabindex="0" role="button" aria-label="Choose or drop a document file to upload">
          <input type="file"
                 name="pan_card"
                 id="spDocFileInput"
                 class="amf-sp-dropzone-input"
                 accept=".pdf,.jpg,.jpeg,.png,.gif,.mp4,application/pdf,image/jpeg,image/png,image/gif,video/mp4"
                 required />
          <div class="amf-sp-dropzone-content" id="spDocDropPrompt">
            <span class="amf-sp-dropzone-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
            <div class="amf-sp-dropzone-title">Drag and drop your file here, or <span class="text-decoration-underline">browse</span></div>
            <div class="amf-sp-dropzone-sub">PDF, JPG, JPEG, PNG, GIF, MP4 &middot; Up to 100 MB</div>
          </div>
          <div class="amf-sp-dropzone-selected d-none" id="spDocDropSelected">
            <i class="fa-regular fa-file-lines amf-sp-dropzone-file-icon" aria-hidden="true"></i>
            <div class="min-w-0 flex-grow-1 text-start">
              <div class="amf-sp-dropzone-filename text-truncate" id="spDocFileName"></div>
              <div class="amf-sp-dropzone-filesize" id="spDocFileSize"></div>
            </div>
            <button type="button" class="btn-sp-outline py-1 px-2" id="spDocClearFile" style="font-size:12px;">Remove</button>
          </div>
        </div>
        <div class="amf-sp-field-error d-none" id="spDocFileError" role="alert"></div>
      </div>
    </div>

    <div class="d-flex justify-content-end align-items-center gap-2 mt-4 pt-3 border-top">
      <button type="submit" class="btn-sp-primary" id="spDocSubmitBtn">
        <i class="fa-solid fa-upload" aria-hidden="true"></i>
        <span id="spDocSubmitLabel">Submit Document</span>
      </button>
    </div>
  </form>
</section>

<!-- 3. Uploaded Documents List -->
<section class="amf-sp-panel mb-0" aria-label="Uploaded Documents">
  <div class="amf-sp-panel-header">
    <div>
      <h2 class="amf-sp-panel-title">Uploaded Documents</h2>
      <p class="text-muted mb-0 mt-1" style="font-size:12.5px;">Track verification progress and manage submitted files.</p>
    </div>
    <span class="amf-sp-count-pill"><?php echo $doc_total; ?> <?php echo ($doc_total === 1) ? 'Document' : 'Documents'; ?></span>
  </div>

  <?php if (!empty($doc_rows)): ?>
    <div class="table-responsive">
      <table class="table amf-sp-table mb-0">
        <thead>
          <tr>
            <th>Document Name</th>
            <th>Document Type</th>
            <th>Uploaded Date</th>
            <th>Verification Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($doc_rows as $doc):
            $doc_id = (int)($doc['id'] ?? 0);
            $raw_type = (string)($doc['document_type'] ?? 'other');
            $type_label = $doc_type_labels[$raw_type] ?? ucwords(str_replace('_', ' ', $raw_type));
            $file_name = (string)($doc['pan_card'] ?? '');

            $file_exists = false;
            $file_url = '';
            if ($file_name !== '') {
              $main_path = FCPATH . 'upload/channels/' . $file_name;
              $admin_path = FCPATH . 'acquimer_admin/upload/channels/' . $file_name;
              if (file_exists($main_path)) {
                $file_url = base_url('upload/channels/' . $file_name);
                $file_exists = true;
              } elseif (file_exists($admin_path)) {
                $file_url = base_url('acquimer_admin/upload/channels/' . $file_name);
                $file_exists = true;
              }
            }

            $uploaded_date = '';
            foreach (array('created_date', 'created_at', 'uploaded_at', 'updated_at') as $date_col) {
              if (!empty($doc[$date_col])) {
                $uploaded_date = (string)$doc[$date_col];
                break;
              }
            }

            $st_code = isset($doc['status']) ? (int)$doc['status'] : 0;
            $st_info = $doc_status_meta[$st_code] ?? $doc_status_meta[0];

            $remark = '';
            foreach (array('rejection_reason', 'remarks', 'admin_comment', 'comment') as $rem_col) {
              if (!empty($doc[$rem_col])) {
                $remark = (string)$doc[$rem_col];
                break;
              }
            }

            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $doc_icon = ($ext === 'pdf') ? 'fa-regular fa-file-pdf text-danger' : (in_array($ext, array('jpg', 'jpeg', 'png', 'gif'), true) ? 'fa-regular fa-file-image text-primary' : 'fa-regular fa-file-lines text-secondary');
          ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2 min-w-0">
                  <i class="<?php echo $doc_icon; ?>" style="font-size:16px;flex-shrink:0;" aria-hidden="true"></i>
                  <span class="fw-medium text-truncate" style="max-width:220px;" title="<?php echo htmlspecialchars($file_name !== '' ? $file_name : $type_label, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($file_name !== '' ? $file_name : $type_label, ENT_QUOTES, 'UTF-8'); ?>
                  </span>
                </div>
              </td>
              <td><?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?></td>
              <td class="text-muted text-nowrap"><?php echo $uploaded_date !== '' ? htmlspecialchars($uploaded_date, ENT_QUOTES, 'UTF-8') : '&mdash;'; ?></td>
              <td>
                <span class="amf-sp-doc-badge <?php echo $st_info['class']; ?>">
                  <i class="<?php echo $st_info['icon']; ?>" aria-hidden="true"></i>
                  <?php echo htmlspecialchars($st_info['label'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <?php if ($remark !== '' && ($st_code === 2 || $st_code === 3)): ?>
                  <div class="amf-sp-doc-remark">
                    <i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i><?php echo htmlspecialchars($remark, ENT_QUOTES, 'UTF-8'); ?>
                  </div>
                <?php endif; ?>
              </td>
              <td class="text-end text-nowrap">
                <div class="d-inline-flex align-items-center gap-1">
                  <?php if ($file_exists): ?>
                    <a href="<?php echo $file_url; ?>"
                       target="_blank"
                       rel="noopener"
                       class="amf-sp-icon-btn"
                       title="View Document"
                       aria-label="View <?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?>">
                      <i class="fa-regular fa-eye" aria-hidden="true"></i>
                    </a>
                    <a href="<?php echo $file_url; ?>"
                       download
                       class="amf-sp-icon-btn"
                       title="Download Document"
                       aria-label="Download <?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?>">
                      <i class="fa-solid fa-download" aria-hidden="true"></i>
                    </a>
                  <?php else: ?>
                    <span class="text-muted me-1" style="font-size:12px;">Missing</span>
                  <?php endif; ?>
                  <button type="button"
                          class="amf-sp-icon-btn js-sp-doc-replace"
                          data-doc-id="<?php echo $doc_id; ?>"
                          data-doc-type="<?php echo htmlspecialchars($raw_type, ENT_QUOTES, 'UTF-8'); ?>"
                          data-doc-label="<?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?>"
                          title="Replace Document"
                          aria-label="Replace <?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?>">
                    <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                  </button>
                  <a href="<?php echo base_url('Welcome/deletedocument/' . $doc_id); ?>"
                     class="amf-sp-icon-btn is-danger"
                     title="Delete Document"
                     aria-label="Delete <?php echo htmlspecialchars($type_label, ENT_QUOTES, 'UTF-8'); ?>"
                     onclick="return confirm('Are you sure you want to delete this document?');">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="amf-sp-empty">
      <div class="amf-sp-empty-icon"><i class="fa-regular fa-folder-open" aria-hidden="true"></i></div>
      <h3 class="amf-sp-empty-title">No verification documents uploaded yet</h3>
      <p class="amf-sp-empty-desc">Use the upload form above to submit your business, tax, or identity verification documents.</p>
    </div>
  <?php endif; ?>
</section>
