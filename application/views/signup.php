<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">



  <style>
.social-login {
  display: flex;
  gap: 10px;
  margin-bottom: 15px;
}

.social-button {
  flex: 1;
  width: 100%;
  padding: 10px 15px;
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

.google-btn:hover {
  background-color: #fff3f2;
  border-color: #db4437;
}

.linkedin-btn:hover {
  background-color: #eef6fa;
  border-color: #0077b5;
}

  </style>

</head>
<body>
<div class="center-wrapper">
      <button class="close-btn" onclick="goHome()" aria-label="Close">
      <a href="<?php echo base_url();?>index"><i class="fa-solid fa-xmark" ></i></a>
</button>
      <div class="login-container" style="height: 750px;">
   <h2 style="text-align:center; ; margin-bottom: 20px;">Sign Up</h2>

   <div class="social-login">
  <a href="<?php echo base_url('Welcome/google_login?intent=signup'); ?>" style="flex:1;text-decoration:none;" aria-label="Sign up with Google">
    <button type="button" class="social-button google-btn">
      <img src="https://img.icons8.com/color/16/google-logo.png" alt="Google logo" />
      Sign up with Google
    </button>
  </a>

  <a href="<?php echo base_url('Welcome/linkedin_login?intent=signup'); ?>" style="flex:1;text-decoration:none;" aria-label="Sign up with LinkedIn">
    <button type="button" class="social-button linkedin-btn">
      <img src="https://img.icons8.com/color/16/linkedin.png" alt="LinkedIn logo" />
      Sign up with LinkedIn
    </button>
  </a>
</div>

<?php if (!empty($oauth_profile)): ?>
  <div class="alert alert-info" style="font-size:13px;">
    Name and email were prefilled from <strong><?php echo htmlspecialchars(ucfirst($oauth_profile['provider']), ENT_QUOTES, 'UTF-8'); ?></strong>. Please complete your mobile number, User ID, role, and password to finish signing up.
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

 <form role="form" enctype="multipart/form-data" method="post" action="">
    <p style="text-align:center; color:gray;">Or</p>
     <div class="input-group">
        <span class="toggler-icon"><i class="fa-solid fa-user"></i></span>
      <input type="text" 
       placeholder="Full Name"  
       value="<?php echo htmlspecialchars(!empty($oauth_profile['full_name']) ? $oauth_profile['full_name'] : (!empty($tax_data['full_name']) ? $tax_data['full_name'] : ''), ENT_QUOTES, 'UTF-8'); ?>" 
       name="full_name" 
       style="border-radius: 8px;" 
       pattern="[A-Za-z\s]+" 
       title="Only letters and spaces are allowed"
       oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')" required>

    </div>
    <div class="input-group" >
        <span class="toggler-icon"><i class="fa-solid fa-envelope"></i></span>
    <input type="email" value="<?php echo htmlspecialchars(!empty($oauth_profile['email']) ? $oauth_profile['email'] : (!empty($tax_data['email']) ? $tax_data['email'] : ''), ENT_QUOTES, 'UTF-8'); ?>" name="email" placeholder="Email" style="border-radius: 8px;" <?php echo !empty($oauth_profile['email']) ? 'readonly' : ''; ?> required>
    </div>
    <div class="input-group">
  <span class="toggler-icon">
    <i class="fa-solid fa-phone"></i>
  </span>
  <input 
    type="number" 
    name="mobile_no" 
    placeholder="Mobile Number" 
    value="<?php echo !empty($tax_data['mobile_no']) ? $tax_data['mobile_no'] : ''; ?>" 
    style="border-radius: 8px;" 
    required 
    id="mobile_no" 
    oninput="limitDigits(this)">
</div>
    <div class="input-group" >
        <span class="toggler-icon"><i class="fa-solid fa-id-card"></i></span>
    <input type="text" value="<?php echo !empty($tax_data['user_id']) ? $tax_data['user_id'] : ''; ?>" name="user_id" placeholder="User Id" style="border-radius: 8px;" required>
    </div>

   <div class="input-group" style="margin-bottom: 10px;">
  <span class="toggler-icon"><i class="fa-solid fa-lock"></i></span>
  <input type="password" 
         value="<?php echo !empty($tax_data['password']) ? $tax_data['password'] : ''; ?>" 
         name="password" 
         pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
         placeholder="Password" 
         style="border-radius: 8px;">
  <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
</div>
<small style="color: #888; font-size: 12px;">
  Password must contain at least <b>one uppercase letter</b>, <b>one lowercase letter</b>, <b>one number</b>, and be at least <b>8 characters long</b>.
</small>

<div class="input-group" style="margin-top: 15px; margin-bottom: 10px;">
  <span class="toggler-icon"><i class="fa-solid fa-lock"></i></span>
  <input type="password" 
         value="<?php echo !empty($tax_data['c_password']) ? $tax_data['c_password'] : ''; ?>" 
         name="c_password" 
         pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
         placeholder="Confirm Password" 
         style="border-radius: 8px;">
  <span class="toggler-eye"><i class="fa-solid fa-eye-slash"></i></span>
</div>
<small style="color: #888; font-size: 12px;">
  Please re-enter the same password to confirm.
</small>

<script>
document.querySelector('form').addEventListener('submit', function(e) {
  const pass = document.querySelector('input[name="password"]').value;
  const cpass = document.querySelector('input[name="c_password"]').value;
  if (pass !== cpass) {
    e.preventDefault();
    alert('Password and Confirm Password must match!');
  }
});
</script>

     <div class="input-group" >
      <select class="user-role-select" value="<?php echo !empty($tax_data['type']) ? $tax_data['type'] : ''; ?>" name="type" required>
       <option value="" disabled selected>Select Role</option>
        <option value="buyer">Sign Up as Buyer</option>
       <option value="seller">Sign Up as Seller</option>
      </select>
    </div>


    <div class="bottom-text">
     By registering, you agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy policy</a>.
    </div>
<input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button class="login-btn" type="submit" name="submit">Sign Up</button>
</form>
   
      <div class="bottom-text">
        Already have an account? <a href="<?php echo base_url();?>login">Login</a>
      </div>
</div>
</div>
</body>
<script>
function limitDigits(input) {
  // Remove any non-numeric characters
  input.value = input.value.replace(/[^0-9]/g, '');

  // Limit to 10 digits
  if (input.value.length > 10) {
    input.value = input.value.slice(0, 10);
  }
}
</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>document.querySelectorAll(".input-group .toggler-eye").forEach(eye => {
  eye.addEventListener("click", function () {

    const input = this.parentElement.querySelector("input");

 
    const type = input.type === "password" ? "text" : "password";
    input.type = type;


    const icon = this.querySelector("i");
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
  });
});
</script>
</body>
</html>