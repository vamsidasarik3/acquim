<?php
/**
 * Dynamic Database-Driven About Us Renderer
 * Parses HTML rich text stored in aqua.changecontent.note strictly at render time.
 * Zero hardcoded copy, headings, or descriptions — preserves every paragraph,
 * heading, list, bold span, link, and image from the database.
 *
 * Expects:
 *   $ab_raw_html   (string): Raw note value from changecontent
 *   $ab_page_title (string): Trimmed name value from changecontent
 */

if (!function_exists('amf_cms_inner_html')) {
  function amf_cms_inner_html(DOMNode $node) {
    $html = '';
    foreach ($node->childNodes as $child) {
      $html .= $node->ownerDocument->saveHTML($child);
    }
    return $html;
  }
}

if (!function_exists('amf_cms_is_empty_node')) {
  function amf_cms_is_empty_node(DOMNode $node) {
    if ($node->nodeType === XML_COMMENT_NODE) return true;
    if ($node->nodeType === XML_TEXT_NODE) {
      return trim(str_replace("\xC2\xA0", ' ', $node->textContent)) === '';
    }
    if ($node->nodeType !== XML_ELEMENT_NODE) return true;
    // Never discard nodes containing images, iframes, or links with content
    if (preg_match('/<(img|iframe|svg|video|table|hr)\b/i', $node->ownerDocument->saveHTML($node))) {
      return false;
    }
    $txt = str_replace(array("\xC2\xA0", '&nbsp;'), ' ', $node->textContent);
    return trim($txt) === '';
  }
}

if (!function_exists('amf_cms_split_labeled_li')) {
  /**
   * Splits "<strong>Label:</strong> Description" safely into ['title' => ..., 'body' => ...]
   * preserving any inline HTML (links, bold, etc.) inside the description.
   */
  function amf_cms_split_labeled_li(DOMElement $li) {
    $first = null;
    foreach ($li->childNodes as $child) {
      if ($child->nodeType === XML_TEXT_NODE && trim(str_replace("\xC2\xA0", ' ', $child->textContent)) === '') {
        continue;
      }
      $first = $child;
      break;
    }
    if ($first && $first->nodeType === XML_ELEMENT_NODE && in_array(strtolower($first->nodeName), array('strong', 'b'), true)) {
      $label = trim($first->textContent);
      $label = rtrim($label, " \t\n\r\0\x0B:");
      $body = '';
      $past_first = false;
      foreach ($li->childNodes as $child) {
        if (!$past_first) {
          if ($child === $first) $past_first = true;
          continue;
        }
        $body .= $li->ownerDocument->saveHTML($child);
      }
      $body = ltrim($body);
      $body = preg_replace('/^:\s*/', '', $body);
      if ($label !== '' && trim(strip_tags($body)) !== '') {
        return array('title' => $label, 'body' => $body);
      }
    }
    return array('title' => '', 'body' => amf_cms_inner_html($li));
  }
}

if (!function_exists('amf_cms_pick_icon')) {
  function amf_cms_pick_icon($title, $index, $pool) {
    $t = strtolower((string)$title);
    if (strpos($t, 'sell') !== false || strpos($t, 'rais') !== false) return 'fa-solid fa-arrow-trend-up';
    if (strpos($t, 'tailor') !== false) return 'fa-solid fa-sliders';
    if (strpos($t, 'acquir') !== false || strpos($t, 'invest') !== false) return 'fa-solid fa-magnifying-glass-chart';
    if (strpos($t, 'advisory') !== false || strpos($t, 'm&a') !== false) return 'fa-solid fa-briefcase';
    if (strpos($t, 'discreet') !== false || strpos($t, 'confidential') !== false || strpos($t, 'ethic') !== false) return 'fa-solid fa-shield-halved';
    if (strpos($t, 'map') !== false) return 'fa-solid fa-compass';
    if (strpos($t, 'execution') !== false || strpos($t, 'end-to-end') !== false) return 'fa-solid fa-diagram-project';
    if (strpos($t, 'expert') !== false || strpos($t, 'focus') !== false) return 'fa-solid fa-bullseye';
    if (strpos($t, 'network') !== false || strpos($t, 'trust') !== false) return 'fa-solid fa-handshake';
    return $pool[$index % count($pool)];
  }
}

$decoded_html = html_entity_decode((string)($ab_raw_html ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
$page_title_cmp = strtolower(trim((string)($ab_page_title ?? '')));

$ab_parsed_ok = false;
$ab_intro_html = '';
$ab_sections = array();

if (class_exists('DOMDocument') && trim($decoded_html) !== '') {
  $prev_err = libxml_use_internal_errors(true);
  $dom = new DOMDocument('1.0', 'UTF-8');
  $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $decoded_html . '</body></html>';
  if ($dom->loadHTML($wrapped, LIBXML_NOERROR | LIBXML_NOWARNING)) {
    $body = $dom->getElementsByTagName('body')->item(0);
    if ($body) {
      $ab_parsed_ok = true;
      $current = null;
      $seen_first_heading = false;

      foreach ($body->childNodes as $node) {
        if (amf_cms_is_empty_node($node)) continue;
        $tag = ($node->nodeType === XML_ELEMENT_NODE) ? strtolower($node->nodeName) : '#text';

        // Start a new section on h3 (or h2 after intro)
        if ($tag === 'h3' || ($tag === 'h2' && $seen_first_heading)) {
          $seen_first_heading = true;
          if ($current !== null) $ab_sections[] = $current;
          $current = array(
            'title' => trim($node->textContent),
            'title_html' => amf_cms_inner_html($node),
            'nodes' => array(),
          );
          continue;
        }

        // Before the first section heading: drop only a duplicate page-title <h2>
        if ($current === null) {
          if ($tag === 'h2' && strtolower(trim($node->textContent)) === $page_title_cmp) {
            $seen_first_heading = true;
            continue;
          }
          $ab_intro_html .= $dom->saveHTML($node);
        } else {
          $current['nodes'][] = $node;
        }
      }
      if ($current !== null) $ab_sections[] = $current;
    }
  }
  libxml_clear_errors();
  libxml_use_internal_errors($prev_err);
}

$fallback_icons = array(
  'fa-solid fa-layer-group',
  'fa-solid fa-compass',
  'fa-solid fa-shield-halved',
  'fa-solid fa-chart-line',
);
?>

<?php if (!$ab_parsed_ok): ?>
  <div class="amf-ab-prose-card">
    <?php echo $decoded_html; ?>
  </div>
<?php else: ?>

  <?php if (trim(strip_tags($ab_intro_html, '<img>')) !== ''): ?>
    <section class="amf-ab-section" aria-label="Company introduction">
      <div class="amf-ab-intro-card">
        <div class="amf-ab-intro-body">
          <?php echo $ab_intro_html; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php foreach ($ab_sections as $sec_idx => $sec):
    $nodes = $sec['nodes'];
    if (empty($nodes)) continue;

    $sec_title = $sec['title'];
    $sec_title_lc = strtolower($sec_title);
    $sec_id = 'ab-sec-' . ($sec_idx + 1);

    // Inspect node composition dynamically
    $h4_pairs = array();
    $ul_items = array();
    $ol_items = array();
    $extra_html = '';
    $all_paragraphs = true;
    $only_h4_pairs = false;

    $temp_pair = null;
    $saw_h4 = false;
    $invalid_for_h4 = false;
    foreach ($nodes as $n) {
      $nt = ($n->nodeType === XML_ELEMENT_NODE) ? strtolower($n->nodeName) : '#text';
      if ($nt !== 'p') $all_paragraphs = false;
      if ($nt === 'h4') {
        $saw_h4 = true;
        if ($temp_pair !== null) $h4_pairs[] = $temp_pair;
        $temp_pair = array('title' => trim($n->textContent), 'title_html' => amf_cms_inner_html($n), 'body' => '');
      } elseif ($saw_h4 && $temp_pair !== null && in_array($nt, array('p', 'ul', 'ol'), true)) {
        $temp_pair['body'] .= $n->ownerDocument->saveHTML($n);
      } else {
        if ($saw_h4) $invalid_for_h4 = true;
      }
    }
    if ($temp_pair !== null) $h4_pairs[] = $temp_pair;
    $only_h4_pairs = ($saw_h4 && !$invalid_for_h4 && count($h4_pairs) >= 2);

    // Single UL or OL detection (preserving any extra sibling HTML)
    $list_tag = '';
    $list_count = 0;
    foreach ($nodes as $n) {
      $nt = ($n->nodeType === XML_ELEMENT_NODE) ? strtolower($n->nodeName) : '#text';
      if ($nt === 'ul' || $nt === 'ol') {
        $list_count++;
        $list_tag = $nt;
        foreach ($n->childNodes as $li) {
          if ($li->nodeType === XML_ELEMENT_NODE && strtolower($li->nodeName) === 'li') {
            $parsed_li = amf_cms_split_labeled_li($li);
            if ($nt === 'ul') $ul_items[] = $parsed_li;
            else $ol_items[] = $parsed_li;
          }
        }
      } else {
        $extra_html .= $n->ownerDocument->saveHTML($n);
      }
    }
  ?>

    <?php if ($all_paragraphs && strpos($sec_title_lc, 'mission') !== false): ?>
      <!-- Highlighted Mission Statement (100% DB content) -->
      <section class="amf-ab-section" aria-labelledby="<?php echo $sec_id; ?>">
        <div class="amf-ab-mission-card">
          <h2 class="amf-ab-mission-title" id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($sec_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <div class="amf-ab-mission-body">
            <?php foreach ($nodes as $p) { echo $p->ownerDocument->saveHTML($p); } ?>
          </div>
        </div>
      </section>

    <?php elseif ($only_h4_pairs):
      $grid_cls = (count($h4_pairs) === 4) ? 'cols-4' : ((count($h4_pairs) === 3) ? 'cols-3' : 'cols-2');
    ?>
      <!-- Strengths / H4 Pillar Card Grid (100% DB content) -->
      <section class="amf-ab-section" aria-labelledby="<?php echo $sec_id; ?>">
        <div class="amf-ab-section-head">
          <h2 class="amf-ab-section-title" id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($sec_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <span class="amf-ab-section-rule" aria-hidden="true"></span>
        </div>
        <div class="amf-ab-grid <?php echo $grid_cls; ?>">
          <?php foreach ($h4_pairs as $i => $pair):
            $icon = amf_cms_pick_icon($pair['title'], $i, $fallback_icons);
          ?>
            <article class="amf-ab-card">
              <span class="amf-ab-card-icon is-gold" aria-hidden="true"><i class="<?php echo $icon; ?>"></i></span>
              <h3 class="amf-ab-card-title"><?php echo htmlspecialchars($pair['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <div class="amf-ab-card-text"><?php echo $pair['body']; ?></div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

    <?php elseif ($list_count === 1 && $list_tag === 'ol' && count($ol_items) >= 2): ?>
      <!-- Numbered Process Timeline (100% DB sequence & content) -->
      <section class="amf-ab-section" aria-labelledby="<?php echo $sec_id; ?>">
        <div class="amf-ab-section-head">
          <h2 class="amf-ab-section-title" id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($sec_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <span class="amf-ab-section-rule" aria-hidden="true"></span>
        </div>
        <div class="amf-ab-process-wrap">
          <ol class="amf-ab-process">
            <?php foreach ($ol_items as $i => $step): ?>
              <li class="amf-ab-step">
                <div class="amf-ab-step-head" aria-hidden="true">
                  <span class="amf-ab-step-num"><?php echo sprintf('%02d', $i + 1); ?></span>
                  <span class="amf-ab-step-line"></span>
                </div>
                <div class="amf-ab-step-content">
                  <?php if ($step['title'] !== ''): ?>
                    <h3 class="amf-ab-step-title"><?php echo htmlspecialchars($step['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                  <?php endif; ?>
                  <p class="amf-ab-step-desc"><?php echo $step['body']; ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
          <?php if (trim(strip_tags($extra_html, '<img>')) !== ''): ?>
            <div class="amf-ab-prose-extra"><?php echo $extra_html; ?></div>
          <?php endif; ?>
        </div>
      </section>

    <?php elseif ($list_count === 1 && $list_tag === 'ul' && count($ul_items) >= 2):
      $u_count = count($ul_items);
      $grid_cls = ($u_count === 3) ? 'cols-3' : (($u_count === 4) ? 'cols-4' : 'cols-2');
      $is_why = (strpos($sec_title_lc, 'why') !== false);
    ?>
      <!-- Unordered Feature Card Grid (100% DB content) -->
      <section class="amf-ab-section" aria-labelledby="<?php echo $sec_id; ?>">
        <div class="amf-ab-section-head">
          <h2 class="amf-ab-section-title" id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($sec_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <span class="amf-ab-section-rule" aria-hidden="true"></span>
        </div>
        <div class="amf-ab-grid <?php echo $grid_cls; ?>">
          <?php foreach ($ul_items as $i => $item):
            $icon = amf_cms_pick_icon($item['title'], $i, $fallback_icons);
            $icon_tone = $is_why ? 'is-teal' : '';
          ?>
            <article class="amf-ab-card <?php echo $is_why ? 'is-feature' : ''; ?>">
              <span class="amf-ab-card-icon <?php echo $icon_tone; ?>" aria-hidden="true"><i class="<?php echo $icon; ?>"></i></span>
              <?php if ($item['title'] !== ''): ?>
                <h3 class="amf-ab-card-title"><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <?php endif; ?>
              <p class="amf-ab-card-text"><?php echo $item['body']; ?></p>
            </article>
          <?php endforeach; ?>
        </div>
        <?php if (trim(strip_tags($extra_html, '<img>')) !== ''): ?>
          <div class="amf-ab-prose-extra"><?php echo $extra_html; ?></div>
        <?php endif; ?>
      </section>

    <?php else: ?>
      <!-- Generic Styled Prose Fallback (Zero data loss for any future CMS structure) -->
      <section class="amf-ab-section" aria-labelledby="<?php echo $sec_id; ?>">
        <div class="amf-ab-prose-card">
          <h2 id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($sec_title, ENT_QUOTES, 'UTF-8'); ?></h2>
          <?php foreach ($nodes as $n) { echo $n->ownerDocument->saveHTML($n); } ?>
        </div>
      </section>
    <?php endif; ?>

  <?php endforeach; ?>

<?php endif; ?>
