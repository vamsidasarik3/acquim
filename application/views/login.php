<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">

</head>
 <div class="center-wrapper">
<body>
    <style>
        .alert {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
}
.alert-success {
    background-color: #d4edda;
    color: #155724;
}
.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}
.social-login {
  display: flex;
  gap: 10px;
}

.social-link {
  flex: 1;
  text-decoration: none;
}

.social-button {
  width: 100%;
  padding: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-weight: bold;
  background-color: #f1f1f1;
  border: 1px solid #ccc;
  border-radius: 5px;
  cursor: pointer;
  transition: all 0.3s ease;
}

/* Hover effects */
.social-button:hover {
  background-color: #e0e0e0;
  border-color: #999;
  transform: scale(1.02);
}

/* Optional color accents */
.google-btn:hover {
  background-color: #fff3f2;
  border-color: #db4437;
}

.linkedin-btn:hover {
  background-color: #eef6fa;
  border-color: #0077b5;
}

    </style>
      <button class="close-btn" onclick="goHome()" aria-label="Close">
  <a href="<?php echo base_url();?>index"><i class="fa-solid fa-xmark" ></i></a>
</button>
      <div class="login-container">
  <h2 style="text-align: center; margin-bottom: 20px;">Login</h2>

 <div class="social-login">
  <a href="<?= base_url('Welcome/google_login') ?>" class="social-link" aria-label="Continue with Google">
    <button type="button" class="social-button google-btn">
      <img src="https://img.icons8.com/color/16/google-logo.png" alt="Google logo" />
      Continue with Google
    </button>
  </a>

  <a href="<?= base_url('Welcome/linkedin_login') ?>" class="social-link" aria-label="Continue with LinkedIn">
    <button type="button" class="social-button linkedin-btn">
      <img src="https://img.icons8.com/color/16/linkedin.png" alt="LinkedIn logo" />
      Continue with LinkedIn
    </button>
  </a>
</div>


    <p style="text-align:center; color:gray;">Or</p>
    
   <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "<?php echo base_url(); ?>";
        }, 1000); // 3 seconds delay
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>


 <form role="form" enctype="multipart/form-data" method="post" action="">
    <div class="input-group">
        <span class="toggler-icon"><i class="fa-solid fa-id-card"></i></span>
        <input type="text" name="user_id" placeholder="Email or User ID" style="border-radius: 8px;" required>
    </div>

   <div class="input-group">
    <span class="toggler-icon"><i class="fa-solid fa-lock"></i></span>
    <input type="password" id="password" name="password" placeholder="Password" style="border-radius: 8px;" required>
    <span class="toggler-eye" id="togglePassword"><i class="fa-solid fa-eye-slash"></i></span>
</div>
    <div class="forgot">
        <a href="<?php echo base_url();?>forgotpassword">Forgot password?</a>
    </div>

    <button class="login-btn" type="submit">Login</button>
</form>

    <div class="bottom-text">
      Are you new to click? <a href="<?php echo base_url();?>signup">Sign Up</a>
    </div>
  </div>
</div>

</body>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");

togglePassword.addEventListener("click", function () {

    const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
    passwordInput.setAttribute("type", type);

   
    const icon = this.querySelector("i");
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
});
    </script>
</body>
</html>