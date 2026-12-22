<?php
$sp_doc_title = 'Documents & Verification — Seller Portal';
$sp_page_title = 'Documents & Verification';
$sp_page_subtitle = 'Upload, manage and track your business verification documents.';
$sp_active_nav = 'documents';
$sp_breadcrumbs = array(
  array('label' => 'Seller Portal', 'url' => base_url('sellerpanel')),
  array('label' => 'Documents', 'url' => null),
);
$sp_header_actions = '<a href="' . base_url('sellerpanel') . '" class="btn-sp-outline"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>';
include(APPPATH . 'views/layouts/seller_head.php');

$sp_doc_show_view_btn = false;
include(APPPATH . 'views/partials/seller_documents_section.php');

include(APPPATH . 'views/layouts/seller_footer.php');
?>
