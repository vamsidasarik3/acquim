<?php
/**
 * Dynamic Database-Driven Leadership Renderer
 * Parses HTML rich text from aqua.changecontent.note (id=5) strictly at render time.
 * Zero hardcoded names, designations, expertise, or biographies.
 * Preserves every group, member, expertise, mission, bio, link, and image.
 *
 * Expects:
 *   $ab_raw_html   (string): Raw note value from changecontent
 *   $ab_page_title (string): Trimmed name value from changecontent
 */

if (!function_exists('amf_ld_inner_html')) {
  function amf_ld_inner_html(DOMNode $node) {
    $html = '';
    foreach ($node->childNodes as $child) {
      $html .= $node->ownerDocument->saveHTML($child);
    }
    return $html;
  }
}

if (!function_exists('amf_ld_is_empty')) {
  function amf_ld_is_empty(DOMNode $node) {
    if ($node->nodeType === XML_COMMENT_NODE) return true;
    if ($node->nodeType === XML_TEXT_NODE) {
      return trim(str_replace("\xC2\xA0", ' ', $node->textContent)) === '';
    }
    if ($node->nodeType !== XML_ELEMENT_NODE) return true;
    if (preg_match('/<(img|iframe|svg|video)\b/i', $node->ownerDocument->saveHTML($node))) {
      return false;
    }
    return trim(str_replace(array("\xC2\xA0", '&nbsp;'), ' ', $node->textContent)) === '';
  }
}

if (!function_exists('amf_ld_initials')) {
  function amf_ld_initials($full_name) {
    $clean = trim(preg_replace('/\s+/', ' ', (string)$full_name));
    if ($clean === '') return 'AM';
    $parts = explode(' ', $clean);
    if (count($parts) >= 2) {
      return strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
    }
    return strtoupper(mb_substr($clean, 0, min(2, mb_strlen($clean))));
  }
}

if (!function_exists('amf_ld_split_name_role')) {
  function amf_ld_split_name_role($text) {
    $clean = trim(preg_replace('/\s+/', ' ', (string)$text));
    // Split on em dash (—), en dash (–) with spaces, or spaced hyphen
    if (preg_match('/^(.+?)\s*(?:—|–|\s-\s)\s*(.+)$/u', $clean, $m)) {
      return array('name' => trim($m[1]), 'role' => trim($m[2]));
    }
    return array('name' => $clean, 'role' => '');
  }
}

if (!function_exists('amf_ld_group_variant')) {
  function amf_ld_group_variant($heading, $idx) {
    $h = strtolower((string)$heading);
    if (strpos($h, 'executive') !== false) return 'executive';
    if (strpos($h, 'board') !== false) return 'board';
    if (strpos($h, 'legal') !== false) return 'board';
    if (strpos($h, 'advisor') !== false || strpos($h, 'strategic') !== false) return 'advisor';
    $cycle = array('executive', 'board', 'advisor');
    return $cycle[$idx % count($cycle)];
  }
}

$ld_decoded = html_entity_decode((string)($ab_raw_html ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
$ld_groups = array();
$ld_intro_html = '';
$ld_parsed_ok = false;

if (class_exists('DOMDocument') && trim($ld_decoded) !== '') {
  $prev_err = libxml_use_internal_errors(true);
  $dom = new DOMDocument('1.0', 'UTF-8');
  $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $ld_decoded . '</body></html>';
  if ($dom->loadHTML($wrapped, LIBXML_NOERROR | LIBXML_NOWARNING)) {
    $body = $dom->getElementsByTagName('body')->item(0);
    if ($body) {
      $ld_parsed_ok = true;
      $cur_group = null;
      $cur_member = null;

      $flush_member = function () use (&$cur_group, &$cur_member) {
        if ($cur_member !== null && $cur_group !== null) {
          $cur_group['members'][] = $cur_member;
        }
        $cur_member = null;
      };

      foreach ($body->childNodes as $node) {
        if (amf_ld_is_empty($node)) continue;
        $tag = ($node->nodeType === XML_ELEMENT_NODE) ? strtolower($node->nodeName) : '#text';

        if ($tag === 'h2') {
          $flush_member();
          if ($cur_group !== null) $ld_groups[] = $cur_group;
          $g_title = trim($node->textContent);
          $cur_group = array(
            'title' => $g_title,
            'lead_html' => '',
            'members' => array(),
          );
          continue;
        }

        if ($cur_group === null) {
          $ld_intro_html .= $dom->saveHTML($node);
          continue;
        }

        if ($tag === 'h3') {
          $flush_member();
          $split = amf_ld_split_name_role($node->textContent);
          $cur_member = array(
            'name' => $split['name'],
            'role' => $split['role'],
            'initials' => amf_ld_initials($split['name']),
            'image_src' => '',
            'expertise_lbl' => 'Expertise',
            'expertise' => '',
            'bio_html' => '',
          );
          continue;
        }

        if ($cur_member === null) {
          $cur_group['lead_html'] .= $dom->saveHTML($node);
          continue;
        }

        // Capture an optional <img> if an admin adds a portrait inside a member block
        if ($tag === 'img' && $cur_member['image_src'] === '') {
          $cur_member['image_src'] = (string)$node->getAttribute('src');
          continue;
        }
        if ($tag === 'p') {
          $imgs = $node->getElementsByTagName('img');
          if ($imgs->length > 0 && $cur_member['image_src'] === '' && trim($node->textContent) === '') {
            $cur_member['image_src'] = (string)$imgs->item(0)->getAttribute('src');
            continue;
          }

          // Detect "<strong>Expertise:</strong> ..." paragraph cleanly
          $first = null;
          foreach ($node->childNodes as $c) {
            if ($c->nodeType === XML_TEXT_NODE && trim(str_replace("\xC2\xA0", ' ', $c->textContent)) === '') continue;
            $first = $c;
            break;
          }
          if ($first && $first->nodeType === XML_ELEMENT_NODE && in_array(strtolower($first->nodeName), array('strong', 'b'), true)) {
            $lbl_raw = rtrim(trim($first->textContent), " \t\n\r\0\x0B:");
            if (strtolower($lbl_raw) === 'expertise' && $cur_member['expertise'] === '') {
              $rest = '';
              $past = false;
              foreach ($node->childNodes as $c) {
                if (!$past) { if ($c === $first) $past = true; continue; }
                $rest .= $dom->saveHTML($c);
              }
              $rest = preg_replace('/^\s*:\s*/', '', $rest);
              $cur_member['expertise_lbl'] = $lbl_raw;
              $cur_member['expertise'] = $rest;
              continue;
            }
          }
        }

        $cur_member['bio_html'] .= $dom->saveHTML($node);
      }

      $flush_member();
      if ($cur_group !== null) $ld_groups[] = $cur_group;
    }
  }
  libxml_clear_errors();
  libxml_use_internal_errors($prev_err);
}

$has_members = false;
foreach ($ld_groups as $g) {
  if (!empty($g['members'])) { $has_members = true; break; }
}
?>

<?php if (!$ld_parsed_ok || !$has_members): ?>
  <div class="amf-ab-prose-card">
    <?php echo $ld_decoded; ?>
  </div>
<?php else: ?>

  <?php if (trim(strip_tags($ld_intro_html, '<img>')) !== ''): ?>
    <section class="amf-ab-section" aria-label="Leadership overview">
      <div class="amf-ab-intro-card">
        <div class="amf-ab-intro-body"><?php echo $ld_intro_html; ?></div>
      </div>
    </section>
  <?php endif; ?>

  <?php foreach ($ld_groups as $g_idx => $group):
    if (empty($group['members']) && trim(strip_tags($group['lead_html'], '<img>')) === '') continue;
    $variant = amf_ld_group_variant($group['title'], $g_idx);
    $m_count = count($group['members']);
    $grid_cls = ($variant === 'executive' && $m_count <= 2) ? 'cols-2' : (($m_count === 2) ? 'cols-2' : 'cols-3');
    $sec_id = 'ld-group-' . ($g_idx + 1);
  ?>
    <section class="amf-ld-group is-<?php echo $variant; ?>" aria-labelledby="<?php echo $sec_id; ?>">
      <div class="amf-ld-group-head">
        <div class="amf-ld-group-bar" aria-hidden="true"></div>
        <h2 class="amf-ld-group-title" id="<?php echo $sec_id; ?>"><?php echo htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
        <span class="amf-ld-group-rule" aria-hidden="true"></span>
      </div>

      <?php if (trim(strip_tags($group['lead_html'], '<img>')) !== ''): ?>
        <div class="amf-ld-group-lead"><?php echo $group['lead_html']; ?></div>
      <?php endif; ?>

      <?php if (!empty($group['members'])): ?>
        <div class="amf-ld-grid <?php echo $grid_cls; ?>">
          <?php foreach ($group['members'] as $member):
            $ld_member = $member;
            $ld_member['variant'] = $variant;
            include(APPPATH . 'views/partials/cms_leadership_card.php');
          endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endforeach; ?>

<?php endif; ?>
