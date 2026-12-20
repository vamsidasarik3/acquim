<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<nav class="navbar navbar-expand-lg nav-1000 fixed-top">
  <div class="container container-1001">
    <a class="navbar-brand d-flex align-items-center" href="<?php echo base_url();?>index">
  <!-- Logo + tagline -->
  <div class="text-center me-2">
    <img src="<?php echo base_url();?>/home/assets/img/acnewicon.png" alt="Company Logo" class="logo-1002" />
    <small class="d-block tagline">Deals, Mergers & Wealth</small>
  </div>

  <!-- Company Name -->
  <span class="brand-name">Acquimerge</span>
</a>
<style>
.logo-1002 {
  height: 50px;
  display: block;        
  margin: 0 auto;       
}

.tagline {
  font-size: 0.75rem;
  color: #fff;           
  margin-top: 2px;
  text-align: center;  
  display: block;
}
</style>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
    </button>


    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        
       
        <li class="nav-item" style="margin-left: 100px;">
          <a class="nav-link nav-link-1004" href="<?php echo base_url();?>index">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link nav-link-1004 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Verticals</a>
          <ul class="dropdown-menu dropdown-menu-1006">
               <?php
                $count = 1; 
                if (!empty($taxlist)) {
                    foreach ($taxlist as $getdata) { 
                                    
                    ?>
      
              
            <li><a class="dropdown-item dropdown-item-1007" href="<?php echo base_url();?>Welcome/listingpage/<?php echo $getdata['id']; ?>"><?php echo (!empty($getdata['category_name']) ? $getdata['category_name'] : 'none'); ?></a></li>
            
           <?php 
        $count++;
    }
}
?>
           
           
          </ul>
        </li>

         <li class="nav-item dropdown">
          <a class="nav-link nav-link-1004 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Deal</a>
<ul class="dropdown-menu dropdown-menu-1006">
<?php
if (!empty($taxlist51)) {
    foreach ($taxlist51 as $getdata) {

        // Default URL
        $url = base_url() . "Welcome/pagelisting/" . $getdata['id'];

        // Condition 1: Brokerage Deal → brokerage URL
        if ($getdata['name'] == "Brokerage Deal") {
            $url = base_url() . "brokerage";
        }

        // Condition 2: Stressed Assets → investor URL
        if ($getdata['name'] == "Stressed Assets") {
            $url = base_url() . "investor";
        }
        ?>
        
        <li>
            <a class="dropdown-item dropdown-item-1007" href="<?= $url ?>">
                <?= (!empty($getdata['name']) ? $getdata['name'] : 'none'); ?>
            </a>
        </li>

        <?php
    }
}
?>
</ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link nav-link-1004 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Regulatory</a>
 <ul class="dropdown-menu dropdown-menu-1006">
<?php
if (!empty($taxlist52)) {
    foreach ($taxlist52 as $getdata) {

        ?>
        
        <li>
            <a class="dropdown-item dropdown-item-1007" href="<?php echo base_url(); ?>Welcome/privacy/<?php echo $getdata['id'] ?>">
                <?= (!empty($getdata['name']) ? $getdata['name'] : 'none'); ?>
            </a>
        </li>

        <?php
    }
}
?>
</ul>        </li>
    
      <li class="nav-item dropdown">
         <a class="nav-link nav-link-1004 dropdown-toggle"href="#" role="button" data-bs-toggle="dropdown">Services</a>
 <ul class="dropdown-menu dropdown-menu-1006">
<?php
if (!empty($taxlist54)) {
    foreach ($taxlist54 as $getdata) {

        ?>
        
        <li>
            <a class="dropdown-item dropdown-item-1007" href="<?php echo base_url(); ?>Welcome/maadvisory/<?php echo $getdata['id'] ?>">
                <?= (!empty($getdata['name']) ? $getdata['name'] : 'none'); ?>
            </a>
        </li>

        <?php
    }
}
?>
</ul>        </li>
        </li>
      
      
      
      
           <li class="nav-item dropdown">
         <a class="nav-link nav-link-1004 dropdown-toggle"href="#" role="button" data-bs-toggle="dropdown">About Us</a>
<ul class="dropdown-menu dropdown-menu-1006">
<?php
if (!empty($taxlist53)) {
    foreach ($taxlist53 as $getdata) {

        ?>
        
        <li>
            <a class="dropdown-item dropdown-item-1007" href="<?php echo base_url(); ?>Welcome/aboutus/<?php echo $getdata['id'] ?>">
                <?= (!empty($getdata['name']) ? $getdata['name'] : 'none'); ?>
            </a>
        </li>

        <?php
    }
}
?>
</ul>        </li>
         <!--<li class="nav-item">
          <a class="nav-link nav-link-1004" href="<?php //echo base_url();?>aboutus">About Us</a>
        </li>-->
        <li class="nav-item">
          <a class="nav-link nav-link-1004" href="<?php echo base_url();?>contactus">Contact Us</a>
        </li>
      </ul>

<?php 
$userdata = $this->session->userdata(USER_SESSION);
?>

<?php 
$userdata = $this->session->userdata(USER_SESSION);
?>

<div class="login-signup-links">
    <?php if (!empty($userdata) && !empty($userdata['full_name'])): ?>
        <?php 
            $profile_image = !empty($userdata['profile_image']) 
                ? $userdata['profile_image'] 
                : 'pdummyicon.jpg'; 

            // Determine panel type and URL dynamically
            if (isset($userdata['type']) && $userdata['type'] == 'buyer') {
                $panel_url   = base_url() . 'buyerpanel';
                $panel_label = 'Buyer Panel';
                $cart_url    = base_url('interested');
            } else {
                $panel_url   = base_url() . 'sellerpanel';
                $panel_label = 'Seller Panel';
                $cart_url    = ''; // no cart for sellers
            }
        ?>

        <div class="d-flex align-items-center">
            <?php if (isset($userdata['type']) && $userdata['type'] == 'buyer'): ?>
                <!-- ðŸ›’ Cart icon (only visible for buyers) -->
                <a href="<?php echo $cart_url; ?>" 
                   class="text-decoration-none me-3 position-relative" 
                   title="View Interested Cart">
                    <i class="fa-solid fa-cart-shopping" 
                       style="font-size: 22px; color: #007bff;"></i>
                </a>
            <?php endif; ?>

            <!-- Profile Dropdown -->
            <div class="dropdown d-inline-block">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" 
                   role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                    <img src="<?php echo base_url(); ?>upload/channels/<?php echo $profile_image; ?>" 
                         alt="Profile Image" 
                         style="width: 45px; height: 45px; object-fit: cover; border-radius: 50%; border: 2px solid #ddd; margin-right:8px;">
                    <span><?php echo htmlspecialchars($userdata['full_name']); ?></span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li>
                        <a class="dropdown-item" href="<?php echo $panel_url; ?>">
                            <i class="bi bi-person-circle me-2"></i> <?php echo $panel_label; ?>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" id="logoutBtn">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
</div>

        <!-- SweetAlert2 Logout Confirmation -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const logoutBtn = document.getElementById("logoutBtn");
                logoutBtn.addEventListener("click", function(e) {
                    e.preventDefault();

                    Swal.fire({
                        title: "Are you sure?",
                        text: "Do you really want to logout?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, Logout",
                        cancelButtonText: "Cancel"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "<?php echo base_url(); ?>Welcome/logout";
                        }
                    });
                });
            });
        </script>

    <?php else: ?>
        <a href="<?php echo base_url(); ?>login">
            <i class="fas fa-user"></i> Login
        </a>
        <span>/</span>
        <a href="<?php echo base_url(); ?>signup">Sign Up</a>
    <?php endif; ?>
</div>


    </div>
  </div>
</nav>