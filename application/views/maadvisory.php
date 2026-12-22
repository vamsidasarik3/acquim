<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>M&A Advisory — AcquiMerge®</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css" />
  <style>
.about-container {
  max-width: 1000px;
  margin: 80px auto;
  background: #fff;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  line-height: 1.8;
}
.about-container h2, .about-container h3 {
  color: #222;
  margin-top: 20px;
}
</style>

</head>
<body>
  <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
<?php 
if (!empty($taxlist1)) {
    foreach ($taxlist1 as $getdata) { 
?>
  <div class="about-container" style="margin-top: 100px;">
      <?php echo html_entity_decode($getdata['note']); ?>
  </div>
<?php 
    }
} else {
    echo "<p style='text-align:center; margin-top:50px;'>No About Us content found.</p>";
}
?>
<?php include('footer.php'); ?>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
