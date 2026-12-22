<?php
/**
 * Seller Portal Master Layout — Header Shell
 *
 * Expected/optional variables before include:
 *   $sp_doc_title      (string): Browser <title> prefix
 *   $sp_page_title     (string): Main content H1 heading
 *   $sp_page_subtitle  (string): Main content subtitle
 *   $sp_active_nav     (string): Sidebar active item key
 *   $sp_breadcrumbs    (array):  Breadcrumb array
 *   $sp_header_actions (string): Optional right-side header action HTML
 *   $sp_extra_head     (string): Optional page-specific <style>/<link> markup
 */
$sp_full_title = !empty($sp_doc_title)
  ? htmlspecialchars($sp_doc_title, ENT_QUOTES, 'UTF-8') . ' — AcquiMerge®'
  : (!empty($sp_page_title) ? htmlspecialchars($sp_page_title, ENT_QUOTES, 'UTF-8') . ' — Seller Portal — AcquiMerge®' : 'Seller Portal — AcquiMerge®');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $sp_full_title; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-seller-portal.css'); ?>?v=1.7" />
  <?php if (!empty($sp_extra_head)) { echo $sp_extra_head; } ?>
</head>
<body class="amf-sp-body">
  <?php include(APPPATH . 'views/navbar.php'); ?>

  <div class="amf-sp-shell">
    <?php include(APPPATH . 'views/partials/seller_sidebar.php'); ?>

    <div class="amf-sp-main" id="amfSpMain">
      <?php include(APPPATH . 'views/partials/seller_page_header.php'); ?>

      <main class="amf-sp-content" id="amfSpContent">
