<?php
/**
 * Reusable Interactive Tag Cloud Partial (AcquiMerge)
 * Displays active tags scaled by live proposal count, with instant client-side search.
 *
 * Supported vars:
 *   $tc_mode        ('filter'|'home') — default 'filter'
 *   $tc_tags        (array) — optional preloaded active tags with listing_count
 *   $tc_base_url    (string) — base URL for filter links (default current_url())
 *   $tc_base_query  (array) — current query params preserved on toggle
 *   $tc_sel_ids     (int[]) — selected tag IDs
 *   $tc_sel_slugs   (string[]) — selected tag slugs
 *   $tc_title       (string) — optional heading
 *   $tc_subtitle    (string) — optional subtitle
 */
$ci_tc =& get_instance();
$tc_mode = !empty($tc_mode) ? (string)$tc_mode : 'filter';

if (!isset($tc_tags) || !is_array($tc_tags)) {
  $tc_tags = array();
  if (isset($ci_tc->Tag_model) && method_exists($ci_tc->Tag_model, 'get_active_tags_with_counts')) {
    $tc_tags = $ci_tc->Tag_model->get_active_tags_with_counts();
  } elseif (isset($ci_tc->db) && $ci_tc->db->table_exists('tags') && $ci_tc->db->table_exists('proposal_tags')) {
    $tc_tags = $ci_tc->db->query("
      SELECT t.id, t.name, t.slug, t.description,
             COUNT(DISTINCT CASE WHEN o.payment = 1 AND o.status IN (1, 4) THEN o.id ELSE NULL END) AS listing_count
      FROM `tags` t
      LEFT JOIN `proposal_tags` pt ON pt.tag_id = t.id
      LEFT JOIN `oppounity` o ON o.id = pt.proposal_id
      WHERE t.status = 1
      GROUP BY t.id
      ORDER BY listing_count DESC, t.name ASC
    ")->result_array();
  }
}

if (empty($tc_tags)) {
  return;
}

$tc_sel_ids   = (!empty($tc_sel_ids) && is_array($tc_sel_ids)) ? array_map('intval', $tc_sel_ids) : array();
$tc_sel_slugs = (!empty($tc_sel_slugs) && is_array($tc_sel_slugs)) ? $tc_sel_slugs : array();
$tc_base_query = (!empty($tc_base_query) && is_array($tc_base_query)) ? $tc_base_query : array();
$tc_base_url  = !empty($tc_base_url) ? (string)$tc_base_url : ($tc_mode === 'home' ? base_url('welcome/filterpage') : current_url());

if (!function_exists('amf_tc_url')) {
  function amf_tc_url($base, $params) {
    $qs = http_build_query($params);
    return $base . ($qs !== '' ? '?' . $qs : '');
  }
}

$counts = array_map(function ($t) { return (int)($t['listing_count'] ?? 0); }, $tc_tags);
$min_cnt = min($counts);
$max_cnt = max($counts);
$spread = max(1, $max_cnt - $min_cnt);

$tc_uid = ($tc_mode === 'home') ? 'amfHomeTagCloud' : 'amfTagFilterBar';
$tc_search_id = ($tc_mode === 'home') ? 'amfHomeTagSearch' : 'amfTagSearchInput';
$tc_empty_id = ($tc_mode === 'home') ? 'amfHomeTagNoMatch' : 'amfTagNoMatch';
$tc_title = !empty($tc_title) ? (string)$tc_title : ($tc_mode === 'home' ? 'Explore by Tags' : 'Tag Cloud');
$tc_subtitle = isset($tc_subtitle) ? (string)$tc_subtitle : ($tc_mode === 'home' ? 'Quickly discover proposals by topic, sector highlight, or deal characteristic.' : '');

$all_params = $tc_base_query;
unset($all_params['tags'], $all_params['tag'], $all_params['page']);
$all_url = amf_tc_url($tc_base_url, $all_params);
?>
<style>
  .amf-tag-cloud-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;box-shadow:0 1px 3px rgba(10,32,53,.04);}
  .amf-tag-cloud-card.is-home{padding:24px 26px;border-radius:16px;box-shadow:0 6px 20px rgba(10,32,53,.05);}
  .amf-tc-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px;}
  .amf-tc-title{margin:0;font-size:14.5px;font-weight:700;color:#0a2035;display:inline-flex;align-items:center;gap:7px;}
  .amf-tag-cloud-card.is-home .amf-tc-title{font-family:var(--am-font-serif,inherit);font-size:22px;}
  .amf-tc-sub{margin:3px 0 0;font-size:13px;color:#64748b;}
  .amf-tc-tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap;}
  .amf-tc-search{height:34px;padding:5px 12px 5px 32px;font-size:13px;border:1px solid #cbd5e1;border-radius:999px;outline:none;min-width:190px;max-width:250px;color:#1e293b;background:#f8fafc;transition:border-color .15s,background .15s,box-shadow .15s;}
  .amf-tc-search:focus{border-color:#0a2035;background:#fff;box-shadow:0 0 0 3px rgba(10,32,53,.08);}
  .amf-tc-search-wrap{position:relative;display:inline-flex;align-items:center;}
  .amf-tc-search-wrap i{position:absolute;left:11px;font-size:12px;color:#64748b;pointer-events:none;}
  .amf-tc-cloud{display:flex;flex-wrap:wrap;align-items:center;gap:9px;line-height:1.4;}
  .amf-tag-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 13px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;color:#1e293b;font-weight:500;text-decoration:none;transition:all .16s ease;cursor:pointer;}
  .amf-tag-pill:hover{border-color:#0a2035;color:#0a2035;background:#fff;transform:translateY(-1px);box-shadow:0 3px 8px rgba(10,32,53,.08);}
  .amf-tag-pill.is-active{background:#0a2035;border-color:#d9a441;color:#fff;font-weight:600;box-shadow:0 3px 10px rgba(10,32,53,.18);}
  .amf-tag-pill.tc-size-1{font-size:12.5px;padding:5px 11px;}
  .amf-tag-pill.tc-size-2{font-size:13.3px;padding:6px 13px;border-color:#b8c7d9;}
  .amf-tag-pill.tc-size-3{font-size:14.4px;padding:7px 15px;font-weight:600;border-color:#94a3b8;background:#fff;}
  .amf-tag-pill.tc-size-4{font-size:15.6px;padding:8px 17px;font-weight:700;border-color:#d9a441;background:#fffbeb;color:#0a2035;}
  .amf-tag-pill.tc-size-4.is-active{background:#0a2035;color:#fff;}
  .amf-tag-pill-cnt{font-size:11px;padding:1px 6px;border-radius:999px;background:rgba(15,23,42,.08);color:#475569;font-weight:600;}
  .amf-tag-pill.is-active .amf-tag-pill-cnt{background:rgba(217,164,65,.24);color:#fde68a;}
  .amf-tag-clear-link{font-size:12.5px;font-weight:600;color:#b45309;text-decoration:none;white-space:nowrap;}
  .amf-tag-clear-link:hover{text-decoration:underline;}
  .amf-tag-no-match{font-size:13px;color:#64748b;display:none;padding:4px 2px;}
  @media (max-width:576px){
    .amf-tag-cloud-card,.amf-tag-cloud-card.is-home{padding:14px;}
    .amf-tc-search{min-width:100%;max-width:100%;}
    .amf-tc-tools,.amf-tc-search-wrap{width:100%;}
    .amf-tag-pill.tc-size-4{font-size:14px;padding:6px 13px;}
  }
</style>

<div class="amf-tag-cloud-card <?php echo ($tc_mode === 'home') ? 'is-home' : 'mb-4'; ?>"
     id="<?php echo $tc_uid; ?>"
     role="region"
     aria-label="<?php echo htmlspecialchars($tc_title, ENT_QUOTES, 'UTF-8'); ?>">
  <div class="amf-tc-head">
    <div>
      <h3 class="amf-tc-title">
        <i class="fa-solid fa-hashtag" style="color:var(--am-gold-dark,#d9a441);"></i>
        <?php echo htmlspecialchars($tc_title, ENT_QUOTES, 'UTF-8'); ?>
      </h3>
      <?php if ($tc_subtitle !== ''): ?>
        <p class="amf-tc-sub"><?php echo htmlspecialchars($tc_subtitle, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
    </div>
    <div class="amf-tc-tools">
      <div class="amf-tc-search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search"
               id="<?php echo $tc_search_id; ?>"
               class="amf-tc-search"
               placeholder="Search tags..."
               aria-label="Search tags"
               autocomplete="off">
      </div>
      <?php if ($tc_mode === 'filter' && !empty($tc_sel_ids)): ?>
        <a href="<?php echo htmlspecialchars($all_url, ENT_QUOTES, 'UTF-8'); ?>" class="amf-tag-clear-link">
          <i class="fa-solid fa-xmark me-1"></i>Clear Tags
        </a>
      <?php endif; ?>
    </div>
  </div>

  <div class="amf-tc-cloud">
    <?php if ($tc_mode === 'filter'): ?>
      <a href="<?php echo htmlspecialchars($all_url, ENT_QUOTES, 'UTF-8'); ?>"
         class="amf-tag-pill tc-size-2 <?php echo empty($tc_sel_ids) ? 'is-active' : ''; ?>"
         aria-pressed="<?php echo empty($tc_sel_ids) ? 'true' : 'false'; ?>">
        All Proposals
      </a>
    <?php endif; ?>

    <?php foreach ($tc_tags as $ft):
      $ft_id = (int)$ft['id'];
      $ft_slug = (string)$ft['slug'];
      $ft_cnt = (int)($ft['listing_count'] ?? 0);
      $ft_active = ($tc_mode === 'filter') && in_array($ft_id, $tc_sel_ids, true);

      // Compute relative weight bucket 1..4 for Tag Cloud sizing
      if ($max_cnt === $min_cnt) {
        $bucket = 2;
      } else {
        $ratio = ($ft_cnt - $min_cnt) / $spread;
        $bucket = ($ratio >= 0.75) ? 4 : (($ratio >= 0.45) ? 3 : (($ratio >= 0.15) ? 2 : 1));
      }

      if ($tc_mode === 'home') {
        $ft_url = amf_tc_url($tc_base_url, array('tags' => $ft_slug));
      } else {
        $next_slugs = $tc_sel_slugs;
        if ($ft_active) {
          $next_slugs = array_values(array_filter($next_slugs, function ($s) use ($ft_slug) {
            return strtolower($s) !== strtolower($ft_slug);
          }));
        } else {
          $next_slugs[] = $ft_slug;
        }
        $next_params = $tc_base_query;
        unset($next_params['tag'], $next_params['page']);
        if (!empty($next_slugs)) {
          $next_params['tags'] = implode(',', array_unique($next_slugs));
        } else {
          unset($next_params['tags']);
        }
        $ft_url = amf_tc_url($tc_base_url, $next_params);
      }
    ?>
      <a href="<?php echo htmlspecialchars($ft_url, ENT_QUOTES, 'UTF-8'); ?>"
         class="amf-tag-pill tc-size-<?php echo $bucket; ?> <?php echo $ft_active ? 'is-active' : ''; ?>"
         data-tag-slug="<?php echo htmlspecialchars($ft_slug, ENT_QUOTES, 'UTF-8'); ?>"
         data-tag-name="<?php echo htmlspecialchars(strtolower($ft['name']), ENT_QUOTES, 'UTF-8'); ?>"
         <?php if ($tc_mode === 'filter'): ?>aria-pressed="<?php echo $ft_active ? 'true' : 'false'; ?>"<?php endif; ?>>
        <span><?php echo htmlspecialchars($ft['name'], ENT_QUOTES, 'UTF-8'); ?></span>
        <span class="amf-tag-pill-cnt"><?php echo $ft_cnt; ?></span>
      </a>
    <?php endforeach; ?>

    <span class="amf-tag-no-match" id="<?php echo $tc_empty_id; ?>">No matching tags found.</span>
  </div>
</div>

<script>
(function () {
  var wrap = document.getElementById('<?php echo $tc_uid; ?>');
  var input = document.getElementById('<?php echo $tc_search_id; ?>');
  var empty = document.getElementById('<?php echo $tc_empty_id; ?>');
  if (!wrap || !input || input.dataset.tcBound === '1') return;
  input.dataset.tcBound = '1';
  input.addEventListener('input', function () {
    var q = (input.value || '').trim().toLowerCase();
    var pills = wrap.querySelectorAll('.amf-tag-pill[data-tag-slug]');
    var shown = 0;
    pills.forEach(function (pill) {
      var slug = (pill.getAttribute('data-tag-slug') || '').toLowerCase();
      var name = (pill.getAttribute('data-tag-name') || '').toLowerCase();
      var ok = !q || slug.indexOf(q) !== -1 || name.indexOf(q) !== -1;
      pill.style.display = ok ? '' : 'none';
      if (ok) shown++;
    });
    if (empty) empty.style.display = (q && shown === 0) ? 'inline' : 'none';
  });
})();
</script>
