<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$page_title = 'Contact Us Management';
$this->load->view('layouts/head', array(
    'page_title'        => $page_title,
    'breadcrumb_parent' => 'Website Management'
));

$cc = !empty($cc) ? $cc : array();
$active_tab = !empty($active_tab) ? $active_tab : 'header';
$action_url = base_url('contactpage_settings');
$live_contact_url = rtrim(dirname(rtrim(base_url(), '/')), '/') . '/contactus';

if (!function_exists('am_ch')) {
    function am_ch($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

$tabs = array(
    'header' => array('label' => 'Page Header & SEO', 'icon' => 'layout-template'),
    'info'   => array('label' => 'Contact Information', 'icon' => 'phone'),
    'form'   => array('label' => 'Form Settings', 'icon' => 'mail'),
    'map'    => array('label' => 'Location & Map', 'icon' => 'map-pin'),
    'social' => array('label' => 'Social Media', 'icon' => 'share-2'),
    'trust'  => array('label' => 'Trust & Extra Copy', 'icon' => 'shield-check'),
);

$hdr_img_url = (!empty($cc['header']['bg_image']) && function_exists('am_sc_media_url'))
    ? am_sc_media_url($cc['header']['bg_image']) : '';

$map_q = !empty($cc['map']['location_query']) ? $cc['map']['location_query'] : 'Opposite RTC Bus Stand, Thullur 522237, Guntur District, Andhra Pradesh, India';
$map_embed = (!empty($cc['map']['embed_url']) && function_exists('am_sc_safe_map_embed'))
    ? am_sc_safe_map_embed($cc['map']['embed_url']) : '';
if ($map_embed === '') {
    $map_embed = 'https://www.google.com/maps?q=' . urlencode($map_q) . '&output=embed';
}
?>

<style>
.am-cms-tabs { display:flex; flex-wrap:wrap; gap:6px; padding:12px 16px 0; background:#fff; border:1px solid #E2E8F0; border-radius:10px 10px 0 0; margin-bottom:20px; }
.am-cms-tab { display:inline-flex; align-items:center; gap:6px; padding:10px 14px; font-size:13px; font-weight:500; color:#64748B; border:none; border-bottom:2px solid transparent; margin-bottom:-1px; background:transparent; cursor:pointer; }
.am-cms-tab:hover { color:#0F172A; }
.am-cms-tab.is-active { color:#3185C5; font-weight:600; border-bottom-color:#3185C5; }
.am-cms-pane { display:none; }
.am-cms-pane.is-active { display:block; }
.am-cms-switch { display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:600; color:#334155; margin:0; cursor:pointer; }
.am-cms-switch input { width:16px; height:16px; margin:0; cursor:pointer; }
.am-cms-repeater-row { background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:14px; margin-bottom:10px; }
.am-cms-row-actions { display:flex; gap:6px; justify-content:flex-end; margin-top:8px; }
.am-cms-hint { font-size:12px; color:#718096; margin-top:4px; display:block; }
.am-cms-savebar { display:flex; justify-content:flex-end; gap:10px; padding-top:16px; margin-top:16px; border-top:1px solid #E2E8F0; }
.am-cms-img-box { display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:12px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; }
.am-cms-img-preview { width:140px; height:80px; border-radius:6px; overflow:hidden; border:1px solid #CBD5E1; background:#0A2035; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.am-cms-img-preview img { width:100%; height:100%; object-fit:cover; }
</style>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Contact Us Management</h1>
    <p class="am-page-subtitle">Update Contact Us page content, office details, map, social links, and enquiry form settings</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo base_url('inquiry'); ?>" class="am-btn am-btn-secondary">
      <i data-lucide="message-square" style="width:15px;height:15px;"></i> View Enquiries
    </a>
    <a href="<?php echo am_ch($live_contact_url); ?>" target="_blank" rel="noopener" class="am-btn am-btn-secondary">
      <i data-lucide="external-link" style="width:15px;height:15px;"></i> View Live Contact Page
    </a>
  </div>
</div>

<div class="am-cms-tabs" role="tablist" aria-label="Contact Us Sections">
  <?php foreach ($tabs as $tk => $tmeta): ?>
    <button type="button" class="am-cms-tab <?php echo ($active_tab === $tk) ? 'is-active' : ''; ?>" data-tab="<?php echo am_ch($tk); ?>">
      <i data-lucide="<?php echo am_ch($tmeta['icon']); ?>" style="width:15px;height:15px;"></i>
      <?php echo am_ch($tmeta['label']); ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- ==================== TAB 1: PAGE HEADER & SEO ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'header') ? 'is-active' : ''; ?>" data-pane="header">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="seo">
      <input type="hidden" name="return_tab" value="header">
      <div class="am-card-header"><h3 class="am-card-title"><i data-lucide="globe" style="width:17px;height:17px;color:#3185C5;"></i> SEO &amp; Browser Title</h3></div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Browser / Page Title <span style="color:#EF4444;">*</span></label><input type="text" class="form-control" name="meta_title" maxlength="160" value="<?php echo am_ch($cc['seo']['meta_title'] ?? ''); ?>" required></div>
          <div class="col-md-6 form-group"><label>Meta Description</label><textarea class="form-control" name="meta_description" rows="2" maxlength="320"><?php echo am_ch($cc['seo']['meta_description'] ?? ''); ?></textarea></div>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save SEO</button></div>
      </div>
    </form>
  </div>

  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>" enctype="multipart/form-data">
      <input type="hidden" name="section_key" value="header">
      <input type="hidden" name="return_tab" value="header">
      <div class="am-card-header"><h3 class="am-card-title"><i data-lucide="layout-template" style="width:17px;height:17px;color:#3185C5;"></i> Page Header / Hero</h3></div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-4 form-group"><label>Eyebrow Label</label><input type="text" class="form-control" name="eyebrow" maxlength="100" value="<?php echo am_ch($cc['header']['eyebrow'] ?? ''); ?>" placeholder="Let's Connect"></div>
          <div class="col-md-4 form-group"><label>Page Heading <span style="color:#EF4444;">*</span></label><input type="text" class="form-control" name="title" maxlength="180" value="<?php echo am_ch($cc['header']['title'] ?? ''); ?>" required></div>
          <div class="col-md-4 form-group"><label>Subtitle (Optional)</label><input type="text" class="form-control" name="subtitle" maxlength="180" value="<?php echo am_ch($cc['header']['subtitle'] ?? ''); ?>" placeholder="Optional short subtitle"></div>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea class="form-control" name="description" rows="3" maxlength="500"><?php echo am_ch($cc['header']['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
          <label>Banner / Background Image (Optional)</label>
          <div class="am-cms-img-box">
            <div class="am-cms-img-preview">
              <img id="amCtImgPreview" src="<?php echo am_ch($hdr_img_url); ?>" alt="Header Banner" style="<?php echo $hdr_img_url === '' ? 'display:none;' : ''; ?>">
              <span id="amCtImgEmpty" style="color:#94A3B8;font-size:12px;<?php echo $hdr_img_url !== '' ? 'display:none;' : ''; ?>">Default Navy</span>
            </div>
            <div style="flex:1;min-width:210px;">
              <input type="file" class="form-control js-img-preview" data-preview="#amCtImgPreview" data-empty="#amCtImgEmpty" name="bg_image" accept="image/jpeg,image/png,image/webp,image/gif" style="height:auto;padding:6px;">
              <span class="am-cms-hint">Optional background banner. JPG, PNG, WEBP, or GIF (max 3 MB).</span>
              <?php if (!empty($cc['header']['bg_image'])): ?>
                <label style="display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:12.5px;font-weight:500;color:#DC2626;cursor:pointer;">
                  <input type="checkbox" name="remove_bg_image" value="1"> Remove image (restore default navy header)
                </label>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Header</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 2: CONTACT INFORMATION ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'info') ? 'is-active' : ''; ?>" data-pane="info">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="info">
      <input type="hidden" name="return_tab" value="info">
      <div class="am-card-header"><h3 class="am-card-title"><i data-lucide="phone" style="width:17px;height:17px;color:#3185C5;"></i> Company Contact Information</h3></div>
      <div class="am-card-body">
        <div class="am-alert" style="background:#EFF6FF;color:#1E3A8A;border-color:#BFDBFE;margin-bottom:18px;">
          <span><i class="fa fa-info-circle"></i> Email, phone numbers, office address, and brand description updated here also automatically update the site-wide <strong>Footer</strong>.</span>
        </div>
        <div class="row">
          <div class="col-md-4 form-group"><label>Company / Legal Name</label><input type="text" class="form-control" name="company_name" maxlength="120" value="<?php echo am_ch($cc['info']['company_name'] ?? ''); ?>"></div>
          <div class="col-md-4 form-group"><label>Primary Email Address <span style="color:#EF4444;">*</span></label><input type="email" class="form-control" name="email_primary" maxlength="255" value="<?php echo am_ch($cc['info']['email_primary'] ?? ''); ?>" required></div>
          <div class="col-md-4 form-group"><label>Secondary Email (Optional)</label><input type="email" class="form-control" name="email_secondary" maxlength="255" value="<?php echo am_ch($cc['info']['email_secondary'] ?? ''); ?>"></div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group"><label>Contact Phone Number</label><input type="text" class="form-control" name="phone_primary" maxlength="40" value="<?php echo am_ch($cc['info']['phone_primary'] ?? ''); ?>" placeholder="+91 90521 09435"></div>
          <div class="col-md-6 form-group"><label>Alternative Phone Number</label><input type="text" class="form-control" name="phone_secondary" maxlength="40" value="<?php echo am_ch($cc['info']['phone_secondary'] ?? ''); ?>" placeholder="+91 94932 29435"></div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group"><label>Short Office Address (Top Card)</label><textarea class="form-control" name="address_short" rows="2" maxlength="300"><?php echo am_ch($cc['info']['address_short'] ?? ''); ?></textarea></div>
          <div class="col-md-6 form-group"><label>Full Office Address (Location Card &amp; Footer)</label><textarea class="form-control" name="address_full" rows="2" maxlength="400"><?php echo am_ch($cc['info']['address_full'] ?? ''); ?></textarea></div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group"><label>Additional Contact Info (Optional)</label><textarea class="form-control" name="additional_info" rows="2" maxlength="500" placeholder="e.g. Appointments preferred prior to walk-in visits."><?php echo am_ch($cc['info']['additional_info'] ?? ''); ?></textarea></div>
          <div class="col-md-6 form-group"><label>Footer Company Tagline</label><textarea class="form-control" name="footer_tagline" rows="2" maxlength="350"><?php echo am_ch($cc['info']['footer_tagline'] ?? ''); ?></textarea></div>
        </div>

        <hr>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <label style="margin:0;font-weight:600;">Business Hours</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#hoursList" data-tpl="#tplHourRow"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Row</button>
        </div>
        <div id="hoursList">
          <?php foreach (($cc['info']['hours'] ?? array()) as $hr): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-5"><label style="font-size:12px;">Day(s)</label><input type="text" class="form-control" name="hour_day[]" value="<?php echo am_ch($hr['day'] ?? ''); ?>" placeholder="Monday – Friday"></div>
                <div class="col-md-6"><label style="font-size:12px;">Hours</label><input type="text" class="form-control" name="hour_time[]" value="<?php echo am_ch($hr['time'] ?? ''); ?>" placeholder="9:30 AM – 6:00 PM"></div>
                <div class="col-md-1" style="display:flex;align-items:flex-end;justify-content:flex-end;"><button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Contact Information</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 3: FORM SETTINGS ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'form') ? 'is-active' : ''; ?>" data-pane="form">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="form">
      <input type="hidden" name="return_tab" value="form">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="mail" style="width:17px;height:17px;color:#3185C5;"></i> Contact Form Settings</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($cc['form']['enabled']) ? 'checked' : ''; ?>> Enable contact form</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Form Heading</label><input type="text" class="form-control" name="heading" maxlength="140" value="<?php echo am_ch($cc['form']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Submit Button Text</label><input type="text" class="form-control" name="submit_text" maxlength="60" value="<?php echo am_ch($cc['form']['submit_text'] ?? ''); ?>"></div>
        </div>
        <div class="form-group"><label>Form Description</label><textarea class="form-control" name="description" rows="2" maxlength="350"><?php echo am_ch($cc['form']['description'] ?? ''); ?></textarea></div>
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Email Address to Receive Enquiries <span style="color:#EF4444;">*</span></label>
            <input type="email" class="form-control" name="recipient_email" maxlength="255" value="<?php echo am_ch($cc['form']['recipient_email'] ?? ''); ?>" required>
            <span class="am-cms-hint">New Contact Us enquiries will send notification emails to this address.</span>
          </div>
          <div class="col-md-6 form-group"><label>Confidentiality Note</label><input type="text" class="form-control" name="confidentiality_note" maxlength="200" value="<?php echo am_ch($cc['form']['confidentiality_note'] ?? ''); ?>"></div>
        </div>
        <div class="form-group"><label>Success Message (After Submission)</label><textarea class="form-control" name="success_message" rows="2" maxlength="400"><?php echo am_ch($cc['form']['success_message'] ?? ''); ?></textarea></div>
        <div class="form-group"><label>Message Shown When Form Is Disabled</label><textarea class="form-control" name="disabled_message" rows="2" maxlength="350"><?php echo am_ch($cc['form']['disabled_message'] ?? ''); ?></textarea></div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Form Settings</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 4: LOCATION / MAP ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'map') ? 'is-active' : ''; ?>" data-pane="map">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="map">
      <input type="hidden" name="return_tab" value="map">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="map-pin" style="width:17px;height:17px;color:#3185C5;"></i> Office Location &amp; Map</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($cc['map']['enabled']) ? 'checked' : ''; ?>> Display map on page</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Map Section Heading</label><input type="text" class="form-control" name="heading" maxlength="140" value="<?php echo am_ch($cc['map']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Section Subtitle</label><input type="text" class="form-control" name="subtitle" maxlength="250" value="<?php echo am_ch($cc['map']['subtitle'] ?? ''); ?>"></div>
        </div>
        <div class="form-group">
          <label>Office Location / Map Search Address</label>
          <input type="text" class="form-control" name="location_query" id="amMapQuery" maxlength="300" value="<?php echo am_ch($cc['map']['location_query'] ?? ''); ?>">
          <span class="am-cms-hint">Used to automatically build Google Maps embed, Open in Maps, and Directions links.</span>
        </div>
        <div class="form-group">
          <label>Custom Google Maps Embed URL (Optional)</label>
          <input type="url" class="form-control" name="embed_url" id="amMapEmbedUrl" value="<?php echo am_ch($cc['map']['embed_url'] ?? ''); ?>" placeholder="https://www.google.com/maps/embed?...">
          <span class="am-cms-hint">Leave blank to auto-generate from the address above. Only <code>https://www.google.com/maps...</code> URLs are accepted.</span>
        </div>
        <div style="border:1px solid #E2E8F0;border-radius:8px;overflow:hidden;height:240px;background:#F1F5F9;margin-top:12px;">
          <iframe id="amMapPreviewFrame" src="<?php echo am_ch($map_embed); ?>" style="width:100%;height:100%;border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map preview"></iframe>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Map Settings</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 5: SOCIAL MEDIA ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'social') ? 'is-active' : ''; ?>" data-pane="social">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="social">
      <input type="hidden" name="return_tab" value="social">
      <div class="am-card-header"><h3 class="am-card-title"><i data-lucide="share-2" style="width:17px;height:17px;color:#3185C5;"></i> Social Media Links</h3></div>
      <div class="am-card-body">
        <p class="am-cms-hint" style="margin-bottom:16px;">Leave any URL blank to hide that icon. Social links appear on the Contact Us page and in the site-wide Footer.</p>
        <div class="row">
          <div class="col-md-6 form-group"><label><i class="fa fa-facebook-square"></i> Facebook URL</label><input type="url" class="form-control" name="facebook_url" value="<?php echo am_ch($cc['social']['facebook_url'] ?? ''); ?>" placeholder="https://facebook.com/yourpage"></div>
          <div class="col-md-6 form-group"><label><i class="fa fa-linkedin-square"></i> LinkedIn URL</label><input type="url" class="form-control" name="linkedin_url" value="<?php echo am_ch($cc['social']['linkedin_url'] ?? ''); ?>" placeholder="https://www.linkedin.com/company/acquimerge"></div>
        </div>
        <div class="row">
          <div class="col-md-6 form-group"><label><i class="fa fa-instagram"></i> Instagram URL</label><input type="url" class="form-control" name="instagram_url" value="<?php echo am_ch($cc['social']['instagram_url'] ?? ''); ?>" placeholder="https://instagram.com/yourprofile"></div>
          <div class="col-md-6 form-group"><label><i class="fa fa-twitter"></i> Twitter / X URL</label><input type="url" class="form-control" name="twitter_url" value="<?php echo am_ch($cc['social']['twitter_url'] ?? ''); ?>" placeholder="https://x.com/yourhandle"></div>
        </div>
        <div class="row">
          <div class="col-md-4 form-group"><label><i class="fa fa-youtube-play"></i> YouTube URL (Optional)</label><input type="url" class="form-control" name="youtube_url" value="<?php echo am_ch($cc['social']['youtube_url'] ?? ''); ?>" placeholder="https://youtube.com/@yourchannel"></div>
          <div class="col-md-4 form-group"><label>Other Link Label (Optional)</label><input type="text" class="form-control" name="other_label" maxlength="60" value="<?php echo am_ch($cc['social']['other_label'] ?? ''); ?>" placeholder="e.g. WhatsApp"></div>
          <div class="col-md-4 form-group"><label>Other Link URL (Optional)</label><input type="url" class="form-control" name="other_url" value="<?php echo am_ch($cc['social']['other_url'] ?? ''); ?>" placeholder="https://..."></div>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Social Links</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 6: TRUST & EXTRA CONTENT ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'trust') ? 'is-active' : ''; ?>" data-pane="trust">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="trust">
      <input type="hidden" name="return_tab" value="trust">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="shield-check" style="width:17px;height:17px;color:#3185C5;"></i> Trust Section &amp; Additional Content</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($cc['trust']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Section Heading</label><input type="text" class="form-control" name="heading" maxlength="180" value="<?php echo am_ch($cc['trust']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Section Subtitle</label><input type="text" class="form-control" name="subtitle" maxlength="320" value="<?php echo am_ch($cc['trust']['subtitle'] ?? ''); ?>"></div>
        </div>
        <hr>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <label style="margin:0;font-weight:600;">Trust Points</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#ctTrustList" data-tpl="#tplCtTrust"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Point</button>
        </div>
        <div id="ctTrustList">
          <?php foreach (($cc['trust']['items'] ?? array()) as $it): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="<?php echo am_ch($it['icon'] ?? 'fa-solid fa-lock'); ?>"></div>
                <div class="col-md-4 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" value="<?php echo am_ch($it['title'] ?? ''); ?>"></div>
                <div class="col-md-5 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" value="<?php echo am_ch($it['description'] ?? ''); ?>"></div>
              </div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Trust Section</button></div>
      </div>
    </form>
  </div>
</div>

<template id="tplHourRow">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-5"><label style="font-size:12px;">Day(s)</label><input type="text" class="form-control" name="hour_day[]" placeholder="Monday – Friday"></div>
      <div class="col-md-6"><label style="font-size:12px;">Hours</label><input type="text" class="form-control" name="hour_time[]" placeholder="9:30 AM – 6:00 PM"></div>
      <div class="col-md-1" style="display:flex;align-items:flex-end;justify-content:flex-end;"><button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button></div>
    </div>
  </div>
</template>

<template id="tplCtTrust">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="fa-solid fa-lock"></div>
      <div class="col-md-4 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" placeholder="Title"></div>
      <div class="col-md-5 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" placeholder="Description"></div>
    </div>
    <div class="am-cms-row-actions">
      <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
      <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
      <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
    </div>
  </div>
</template>

<?php $this->load->view('layouts/footer'); ?>
<script>
(function ($) {
  $('.am-cms-tab').on('click', function () {
    var tab = $(this).data('tab');
    $('.am-cms-tab').removeClass('is-active');
    $(this).addClass('is-active');
    $('.am-cms-pane').removeClass('is-active');
    $('.am-cms-pane[data-pane="' + tab + '"]').addClass('is-active');
    if (window.history && window.history.replaceState) {
      window.history.replaceState(null, '', '?tab=' + encodeURIComponent(tab));
    }
  });

  $(document).on('change', '.js-img-preview', function () {
    var file = this.files && this.files[0];
    var preview = $(this).data('preview');
    var empty = $(this).data('empty');
    if (!file || !preview) return;
    var allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (allowed.indexOf(file.type) === -1) {
      AcquiMerge.toast('Invalid image format. Allowed: JPG, PNG, WEBP, GIF.', 'error');
      this.value = '';
      return;
    }
    if (file.size > 3 * 1024 * 1024) {
      AcquiMerge.toast('Image must be 3 MB or smaller.', 'error');
      this.value = '';
      return;
    }
    var reader = new FileReader();
    reader.onload = function (ev) {
      if (empty) $(empty).hide();
      $(preview).attr('src', ev.target.result).show();
    };
    reader.readAsDataURL(file);
  });

  $(document).on('click', '.js-add-row', function () {
    var target = $(this).data('target');
    var tpl = document.querySelector($(this).data('tpl'));
    if (target && tpl) $(target).append(tpl.innerHTML);
  });
  $(document).on('click', '.js-remove-row', function () { $(this).closest('.js-repeater-row').remove(); });
  $(document).on('click', '.js-move-up', function () {
    var $row = $(this).closest('.js-repeater-row');
    $row.prev('.js-repeater-row').before($row);
  });
  $(document).on('click', '.js-move-down', function () {
    var $row = $(this).closest('.js-repeater-row');
    $row.next('.js-repeater-row').after($row);
  });
})(jQuery);
</script>
