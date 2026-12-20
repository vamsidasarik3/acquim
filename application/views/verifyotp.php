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
    body {
 
  justify-content: center;
  align-items: center;
    
  background: #f5f5f5; 
}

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
.input-group {
  position: relative;
  display: flex;
  align-items: center;
}

.toggler-icon {
  margin-right: 8px;
}

.input-group input {
  border-radius: 8px;
  padding-right: 35px;
}

#toggleEye {
  position: absolute;
  right: 50px;
  cursor: pointer;
  color: #666;
}
.login-container {
  display: inline-block;       
  padding: 20px;
  border: 1px solid #ddd;
  border-radius: 8px;
  background: #fff;
  height: auto;                
  width: 100%;
  max-width: 400px;            /* form ke liye ek limit set */
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  margin: 40px auto;           /* center horizontally */
}

    </style>
      <button class="close-btn" onclick="goHome()" aria-label="Close">
  <a href="<?php echo base_url();?>index"><i class="fa-solid fa-xmark" ></i></a>
</button>
      <div class="login-container">
  <h2 style="text-align: center; margin-bottom: 20px;">Verify Otp</h2>

 


    
    
   <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?php echo $this->session->flashdata('success'); ?>
    </div>
    <script>
        setTimeout(function () {
            window.location.href = "<?php echo base_url(); ?>login/";
        }, 1000); // 3 seconds delay
    </script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success',
    text: '<?php echo $this->session->flashdata('success'); ?>',
    showConfirmButton: false,
    timer: 5000
}).then(() => {
    window.location.href = "<?php echo base_url(); ?>login/"; // redirect after success
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?php echo $this->session->flashdata('error'); ?>',
    showConfirmButton: true
});
</script>
<?php endif; ?>


<form role="form" enctype="multipart/form-data" method="post" action="">
  <div class="input-group">
    <span class="toggler-icon">
      <i class="fa-solid fa-lock"></i>
    </span>
    
    <input type="password" id="otp" name="otp" placeholder="Enter OTP" required>

    <!-- Eye icon -->
    <span id="toggleEye">
      <i class="fa-solid fa-eye"></i>
    </span>
  </div>

<div style="margin-top: 10px; font-weight: bold;">
    OTP expires in: <span id="timer" style="color: red;">05:00</span>
  </div>
  
  <button class="login-btn" type="submit">Verify OTP</button>


  
</form>

<script>
// 🕒 Timer setup (5 minutes = 300 seconds)
let timeLeft = 300; // seconds
const timerDisplay = document.getElementById("timer");
const verifyBtn = document.getElementById("verifyBtn");
const resendBtn = document.getElementById("resendBtn");

// Countdown function
const countdown = setInterval(() => {
  let minutes = Math.floor(timeLeft / 60);
  let seconds = timeLeft % 60;

  // Format time as mm:ss
  timerDisplay.textContent = 
    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

  if (timeLeft <= 0) {
    clearInterval(countdown);
    timerDisplay.textContent = "Expired";
    verifyBtn.disabled = true;
    verifyBtn.style.background = "#ccc";
    resendBtn.style.display = "inline-block"; // Show Resend button
  }

  timeLeft--;
}, 1000);

// 👁 Toggle Eye (Show/Hide Password)
document.getElementById("toggleEye").addEventListener("click", function() {
  const otpField = document.getElementById("otp");
  const icon = this.querySelector("i");
  
  if (otpField.type === "password") {
    otpField.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    otpField.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
});

// 🔁 Resend OTP button handler
resendBtn.addEventListener("click", function() {
  alert("OTP resent successfully!");
  timeLeft = 300; // reset timer
  verifyBtn.disabled = false;
  verifyBtn.style.background = "";
  resendBtn.style.display = "none";
  countdownRestart();
});

function countdownRestart() {
  let timer = setInterval(() => {
    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;
    timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    if (timeLeft <= 0) {
      clearInterval(timer);
      timerDisplay.textContent = "Expired";
      verifyBtn.disabled = true;
      verifyBtn.style.background = "#ccc";
      resendBtn.style.display = "inline-block";
    }
    timeLeft--;
  }, 1000);
}
</script>

  </div>
</div>

</body>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById("togglePassword");
const passwordInput = document.getElementById("password");

togglePassword.addEventListener("click", function () {

    const type = passwordInput.getAttribute("type") === "otp" ? "text" : "otp";
    passwordInput.setAttribute("type", type);

   
    const icon = this.querySelector("i");
    icon.classList.toggle("fa-eye");
    icon.classList.toggle("fa-eye-slash");
});
    </script>
    <script>
  const otpInput = document.getElementById("otp");
  const toggleEye = document.getElementById("toggleEye");
  let isHidden = true;

  toggleEye.addEventListener("click", () => {
    if (isHidden) {
      otpInput.type = "text"; // Show OTP
      toggleEye.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
    } else {
      otpInput.type = "password"; // Hide OTP
      toggleEye.innerHTML = '<i class="fa-solid fa-eye"></i>';
    }
    isHidden = !isHidden;
  });
</script>
</body>
</html>