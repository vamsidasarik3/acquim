<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Acquimerge | Admin Login</title>

  <!-- Favicon -->
  <link rel="icon" href="<?php echo base_url();?>home/assets/images/favicon.ico" type="image/x-icon">

  <!-- Bootstrap & AdminLTE -->
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">

<style>
  body {
    background: #f5f6fa;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  }

  .auth-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
  }

  .login-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.08);
    max-width: 420px;
    width: 100%;
    padding: 30px;
  }

  .login-header {
    text-align: center;
    margin-bottom: 20px;
  }

  .login-header img {
    width: 70px;
    margin-bottom: 10px;
  }

  .login-header h3 {
    margin: 0;
    font-weight: 600;
    color: #2c3e50;
  }

  .login-header p {
    color: #666;
    font-size: 14px;
  }

  .form-group {
    margin-bottom: 20px;
    text-align: left;
    position: relative;
  }

  .form-group label {
    font-weight: 500;
    color: #444;
    display: block;
    margin-bottom: 6px;
  }

 .form-control {
  border-radius: 8px;
  border: 1px solid #ccc;
  padding: 8px 12px;   
  width: 100%;
  background: #fff !important;
  font-size: 14px;     
  transition: all 0.3s ease;
  height: 40px;        
  box-sizing: border-box;
}

.form-control:focus {
  border-color: #fbc531;
  box-shadow: 0 0 0 0.15rem rgba(251, 197, 49, 0.25);
  outline: none;
}


  /* Eye icon inside password box */
  .toggle-password {
    position: absolute;
    right: 12px;
    top: 37px;
    cursor: pointer;
    font-size: 16px;
    color: #666;
  }

  .btn-primary {
  background: #007bff;   
  border: none;
  color: #fff;          
  font-weight: 600;
  border-radius: 8px;
  padding: 10px 16px;
  width: 100%;
  font-size: 15px;
  transition: 0.3s;
}

.btn-primary:hover {
  background: #0056b3;   
  color: #fff;
}

  
  .toggle-password:hover {
    color: #000;
  }

  .alert {
    border-radius: 8px;
    font-size: 14px;
  }


/* Tablet screens */
@media (max-width: 768px) {
  .login-card {
    max-width: 90%;
    padding: 20px;
  }

  .login-header img {
    width: 60px;
  }

  .login-header h3 {
    font-size: 20px;
  }

  .form-control {
    font-size: 13px;
    height: 38px;
  }

  .btn-primary {
    font-size: 14px;
    padding: 9px 14px;
  }

  .toggle-password {
    font-size: 15px;
    top: 34px;
  }
}

/* Mobile screens */
@media (max-width: 480px) {
  .login-card {
    max-width: 95%;
    padding: 18px;
  }

  .login-header img {
    width: 55px;
  }

  .login-header h3 {
    font-size: 18px;
  }

  .login-header p {
    font-size: 13px;
  }

  .form-control {
    font-size: 12px;
    height: 36px;
    padding: 6px 10px;
  }

  .btn-primary {
    font-size: 13px;
    padding: 8px 12px;
  }

  .toggle-password {
    font-size: 14px;
    right: 10px;
    top: 32px;
  }
}

</style>

<script>
  function togglePassword() {
    const password = document.getElementById("password");
    password.type = password.type === "password" ? "text" : "password";
  }
</script>


</head>

<body>
  <div class="auth-wrapper">
    <div class="login-card">
      <div class="login-header">
        <img src="<?php echo base_url();?>/upload/Acuimerge_Logo_V3%20(1).png
 " alt="Acquimerge Logo">
        <h3>Acquimerge Admin</h3>
        <p>Login to continue</p>
      </div>

      <!-- Alerts -->
      <?php if(isset($error) && !empty($error)){ ?>
        <div class="alert alert-danger text-center">
          <strong><?php echo $error; ?></strong>
        </div>
      <?php } ?>

      <?php if(isset($success) && !empty($success)){ 
        echo '<div class="alert alert-success alert-dismissible text-center">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"><i class="fa fa-close"></i></button>
                <h5>'.$success.'</h5>
              </div>';
        echo '<meta http-equiv="refresh" content="2;url='.base_url('userlist').'">';
      } ?>

      <!-- Login Form -->
      <form method="post">
        <div class="form-group position-relative mb-3">
          <label for="Email">Email address</label>
          <input type="text" class="form-control" name="email" placeholder="Enter your email"
            value="<?php echo (!empty($customer_data['email']) ? $customer_data['email'] : "" )?>" required>
        </div>

        <div class="form-group position-relative mb-4">
          <label for="Password">Password</label>
          <input type="password" id="password" name="password" class="form-control"
            placeholder="Enter password"
            value="<?php echo (!empty($customer_data['password']) ? $customer_data['password'] : "" )?>" required>
          <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit" name="login" value="Login" class="btn btn-block btn-primary">Login</button>
      </form>
    </div>
  </div>

  <!-- Scripts -->
  <script src="<?php echo base_url();?>home/assets/js/vendor-all.min.js"></script>
  <script src="<?php echo base_url();?>home/assets/js/plugins/bootstrap.min.js"></script>
  <script src="<?= base_url('assets/adminlte/js/adminlte.min.js'); ?>"></script>

  <script>
    function togglePassword() {
      const password = document.getElementById("password");
      password.type = password.type === "password" ? "text" : "password";
    }
  </script>
</body>

</html>
