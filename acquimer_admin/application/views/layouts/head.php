<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . ' | AcquiMerge Admin' : 'AcquiMerge Admin'; ?></title>

  <link rel="icon" href="<?php echo base_url('upload/Acuimerge_Logo_V3 (1).png'); ?>" type="image/png">
  <!-- Bootstrap 3.3.2 -->
  <link href="<?php echo base_url('home/assets/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet" type="text/css">
  <!-- FontAwesome 4.3.0 -->
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- DataTables Bootstrap -->
  <link href="<?php echo base_url('home/assets/plugins/datatables/dataTables.bootstrap.css'); ?>" rel="stylesheet" type="text/css">
  <!-- AcquiMerge Modern SaaS Theme -->
  <link href="<?php echo base_url('home/assets/css/acquimer-modern.css'); ?>" rel="stylesheet" type="text/css">
</head>
<body>
<div class="am-wrapper">
  <div class="am-sidebar-backdrop" id="amSidebarBackdrop"></div>
<?php $this->load->view('layouts/sidebar'); ?>
  <div class="am-main">
<?php $this->load->view('layouts/topbar'); ?>
    <main class="am-content">
      <div class="am-toast-container" id="amToastContainer"></div>
      <?php if ($this->session->flashdata('success')): ?>
        <div class="am-alert am-alert-success">
          <span><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8'); ?></span>
          <button type="button" class="close" data-dismiss="alert" onclick="this.parentElement.remove();" style="opacity:0.7;">&times;</button>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="am-alert am-alert-danger">
          <span><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?></span>
          <button type="button" class="close" data-dismiss="alert" onclick="this.parentElement.remove();" style="opacity:0.7;">&times;</button>
        </div>
      <?php endif; ?>
