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

 
</head>
<body>

<?php include('navbar.php'); ?>

<div class="contact-wrapper">
  <div class="contact-header">
    <h1>Contact <span>Us</span></h1>
    <p>
      We'd love to hear from you. Whether you're looking to explore acquisition opportunities, raise capital, or need advisory support, our team is here to help.
      <br>
      Feel free to get in touch via phone, email, or by visiting our office. You can also fill out the contact form below, and we'll get back to you promptly.
    </p>
  </div>

  <div class="contact-body">
    <div class="contact-form-box">
      <h3><i class="fas fa-envelope"></i> Get in Touch</h3>
      <form role="form" method="post" action="" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Your Name" value="<?php echo !empty($tax_data['name']) ? $tax_data['name'] : ''; ?>" required>
          </div>
          <div class="col-md-6">
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="<?php echo !empty($tax_data['email']) ? $tax_data['email'] : ''; ?>" required>
          </div>
          <div class="col-md-6">
            <input type="tel" name="phone_no" class="form-control" placeholder="Phone Number" value="<?php echo !empty($tax_data['phone_no']) ? $tax_data['phone_no'] : ''; ?>">
          </div>
          <div class="col-md-6">
            <input type="text" name="best_time" class="form-control" placeholder="Best Time to Contact" value="<?php echo !empty($tax_data['best_time']) ? $tax_data['best_time'] : ''; ?>">
          </div>
          
          <div class="col-md-6">
            <input type="file" name="attachment" class="form-control" placeholder="attachment" value="<?php echo !empty($tax_data['attachment']) ? $tax_data['attachment'] : ''; ?>">
          </div>
          <div class="col-12">
            <textarea name="message" class="form-control" rows="5" placeholder="Write your message here"><?php echo !empty($tax_data['message']) ? $tax_data['message'] : ''; ?></textarea>
          </div>
          
          <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
          <div class="col-12">
            <button type="submit">Submit</button>
          </div>
        </div>
      </form>
    </div>

    <div class="contact-map-box">
      <iframe 
        src="https://www.google.com/maps?q=Surya+Towers+Thullur+Guntur+District+India&output=embed" 
        allowfullscreen 
        loading="lazy" 
        style="border:0; width:100%; height:100%;">
      </iframe>
    </div>
  </div>

  <div class="contact-info-grid">
    <div class="contact-info-item">
      <strong><i class="fas fa-clock"></i> Business Hours:</strong>
      Monday to Friday: 9:30 AM - 6:00 PM<br>
      Saturday: 10:00 AM - 2:00 PM<br>
      Sunday: Closed
    </div>
    <div class="contact-info-item">
      <strong><i class="fas fa-phone"></i> Phone:</strong>
      +91-9493229435<br>
      +91-9052109435
    </div>
    <div class="contact-info-item">
      <strong><i class="fas fa-envelope"></i> Email:</strong>
      info@acquimerge.com
    </div>
    <div class="contact-info-item">
      <strong><i class="fas fa-map-marker-alt"></i> Address:</strong>
      AcquiMerge LLP<br>
      Surya Towers, 4th Floor<br>
      Opposite RTC Bus Stand<br>
      Thullur - 522237<br>
      Guntur District, Andhra Pradesh, India
    </div>
  </div>
</div>

<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
