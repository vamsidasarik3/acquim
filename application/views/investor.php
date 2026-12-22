<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Stressed Assets & Investors — AcquiMerge®</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css"/>


</head>
<style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      color: #333;
      padding-top: 80px;
    }

    .section-title {
      font-size: 2.4rem;
      font-weight: 700;
      color: #1a3a6c;
    }

    .highlight-yellow {
      color: #ffc107;
    }

    .info-section {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .info-section h4 {
      color: #2c5282;
      margin-bottom: 15px;
    }

    .icon-bullet {
      margin-right: 8px;
      color: #ffc107;
    }

    .call-box {
      background-color: #fff3cd;
      padding: 20px;
      border-left: 6px solid #ffc107;
      border-radius: 8px;
    }

    label {
      font-weight: 500;
    }
    .btn-yellow {
    background-color: #ffc107;
    color: #212529;
    border: none;
  }

  .btn-yellow:hover {
    background-color: #e0a800;
    color: #fff;
  }

  
  </style>
</head>
<body>

 <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->

<div class="container py-5">
  <!-- Section Heading -->
  <div class="text-center mb-5">
    <h2 class="section-title">AcquiMerge – <span class="highlight-yellow">Investor Brief</span></h2>
    <p class="text-muted">Strategic Investment Opportunities Across Multiple Sectors</p>
  </div>

  <!-- Why Invest -->
  <div class="info-section mb-4">
    <h4><i class="fas fa-hand-holding-usd icon-yellow me-2"></i>Why Invest with AcquiMerge?</h4>
    <ul>
      <li><strong>Curated Opportunities:</strong> Vetted M&A and real estate deals</li>
      <li><strong>Deal Transparency:</strong> Verified data, executive summaries</li>
      <li><strong>Confidentiality:</strong> NDA-protected data rooms</li>
      <li><strong>Sector Diversity:</strong> From manufacturing to SaaS</li>
      <li><strong>Guided Support:</strong> Advisory-led investment closures</li>
    </ul>
  </div>

  <!-- Investor Benefits -->
  <div class="info-section mb-4">
    <h4><i class="fas fa-chart-line icon-yellow me-2"></i>Investor Benefits</h4>
    <ul>
      <li><i class="fas fa-search-dollar icon-yellow me-2"></i>Access to pre-screened deal flow</li>
      <li><i class="far fa-building icon-yellow me-2"></i>Financial models & summaries</li>
      <li><i class="fas fa-handshake icon-yellow me-2"></i>Co-investment & syndication options</li>
      <li><i class="fas fa-th-large icon-yellow me-2"></i>Sectoral diversification</li>
      <li><i class="fas fa-user-secret icon-yellow me-2"></i>Discreet deal discovery</li>
    </ul>
  </div>

  <!-- Sector Focus -->
  <div class="info-section mb-4">
    <h4><i class="fas fa-industry icon-yellow me-2"></i>Sectors We Focus On</h4>
    <ul>
      <li><i class="fas fa-industry icon-yellow me-2"></i>Manufacturing & Industrial Units</li>
      <li><i class="fas fa-hotel icon-yellow me-2"></i>Hospitality & Hotels</li>
      <li><i class="fas fa-hospital icon-yellow me-2"></i>Hospitals & Healthcare</li>
      <li><i class="fas fa-building icon-yellow me-2"></i>Commercial Properties & Retail Chains</li>
      <li><i class="fas fa-warehouse icon-yellow me-2"></i>Warehousing & Logistics</li>
      <li><i class="fas fa-laptop-code icon-yellow me-2"></i>Technology, SaaS & Business Services</li>
    </ul>
  </div>

  <!-- Investor Interest Form -->
  <div class="info-section mt-5">
    <h4><i class="fas fa-envelope icon-yellow me-2"></i>Investor Interest Form</h4>
    <p>Please fill out the form below and our team will connect with you shortly.</p>

      <form role="form" enctype="multipart/form-data" method="post" action="">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fullName">Full Name</label>
            <input type="text" class="form-control" id="fullName"
                   value="<?php echo !empty($tax_data['full_name']) ? $tax_data['full_name'] : ''; ?>"
                   name="full_name" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="email">Email Address</label>
            <input type="email" class="form-control" id="email"
                   value="<?php echo !empty($tax_data['email']) ? $tax_data['email'] : ''; ?>"
                   name="email" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="phone">Phone Number</label>
            <input type="tel" class="form-control" id="phone"
                   value="<?php echo !empty($tax_data['phone_no']) ? $tax_data['phone_no'] : ''; ?>"
                   name="phone_no">
        </div>

        <div class="col-md-6 mb-3">
            <label for="sector">Preferred Sector</label>
            <input type="text" class="form-control" id="sector"
                   value="<?php echo !empty($tax_data['sector']) ? $tax_data['sector'] : ''; ?>"
                   name="sector">
        </div>

        <div class="col-md-12 mb-3">
            <label for="budget">Investment Budget</label>
            <input type="text" class="form-control" id="budget"
                   value="<?php echo !empty($tax_data['budget']) ? $tax_data['budget'] : ''; ?>"
                   name="budget">
        </div>

        <div class="col-12 mb-3">
            <label for="message">Message</label>
            <textarea class="form-control" id="message" name="message" rows="4"
                      placeholder="Your message..."><?php echo !empty($tax_data['message']) ? $tax_data['message'] : ''; ?></textarea>
        </div>
    </div>

    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" class="btn btn-custom w-100">Submit Interest</button>
</form>

  </div>

  <!-- Call to Action -->
  <div class="call-box mt-5">
    <h5><i class="fas fa-user-tie icon-yellow me-2"></i>Partner with Us</h5>
    <p>
      AcquiMerge invites institutional investors, venture capitalists, and private equity firms to explore our exclusive deal flow.
      Gain early access to vetted opportunities, market insights, and end-to-end advisory services across diverse sectors.
    </p>
    <p class="mt-3">
      <strong><i class="fas fa-phone-alt icon-yellow me-2"></i>Phone:</strong><br>
      +91 9493229435<br>
      +91 9052109435
    </p>
    <p>
      <strong><i class="fas fa-envelope icon-yellow me-2"></i>Email:</strong>
      <a href="mailto:invest@acquimerge.com">invest@acquimerge.com</a>
    </p>
    <p>
      <strong><i class="fas fa-globe icon-yellow me-2"></i>Website:</strong>
      <a href="https://acquimerge.com/investor" target="_blank">acquimerge.com/investor</a>
    </p>
  </div>
</div>



<?php include('footer.php'); ?>


 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleFilter() {
    const sidebar = document.getElementById("filterSidebar");
    sidebar.classList.toggle("active");
  }
</script>

</body>
</html>
