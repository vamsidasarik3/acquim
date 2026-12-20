<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Broker Panel | Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="<?php echo base_url();?>home/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f5f6fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .login-card {
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      width: 100%;
      max-width: 420px;
      padding: 30px;
      text-align: center;
    }

    .login-card img {
      width: 80px;
      margin-bottom: 15px;
    }

    .login-card h3 {
      margin: 0;
      font-weight: 600;
      color: #2c3e50;
    }

    .login-card p {
      color: #666;
      margin-bottom: 20px;
      font-size: 14px;
    }

    .form-group {
      text-align: left;
      margin-bottom: 18px;
      position: relative;
    }

    .form-group label {
      font-weight: 500;
      color: #444;
      margin-bottom: 6px;
      display: block;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ccc;
      padding: 10px 12px;
      width: 100%;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #1d72e7;
      box-shadow: 0 0 0 0.15rem rgba(29,114,231,0.25);
      outline: none;
    }

    /* Eye icon */
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 37px;
      cursor: pointer;
      font-size: 16px;
      color: #666;
    }

    .btn-primary {
      background: #1d72e7;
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
      background: #155ab6;
    }

    .options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin: 15px 0;
      font-size: 13px;
    }

    .options a {
      color: #1d72e7;
      text-decoration: none;
    }

    .options a:hover {
      text-decoration: underline;
    }

    .alert {
      border-radius: 8px;
      font-size: 14px;
      padding: 10px;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
     <img src="<?php echo base_url();?>/upload/Acuimerge_Logo_V3%20(1).png
 " alt="Acquimerge Logo">
      <h3>Broker Panel</h3>
      <p>Login to continue</p>

      <!-- Error / Success messages -->
      <?php if(isset($error) && !empty($error)){ ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php } ?>
      <?php if(isset($success) && !empty($success)){ ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php } ?>

      <form method="post">
        <div class="form-group">
          <label>Email address</label>
          <input type="email" class="form-control" name="email" placeholder="Enter email"
                 value="<?php echo (!empty($customer_data['email']) ? $customer_data['email'] : "" )?>" required>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter password"
                 value="<?php echo (!empty($customer_data['password']) ? $customer_data['password'] : "" )?>" required>
          <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>
        </div>

        <div class="options">
          <label><input type="checkbox" name="remember"> Remember Me</label>
          <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" name="login" value="Login" class="btn btn-primary">Login</button>

        <div style="margin-top: 15px;">
          <a href="register.html">Register a new membership</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    function togglePassword() {
      const pass = document.getElementById("password");
      const icon = document.querySelector(".toggle-password");
      if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        pass.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>
</body>
</html>
