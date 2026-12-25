<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Opportunity Details — AcquiMerge®</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"/>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css" />

<!-- CSS for single folder -->
<style>
  .folder-card {
    width: 140px;
    border: 1px solid #eee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    transition: 0.3s;
    cursor: pointer;
  }
  .folder-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }
  .folder-icon {
    width: 60px;
    height: 40px;
    margin: 0 auto;
    background: #ffc107;
    border-radius: 4px 4px 0 0;
    position: relative;
  }
  .folder-icon::before {
    content: "";
    position: absolute;
    top: -8px;
    left: 6px;
    width: 25px;
    height: 12px;
    background: #ffc107;
    border-radius: 3px 3px 0 0;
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
                $count = 1; 
                if (!empty($taxlist12)) {
                    foreach ($taxlist12 as $getdata) { 
                                    
            $category3 = $this->Common_model->getSingleRecordById('category',array('id'=> $getdata['category']));
            $subcategory3 = !empty($getdata['subcategory_id']) ? $this->Common_model->getSingleRecordById('subcategory', array('id' => (int)$getdata['subcategory_id'])) : array();
            
             $category2 = $this->Common_model->getSingleRecordById('business',array('id'=> $getdata['business_id']));
                    ?> 

                    

<div class="mb-5"  style="padding-top: 80px;">
  <!-- Main Image Section with Arrows -->
  <?php  
$images = json_decode($getdata['image'], true); // decode JSON array
?>

<?php  
$raw = $getdata['image'];
$decoded = json_decode($raw, true);

// handle double-encoded JSON
if (is_string($decoded)) {
    $images = json_decode($decoded, true);
} else {
    $images = $decoded;
}
?>

<div class="main-image-wrapper mb-4" style="position: relative; text-align: center;">

    <button class="image-nav-btn left" onclick="changeImage(-1)" 
        style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); z-index: 10;">
        <i class="fas fa-chevron-left"></i>
    </button>

    <?php
if (!empty($images) && !empty($images[0])) {
    $imageFile = $images[0];

    // Define both possible file paths
    $main_path = FCPATH . "upload/channels/" . $imageFile;
    $admin_path = FCPATH . "acquimer_admin/upload/channels/" . $imageFile;

    // Determine which image URL to show
    if (file_exists($main_path)) {
        $image_url = base_url("upload/channels/") . $imageFile;
    } elseif (file_exists($admin_path)) {
        $image_url = base_url("acquimer_admin/upload/channels/") . $imageFile;
    } else {
        $image_url = base_url("home/assets/img/theme/cat-acquisition.jpg"); // Fallback
    }
} else {
    // If $images is empty or invalid
    $image_url = base_url("home/assets/img/theme/cat-acquisition.jpg");
}
?>

<img id="mainImage"
     src="<?php echo $image_url; ?>"
     alt="Main Image"
     style="max-width: 100%; border-radius: 10px;">


    <button class="image-nav-btn right" onclick="changeImage(1)" 
        style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); z-index: 10;">
        <i class="fas fa-chevron-right"></i>
    </button>
</div>

  <!-- Deal Heading -->
  <div class="deal-brief">
   <!-- <h2><?php //echo (!empty($category2['headquater']) ? $category2['headquater'] : 'none'); ?></h2>
    <!--<p class="text-center text-muted">Opp. Main Bus Stand, Guntur City – Central Commercial Zone</p>-->
  </div>

  <div class="row mx-0">
    <div class="col-lg-7">
  <!-- Details -->
 <div class="card shadow-sm p-4 mb-3">
  <h4 class="mb-3">Opportunity Details</h4>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Title:</div>
    <div class="col-sm-8">
      <?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'None'); ?>
    </div>
  </div>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Business Name:</div>
   <div class="col-sm-8">
  <?php
  echo !empty($category2['company_name'])
      ? $category2['company_name']
      : (!empty($getdata['business_id']) ? $getdata['business_id'] : 'None');
  ?>
</div>

  </div>
  <?php if (!empty($category3['category_name'])): ?>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Category:</div>
    <div class="col-sm-8">
      <a href="<?php echo base_url('Welcome/listingpage/' . (int)$category3['id']); ?>" class="text-decoration-none">
        <?php echo htmlspecialchars(trim($category3['category_name']), ENT_QUOTES, 'UTF-8'); ?>
      </a>
      <?php if (!empty($subcategory3['subcategory_name'])): ?>
        <span class="text-muted mx-1">/</span>
        <a href="<?php echo base_url('Welcome/listingpage/' . (int)$category3['id'] . '?subcategory=' . (int)$subcategory3['id']); ?>" class="text-decoration-none">
          <?php echo htmlspecialchars(trim($subcategory3['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Overview:</div>
    <div class="col-sm-8">
      <?php echo (!empty($getdata['opportunity_description']) ? $getdata['opportunity_description'] : 'None'); ?>
    </div>
  </div>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Offer Price:</div>
    <div class="col-sm-8">
      <?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'None'); ?> <?php echo (!empty($getdata['opportunity_currency']) ? $getdata['opportunity_currency'] : 'none'); ?>
    </div>
  </div>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Offer Start Date:</div>
    <div class="col-sm-8">
      <?php echo (!empty($getdata['offer_start_date']) ? $getdata['offer_start_date'] : 'None'); ?>
    </div>
  </div>
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Offer End Date:</div>
    <div class="col-sm-8">
      <?php echo (!empty($getdata['offer_end_date']) ? $getdata['offer_end_date'] : 'None'); ?>
    </div>
  </div>
  
  <div class="row mb-2">
    <div class="col-sm-4 font-weight-bold">Location:</div>
    <div class="col-sm-8">
  <?php 
    if (!empty($getdata['location'])) {
        echo $getdata['location'];
    } elseif (!empty($getdata['location'])) {
        echo $getdata['location'];
    } else {
        echo 'None';
    }
  ?>
</div>

  </div>
  
</div>


 <?php  
$docs = json_decode($getdata['perposal_doc'], true); // JSON ko array me convert
?>

<div class="highlight-box mt-4 text-center">
  <h4 class="mb-3">Document Folder</h4>

  <?php if (!empty($docs)) { ?>
      <?php foreach ($docs as $doc) { ?>
        <a href="<?php echo base_url('upload/channels/'.$doc); ?>" 
           download 
           class="folder-card d-inline-block p-3 text-decoration-none m-2">
          <div class="folder-icon"></div>
          <h6 class="mt-2 small text-dark"><?php echo $doc; ?></h6>
        </a>
      <?php } ?>
  <?php } else { ?>
      <p>No documents found</p>
  <?php } ?>
</div>

  
</div>




    <div class="col-lg-5">
      <div class="highlight-box text-center">
        <h4 class="mb-4">Express Your Interest</h4>
       <!-- Trigger Button -->
      <?php 
$userdata = $this->session->userdata(USER_SESSION);
$subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
$user_type = !empty($userdata['type']) ? strtolower($userdata['type']) : ''; 

if (!empty($subscriber_id) && $user_type === 'buyer') {
?>
    
    <button class="btn btn-interest w-100 mb-3" data-bs-toggle="modal" data-bs-target="#bidModal">
        I am interested in this deal
    </button>

<?php 
} elseif (!empty($subscriber_id) && $user_type !== 'buyer') {

?>
    
<?php 
} else { 
    
?>
    <button class="btn btn-interest w-100 mb-3" onclick="redirectlogin()">
        I am interested in this deal
    </button>
<?php 
} 
?>

<script>
  function redirectlogin() {
    window.location.href = "<?= base_url('login') ?>";
  }
</script>

<div class="modal fade" id="bidModal" tabindex="-1" aria-labelledby="bidModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="bidModalLabel">Submit Your Bid</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <?php if ($this->session->flashdata('plan_success')): ?>
  <script>
    alert("<?= $this->session->flashdata('plan_success'); ?>");
  </script>
<?php endif; ?>

      <form  method="POST" action="<?= base_url('Welcome/buyerdealpost') ?>">
  <div class="modal-body">
    <div class="mb-3">
      <label for="comment" class="form-label">Bid Amount</label>

      <input type="hidden" name="deal_id" value="<?= $getdata['id'] ?>" required>
       <input type="hidden" name="employee_id" value="<?= $getdata['employee_id'] ?>" required>
       <input type="hidden" name="seller_id" value="<?= $getdata['user_id'] ?>" required>
       
      <input type="number" class="form-control" min="1" id="comment" name="comment" placeholder="Enter your bid amount" required>
    </div>
  </div>

  <div class="modal-footer">
    <button type="submit" class="btn btn-interest w-100 mb-3">Submit Bid</button>
    <button type="button" class="btn btn-interest w-100 mb-3" data-bs-dismiss="modal">Cancel</button>
  </div>
</form>

<div id="bid-message" class="text-center mt-2 text-success"></div>
<script>
  $('#bidForm').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
      url: "<?= base_url('Welcome/buyerdealpost') ?>",
      type: "POST",
      data: $(this).serialize(),
      dataType: 'json',
      success: function (response) {
        if (response.success) {
          $('#bid-message').text(response.message);
          $('#bidForm')[0].reset();
          setTimeout(function () {
            $('#yourModalId').modal('hide'); // Replace with your modal ID
            location.reload(); // Optional: reload page or update view
          }, 1500);
        } else {
          $('#bid-message').text(response.message).addClass('text-danger');
        }
      },
      error: function () {
        $('#bid-message').text('Something went wrong.').addClass('text-danger');
      }
    });
  });
</script>


    </div>
  </div>
</div>

 <?php 
$userdata = $this->session->userdata(USER_SESSION);
$subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
if(!empty($subscriber_id)){
?>

        <form id="brokerForm">
    <input type="hidden" name="deal_id" value="<?= $getdata['id'] ?>">
    <input type="hidden" name="employee_id" value="<?= $getdata['employee_id'] ?>">
    <input type="hidden" name="seller_id" value="<?= $getdata['user_id'] ?>">

    <button type="button" id="brokerSubmit" class="btn btn-interest w-100 mb-3">
        I am interested as a broker
    </button>
</form>
<?php } 
else{
    ?>
    <button type="button" onclick="redirectlogin()" class="btn btn-interest w-100 mb-3">
        I am interested as a broker
    </button>
    <?php
}
?>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('brokerSubmit').addEventListener('click', function() {
    let formData = new FormData(document.getElementById('brokerForm'));

    fetch("<?= base_url('Welcome/brokerdealpost') ?>", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message
            });
        }
    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong!'
        });
    });
});
</script>


<script>
function checkLogin() {
    <?php if (empty($this->session->userdata(USER_SESSION)['id'])): ?>
        window.location.href = "<?= base_url('login') ?>";
    <?php else: ?>
        document.getElementById('brokerForm').submit();
    <?php endif; ?>
}
</script>

        <h4 class="mb-4">Seller Details</h4>

 <?php
                $count = 1; 
                if (!empty($taxlist12)) {
                    foreach ($taxlist12 as $getdata) { 
                                    
            $category3 = $this->Common_model->getSingleRecordById('customerlist',array('id'=> $getdata['user_id']));
                    ?>

        <div class="founder-box d-flex align-items-center text-start mt-4">
            
            <?php  echo (!empty($category3['profile_image'])?'<img src="'.base_url('upload/channels/'.$category3['profile_image']).'" style="width: 120px; height: 120px; object-fit: cover; border-radius: 10px; margin-right: 15px;">':''); ?>
            
            
        
          <div>
            <h6 class="mb-1"><?php echo (!empty($category3['full_name']) ? $category3['full_name'] : 'none'); ?></h6>
           <!-- <p class="mb-0 text-muted">Founder, Sri Gauranga Enterprises</p>-->
          </div>
        </div>
<?php
}
}
?>
       
       
       
      </div>
    </div>
  </div>

  <!-- Related Deals Slider -->
<div class="related-deals-slider mt-5 mb-3" style="padding-bottom: 60px;">
  <h4 class="text-center mb-4">Related Deals</h4>
  <div id="relatedCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

  <?php if (!empty($related_deals)) : ?>
    <?php $i = 0; foreach ($related_deals as $deal) : ?>
        <?php 
            // Decode image JSON
            $images = !empty($deal['image']) ? json_decode($deal['image'], true) : [];
            $first_image = !empty($images[0]) ? $images[0] : '';

            // Set image path checks (same logic as upper code)
            if (!empty($first_image)) {
                $main_path = FCPATH . "upload/channels/" . $first_image;
                $admin_path = FCPATH . "acquimer_admin/upload/channels/" . $first_image;

                if (file_exists($main_path)) {
                    $image_url = base_url("upload/channels/") . $first_image;
                } elseif (file_exists($admin_path)) {
                    $image_url = base_url("acquimer_admin/upload/channels/") . $first_image;
                } else {
                    $image_url = base_url("home/assets/img/theme/cat-acquisition.jpg");
                }
            } else {
                $image_url = base_url("home/assets/img/theme/cat-acquisition.jpg");
            }
        ?>

        <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <div class="text-center">
                    <img src="<?= $image_url; ?>" 
                         class="d-block rounded" 
                         style="width: 180px; height: 130px; object-fit: cover;" 
                         alt="<?= htmlspecialchars($deal['company_name']); ?>">
                    <div class="mt-2">
                        <strong><?= htmlspecialchars($deal['company_name']); ?></strong><br>
                        <small><?= htmlspecialchars($deal['country']); ?> | <?= htmlspecialchars($deal['industry']); ?></small>
                    </div>
                </div>
            </div>
        </div>
        <?php $i++; endforeach; ?>
<?php else : ?>
    <p>No related deals found.</p>
<?php endif; ?>
    

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#relatedCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#relatedCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>



</div>



 <?php 
        $count++;
    }
}
?>

  <?php
  include('footer.php');
  ?>
  <script>
  // PHP array ko JS array me convert
  const images = <?php echo json_encode(array_map(function($img) {
      return base_url('upload/channels/') . $img;
  }, $images ?: [])); ?>;

  // agar database me image empty ho to default images add kar do
  if (images.length === 0) {
    images.push('<?php echo base_url();?>home/assets/img/mall1.jpg');
    images.push('<?php echo base_url();?>home/assets/img/mall3.jpg');
    images.push('<?php echo base_url();?>home/assets/img/mall4.jpg');
  }

let currentIndex = 0;
let images = <?php echo json_encode($images); ?>;

function changeImage(direction) {
    if (!images || images.length === 0) return;

    currentIndex += direction;

    // Wrap around (loop)
    if (currentIndex < 0) currentIndex = images.length - 1;
    if (currentIndex >= images.length) currentIndex = 0;

    document.getElementById('mainImage').src =
        "<?php echo base_url(); ?>upload/channels/" + images[currentIndex];
}
</script>



   <!-- Bootstrap Bundle JS (with Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom JavaScript -->
  <script>
    document.getElementById('bidForm').addEventListener('submit', function (e) {
      e.preventDefault(); // Prevent default form submission

      const bidAmount = document.getElementById('bidAmount').value;

      if (bidAmount === '' || isNaN(bidAmount) || bidAmount <= 0) {
        alert('Please enter a valid bid amount.');
        return;
      }

      // Simulate submission - here you can use fetch() or AJAX to send to server
      alert('Your bid of ₹' + bidAmount + ' has been submitted successfully!');

      // Reset the form
      this.reset();

      // Hide the modal
      const modal = bootstrap.Modal.getInstance(document.getElementById('bidModal'));
      modal.hide();
    });
  </script>
</body>
</html>
