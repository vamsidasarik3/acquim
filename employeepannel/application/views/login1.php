<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acquimerge Employee Login</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f5f6fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .login-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      padding: 30px;
      text-align: center;
    }
    .login-card img {
      width: 80px;
      margin-bottom: 15px;
    }
    .login-card h2 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
      color: #2c3e50;
    }
    .login-card p {
      color: #666;
      font-size: 14px;
      margin-bottom: 20px;
    }
    .form-group {
      text-align: left;
      margin-bottom: 18px;
      position: relative;
    }
    .form-group label {
      font-weight: 500;
      color: #333;
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
    }
    .form-control {
      width: 100%;
      padding: 10px 38px 10px 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      background: #f9fbff;
      box-sizing: border-box;
    }
    .form-control:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
      outline: none;
    }
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 35px;
      cursor: pointer;
      font-size: 16px;
      color: #666;
    }
    .login-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 14px;
      margin: 10px 0 20px;
    }
    .login-options label {
      display: flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      color: #333;
    }
    .login-options a {
      color: #007bff;
      text-decoration: none;
    }
    .login-options a:hover {
      text-decoration: underline;
    }
    .btn-primary {
      width: 100%;
      background: #007bff;
      border: none;
      color: #fff;
      padding: 12px;
      border-radius: 6px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <img src="<?php echo base_url();?>/upload/Acuimerge_Logo_V3%20(1).png
 " alt="Acquimerge Logo">
    <h2>Acquimerge Employee</h2>
    <p>Login to access Employee Panel</p>

    <form method="post">
      <div class="form-group">
        <label for="email">Employee Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="employee@demo.com" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
        <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>
      </div>

      <div class="login-options">
        <label>
          <input type="checkbox" name="remember"> Remember Me
        </label>
        <a href="#">Forgot Password?</a>
      </div>

      <button type="submit" class="btn-primary">Login</button>
    </form>
  </div>

  <script>
    function togglePassword() {
      const password = document.getElementById("password");
      const icon = document.querySelector(".toggle-password");
      if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        password.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }
  </script>

</body>
</html>
