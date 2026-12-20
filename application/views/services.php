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
        background-color: #f9f9f9;
        color: #333;
        padding-top: 80px;
      }
    .container-1001 {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
      }
      .logo-1002 {
        height: 40px;
        margin-right: 10px;
      }
      .section-title {
        font-size: 2.5rem;
        color: #000;
        font-weight: 600;
      }
      .service-icon {
        font-size: 36px;
        color:#151534;
        background-color: #fff3cd;
        border-radius: 50%;
        padding: 20px;
        margin-bottom: 15px;
      }
      .service-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease-in-out;
        height: 100%;
      }
      .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      }
     
    </style>
  </head>
  <body>

<!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->

    <!-- Services Section -->
    <section class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="section-title">Our Services</h2>
          <p class="text-muted">Expert solutions for mergers, acquisitions, and strategic growth</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-handshake"></i></div>
              <h5 class="fw-bold">M&A Advisory</h5>
              <p>End-to-end guidance for mergers and acquisitions, from sourcing to successful deal closure.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-briefcase"></i></div>
              <h5 class="fw-bold">Business Valuation</h5>
              <p>Accurate, market-based business valuation services for informed decision-making and negotiations.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-chart-line"></i></div>
              <h5 class="fw-bold">Growth Strategy</h5>
              <p>Customized strategies to accelerate your company’s growth, scale operations, and expand market reach.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-user-tie"></i></div>
              <h5 class="fw-bold">Investor Relations</h5>
              <p>Connect with the right investors and communicate your value effectively to secure funding or support.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-building"></i></div>
              <h5 class="fw-bold">Deal Structuring</h5>
              <p>Design optimal transaction structures tailored to financial, tax, and legal considerations.</p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="service-card text-center">
              <div class="service-icon"><i class="fas fa-users-cog"></i></div>
              <h5 class="fw-bold">Post-Merger Integration</h5>
              <p>Ensure smooth transition and value realization after the deal through strategic integration support.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

  <?php include('footer.php'); ?>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
