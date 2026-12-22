<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($auth_title) ? htmlspecialchars($auth_title, ENT_QUOTES, 'UTF-8') . ' — AcquiMerge®' : 'AcquiMerge®'; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-theme.css'); ?>?v=3.0">
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-motion.css'); ?>?v=1.1">
  <script src="<?php echo base_url('home/assets/js/acquimer-motion.js'); ?>?v=1.1" defer></script>
</head>
<body class="amf-auth-body">
