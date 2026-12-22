<?php
/**
 * Reusable Seller Portal Page Header & Breadcrumb Component
 *
 * Optional variables before include:
 *   $sp_page_title    (string): Heading shown in header
 *   $sp_page_subtitle (string): Supporting one-line description
 *   $sp_breadcrumbs   (array):  List of ['label' => string, 'url' => string|null]
 *   $sp_header_actions (string): Raw HTML for right-side action buttons
 */
$sp_title_text = isset($sp_page_title) && $sp_page_title !== '' ? $sp_page_title : 'Dashboard';
$sp_subtitle_text = isset($sp_page_subtitle) ? $sp_page_subtitle : '';
$sp_crumbs = (isset($sp_breadcrumbs) && is_array($sp_breadcrumbs) && !empty($sp_breadcrumbs))
  ? $sp_breadcrumbs
  : array(
      array('label' => 'Seller Portal', 'url' => base_url('sellerpanel')),
      array('label' => $sp_title_text, 'url' => null),
    );
?>
<header class="amf-sp-page-header">
  <div class="amf-sp-page-header-inner">
    <div class="amf-sp-header-left">
      <button type="button"
              class="amf-sp-mobile-toggle"
              id="amfSpMobileToggle"
              aria-label="Open Seller Portal navigation"
              aria-controls="amfSpSidebar"
              aria-expanded="false">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
      <div class="amf-sp-heading-group">
        <nav aria-label="Breadcrumb">
          <ol class="amf-sp-breadcrumb" id="spBreadcrumb" data-home-url="<?php echo base_url('sellerpanel'); ?>">
            <?php
            $crumb_count = count($sp_crumbs);
            foreach ($sp_crumbs as $idx => $crumb):
              $is_last = ($idx === $crumb_count - 1);
            ?>
              <li class="<?php echo $is_last ? 'is-current' : ''; ?>" <?php echo $is_last ? 'aria-current="page"' : ''; ?>>
                <?php if (!$is_last && !empty($crumb['url'])): ?>
                  <a href="<?php echo $crumb['url']; ?>"><?php echo htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                <?php else: ?>
                  <?php echo htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8'); ?>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ol>
        </nav>
        <h1 class="amf-sp-page-title" id="spPageTitle"><?php echo htmlspecialchars($sp_title_text, ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ($sp_subtitle_text !== ''): ?>
          <p class="amf-sp-page-subtitle" id="spPageSubtitle"><?php echo htmlspecialchars($sp_subtitle_text, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php else: ?>
          <p class="amf-sp-page-subtitle" id="spPageSubtitle"></p>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($sp_header_actions)): ?>
      <div class="amf-sp-header-actions" id="spHeaderActions">
        <?php echo $sp_header_actions; ?>
      </div>
    <?php endif; ?>
  </div>
</header>
