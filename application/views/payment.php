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

  <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
    
   <div class="privacy-container" style="margin-top:100px;">
    <form method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Edit Payment - <span id="dealIdText"></span></h5>
         
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Deal ID</label>
              <input type="text" id="dealIdInput" value="<?php echo !empty($tax_data['deal_id']) ? $tax_data['deal_id'] : ''; ?>" name="deal_id" class="form-control form-control-sm" >
            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Amount</label>
              <input type="number" id="amountInput"  value="<?php echo !empty($tax_data['payment_amount']) ? $tax_data['payment_amount'] : ''; ?>"  name="payment_amount" class="form-control form-control-sm">
            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Status</label>
              <select id="statusInput" name="payment_status" class="form-control form-control-sm">
    <option value="1" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 1) ? 'selected' : ''; ?>>Partial</option>
    <option value="2" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 2) ? 'selected' : ''; ?>>Completed</option>
    <option value="3" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 3) ? 'selected' : ''; ?>>Failed</option>
</select>

            </div>
            <div class="col-md-4">
  <label class="form-label">Payment Proof</label>
  <div id="fileInputs">
    <input type="file" class="form-control form-control-sm mb-2" name="payment_proof[]">
  </div>
  <button class="action-btn btn-sm btn-secondary" onclick="addFileInput()">+ Add More</button>
</div>

<script>
function addFileInput() {
    let div = document.createElement("div");
    div.innerHTML = `<input type="file" class="form-control form-control-sm mb-2" name="payment_proof[]">`;
    document.getElementById("fileInputs").appendChild(div);
}
</script>

            <div class="col-md-4">
              <label class="form-label">Payment Date</label>
              <input type="date" id="dateInput" 
       name="payment_date" 
       class="form-control form-control-sm"
       value="<?php echo !empty($tax_data['payment_date']) ? $tax_data['payment_date'] : ''; ?>">

            </div>
          </div>
        </div>
        <div class="modal-footer" style="display: flex; justify-content: center;">
            <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
          <button type="submit" class="buyer-submite-btn">Update Payment</button>
        </div>
      </form>
  </div>



 <?php include('footer.php'); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const cardImages = document.querySelectorAll(".card-image");
const cardTitles = document.querySelectorAll(".card-title");
const cardDescriptions = document.querySelectorAll(".card-description");
const cardMediaIcons = document.querySelectorAll(".card-mediaIcons a");
const cardImgs = document.querySelectorAll(".card-image img");
const cardTitleSpans = document.querySelectorAll(".card-title span");
const cardDescSpans = document.querySelectorAll(".card-description span");
const mediaIcons = document.querySelectorAll(".card-mediaIcons a i");

const renderCard = () => {
  //Remove the skeleton loading effect
  cardImages.forEach((cardImage) => {
    cardImage.classList.remove("loading");
  });
  cardTitles.forEach((cardTitle) => {
    cardTitle.classList.remove("loading");
  });
  cardDescriptions.forEach((cardDescription) => {
    cardDescription.classList.remove("loading");
  });
  cardMediaIcons.forEach((cardMediaIcon) => {
    cardMediaIcon.classList.remove("loading");
  });

  //Show the hidden html elements
  cardImgs.forEach((cardImg) => {
    cardImg.style.visibility = "visible";
  });
  cardTitleSpans.forEach((cardTitleSpan) => {
    cardTitleSpan.style.visibility = "visible";
  });
  cardDescSpans.forEach((cardDescSpan) => {
    cardDescSpan.style.visibility = "visible";
  });
  mediaIcons.forEach((mediaIcon) => {
    mediaIcon.style.visibility = "visible";
  });
}

//Execute renderCard on setTimeout
setTimeout(() => {
  renderCard();
}, 1000);

//Execute renderCard after the page loaded
//window.addEventListener("load", () => {
  //renderCard();
//});
</script>
  </body>
</html>
