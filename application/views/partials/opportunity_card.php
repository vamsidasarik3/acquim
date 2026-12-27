<?php
/**
 * Reusable Opportunity Card Partial (AcquiMerge V2)
 * Expected vars: $opp (array), $variant ('acquisition'|'merger'|'investment')
 */
if (!function_exists('amf_format_currency')) {
  function amf_format_currency($amount, $currency = 'INR') {
    $raw = trim((string)$amount);
    $num = (float)preg_replace('/[^0-9.]/', '', $raw);
    if ($num <= 0) return 'On Request';
    $curr = strtoupper(trim((string)$currency));
    if ($curr === '' || $curr === 'INR' || $curr === 'RS' || $curr === 'RS/-') {
      if ($num >= 10000000) {
        return '₹' . rtrim(rtrim(number_format($num / 10000000, 2), '0'), '.') . ' Cr';
      }
      if ($num >= 100000) {
        return '₹' . rtrim(rtrim(number_format($num / 100000, 2), '0'), '.') . ' L';
      }
      return '₹' . number_format($num, 0);
    }
    return $curr . ' ' . number_format($num, 0);
  }
}

if (!function_exists('amf_clean_desc')) {
  function amf_clean_desc($text) {
    $clean = trim(preg_replace('/\s+/', ' ', strip_tags((string)$text)));
    if ($clean === '') return '';
    if (preg_match('/^(lorem|lorum|loru)\s+ipsum|test\s*description|this is new description|^(test|text|none|n\/a|testing\s*test)$/i', $clean)) {
      return '';
    }
    return mb_strlen($clean) > 105 ? mb_substr($clean, 0, 102) . '...' : $clean;
  }
}

if (!function_exists('amf_pick_cover')) {
  function amf_pick_cover($raw_json, $variant, $idx = 0) {
    $images = json_decode((string)$raw_json, true);
    if (!empty($images) && is_array($images)) {
      foreach ($images as $file) {
        if (empty($file)) continue;
        if (file_exists(FCPATH . 'upload/channels/' . $file)) {
          return base_url('upload/channels/' . $file);
        }
        if (file_exists(FCPATH . 'acquimer_admin/upload/channels/' . $file)) {
          return base_url('acquimer_admin/upload/channels/' . $file);
        }
      }
    }
    $fallbacks = array(
      'acquisition' => array('cat-acquisition.jpg', 'cat-advisory.jpg', 'hero-skyline.jpg'),
      'merger'      => array('cat-merger.jpg', 'cat-advisory.jpg', 'cat-acquisition.jpg'),
      'investment'  => array('cat-investment.jpg', 'hero-skyline.jpg', 'cat-acquisition.jpg'),
    );
    $set = $fallbacks[$variant] ?? $fallbacks['acquisition'];
    return base_url('home/assets/img/theme/' . $set[$idx % count($set)]);
  }
}

$variant = $variant ?? 'acquisition';
$idx = $card_idx ?? 0;
$biz = !empty($opp['business_id']) ? $this->Common_model->getSingleRecordById('business', array('id' => $opp['business_id'])) : array();
$cat = !empty($opp['category']) ? $this->Common_model->getSingleRecordById('category', array('id' => $opp['category'])) : array();
$subcat = !empty($opp['subcategory_id']) ? $this->Common_model->getSingleRecordById('subcategory', array('id' => (int)$opp['subcategory_id'])) : array();

$img_url   = amf_pick_cover($opp['image'] ?? '', $variant, $idx);
$title     = !empty($opp['opportunity_title']) ? trim($opp['opportunity_title']) : 'Confidential Proposal';
$loc       = !empty($biz['headquater']) ? $biz['headquater'] : (!empty($opp['location']) ? $opp['location'] : (!empty($opp['country']) ? $opp['country'] : 'India'));
$cat_name  = !empty($cat['category_name']) ? trim($cat['category_name']) : (!empty($opp['industry']) ? trim($opp['industry']) : 'General');
$subcat_name = !empty($subcat['subcategory_name']) ? trim($subcat['subcategory_name']) : '';
$cat_display = $subcat_name !== '' ? ($cat_name . ' / ' . $subcat_name) : $cat_name;
$deal_id   = !empty($opp['unique_id']) ? $opp['unique_id'] : ('OPP' . (int)$opp['id']);
$price_fmt = amf_format_currency($opp['opportunity_offer_price'] ?? '', $opp['opportunity_currency'] ?? 'INR');
$desc      = amf_clean_desc($opp['opportunity_description'] ?? '');
$detail_url = base_url('Welcome/viewlisting/' . (int)$opp['id']);
$employees = !empty($biz['no_of_employee']) ? $biz['no_of_employee'] : (!empty($opp['no_of_employee']) ? $opp['no_of_employee'] : '');
$legal     = !empty($biz['leger_structure']) ? $biz['leger_structure'] : (!empty($opp['leger_structure']) ? $opp['leger_structure'] : '');
$is_verified = ((string)($opp['status'] ?? '') === '1' || (string)($opp['status'] ?? '') === '4');

$card_cls = ($variant === 'merger') ? 'is-merger' : (($variant === 'investment') ? 'is-investment' : '');
$chip_cls = ($variant === 'merger') ? 'amf-chip-teal' : (($variant === 'investment') ? 'amf-chip-blue' : 'amf-chip-gold');
$chip_lbl = ($variant === 'merger') ? 'Strategic Merger' : (($variant === 'investment') ? 'Investment' : 'Acquisition');
$price_cls = ($variant === 'merger') ? 'amf-price-teal' : (($variant === 'investment') ? 'amf-price-blue' : 'amf-price-gold');
$btn_cls = ($variant === 'merger') ? 'amf-btn-teal-outline' : (($variant === 'investment') ? 'amf-btn-blue-outline' : 'amf-btn amf-btn-outline-gold');
$price_lbl = ($variant === 'investment') ? 'Seeking' : (($variant === 'merger') ? 'Deal Value' : 'Asking Price');
?>
<article class="amf-card-v2 <?php echo $card_cls; ?>">
  <div class="amf-card-v2-media">
    <a href="<?php echo $detail_url; ?>">
      <img src="<?php echo $img_url; ?>" alt="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    </a>
    <div class="amf-card-v2-badges">
      <span class="amf-chip <?php echo $chip_cls; ?>"><?php echo $chip_lbl; ?></span>
      <?php if ($is_verified): ?>
        <span class="amf-chip amf-chip-verified"><i class="fa-solid fa-circle-check me-1"></i>Verified</span>
      <?php endif; ?>
    </div>
    <button type="button" class="amf-opp-bookmark" title="Save Proposal"
            data-id="<?php echo (int)$opp['id']; ?>"
            data-title="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>"
            data-location="<?php echo htmlspecialchars($loc, ENT_QUOTES, 'UTF-8'); ?>"
            data-category="<?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>"
            data-image="<?php echo $img_url; ?>">
      <i class="fa-regular fa-bookmark"></i>
    </button>
  </div>

  <div class="amf-card-v2-body">
    <div class="amf-deal-id">ID: <?php echo htmlspecialchars($deal_id, ENT_QUOTES, 'UTF-8'); ?></div>
    <h3 class="amf-card-v2-title"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h3>

    <div class="amf-opp-meta mb-2">
      <span><i class="fa-solid fa-location-dot"></i><?php echo htmlspecialchars($loc, ENT_QUOTES, 'UTF-8'); ?></span>
      <span><i class="fa-solid fa-briefcase"></i><?php echo htmlspecialchars($cat_display, ENT_QUOTES, 'UTF-8'); ?></span>
    </div>

    <?php if ($desc !== ''): ?>
      <p class="amf-opp-desc mb-2"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if (!empty($opp_tags) && is_array($opp_tags)): ?>
      <div class="d-flex flex-wrap gap-1 mb-2" aria-label="Proposal Tags">
        <?php foreach (array_slice($opp_tags, 0, 3) as $ptag): ?>
          <a href="<?php echo base_url('welcome/filterpage?tags=' . rawurlencode((string)$ptag['slug'])); ?>"
             style="font-size:11px;padding:2px 8px;border-radius:999px;background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;text-decoration:none;">
            #<?php echo htmlspecialchars($ptag['name'], ENT_QUOTES, 'UTF-8'); ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="amf-card-v2-metrics">
      <div>
        <span class="amf-metric-label">Sector</span>
        <span class="amf-metric-val"><?php echo htmlspecialchars($cat_display, ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <?php if ($employees !== ''): ?>
        <div>
          <span class="amf-metric-label">Team Size</span>
          <span class="amf-metric-val"><?php echo htmlspecialchars($employees, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php elseif ($legal !== ''): ?>
        <div>
          <span class="amf-metric-label">Structure</span>
          <span class="amf-metric-val"><?php echo htmlspecialchars($legal, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php else: ?>
        <div>
          <span class="amf-metric-label">Listing Status</span>
          <span class="amf-metric-val"><?php echo $is_verified ? 'Active Deal' : 'Open'; ?></span>
        </div>
      <?php endif; ?>
    </div>

    <div class="amf-card-v2-footer">
      <div>
        <span class="amf-metric-label"><?php echo $price_lbl; ?></span>
        <div class="<?php echo $price_cls; ?>"><?php echo htmlspecialchars($price_fmt, ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
      <a href="<?php echo $detail_url; ?>" class="<?php echo $btn_cls; ?>" style="padding:7px 14px;font-size:12.8px;">
        View Details <i class="fa-solid fa-arrow-right ms-1"></i>
      </a>
    </div>
  </div>
</article>
