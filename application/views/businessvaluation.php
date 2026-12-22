<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Business Valuation — AcquiMerge®</title>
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
<!-- Business Valuation Section -->
    <section class="py-5">
      <div class="container">
        <div class="text-center">
          <h2 class="section-title">Business Valuation</h2>
          <p class="subtext">Accurate, market-based business valuation services for informed decision-making and negotiations.</p>
        </div>
        <div class="card-custom">
          <div class="icon-circle"><i class="fas fa-chart-line"></i></div>
          <h4>Business Valuation Services</h4>
          <p>Our expert team delivers precise, market-based valuations to empower your decision-making and strengthen negotiation outcomes, ensuring maximum value for your business.</p>
        </div>
        <div class="card-custom">
          <h4>Why Choose Our Business Valuation?</h4>
          <p>We provide detailed and reliable valuation services tailored to your business needs, supporting strategic planning and transactions.</p>
          <ul class="list-unstyled">
            <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Market Analysis: Evaluating current market trends to ensure accurate valuations.</li>
            <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Financial Assessment: Analyzing financial statements and performance metrics.</li>
            <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Industry Benchmarking: Comparing your business to industry standards.</li>
            <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Customized Reports: Delivering tailored valuation reports for negotiations.</li>
            <li><i class="fas fa-check-circle" style="color: #151534; margin-right: 10px;"></i> Expert Testimony: Supporting valuations with expert insights if required.</li>
          </ul>
        </div>
        <div class="card-custom">
          <h4>Our Approach</h4>
          <p>Our methodical approach combines advanced financial modeling, industry expertise, and market insights to provide valuations you can trust. We collaborate closely with you to align with your goals and deliver actionable results.</p>
          <a href="#contact" class="btn btn-custom mt-3">Get in Touch</a>
        </div>
      </div>
    </section>
  <?php include('footer.php'); ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
