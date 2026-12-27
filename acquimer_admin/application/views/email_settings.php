<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$page_title = 'Email Settings';
$this->load->view('layouts/head', array(
    'page_title'        => $page_title,
    'breadcrumb_parent' => 'Settings'
));

$es = !empty($es) ? $es : array();
$h = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$crypto = strtolower((string)($es['smtp_crypto'] ?? 'ssl'));
?>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Email Settings (SMTP)</h1>
    <p class="am-page-subtitle">Centralized SMTP configuration used by all AcquiMerge system emails, OTPs, and notifications</p>
  </div>
</div>

<div class="row">
  <div class="col-lg-8">
    <div class="am-card">
      <form id="amSmtpForm" method="post" action="<?php echo base_url('email_settings'); ?>">
        <div class="am-card-header">
          <h3 class="am-card-title">
            <i data-lucide="mail" style="width:18px;height:18px;color:#3185C5;"></i>
            SMTP Server Configuration
          </h3>
          <label style="display:inline-flex;align-items:center;gap:8px;margin:0;font-size:13px;font-weight:600;color:#334155;cursor:pointer;">
            <input type="checkbox" name="enabled" value="1" <?php echo !empty($es['enabled']) ? 'checked' : ''; ?> style="width:16px;height:16px;margin:0;">
            Enable SMTP
          </label>
        </div>

        <div class="am-card-body">
          <div class="row">
            <div class="col-md-6 form-group">
              <label for="smtp_host">SMTP Host <span style="color:#EF4444;">*</span></label>
              <input type="text" class="form-control" id="smtp_host" name="smtp_host" value="<?php echo $h($es['smtp_host'] ?? 'mail.acquimer.com'); ?>" placeholder="mail.acquimer.com" required>
            </div>
            <div class="col-md-3 form-group">
              <label for="smtp_port">SMTP Port <span style="color:#EF4444;">*</span></label>
              <input type="number" class="form-control" id="smtp_port" name="smtp_port" min="1" max="65535" value="<?php echo (int)($es['smtp_port'] ?? 465); ?>" required>
            </div>
            <div class="col-md-3 form-group">
              <label for="smtp_crypto">SMTP Encryption</label>
              <select class="form-control" id="smtp_crypto" name="smtp_crypto">
                <option value="ssl" <?php echo ($crypto === 'ssl') ? 'selected' : ''; ?>>SSL</option>
                <option value="tls" <?php echo ($crypto === 'tls') ? 'selected' : ''; ?>>TLS</option>
                <option value="none" <?php echo ($crypto === 'none') ? 'selected' : ''; ?>>None</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group">
              <label for="smtp_user">SMTP Username <span style="color:#EF4444;">*</span></label>
              <input type="text" class="form-control" id="smtp_user" name="smtp_user" value="<?php echo $h($es['smtp_user'] ?? 'vamsi@acquimer.com'); ?>" placeholder="vamsi@acquimer.com" required>
            </div>
            <div class="col-md-6 form-group">
              <label for="smtp_pass">SMTP Password</label>
              <div style="position:relative;">
                <input type="password" class="form-control" id="smtp_pass" name="smtp_pass" autocomplete="new-password" placeholder="<?php echo !empty($es['has_password']) ? '•••••••• (Saved — leave blank to keep)' : 'Enter SMTP password'; ?>">
                <button type="button" id="amToggleSmtpPw" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:none;background:transparent;color:#64748B;cursor:pointer;" title="Show/Hide Password">
                  <i class="fa fa-eye"></i>
                </button>
              </div>
              <small style="color:#718096;display:block;margin-top:4px;">
                Encrypted with AES-256-CBC before storing in the database.
              </small>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 form-group">
              <label for="from_name">Sender Name <span style="color:#EF4444;">*</span></label>
              <input type="text" class="form-control" id="from_name" name="from_name" value="<?php echo $h($es['from_name'] ?? 'AcquiMerge'); ?>" placeholder="AcquiMerge" required>
            </div>
            <div class="col-md-6 form-group">
              <label for="from_email">Sender Email <span style="color:#EF4444;">*</span></label>
              <input type="email" class="form-control" id="from_email" name="from_email" value="<?php echo $h($es['from_email'] ?? 'vamsi@acquimer.com'); ?>" placeholder="vamsi@acquimer.com" required>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12 form-group">
              <label for="admin_notify_emails">Admin Notification Emails <small class="text-muted">(optional, comma-separated — receives new user approval alerts)</small></label>
              <input type="text" class="form-control" id="admin_notify_emails" name="admin_notify_emails" value="<?php echo $h($es['admin_notify_emails'] ?? ''); ?>" placeholder="admin@acquimer.com, ops@acquimer.com">
            </div>
          </div>

          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding-top:16px;margin-top:12px;border-top:1px solid #E2E8F0;">
            <button type="button" class="am-btn am-btn-secondary" id="amTestConnBtn">
              <i data-lucide="plug-zap" style="width:15px;height:15px;"></i> Test SMTP Connection
            </button>
            <button type="submit" class="am-btn am-btn-primary">
              <i data-lucide="save" style="width:15px;height:15px;"></i> Save Settings
            </button>
          </div>

          <div id="amConnResult" class="am-alert" style="display:none;margin-top:14px;margin-bottom:0;"></div>
        </div>
      </form>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="am-card">
      <div class="am-card-header">
        <h3 class="am-card-title">
          <i data-lucide="send" style="width:18px;height:18px;color:#3185C5;"></i>
          Send Test Email
        </h3>
      </div>
      <div class="am-card-body">
        <p style="font-size:13px;color:#64748B;margin-bottom:14px;">
          Save your SMTP settings first, then send a test message to confirm end-to-end delivery.
        </p>
        <div class="form-group">
          <label for="test_recipient">Test Recipient Email</label>
          <input type="email" class="form-control" id="test_recipient" placeholder="recipient@example.com">
        </div>
        <button type="button" class="am-btn am-btn-primary" id="amSendTestBtn" style="width:100%;">
          <i data-lucide="send" style="width:15px;height:15px;"></i> Send Test Email
        </button>
        <div id="amSendTestResult" class="am-alert" style="display:none;margin-top:14px;margin-bottom:0;"></div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $('#amToggleSmtpPw').on('click', function () {
    var $inp = $('#smtp_pass');
    var isPw = $inp.attr('type') === 'password';
    $inp.attr('type', isPw ? 'text' : 'password');
    $(this).find('i').toggleClass('fa-eye fa-eye-slash');
  });

  function showBox($el, ok, msg) {
    $el.removeClass('am-alert-success am-alert-danger')
       .addClass(ok ? 'am-alert-success' : 'am-alert-danger')
       .text(msg)
       .show();
  }

  $('#amTestConnBtn').on('click', function () {
    var $btn = $(this);
    var $res = $('#amConnResult');
    $btn.prop('disabled', true);
    $res.hide();

    $.post('<?php echo base_url("email_settings/test_connection"); ?>', {
      smtp_host: $('#smtp_host').val(),
      smtp_port: $('#smtp_port').val(),
      smtp_crypto: $('#smtp_crypto').val(),
      smtp_user: $('#smtp_user').val(),
      smtp_pass: $('#smtp_pass').val()
    }, function (r) {
      $btn.prop('disabled', false);
      showBox($res, r && r.status === 1, (r && r.msg) ? r.msg : 'Connection test finished.');
    }, 'json').fail(function () {
      $btn.prop('disabled', false);
      showBox($res, false, 'Request failed while testing SMTP connection.');
    });
  });

  $('#amSendTestBtn').on('click', function () {
    var $btn = $(this);
    var $res = $('#amSendTestResult');
    var to = ($('#test_recipient').val() || '').trim();
    if (!to) {
      showBox($res, false, 'Please enter a test recipient email address.');
      return;
    }
    $btn.prop('disabled', true);
    $res.hide();

    $.post('<?php echo base_url("email_settings/send_test"); ?>', {
      test_recipient: to
    }, function (r) {
      $btn.prop('disabled', false);
      showBox($res, r && r.status === 1, (r && r.msg) ? r.msg : 'Test email request completed.');
    }, 'json').fail(function () {
      $btn.prop('disabled', false);
      showBox($res, false, 'Request failed while sending test email.');
    });
  });
})(jQuery);
</script>
