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
                <form id="changepasswordForm" method="POST" action="<?php echo base_url('welcome/changepassword'); ?>">
  <div class="container">
    <h2>Change Password</h2>
    <p>Please enter your new password below.</p>

    <?php if ($this->session->flashdata('error_message')): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($this->session->flashdata('error_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success_message')): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($this->session->flashdata('success_message'), ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="input-group">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="password" name="password" placeholder="New Password" required>
    </div>

    <div class="input-group">
      <i class="fa-solid fa-lock"></i>
      <input type="password" id="c_password" name="c_password" placeholder="Confirm Password" required>
    </div>

    <button type="submit" name="submit" class="btn">Change Password</button>

    <div class="login">
      Remembered your password? <a href="<?php echo base_url();?>login">Login</a>
    </div>
  </div>
</form>



</div>
  <script>
      function goHome() {
          window.location.href = "index";
        }
    </script>
</body>
</html>