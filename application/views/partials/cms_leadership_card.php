<?php
/**
 * Reusable Executive Profile Card Partial
 * Strictly displays database-derived fields — never hardcodes names, roles,
 * expertise, or biographies. Uses initials monogram when no photo exists.
 *
 * Expects $ld_member array:
 *   name          (string)
 *   role          (string)
 *   initials      (string)
 *   image_src     (string, optional)
 *   expertise_lbl (string, optional)
 *   expertise     (string, HTML optional)
 *   bio_html      (string, HTML)
 *   variant       (string: 'executive' | 'board' | 'advisor')
 */
$m_variant   = !empty($ld_member['variant']) ? $ld_member['variant'] : 'board';
$m_name      = (string)($ld_member['name'] ?? '');
$m_role      = (string)($ld_member['role'] ?? '');
$m_initials  = (string)($ld_member['initials'] ?? 'AM');
$m_img       = (string)($ld_member['image_src'] ?? '');
$m_exp_lbl   = (string)($ld_member['expertise_lbl'] ?? 'Expertise');
$m_expertise = (string)($ld_member['expertise'] ?? '');
$m_bio_html  = (string)($ld_member['bio_html'] ?? '');
?>
<article class="amf-ld-card is-<?php echo htmlspecialchars($m_variant, ENT_QUOTES, 'UTF-8'); ?>">
  <div class="amf-ld-card-head">
    <?php if ($m_img !== ''): ?>
      <img src="<?php echo htmlspecialchars($m_img, ENT_QUOTES, 'UTF-8'); ?>"
           alt="<?php echo htmlspecialchars($m_name, ENT_QUOTES, 'UTF-8'); ?>"
           class="amf-ld-avatar-img">
    <?php else: ?>
      <span class="amf-ld-avatar" aria-hidden="true"><?php echo htmlspecialchars($m_initials, ENT_QUOTES, 'UTF-8'); ?></span>
    <?php endif; ?>
    <div class="amf-ld-identity">
      <h3 class="amf-ld-name"><?php echo htmlspecialchars($m_name, ENT_QUOTES, 'UTF-8'); ?></h3>
      <?php if ($m_role !== ''): ?>
        <p class="amf-ld-role"><?php echo htmlspecialchars($m_role, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
    </div>
  </div>

  <div class="amf-ld-card-body">
    <?php if (trim(strip_tags($m_expertise)) !== ''): ?>
      <div class="amf-ld-expertise">
        <span class="amf-ld-expertise-label"><?php echo htmlspecialchars($m_exp_lbl, ENT_QUOTES, 'UTF-8'); ?></span>
        <div class="amf-ld-expertise-text"><?php echo $m_expertise; ?></div>
      </div>
    <?php endif; ?>

    <?php if (trim(strip_tags($m_bio_html, '<img>')) !== ''): ?>
      <div class="amf-ld-bio">
        <?php echo $m_bio_html; ?>
      </div>
    <?php endif; ?>
  </div>
</article>
