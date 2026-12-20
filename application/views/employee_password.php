<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acquimerge</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css" />

 <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .acquire-container {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 400px;
    }

    .acquire-container h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333333;
      font-size: 24px;
    }

    .acquire-container label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #444;
    }

    .acquire-container input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .acquire-container input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #F4C130; /* Acquimerge yellow */
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .acquire-container input[type="submit"]:hover {
      background-color: #e2b020;
    }

    .branding {
      text-align: center;
      margin-bottom: 20px;
      color: #666;
      font-size: 14px;
    }

    @media (max-width: 480px) {
      .acquire-container {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

  <div class="acquire-container">
    <h2>Create Your Password</h2>
    
    <div class="branding">Acquimerge Secure Access</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>


    <form method="post" action="<?php echo base_url('Welcome/save_employee_password'); ?>">

      <input type="hidden" name="token" value="your-token-goes-here">
 <label for="Email">Enter Your Email</label>
      <input type="email" id="email" name="email" placeholder="Enter new email" class="form-control" required>
      <label for="password">New Password</label>
      <input type="password" id="password" name="password" placeholder="Enter new password" required>

      <label for="confirm_password">Confirm Password</label>
      <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>

      <input type="submit" value="Set Password">
    </form>
  </div>

</body>
</html>
