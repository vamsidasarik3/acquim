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
  <style>/* Save Changes button */
.modal-footer button[type="submit"] {
  background-color: #FFD700; /* Yellow */
  color: #000;
  border: none;
  padding: 8px 18px;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.modal-footer button[type="submit"]:hover {
  background-color: #e6c200;
}

/* Close button */
.modal-footer button[data-bs-dismiss="modal"] {
  background-color: transparent;
  color: #000;
  border: 2px solid #FFD700;
  padding: 8px 18px;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.modal-footer button[data-bs-dismiss="modal"]:hover {
  background-color: #FFD700;
  color: #000;
}
</style>
  </head>
  <body>

  <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
    
   <div class="privacy-container" style="margin-top:100px;">
 <form method="post" action=""enctype="multipart/form-data">
        <div class="modal-header">
  <h5 class="modal-title text-center" id="editClosureLabel">Edit Asset Closure</h5>

   <button type="button" class="btn-close" aria-label="Close" id="goBuyerPanel"></button>

<script>
document.getElementById("goBuyerPanel").addEventListener("click", function() {
    window.location.href = "<?php echo base_url('buyerpanel'); ?>";
});
</script>

        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="closureStatus" class="form-label">Closure Status</label>
            <select name="closure_status" id="modalStatus" class="form-control">
              <option value="0">Pending</option>
              <option value="1">In-Progress</option>
              <option value="2">Completed</option>
              <option value="3">Cancelled</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="closureComment" class="form-label">Comment</label>
            <textarea name="buyer_comment" class="form-control" rows="2" placeholder="Enter your comment"><?php echo !empty($tax_data['buyer_comment']) ? $tax_data['buyer_comment'] : ''; ?></textarea>
          </div>

        </div>
        <div class="modal-footer">
             <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">


          <button type="submit">Save Changes</button>
        
         
        </div>
      </form>  </div>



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
