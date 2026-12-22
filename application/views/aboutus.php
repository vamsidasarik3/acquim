<?php
$cms_record = !empty($taxlist1[0]) ? $taxlist1[0] : array();
$cms_id = isset($cms_record['id']) ? (int)$cms_record['id'] : 0;
$cms_title = trim((string)($cms_record['name'] ?? 'About AcquiMerge'));
if ($cms_title === '') $cms_title = 'About AcquiMerge';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($cms_title, ENT_QUOTES, 'UTF-8'); ?> &mdash; AcquiMerge&reg;</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-content-pages.css'); ?>?v=1.1" />
</head>
<body class="amf-cms-body">
<?php include('navbar.php'); ?>

<section class="amf-cms-hero">
  <div class="container">
    <div class="amf-cms-hero-inner">
      <nav aria-label="Breadcrumb">
        <ol class="amf-cms-breadcrumb">
          <li><a href="<?php echo base_url('index'); ?>">Home</a></li>
          <li aria-current="page"><?php echo htmlspecialchars($cms_title, ENT_QUOTES, 'UTF-8'); ?></li>
        </ol>
      </nav>
      <div class="amf-cms-hero-accent" aria-hidden="true"></div>
      <h1 class="amf-cms-hero-title"><?php echo htmlspecialchars($cms_title, ENT_QUOTES, 'UTF-8'); ?></h1>
    </div>
  </div>
</section>

<main class="amf-cms-main">
  <?php if (!empty($taxlist1)): foreach ($taxlist1 as $getdata):
    $rec_id = isset($getdata['id']) ? (int)$getdata['id'] : 0;
    $ab_raw_html = (string)($getdata['note'] ?? '');
    $ab_page_title = trim((string)($getdata['name'] ?? ''));

    if ($rec_id === 4) {
      include(APPPATH . 'views/partials/cms_about_renderer.php');
    } elseif ($rec_id === 5) {
      include(APPPATH . 'views/partials/cms_leadership_renderer.php');
    } else {
      // Preserve any other tab_id=3 pages cleanly
      echo '<div class="about-container mx-auto">';
      echo html_entity_decode($ab_raw_html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
      echo '</div>';
    }
  endforeach; else: ?>
    <div class="amf-ab-prose-card text-center py-5">
      <i class="fa-solid fa-building fa-2x mb-3" style="color:#177E89;" aria-hidden="true"></i>
      <h2 class="mt-0">Content Unavailable</h2>
      <p class="text-muted mb-0">No page content found.</p>
    </div>
  <?php endif; ?>
</main>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
