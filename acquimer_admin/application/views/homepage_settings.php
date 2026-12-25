<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$page_title = 'Home Page Management';
$this->load->view('layouts/head', array(
    'page_title'        => $page_title,
    'breadcrumb_parent' => 'Website Management'
));

$hc = !empty($hc) ? $hc : array();
$active_tab = !empty($active_tab) ? $active_tab : 'hero';
$action_url = base_url('homepage_settings');
$live_home_url = rtrim(dirname(rtrim(base_url(), '/')), '/') . '/';

if (!function_exists('am_h')) {
    function am_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

$tabs = array(
    'hero'            => array('label' => 'Hero & SEO', 'icon' => 'layout-template'),
    'search'          => array('label' => 'Search & Stats', 'icon' => 'search'),
    'deals'           => array('label' => 'Industries & Deals', 'icon' => 'briefcase'),
    'how_it_works'    => array('label' => 'How It Works', 'icon' => 'list-ordered'),
    'why_choose'      => array('label' => 'Why Choose & Trust', 'icon' => 'shield-check'),
    'referral'        => array('label' => 'Referral Banner', 'icon' => 'megaphone'),
    'partner_network' => array('label' => 'Partner Network', 'icon' => 'users'),
    'faqs'            => array('label' => 'FAQs', 'icon' => 'help-circle'),
);

$hero_img_url = (!empty($hc['hero']['bg_image']) && function_exists('am_sc_media_url'))
    ? am_sc_media_url($hc['hero']['bg_image']) : '';
$ref_img_url = (!empty($hc['referral']['banner_image']) && function_exists('am_sc_media_url'))
    ? am_sc_media_url($hc['referral']['banner_image']) : '';
?>

<style>
.am-cms-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  padding: 12px 16px 0;
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 10px 10px 0 0;
  border-bottom: 1px solid #E2E8F0;
  margin-bottom: 20px;
}
.am-cms-tab {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 10px 14px;
  font-size: 13px;
  font-weight: 500;
  color: #64748B;
  border-bottom: 2px solid transparent;
  margin-bottom: -1px;
  text-decoration: none;
  cursor: pointer;
  background: transparent;
  border-top: none;
  border-left: none;
  border-right: none;
}
.am-cms-tab:hover { color: #0F172A; }
.am-cms-tab.is-active {
  color: #3185C5;
  font-weight: 600;
  border-bottom-color: #3185C5;
}
.am-cms-pane { display: none; }
.am-cms-pane.is-active { display: block; }
.am-cms-switch {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #334155;
  margin: 0;
  cursor: pointer;
}
.am-cms-switch input { width: 16px; height: 16px; margin: 0; cursor: pointer; }
.am-cms-repeater-row {
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
  padding: 14px;
  margin-bottom: 10px;
  position: relative;
}
.am-cms-row-actions {
  display: flex;
  gap: 6px;
  justify-content: flex-end;
  margin-top: 8px;
}
.am-cms-hint { font-size: 12px; color: #718096; margin-top: 4px; display: block; }
.am-cms-savebar {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  padding-top: 16px;
  margin-top: 16px;
  border-top: 1px solid #E2E8F0;
}
.am-cms-img-box {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  padding: 12px;
  background: #F8FAFC;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
}
.am-cms-img-preview {
  width: 140px;
  height: 80px;
  border-radius: 6px;
  overflow: hidden;
  border: 1px solid #CBD5E1;
  background: #0A2035;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.am-cms-img-preview img { width: 100%; height: 100%; object-fit: cover; }
.am-cms-color-row { display: flex; align-items: center; gap: 8px; }
.am-cms-color-row input[type="color"] { width: 42px; height: 38px; padding: 2px; border: 1px solid #CBD5E1; border-radius: 6px; cursor: pointer; background: #fff; }
</style>

<div class="am-page-header">
  <div>
    <h1 class="am-page-title">Home Page Content</h1>
    <p class="am-page-subtitle">Edit headings, banners, buttons, images, FAQs, and section visibility for the public Home Page</p>
  </div>
  <div class="am-page-actions">
    <a href="<?php echo am_h($live_home_url); ?>" target="_blank" rel="noopener" class="am-btn am-btn-secondary">
      <i data-lucide="external-link" style="width:15px;height:15px;"></i> View Live Home Page
    </a>
  </div>
</div>

<div class="am-cms-tabs" role="tablist" aria-label="Home Page Sections">
  <?php foreach ($tabs as $tk => $tmeta): ?>
    <button type="button"
            class="am-cms-tab <?php echo ($active_tab === $tk) ? 'is-active' : ''; ?>"
            data-tab="<?php echo am_h($tk); ?>">
      <i data-lucide="<?php echo am_h($tmeta['icon']); ?>" style="width:15px;height:15px;"></i>
      <?php echo am_h($tmeta['label']); ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- ==================== TAB 1: HERO & SEO ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'hero') ? 'is-active' : ''; ?>" data-pane="hero">
  <!-- SEO Card -->
  <div class="am-card">
    <div class="am-card-header">
      <h3 class="am-card-title"><i data-lucide="globe" style="width:17px;height:17px;color:#3185C5;"></i> SEO &amp; Browser Title</h3>
    </div>
    <div class="am-card-body">
      <form method="post" action="<?php echo $action_url; ?>">
        <input type="hidden" name="section_key" value="seo">
        <input type="hidden" name="return_tab" value="hero">
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Browser / Page Title <span style="color:#EF4444;">*</span></label>
            <input type="text" class="form-control" name="meta_title" maxlength="160" value="<?php echo am_h($hc['seo']['meta_title'] ?? ''); ?>" required>
            <span class="am-cms-hint">Displayed in browser tabs and search engine titles.</span>
          </div>
          <div class="col-md-6 form-group">
            <label>Meta Description</label>
            <textarea class="form-control" name="meta_description" rows="2" maxlength="320"><?php echo am_h($hc['seo']['meta_description'] ?? ''); ?></textarea>
            <span class="am-cms-hint">Short summary for search engines (recommended 120–160 characters).</span>
          </div>
        </div>
        <div class="am-cms-savebar">
          <button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save SEO Settings</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Hero Banner Card -->
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>" enctype="multipart/form-data">
      <input type="hidden" name="section_key" value="hero">
      <input type="hidden" name="return_tab" value="hero">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="layout-template" style="width:17px;height:17px;color:#3185C5;"></i> Hero Banner</h3>
        <label class="am-cms-switch">
          <input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['hero']['enabled']) ? 'checked' : ''; ?>>
          Show section on Home Page
        </label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group">
            <label>Eyebrow / Tagline</label>
            <input type="text" class="form-control" name="eyebrow" maxlength="120" value="<?php echo am_h($hc['hero']['eyebrow'] ?? ''); ?>">
          </div>
          <div class="col-md-6 form-group">
            <label>Floating Live Card Header</label>
            <input type="text" class="form-control" name="floating_card_label" maxlength="60" value="<?php echo am_h($hc['hero']['floating_card_label'] ?? ''); ?>">
            <span class="am-cms-hint">Counts inside the Live Marketplace card stay automatically synced with your DB.</span>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 form-group">
            <label>Main Heading (H1) <span style="color:#EF4444;">*</span></label>
            <textarea class="form-control" name="title" rows="2" maxlength="200" required><?php echo am_h($hc['hero']['title'] ?? ''); ?></textarea>
            <span class="am-cms-hint">Press Enter for a line break in the headline.</span>
          </div>
          <div class="col-md-6 form-group">
            <label>Subtitle / Description</label>
            <textarea class="form-control" name="subtitle" rows="3" maxlength="500"><?php echo am_h($hc['hero']['subtitle'] ?? ''); ?></textarea>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3 form-group">
            <label>Primary Button Text</label>
            <input type="text" class="form-control" name="primary_btn_text" maxlength="60" value="<?php echo am_h($hc['hero']['primary_btn_text'] ?? ''); ?>">
          </div>
          <div class="col-md-3 form-group">
            <label>Primary Button URL</label>
            <input type="text" class="form-control" name="primary_btn_url" value="<?php echo am_h($hc['hero']['primary_btn_url'] ?? ''); ?>" placeholder="#businessesForSale">
          </div>
          <div class="col-md-3 form-group">
            <label>Secondary Button Text</label>
            <input type="text" class="form-control" name="secondary_btn_text" maxlength="60" value="<?php echo am_h($hc['hero']['secondary_btn_text'] ?? ''); ?>">
          </div>
          <div class="col-md-3 form-group">
            <label>Secondary Button URL</label>
            <input type="text" class="form-control" name="secondary_btn_url" value="<?php echo am_h($hc['hero']['secondary_btn_url'] ?? ''); ?>" placeholder="sellerpanel">
          </div>
        </div>

        <div class="row">
          <div class="col-md-8 form-group">
            <label>Hero Background Image</label>
            <div class="am-cms-img-box">
              <div class="am-cms-img-preview">
                <img id="amHeroImgPreview" src="<?php echo $hero_img_url !== '' ? am_h($hero_img_url) : am_h($live_home_url . 'home/assets/img/theme/hero-skyline.jpg'); ?>" alt="Hero Background">
              </div>
              <div style="flex:1;min-width:210px;">
                <input type="file" class="form-control js-img-preview" data-preview="#amHeroImgPreview" name="bg_image" accept="image/jpeg,image/png,image/webp,image/gif" style="height:auto;padding:6px;">
                <span class="am-cms-hint">Recommended: 1920&times;700px. JPG, PNG, WEBP, or GIF (max 3 MB). Leave empty to keep current image.</span>
                <?php if (!empty($hc['hero']['bg_image'])): ?>
                  <label style="display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:12.5px;font-weight:500;color:#DC2626;cursor:pointer;">
                    <input type="checkbox" name="remove_bg_image" value="1"> Reset to default skyline image
                  </label>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="col-md-4 form-group">
            <label>Background Color (Optional Override)</label>
            <div class="am-cms-color-row">
              <input type="color" class="js-color-sync" data-target="#heroBgColor" value="<?php echo !empty($hc['hero']['bg_color']) ? am_h($hc['hero']['bg_color']) : '#071B30'; ?>">
              <input type="text" class="form-control" id="heroBgColor" name="bg_color" value="<?php echo am_h($hc['hero']['bg_color'] ?? ''); ?>" placeholder="Default (#071B30)">
            </div>
            <span class="am-cms-hint">Leave blank to keep the default navy theme color.</span>
          </div>
        </div>

        <hr>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <label style="margin:0;font-weight:600;">Hero Trust Badges</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#heroTrustList" data-tpl="#tplHeroTrust">
            <i data-lucide="plus" style="width:14px;height:14px;"></i> Add Badge
          </button>
        </div>
        <div id="heroTrustList">
          <?php foreach (($hc['hero']['trust_items'] ?? array()) as $ti): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-4">
                  <label style="font-size:12px;">Font Awesome Icon Class</label>
                  <input type="text" class="form-control" name="trust_icon[]" value="<?php echo am_h($ti['icon'] ?? 'fa-solid fa-circle-check'); ?>">
                </div>
                <div class="col-md-7">
                  <label style="font-size:12px;">Badge Text</label>
                  <input type="text" class="form-control" name="trust_text[]" value="<?php echo am_h($ti['text'] ?? ''); ?>" maxlength="80">
                </div>
                <div class="col-md-1" style="display:flex;align-items:flex-end;justify-content:flex-end;">
                  <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="am-cms-savebar">
          <button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Hero Banner</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 2: SEARCH & STATS ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'search') ? 'is-active' : ''; ?>" data-pane="search">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="search">
      <input type="hidden" name="return_tab" value="search">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="search" style="width:17px;height:17px;color:#3185C5;"></i> Opportunity Search Box</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['search']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-3 form-group"><label>All Tab Label</label><input type="text" class="form-control" name="tab_all" value="<?php echo am_h($hc['search']['tab_all'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Acquisition Tab Label</label><input type="text" class="form-control" name="tab_acq" value="<?php echo am_h($hc['search']['tab_acq'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Merger Tab Label</label><input type="text" class="form-control" name="tab_mrg" value="<?php echo am_h($hc['search']['tab_mrg'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Investment Tab Label</label><input type="text" class="form-control" name="tab_inv" value="<?php echo am_h($hc['search']['tab_inv'] ?? ''); ?>"></div>
        </div>
        <div class="row">
          <div class="col-md-4 form-group"><label>Keyword Placeholder</label><input type="text" class="form-control" name="keyword_placeholder" value="<?php echo am_h($hc['search']['keyword_placeholder'] ?? ''); ?>"></div>
          <div class="col-md-4 form-group"><label>Location Placeholder</label><input type="text" class="form-control" name="location_placeholder" value="<?php echo am_h($hc['search']['location_placeholder'] ?? ''); ?>"></div>
          <div class="col-md-4 form-group"><label>Search Button Text</label><input type="text" class="form-control" name="button_text" value="<?php echo am_h($hc['search']['button_text'] ?? ''); ?>"></div>
        </div>
        <div class="am-cms-savebar">
          <button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Search Box</button>
        </div>
      </div>
    </form>
  </div>

  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="stats">
      <input type="hidden" name="return_tab" value="search">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="bar-chart-2" style="width:17px;height:17px;color:#3185C5;"></i> Platform Statistics Labels</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['stats']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <p class="am-cms-hint" style="margin-bottom:14px;">Numbers are calculated live from your database. Customize the four labels shown under each counter below.</p>
        <div class="row">
          <div class="col-md-3 form-group"><label>Opportunities Label</label><input type="text" class="form-control" name="label_opps" value="<?php echo am_h($hc['stats']['label_opps'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Users Label</label><input type="text" class="form-control" name="label_users" value="<?php echo am_h($hc['stats']['label_users'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Deals Label</label><input type="text" class="form-control" name="label_deals" value="<?php echo am_h($hc['stats']['label_deals'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group"><label>Verticals Label</label><input type="text" class="form-control" name="label_cats" value="<?php echo am_h($hc['stats']['label_cats'] ?? ''); ?>"></div>
        </div>
        <div class="am-cms-savebar">
          <button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Statistics Labels</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 3: INDUSTRIES & DEAL SECTIONS ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'deals') ? 'is-active' : ''; ?>" data-pane="deals">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="industries">
      <input type="hidden" name="return_tab" value="deals">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="grid" style="width:17px;height:17px;color:#3185C5;"></i> Browse by Industry Header</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['industries']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['industries']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['industries']['subtitle'] ?? ''); ?>"><span class="am-cms-hint">Use <code>{count}</code> to insert the live industry count automatically.</span></div>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Industry Header</button></div>
      </div>
    </form>
  </div>

  <?php
  $deal_blocks = array(
      'deals_acq' => array('title' => 'Businesses for Sale (Acquisitions)', 'mode' => 'promo'),
      'deals_mrg' => array('title' => 'Merger Opportunities', 'mode' => 'empty'),
      'deals_inv' => array('title' => 'Investment Opportunities', 'mode' => 'promo'),
  );
  foreach ($deal_blocks as $dkey => $dmeta):
    $ddata = $hc[$dkey] ?? array();
  ?>
    <div class="am-card">
      <form method="post" action="<?php echo $action_url; ?>">
        <input type="hidden" name="section_key" value="<?php echo $dkey; ?>">
        <input type="hidden" name="return_tab" value="deals">
        <div class="am-card-header">
          <h3 class="am-card-title"><i data-lucide="briefcase" style="width:17px;height:17px;color:#3185C5;"></i> <?php echo am_h($dmeta['title']); ?></h3>
          <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($ddata['enabled']) ? 'checked' : ''; ?>> Show section</label>
        </div>
        <div class="am-card-body">
          <div class="row">
            <div class="col-md-3 form-group"><label>Section Tag</label><input type="text" class="form-control" name="tag" value="<?php echo am_h($ddata['tag'] ?? ''); ?>"></div>
            <div class="col-md-5 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($ddata['heading'] ?? ''); ?>"></div>
            <div class="col-md-2 form-group"><label>View All Text</label><input type="text" class="form-control" name="view_all_text" value="<?php echo am_h($ddata['view_all_text'] ?? ''); ?>"></div>
            <div class="col-md-2 form-group"><label>View All URL</label><input type="text" class="form-control" name="view_all_url" value="<?php echo am_h($ddata['view_all_url'] ?? ''); ?>"></div>
          </div>
          <div class="form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($ddata['subtitle'] ?? ''); ?>"></div>
          <hr>
          <?php if ($dmeta['mode'] === 'promo'): ?>
            <div class="row">
              <div class="col-md-3 form-group"><label>Promo Card Tag</label><input type="text" class="form-control" name="promo_tag" value="<?php echo am_h($ddata['promo_tag'] ?? ''); ?>"></div>
              <div class="col-md-5 form-group"><label>Promo Card Heading</label><input type="text" class="form-control" name="promo_heading" value="<?php echo am_h($ddata['promo_heading'] ?? ''); ?>"></div>
              <div class="col-md-2 form-group"><label>Promo Button</label><input type="text" class="form-control" name="promo_btn_text" value="<?php echo am_h($ddata['promo_btn_text'] ?? ''); ?>"></div>
              <div class="col-md-2 form-group"><label>Promo URL</label><input type="text" class="form-control" name="promo_btn_url" value="<?php echo am_h($ddata['promo_btn_url'] ?? ''); ?>"></div>
            </div>
            <div class="form-group"><label>Promo Card Text</label><textarea class="form-control" name="promo_text" rows="2"><?php echo am_h($ddata['promo_text'] ?? ''); ?></textarea></div>
          <?php else: ?>
            <div class="row">
              <div class="col-md-4 form-group"><label>Empty State Heading</label><input type="text" class="form-control" name="empty_heading" value="<?php echo am_h($ddata['empty_heading'] ?? ''); ?>"></div>
              <div class="col-md-4 form-group"><label>Empty State Button</label><input type="text" class="form-control" name="empty_btn_text" value="<?php echo am_h($ddata['empty_btn_text'] ?? ''); ?>"></div>
              <div class="col-md-4 form-group"><label>Empty State URL</label><input type="text" class="form-control" name="empty_btn_url" value="<?php echo am_h($ddata['empty_btn_url'] ?? ''); ?>"></div>
            </div>
            <div class="form-group"><label>Empty State Text</label><textarea class="form-control" name="empty_text" rows="2"><?php echo am_h($ddata['empty_text'] ?? ''); ?></textarea></div>
          <?php endif; ?>
          <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Changes</button></div>
        </div>
      </form>
    </div>
  <?php endforeach; ?>
</div>

<!-- ==================== TAB 4: HOW IT WORKS ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'how_it_works') ? 'is-active' : ''; ?>" data-pane="how_it_works">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="how_it_works">
      <input type="hidden" name="return_tab" value="how_it_works">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="list-ordered" style="width:17px;height:17px;color:#3185C5;"></i> How AcquiMerge Works</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['how_it_works']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['how_it_works']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['how_it_works']['subtitle'] ?? ''); ?>"></div>
        </div>
        <hr>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <label style="margin:0;font-weight:600;">Workflow Steps</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#hiwList" data-tpl="#tplHiw"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Step</button>
        </div>
        <div id="hiwList">
          <?php foreach (($hc['how_it_works']['steps'] ?? array()) as $st): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-5 form-group"><label style="font-size:12px;">Step Title</label><input type="text" class="form-control" name="item_title[]" value="<?php echo am_h($st['title'] ?? ''); ?>"></div>
                <div class="col-md-7 form-group"><label style="font-size:12px;">Step Description</label><input type="text" class="form-control" name="item_desc[]" value="<?php echo am_h($st['description'] ?? ''); ?>"></div>
              </div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save How It Works</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 5: WHY CHOOSE & TRUST BAND ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'why_choose') ? 'is-active' : ''; ?>" data-pane="why_choose">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="why_choose">
      <input type="hidden" name="return_tab" value="why_choose">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="star" style="width:17px;height:17px;color:#3185C5;"></i> Why Choose AcquiMerge</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['why_choose']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['why_choose']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['why_choose']['subtitle'] ?? ''); ?>"></div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin:12px 0 10px;">
          <label style="margin:0;font-weight:600;">Feature Cards</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#whyList" data-tpl="#tplIconCard"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Card</button>
        </div>
        <div id="whyList">
          <?php foreach (($hc['why_choose']['items'] ?? array()) as $it): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="<?php echo am_h($it['icon'] ?? 'fa-solid fa-star'); ?>"></div>
                <div class="col-md-4 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" value="<?php echo am_h($it['title'] ?? ''); ?>"></div>
                <div class="col-md-5 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" value="<?php echo am_h($it['description'] ?? ''); ?>"></div>
              </div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Why Choose</button></div>
      </div>
    </form>
  </div>

  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="trust_band">
      <input type="hidden" name="return_tab" value="why_choose">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="shield-check" style="width:17px;height:17px;color:#3185C5;"></i> Trust &amp; Governance Band</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['trust_band']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-4 form-group"><label>Eyebrow</label><input type="text" class="form-control" name="eyebrow" value="<?php echo am_h($hc['trust_band']['eyebrow'] ?? ''); ?>"></div>
          <div class="col-md-5 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['trust_band']['heading'] ?? ''); ?>"></div>
          <div class="col-md-3 form-group">
            <label>Background Color</label>
            <div class="am-cms-color-row">
              <input type="color" class="js-color-sync" data-target="#trustBgColor" value="<?php echo !empty($hc['trust_band']['bg_color']) ? am_h($hc['trust_band']['bg_color']) : '#071B30'; ?>">
              <input type="text" class="form-control" id="trustBgColor" name="bg_color" value="<?php echo am_h($hc['trust_band']['bg_color'] ?? ''); ?>" placeholder="Default">
            </div>
          </div>
        </div>
        <div class="form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['trust_band']['subtitle'] ?? ''); ?>"></div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin:12px 0 10px;">
          <label style="margin:0;font-weight:600;">Trust Items</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#trustList" data-tpl="#tplIconCard"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Item</button>
        </div>
        <div id="trustList">
          <?php foreach (($hc['trust_band']['items'] ?? array()) as $it): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="<?php echo am_h($it['icon'] ?? 'fa-solid fa-lock'); ?>"></div>
                <div class="col-md-4 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" value="<?php echo am_h($it['title'] ?? ''); ?>"></div>
                <div class="col-md-5 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" value="<?php echo am_h($it['description'] ?? ''); ?>"></div>
              </div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Trust Band</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 6: REFERRAL BANNER ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'referral') ? 'is-active' : ''; ?>" data-pane="referral">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>" enctype="multipart/form-data">
      <input type="hidden" name="section_key" value="referral">
      <input type="hidden" name="return_tab" value="referral">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="megaphone" style="width:17px;height:17px;color:#3185C5;"></i> Partner Referral Banner</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['referral']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-4 form-group"><label>Eyebrow</label><input type="text" class="form-control" name="eyebrow" value="<?php echo am_h($hc['referral']['eyebrow'] ?? ''); ?>"></div>
          <div class="col-md-8 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['referral']['heading'] ?? ''); ?>"></div>
        </div>
        <div class="form-group">
          <label>Description (Rich Text)</label>
          <textarea id="referralDescEditor" name="description" class="form-control" rows="4"><?php echo am_h($hc['referral']['description'] ?? ''); ?></textarea>
          <span class="am-cms-hint">Safe formatting tags (bold, italic, links, lists) are preserved; scripts are automatically stripped.</span>
        </div>
        <div class="row">
          <div class="col-md-4 form-group"><label>Button Text</label><input type="text" class="form-control" name="btn_text" value="<?php echo am_h($hc['referral']['btn_text'] ?? ''); ?>"></div>
          <div class="col-md-4 form-group"><label>Button URL</label><input type="text" class="form-control" name="btn_url" value="<?php echo am_h($hc['referral']['btn_url'] ?? ''); ?>"></div>
          <div class="col-md-4 form-group">
            <label>Banner Background Color</label>
            <div class="am-cms-color-row">
              <input type="color" class="js-color-sync" data-target="#refBgColor" value="<?php echo !empty($hc['referral']['bg_color']) ? am_h($hc['referral']['bg_color']) : '#071B30'; ?>">
              <input type="text" class="form-control" id="refBgColor" name="bg_color" value="<?php echo am_h($hc['referral']['bg_color'] ?? ''); ?>" placeholder="Default">
            </div>
          </div>
        </div>
        <div class="form-group">
          <label>Right-Side Banner Graphic (Optional)</label>
          <div class="am-cms-img-box">
            <div class="am-cms-img-preview">
              <img id="amRefImgPreview" src="<?php echo am_h($ref_img_url); ?>" alt="Referral Graphic" style="<?php echo $ref_img_url === '' ? 'display:none;' : ''; ?>">
              <span id="amRefImgEmpty" style="color:#94A3B8;font-size:12px;<?php echo $ref_img_url !== '' ? 'display:none;' : ''; ?>">Default SVG</span>
            </div>
            <div style="flex:1;min-width:210px;">
              <input type="file" class="form-control js-img-preview" data-preview="#amRefImgPreview" data-empty="#amRefImgEmpty" name="banner_image" accept="image/jpeg,image/png,image/webp,image/gif" style="height:auto;padding:6px;">
              <span class="am-cms-hint">Optional image replacing the built-in growth icon. Max 3 MB.</span>
              <?php if (!empty($hc['referral']['banner_image'])): ?>
                <label style="display:inline-flex;align-items:center;gap:6px;margin-top:6px;font-size:12.5px;font-weight:500;color:#DC2626;cursor:pointer;">
                  <input type="checkbox" name="remove_banner_image" value="1"> Remove uploaded image (restore default icon)
                </label>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Referral Banner</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 7: PARTNER NETWORK ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'partner_network') ? 'is-active' : ''; ?>" data-pane="partner_network">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="partner_network">
      <input type="hidden" name="return_tab" value="partner_network">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="users" style="width:17px;height:17px;color:#3185C5;"></i> Advisory &amp; Partner Network</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['partner_network']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['partner_network']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['partner_network']['subtitle'] ?? ''); ?>"></div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin:12px 0 10px;">
          <label style="margin:0;font-weight:600;">Network Cards</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#pnList" data-tpl="#tplPartnerCard"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add Card</button>
        </div>
        <div id="pnList">
          <?php foreach (($hc['partner_network']['items'] ?? array()) as $it): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="row">
                <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="<?php echo am_h($it['icon'] ?? 'fa-solid fa-briefcase'); ?>"></div>
                <div class="col-md-2 form-group"><label style="font-size:12px;">Icon Color</label><input type="text" class="form-control" name="item_color[]" value="<?php echo am_h($it['color'] ?? 'var(--am-gold-dark)'); ?>"></div>
                <div class="col-md-3 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" value="<?php echo am_h($it['title'] ?? ''); ?>"></div>
                <div class="col-md-4 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" value="<?php echo am_h($it['description'] ?? ''); ?>"></div>
              </div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save Partner Network</button></div>
      </div>
    </form>
  </div>
</div>

<!-- ==================== TAB 8: FAQs ==================== -->
<div class="am-cms-pane <?php echo ($active_tab === 'faqs') ? 'is-active' : ''; ?>" data-pane="faqs">
  <div class="am-card">
    <form method="post" action="<?php echo $action_url; ?>">
      <input type="hidden" name="section_key" value="faqs">
      <input type="hidden" name="return_tab" value="faqs">
      <div class="am-card-header">
        <h3 class="am-card-title"><i data-lucide="help-circle" style="width:17px;height:17px;color:#3185C5;"></i> Frequently Asked Questions</h3>
        <label class="am-cms-switch"><input type="checkbox" name="enabled" value="1" <?php echo !empty($hc['faqs']['enabled']) ? 'checked' : ''; ?>> Show section</label>
      </div>
      <div class="am-card-body">
        <div class="row">
          <div class="col-md-6 form-group"><label>Heading</label><input type="text" class="form-control" name="heading" value="<?php echo am_h($hc['faqs']['heading'] ?? ''); ?>"></div>
          <div class="col-md-6 form-group"><label>Subtitle</label><input type="text" class="form-control" name="subtitle" value="<?php echo am_h($hc['faqs']['subtitle'] ?? ''); ?>"></div>
        </div>
        <hr>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <label style="margin:0;font-weight:600;">FAQ Items</label>
          <button type="button" class="am-btn am-btn-secondary am-btn-sm js-add-row" data-target="#faqList" data-tpl="#tplFaq"><i data-lucide="plus" style="width:14px;height:14px;"></i> Add FAQ</button>
        </div>
        <div id="faqList">
          <?php foreach (($hc['faqs']['items'] ?? array()) as $fq): ?>
            <div class="am-cms-repeater-row js-repeater-row">
              <div class="form-group"><label style="font-size:12px;">Question</label><input type="text" class="form-control" name="faq_q[]" value="<?php echo am_h($fq['q'] ?? ''); ?>"></div>
              <div class="form-group" style="margin-bottom:0;"><label style="font-size:12px;">Answer</label><textarea class="form-control" name="faq_a[]" rows="2"><?php echo am_h($fq['a'] ?? ''); ?></textarea></div>
              <div class="am-cms-row-actions">
                <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
                <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
                <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="am-cms-savebar"><button type="submit" class="am-btn am-btn-primary"><i data-lucide="save" style="width:15px;height:15px;"></i> Save FAQs</button></div>
      </div>
    </form>
  </div>
</div>

<!-- Repeater Templates -->
<template id="tplHeroTrust">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-4"><label style="font-size:12px;">Font Awesome Icon Class</label><input type="text" class="form-control" name="trust_icon[]" value="fa-solid fa-circle-check"></div>
      <div class="col-md-7"><label style="font-size:12px;">Badge Text</label><input type="text" class="form-control" name="trust_text[]" maxlength="80" placeholder="e.g. Verified Sellers"></div>
      <div class="col-md-1" style="display:flex;align-items:flex-end;justify-content:flex-end;"><button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button></div>
    </div>
  </div>
</template>

<template id="tplHiw">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-5 form-group"><label style="font-size:12px;">Step Title</label><input type="text" class="form-control" name="item_title[]" placeholder="Step title"></div>
      <div class="col-md-7 form-group"><label style="font-size:12px;">Step Description</label><input type="text" class="form-control" name="item_desc[]" placeholder="Step description"></div>
    </div>
    <div class="am-cms-row-actions">
      <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
      <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
      <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
    </div>
  </div>
</template>

<template id="tplIconCard">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="fa-solid fa-star"></div>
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

<template id="tplPartnerCard">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="row">
      <div class="col-md-3 form-group"><label style="font-size:12px;">Icon Class</label><input type="text" class="form-control" name="item_icon[]" value="fa-solid fa-briefcase"></div>
      <div class="col-md-2 form-group"><label style="font-size:12px;">Icon Color</label><input type="text" class="form-control" name="item_color[]" value="#B68432"></div>
      <div class="col-md-3 form-group"><label style="font-size:12px;">Title</label><input type="text" class="form-control" name="item_title[]" placeholder="Title"></div>
      <div class="col-md-4 form-group"><label style="font-size:12px;">Description</label><input type="text" class="form-control" name="item_desc[]" placeholder="Description"></div>
    </div>
    <div class="am-cms-row-actions">
      <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
      <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
      <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
    </div>
  </div>
</template>

<template id="tplFaq">
  <div class="am-cms-repeater-row js-repeater-row">
    <div class="form-group"><label style="font-size:12px;">Question</label><input type="text" class="form-control" name="faq_q[]" placeholder="Enter question"></div>
    <div class="form-group" style="margin-bottom:0;"><label style="font-size:12px;">Answer</label><textarea class="form-control" name="faq_a[]" rows="2" placeholder="Enter answer"></textarea></div>
    <div class="am-cms-row-actions">
      <button type="button" class="am-icon-btn js-move-up" title="Move Up"><i class="fa fa-arrow-up"></i></button>
      <button type="button" class="am-icon-btn js-move-down" title="Move Down"><i class="fa fa-arrow-down"></i></button>
      <button type="button" class="am-icon-btn is-danger js-remove-row" title="Remove"><i class="fa fa-trash"></i></button>
    </div>
  </div>
</template>

<?php $this->load->view('layouts/footer'); ?>
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
(function ($) {
  // Tabs with URL sync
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

  // Rich text editor for referral description
  var refEditorEl = document.querySelector('#referralDescEditor');
  if (refEditorEl && window.ClassicEditor) {
    ClassicEditor.create(refEditorEl, {
      toolbar: ['bold', 'italic', 'link', 'bulletedList', 'numberedList', 'undo', 'redo']
    }).catch(function () {});
  }

  // Color picker <-> hex input sync
  $(document).on('input', '.js-color-sync', function () {
    var target = $(this).data('target');
    if (target) $(target).val(this.value.toUpperCase());
  });

  // Live image preview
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

  // Repeater Add / Remove / Reorder
  $(document).on('click', '.js-add-row', function () {
    var target = $(this).data('target');
    var tpl = document.querySelector($(this).data('tpl'));
    if (target && tpl) {
      $(target).append(tpl.innerHTML);
    }
  });
  $(document).on('click', '.js-remove-row', function () {
    $(this).closest('.js-repeater-row').remove();
  });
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
