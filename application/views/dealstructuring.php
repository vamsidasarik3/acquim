<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Deal Structuring — AcquiMerge®</title>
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
        background-color: #f9f9f9;
        color: #333;
        padding-top: 80px;
      }
     
      .section-title {
        font-size: 2.5rem;
        color: #000;
        font-weight: 600;
        margin-bottom: 20px;
      }
      .subtext {
        color: #666;
        font-size: 1.1rem;
        margin-bottom: 40px;
      }
      .card-custom {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        padding: 30px;
        margin-bottom: 30px;
        transition: transform 0.3s ease;
      }
      .card-custom:hover {
        transform: translateY(-5px);
      }
      .icon-circle {
        font-size: 48px;
        color: #151534;
        background-color: #fff3cd;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
      }
      .btn-custom {
        background-color: #ffd700;
        color: #000;
        font-weight: 600;
        padding: 10px 30px;
        border: none;
        border-radius: 5px;
        transition: background-color 0.3s ease;
      }
      .btn-custom:hover {
        background-color: #e6c200;
      }
      
    </style>
  </head>
  <body>

<!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
<section class="py-5">
  <div class="container">
    <div class="text-center">
      <h2 class="section-title">Deal Structuring</h2>
      <p class="subtext">Design optimal transaction structures tailored to financial, tax, and legal considerations.</p>
    </div>
    <div class="card-custom">
      <div class="icon-circle"><i class="fas fa-building"></i></div>
      <h4>Deal Structuring Services</h4>
      <p>Our expert team designs customized transaction structures, optimizing financial, tax, and legal outcomes to ensure a successful and efficient deal process.</p>
    </div>
    <div class="card-custom">
      <h4>Why Choose Our Deal Structuring?</h4>
      <p>We create tailored structures to maximize value and minimize risks, aligning with your strategic and regulatory needs.</p>
      <ul class="list-unstyled">
        <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Financial Optimization: Enhancing deal profitability and cash flow.</li>
        <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Tax Efficiency: Structuring to reduce tax liabilities.</li>
        <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Legal Compliance: Ensuring adherence to regulatory frameworks.</li>
        <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Risk Mitigation: Addressing potential legal and financial risks.</li>
        <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Negotiation Support: Aligning structures with stakeholder interests.</li>
      </ul>
    </div>
    <div class="card-custom">
      <h4>Our Approach</h4>
      <p>Our strategic approach integrates financial expertise, tax planning, and legal insights to craft deal structures that drive value and ensure compliance. We work closely with you to meet your unique objectives.</p>
      <a href="#contact" class="btn btn-custom mt-3">Get in Touch</a>
    </div>
  </div>
</section>
  <?php include('footer.php'); ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
