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
  <a href="index.html"><i class="fa-solid fa-xmark" ></i></a>
</button>
  <div class="forgot-password-container">
    <h2>Forgot Password</h2>
    <p>We will send you a password reset link via email.</p>

    <div class="forgot-input-group">
      <i class="fa-solid fa-envelope"></i>
      <input type="email" placeholder="Please enter your email" style="border-radius: 8px;">
    </div>

     <a href="enterotp.html"><button class="btn">Send OTP</button></a> 

    <div class="login" >
      Know your Password? <a href="login.html">Login</a>
    </div>
  </div>
</div>
  <script>
      function goHome() {
          window.location.href = "index.html";
        }
    </script>
</body>
</html>