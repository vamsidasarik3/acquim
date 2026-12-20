<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
 
</head>
<body>

  <div class="center-wrapper">     
  <button class="close-btn" onclick="goHome()" aria-label="Close">
  <a href="<?php echo base_url();?>index"><i class="fa-solid fa-xmark" ></i></a>
</button>
  <div class="forgot-password-container">
    <h2>Verify OTP</h2>
    <p>Enter the 6-digit OTP sent to your email address.</p>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error_message')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success_message')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
<form method="post" action="">
    <div class="forgot-input-group">
      <i class="fa-solid fa-envelope"></i>
      <input type="number"  name="otp" placeholder="Enter OTP" style="border-radius: 8px;">
    </div>

    <button type="submit" class="btn btn-primary">Verify OTP</button>
</form>
    <div class="login">
      Know your Password? <a href="<?php echo base_url();?>login">Login</a>
    </div>
  </div>
</div>
  <script>
      function goHome() {
          window.location.href = "index";
        }
    </script>
</body>
</html>