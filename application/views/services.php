<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Services &mdash; AcquiMerge&reg;</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="<?php echo base_url('home/assets/css/style.css'); ?>" />
</head>
<body>
<?php include('navbar.php'); ?>

<div class="amf-page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url('index'); ?>">Home</a></li>
        <li class="breadcrumb-item active">Services</li>
      </ol>
    </nav>
    <h1>Advisory Services</h1>
    <p>End-to-end corporate finance and M&amp;A solutions tailored for buyers, sellers, and strategic investors.</p>
  </div>
</div>

<section class="py-4 pb-5">
  <div class="container">
    <div class="row g-4">
      <?php
      $services = array(
        array('icon' => 'fa-handshake',  'title' => 'M&A Advisory',            'desc' => 'End-to-end guidance for mergers and acquisitions, from sourcing to successful deal closure.', 'link' => base_url('maadvisory')),
        array('icon' => 'fa-briefcase',  'title' => 'Business Valuation',      'desc' => 'Accurate, market-based business valuation services for informed decision-making and negotiations.', 'link' => base_url('businessvaluation')),
        array('icon' => 'fa-chart-line', 'title' => 'Growth Strategy',         'desc' => 'Customized strategies to accelerate growth, scale operations, and expand market reach.', 'link' => base_url('growthstrategy')),
        array('icon' => 'fa-user-tie',   'title' => 'Investor Relations',      'desc' => 'Connect with the right investors and communicate your value effectively to secure funding.', 'link' => base_url('investorrelations')),
        array('icon' => 'fa-building',   'title' => 'Deal Structuring',        'desc' => 'Design optimal transaction structures tailored to financial, tax, and legal considerations.', 'link' => base_url('dealstructuring')),
        array('icon' => 'fa-users-cog',  'title' => 'Post-Merger Integration', 'desc' => 'Ensure smooth transition and value realization after the deal through structured integration.', 'link' => base_url('postmerger')),
      );
      foreach ($services as $svc): ?>
        <div class="col-md-6 col-lg-4">
          <div class="service-card p-4 text-center h-100 d-flex flex-column align-items-center">
            <div class="service-icon rounded-circle mb-3"><i class="fas <?php echo $svc['icon']; ?>"></i></div>
            <h5 class="fw-bold mb-2"><?php echo $svc['title']; ?></h5>
            <p class="text-muted mb-4"><?php echo $svc['desc']; ?></p>
            <a href="<?php echo $svc['link']; ?>" class="amf-btn amf-btn-outline-gold mt-auto" style="padding:8px 16px;font-size:13px;">Learn More <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
