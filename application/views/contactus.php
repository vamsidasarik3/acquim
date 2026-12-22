<?php
$ci_ct =& get_instance();
$ct_success = $ci_ct->session->flashdata('contactus_success');
$ct_error   = $ci_ct->session->flashdata('contactus_error');
$ct_errors  = $ci_ct->session->flashdata('contactus_errors') ?: array();
$ct_old     = $ci_ct->session->flashdata('contactus_old') ?: array();

$ct_val_name  = (string)($ct_old['name'] ?? ($tax_data['name'] ?? ''));
$ct_val_email = (string)($ct_old['email'] ?? ($tax_data['email'] ?? ''));
$ct_val_phone = (string)($ct_old['phone_no'] ?? ($tax_data['phone_no'] ?? ''));
$ct_val_time  = (string)($ct_old['best_time'] ?? ($tax_data['best_time'] ?? ''));
$ct_val_msg   = (string)($ct_old['message'] ?? ($tax_data['message'] ?? ''));

// Exact existing office address from footer.php / contactus.php (zero invented coordinates)
$ct_office_query = urlencode('Opposite RTC Bus Stand, Thullur 522237, Guntur District, Andhra Pradesh, India');
$ct_map_embed_url = 'https://www.google.com/maps?q=' . $ct_office_query . '&output=embed';
$ct_map_open_url  = 'https://www.google.com/maps/search/?api=1&query=' . $ct_office_query;
$ct_map_dir_url   = 'https://www.google.com/maps/dir/?api=1&destination=' . $ct_office_query;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us &mdash; AcquiMerge&reg;</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-contactus.css'); ?>?v=1.4" />
</head>
<body class="amf-ct-body">
<?php include('navbar.php'); ?>

<!-- Hero Section -->
<section class="amf-ct-hero">
  <div class="container">
    <div class="amf-ct-hero-inner">
      <nav aria-label="Breadcrumb">
        <ol class="amf-ct-breadcrumb">
          <li><a href="<?php echo base_url('index'); ?>">Home</a></li>
          <li aria-current="page">Contact Us</li>
        </ol>
      </nav>
      <div class="amf-ct-eyebrow">Let&rsquo;s Connect</div>
      <h1 class="amf-ct-hero-title">Let&rsquo;s discuss your next opportunity.</h1>
      <p class="amf-ct-hero-desc">Whether you&rsquo;re exploring an acquisition, seeking investment opportunities, selling your business or looking for strategic advisory, our team is ready to assist.</p>
    </div>
  </div>
</section>

<!-- Main Content Canvas -->
<main class="amf-ct-main">

  <!-- 3 Compact Contact Information Cards -->
  <section class="amf-ct-cards-grid" aria-label="Contact channels">
    <article class="amf-ct-card">
      <span class="amf-ct-card-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
      <div class="amf-ct-card-body">
        <h2 class="amf-ct-card-title">Email Us</h2>
        <div class="amf-ct-card-links">
          <a href="mailto:info@acquimerge.com" class="amf-ct-card-link">info@acquimerge.com</a>
          <a href="mailto:info@acquimer.com" class="amf-ct-card-link">info@acquimer.com</a>
        </div>
      </div>
    </article>

    <article class="amf-ct-card">
      <span class="amf-ct-card-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
      <div class="amf-ct-card-body">
        <h2 class="amf-ct-card-title">Call Us</h2>
        <div class="amf-ct-card-links">
          <a href="tel:+919052109435" class="amf-ct-card-link">+91 90521 09435</a>
          <a href="tel:+919493229435" class="amf-ct-card-link">+91 94932 29435</a>
        </div>
      </div>
    </article>

    <article class="amf-ct-card">
      <span class="amf-ct-card-icon" aria-hidden="true"><i class="fa-solid fa-location-dot"></i></span>
      <div class="amf-ct-card-body">
        <h2 class="amf-ct-card-title">Visit Our Office</h2>
        <p class="amf-ct-card-addr">AcquiMerge LLP, Surya Towers, 4th Floor, Opp. RTC Bus Stand, Thullur &ndash; 522237, AP, India</p>
        <a href="<?php echo htmlspecialchars($ct_map_dir_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="amf-ct-inline-action">
          Get Directions <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
    </article>
  </section>

  <!-- Balanced Two-Column Main Contact Section -->
  <div class="row g-4 align-items-stretch">

    <!-- Left Column: Contact Enquiry Form -->
    <div class="col-lg-7">
      <section class="amf-ct-form-card" aria-labelledby="ctFormHeading">
        <div class="amf-ct-section-head">
          <h2 class="amf-ct-section-title" id="ctFormHeading">Send Us an Enquiry</h2>
          <p class="amf-ct-section-sub">Tell us about your requirements and our team will get back to you.</p>
        </div>

        <div id="ctFormAlert"
             class="amf-ct-alert <?php echo !empty($ct_success) ? 'is-success' : (!empty($ct_error) ? 'is-danger' : 'd-none'); ?>"
             role="<?php echo !empty($ct_error) ? 'alert' : 'status'; ?>"
             aria-live="polite">
          <i class="fa-solid <?php echo !empty($ct_success) ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>" id="ctFormAlertIcon" aria-hidden="true"></i>
          <span id="ctFormAlertText"><?php echo htmlspecialchars((string)(!empty($ct_success) ? $ct_success : ($ct_error ?? '')), ENT_QUOTES, 'UTF-8'); ?></span>
        </div>

        <form class="amf-ct-form" id="ctEnquiryForm" method="post" action="<?php echo base_url('contactus'); ?>" enctype="multipart/form-data" novalidate>
          <?php if (config_item('csrf_protection') && isset($ci_ct->security) && $ci_ct->security->get_csrf_token_name()): ?>
            <input type="hidden"
                   name="<?php echo htmlspecialchars($ci_ct->security->get_csrf_token_name(), ENT_QUOTES, 'UTF-8'); ?>"
                   value="<?php echo htmlspecialchars($ci_ct->security->get_csrf_hash(), ENT_QUOTES, 'UTF-8'); ?>">
          <?php endif; ?>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label" for="ctName">Full Name <span class="text-danger">*</span></label>
              <input type="text"
                     id="ctName"
                     name="name"
                     class="form-control <?php echo !empty($ct_errors['name']) ? 'is-invalid' : ''; ?>"
                     value="<?php echo htmlspecialchars($ct_val_name, ENT_QUOTES, 'UTF-8'); ?>"
                     placeholder="Enter your full name"
                     required
                     minlength="2"
                     maxlength="120"
                     aria-invalid="<?php echo !empty($ct_errors['name']) ? 'true' : 'false'; ?>"
                     aria-describedby="ctNameErr"
                     autocomplete="name">
              <div class="amf-ct-field-msg <?php echo !empty($ct_errors['name']) ? '' : 'd-none'; ?>" id="ctNameErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="ctEmail">Business Email <span class="text-danger">*</span></label>
              <input type="email"
                     id="ctEmail"
                     name="email"
                     class="form-control <?php echo !empty($ct_errors['email']) ? 'is-invalid' : ''; ?>"
                     value="<?php echo htmlspecialchars($ct_val_email, ENT_QUOTES, 'UTF-8'); ?>"
                     placeholder="name@company.com"
                     required
                     maxlength="255"
                     aria-invalid="<?php echo !empty($ct_errors['email']) ? 'true' : 'false'; ?>"
                     aria-describedby="ctEmailErr"
                     autocomplete="email">
              <div class="amf-ct-field-msg <?php echo !empty($ct_errors['email']) ? '' : 'd-none'; ?>" id="ctEmailErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['email'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="ctPhone">Phone Number</label>
              <input type="tel"
                     id="ctPhone"
                     name="phone_no"
                     class="form-control <?php echo !empty($ct_errors['phone_no']) ? 'is-invalid' : ''; ?>"
                     value="<?php echo htmlspecialchars($ct_val_phone, ENT_QUOTES, 'UTF-8'); ?>"
                     placeholder="+91 98765 43210"
                     maxlength="20"
                     aria-invalid="<?php echo !empty($ct_errors['phone_no']) ? 'true' : 'false'; ?>"
                     aria-describedby="ctPhoneErr"
                     autocomplete="tel">
              <div class="amf-ct-field-msg <?php echo !empty($ct_errors['phone_no']) ? '' : 'd-none'; ?>" id="ctPhoneErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['phone_no'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="ctBestTime">Best Time to Contact</label>
              <input type="text"
                     id="ctBestTime"
                     name="best_time"
                     class="form-control <?php echo !empty($ct_errors['best_time']) ? 'is-invalid' : ''; ?>"
                     value="<?php echo htmlspecialchars($ct_val_time, ENT_QUOTES, 'UTF-8'); ?>"
                     placeholder="e.g. Weekdays, 10 AM &ndash; 4 PM"
                     maxlength="120"
                     aria-invalid="<?php echo !empty($ct_errors['best_time']) ? 'true' : 'false'; ?>"
                     aria-describedby="ctBestTimeErr">
              <div class="amf-ct-field-msg <?php echo !empty($ct_errors['best_time']) ? '' : 'd-none'; ?>" id="ctBestTimeErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['best_time'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>

            <div class="col-12">
              <label class="form-label" for="ctAttachment">Attachment <span class="text-muted fw-normal">(Optional)</span></label>
              <div class="amf-ct-dropzone" id="ctDropzone" tabindex="0" role="button" aria-label="Upload or drop a supporting document">
                <input type="file"
                       id="ctAttachment"
                       name="attachment"
                       class="amf-ct-file-input"
                       aria-describedby="ctAttachmentErr"
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.webp">
                <div class="amf-ct-drop-prompt" id="ctDropPrompt">
                  <span class="amf-ct-drop-icon" aria-hidden="true"><i class="fa-solid fa-paperclip"></i></span>
                  <div class="min-w-0">
                    <div class="amf-ct-drop-title">Attach brief or supporting document</div>
                    <div class="amf-ct-drop-sub">Drop file here or click to browse &middot; PDF, DOC, DOCX, JPG, PNG (max 5 MB)</div>
                  </div>
                </div>
                <div class="amf-ct-drop-selected d-none" id="ctDropSelected">
                  <div class="min-w-0 flex-grow-1">
                    <div class="amf-ct-file-name text-truncate" id="ctFileName"></div>
                    <div class="amf-ct-file-size" id="ctFileSize"></div>
                  </div>
                  <button type="button" class="amf-ct-clear-btn" id="ctClearFileBtn">Remove</button>
                </div>
              </div>
              <div class="amf-ct-field-msg <?php echo !empty($ct_errors['attachment']) ? '' : 'd-none'; ?>" id="ctAttachmentErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['attachment'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
            </div>

            <div class="col-12">
              <label class="form-label" for="ctMessage">Message <span class="text-danger">*</span></label>
              <textarea id="ctMessage"
                        name="message"
                        class="form-control <?php echo !empty($ct_errors['message']) ? 'is-invalid' : ''; ?>"
                        rows="5"
                        required
                        minlength="10"
                        maxlength="5000"
                        aria-invalid="<?php echo !empty($ct_errors['message']) ? 'true' : 'false'; ?>"
                        aria-describedby="ctMessageErr ctCharCount"
                        placeholder="Share details about your acquisition, divestment, investment, or advisory requirement..."><?php echo htmlspecialchars($ct_val_msg, ENT_QUOTES, 'UTF-8'); ?></textarea>
              <div class="amf-ct-msg-meta">
                <div class="amf-ct-field-msg mt-0 <?php echo !empty($ct_errors['message']) ? '' : 'd-none'; ?>" id="ctMessageErr" role="alert"><?php echo htmlspecialchars((string)($ct_errors['message'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></div>
                <span class="amf-ct-char-count ms-auto" id="ctCharCount"><?php echo mb_strlen($ct_val_msg); ?> / 5,000</span>
              </div>
            </div>

            <div class="col-12 d-none" id="ctProgressWrap">
              <div class="amf-ct-progress-meta">
                <span id="ctProgressLabel">Submitting enquiry&hellip;</span>
                <span id="ctProgressPct">0%</span>
              </div>
              <div class="amf-ct-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="ctProgressTrack">
                <div class="amf-ct-progress-bar" id="ctProgressBar"></div>
              </div>
            </div>

            <div class="col-12">
              <div class="amf-ct-submit-row">
                <span class="amf-ct-submit-note">
                  <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                  All enquiries are treated confidentially.
                </span>
                <button type="submit" class="amf-ct-btn-gold" id="ctSubmitBtn">
                  <span class="amf-ct-spinner d-none" id="ctSubmitSpinner" aria-hidden="true"></span>
                  <span id="ctSubmitLabel">Submit Enquiry</span>
                  <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                </button>
              </div>
            </div>
          </div>
        </form>
      </section>
    </div>

    <!-- Right Column: Office Location & Map -->
    <div class="col-lg-5">
      <aside class="amf-ct-office-card" aria-labelledby="ctOfficeHeading">
        <div class="amf-ct-section-head">
          <h2 class="amf-ct-section-title" id="ctOfficeHeading">Office Location</h2>
          <p class="amf-ct-section-sub">Registered corporate office and meeting hours.</p>
        </div>

        <h3 class="amf-ct-office-name">AcquiMerge LLP</h3>
        <p class="amf-ct-office-addr">
          Surya Towers, 4th Floor, Opposite RTC Bus Stand,<br>
          Thullur &ndash; 522237, Guntur District, Andhra Pradesh, India
        </p>

        <div class="amf-ct-hours-list" aria-label="Business hours">
          <span class="amf-ct-hours-day">Monday &ndash; Friday</span>
          <span class="amf-ct-hours-time">9:30 AM &ndash; 6:00 PM</span>
          <span class="amf-ct-hours-day">Saturday</span>
          <span class="amf-ct-hours-time">10:00 AM &ndash; 2:00 PM</span>
          <span class="amf-ct-hours-day">Sunday</span>
          <span class="amf-ct-hours-time">Closed</span>
        </div>

        <div class="amf-ct-map-frame">
          <div class="amf-ct-map-placeholder" aria-hidden="true">
            <i class="fa-solid fa-map-location-dot"></i>
            <span>Loading map for Thullur, AP 522237&hellip;</span>
          </div>
          <iframe src="<?php echo htmlspecialchars($ct_map_embed_url, ENT_QUOTES, 'UTF-8'); ?>"
                  title="AcquiMerge LLP office location map — Opposite RTC Bus Stand, Thullur 522237"
                  allowfullscreen
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <div class="amf-ct-map-actions">
          <a href="<?php echo htmlspecialchars($ct_map_open_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="amf-ct-btn-outline">
            <i class="fa-solid fa-map" aria-hidden="true"></i> Open in Maps
          </a>
          <a href="<?php echo htmlspecialchars($ct_map_dir_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" class="amf-ct-btn-navy">
            <i class="fa-solid fa-diamond-turn-right" aria-hidden="true"></i> Directions
          </a>
        </div>
      </aside>
    </div>
  </div>

  <!-- Trust Section -->
  <section class="amf-ct-trust-section" aria-labelledby="ctTrustHeading">
    <div class="amf-ct-trust-head">
      <h2 class="amf-ct-trust-title" id="ctTrustHeading">Your Next Business Opportunity Starts With a Conversation.</h2>
      <p class="amf-ct-trust-sub">A confidential marketplace built for serious buyers, sellers, investors, and advisors.</p>
    </div>

    <div class="amf-ct-trust-grid">
      <div class="amf-ct-trust-item">
        <span class="amf-ct-trust-icon" aria-hidden="true"><i class="fa-solid fa-lock"></i></span>
        <div>
          <h3 class="amf-ct-trust-item-title">Confidential Enquiries</h3>
          <p class="amf-ct-trust-item-desc">Every enquiry and supporting document is handled discreetly by the AcquiMerge team.</p>
        </div>
      </div>

      <div class="amf-ct-trust-item">
        <span class="amf-ct-trust-icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
        <div>
          <h3 class="amf-ct-trust-item-title">Experienced Advisory</h3>
          <p class="amf-ct-trust-item-desc">Dedicated support for mergers, acquisitions, business exits, and strategic investments.</p>
        </div>
      </div>

      <div class="amf-ct-trust-item">
        <span class="amf-ct-trust-icon" aria-hidden="true"><i class="fa-solid fa-handshake"></i></span>
        <div>
          <h3 class="amf-ct-trust-item-title">Strategic Business Connections</h3>
          <p class="amf-ct-trust-item-desc">Connecting qualified buyers, sellers, investors, and advisors on a single marketplace.</p>
        </div>
      </div>
    </div>
  </section>

</main>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url('home/assets/js/acquimer-contactus.js'); ?>?v=1.2"></script>
</body>
</html>
