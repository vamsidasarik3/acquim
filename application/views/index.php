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
    <!-- navbar include -->
    <?php include('navbar.php'); ?>

    <main class="container-fluid px-3">
    <section class="hero">
  <div class="container text-center">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-md-12">

        <!-- Headline -->
        <div class="headline mb-3">
          Welcome to <br>
    <span style="color: black !important;">Mergers, Acquisitions and Investments</span>
        </div>

        <p style="color:var(--muted); margin-top:.8rem; font-size:1rem;">
          Discover  opportunities — equity,investment, mergers,acquisitions. 
          Connect securely with buyers, sellers, and advisors.
        </p>

        <!-- Search Form -->
        <form action="<?php echo base_url('welcome/filterpage1'); ?>" method="get" id="proposalForm">
          <div class="search-card mt-4 justify-content-center flex-nowrap">

            <!-- Category Dropdown -->
            <div class="dropdown-1001">
              <button type="button" id="categoryBtn" class="dropdown-btn-1002">
                Categories ▾
              </button>
              <div class="dropdown-menu-1003">
                <?php if (!empty($taxlist)) { foreach ($taxlist as $getdata) { ?>
                  <a href="#" class="dropdown-item-1004"
                     onclick="selectCategory('<?php echo $getdata['category_name']; ?>'); return false;">
                     <?php echo (!empty($getdata['category_name']) ? $getdata['category_name'] : 'none'); ?>
                  </a>
                <?php } } ?>
              </div>
            </div>

            <input type="hidden" name="categories[]" id="selectedCategory">

            <!-- Search Input -->
            <div style="display: flex; gap: 10px; width: 100%;">

    <!-- Deal Type Dropdown -->
    <div style="flex: 1; min-width: 150px;">
        <select class="form-control" name="deal_type" id="deal_type">
    <option value="">Select Deal Type</option>
    <option value="1">Acquisitions</option>
    <option value="2">Mergers</option>
    <option value="3">Equity Investers</option>
</select>

    </div>

    <!-- Location Input -->
    <div style="position: relative; flex: 2; min-width: 200px;">
        <input class="form-control" 
               type="text" 
               name="location" 
               id="location"
               placeholder="Location"
               autocomplete="off" />

        <div id="suggestions" 
             style="position:absolute; background:#fff; border:1px solid #ccc; width:100%; 
                    max-height:200px; overflow-y:auto; display:none; z-index:9999;">
        </div>
    </div>

</div>

            <!-- Price Range -->
            <input class="form-control" type="number" min="0" name="min_price" placeholder="Min Deal Size" 
                   value="<?php echo $this->input->get('min_price'); ?>" style="max-width:130px;" />
            <input class="form-control" type="number" min="0" name="max_price" placeholder="Max Deal Size" 
                   value="<?php echo $this->input->get('max_price'); ?>" style="max-width:130px;" />

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary-cta d-flex align-items-center justify-content-center">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- JS -->
  <script>
    function selectCategory(catName) {
        var selectedCategory = document.getElementById("selectedCategory");
        if (catName) {
            selectedCategory.disabled = false;
            selectedCategory.value = catName;
        } else {
            selectedCategory.disabled = true;
            selectedCategory.value = '';
        }
        document.getElementById("categoryBtn").textContent = catName || 'Categories ▾';
    }

    document.getElementById("proposalForm").addEventListener("submit", function(e) {
        var selectedCategory = document.getElementById("selectedCategory").value.trim();
        if (!selectedCategory) {
            e.preventDefault();
            alert("Please select a category before searching.");
        }
    });
  </script>
</section>



<!-- Dropdown Script -->
<script>
function selectCategory(category) {
  document.getElementById("selectedCategory").value = category;
  document.querySelector(".dropdown-btn-1002").innerText = category + " ▾";
  document.querySelector(".dropdown-1001").classList.remove("show");
}

// Toggle dropdown
document.querySelector(".dropdown-btn-1002").addEventListener("click", function() {
  this.parentElement.classList.toggle("show");
});

// Close dropdown when clicking outside
document.addEventListener("click", function(e) {
  if (!e.target.closest(".dropdown-1001")) {
    document.querySelector(".dropdown-1001").classList.remove("show");
  }
});
</script>


      <!-- CATEGORY SLIDER -->
<section class="section-block">
  <div class="section-title">
    <div>
<h3 style="text-transform: capitalize !important;">Top Verticals</h3>
    </div>
  </div>

  <div class="category-wrap">
    <!-- Slider Buttons Left/Right -->
    <button class="slider-btn left prev-cat"><i class="fa-solid fa-chevron-left"></i></button>
    <div class="cat-scroll" id="categoryScroll">
      <?php
        if (!empty($taxlist)) {
          foreach ($taxlist as $getdata) {
      ?>
        <a class="cat-card" href="<?php echo base_url();?>Welcome/listingpage/<?php echo $getdata['id']; ?>">
          <img src="<?php echo (!empty($getdata['images']) ? base_url('acquimerger_admin/upload/channels/').$getdata['images'] : 'https://via.placeholder.com/150'); ?>" alt="<?php echo $getdata['category_name']; ?>" />
          <h6><?php echo (!empty($getdata['category_name']) ? $getdata['category_name'] : 'none'); ?></h6>
        </a>
      <?php
          }
        }
      ?>
    </div>
    <button class="slider-btn right next-cat"><i class="fa-solid fa-chevron-right"></i></button>
  </div>
</section>


     
      


      <!-- Top Acquiring Companies -->
<section class="section-block">
  <div class="section-title flex items-center justify-between">
    <div>
              <h3 style="text-transform: capitalize !important;">Top Acquisition Proposals</h3>

  <!--    <h3>TOP ACQUISITION PROPOSALS</h3>-->
      <div class="section-sub" style="text-transform: capitalize !important;">Recent acquisitions & opportunities</div>
    </div>

    <!-- 🔹 Arrow link -->
    <a href="<?php echo base_url(); ?>Welcome/pagelisting/1" class="view-all-link" title="View All">
      <i class="fa-solid fa-arrow-right-long"></i>
    </a>
  </div>

  <div class="cards-grid">
    <?php
      if (!empty($taxlist2)) {
        foreach ($taxlist2 as $getdata) {
          $category2 = $this->Common_model->getSingleRecordById('business', array('id'=> $getdata['business_id']));
    ?>
      <div class="market-card">
        <a href="<?php echo base_url();?>/Welcome/viewlisting/<?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?>">
          <div class="card-image-wrap">
            <?php
$images = json_decode($getdata['image'], true);

if (!empty($images) && !empty($images[0])) {
    $imageFile = $images[0];

    $main_path = FCPATH . "upload/channels/" . $imageFile;
    $admin_path = FCPATH . "acquimerger_admin/upload/channels/" . $imageFile;

    if (file_exists($main_path)) {
        $image_url = base_url("upload/channels/") . $imageFile;
    } elseif (file_exists($admin_path)) {
        $image_url = base_url("acquimerger_admin/upload/channels/") . $imageFile;
    } else {
        $image_url = base_url("acquimerger_admin/dummy223.jpg");
    }
} else {
    $image_url = base_url("acquimerger_admin/dummy223.jpg");
}
?>

<img class="media" src="<?= $image_url ?>" alt="listing">

          </div>
        </a>
        <div class="meta">
          <h5><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></h5>
          <p>Price <strong><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?> <?php echo (!empty($getdata['opportunity_currency']) ? $getdata['opportunity_currency'] : 'none'); ?>.</strong></p>
          <p><i class="fa-solid fa-location-dot"></i> <?php echo (!empty($category2['headquater']) ? $category2['headquater'] : 'none'); ?></p>
        </div>
      </div>
    <?php
        }
      }
    ?>
  </div>
</section>

      <!-- TOP MERGERS PROPOSALS -->
      <style>
.section-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.view-all-link {
  font-size: 20px;
  color: #007bff;
  text-decoration: none;
  transition: 0.3s;
}

.view-all-link:hover {
  color: #0056b3;
  transform: translateX(3px);
}
</style>

      
<section class="section-block">
  <div class="section-title flex items-center justify-between">
    <div>
        <h3 style="text-transform: none;">
    <?= ucwords(strtolower("TOP MERGERS PROPOSALS")); ?>
</h3>


      
      <div class="section-sub"style="text-transform: capitalize !important;">Trending merger opportunities</div>
    </div>

    <!-- 🔹 Arrow link to full page -->
    <a href="<?php echo base_url(); ?>Welcome/pagelisting/2" class="view-all-link" title="View All">
      <i class="fa-solid fa-arrow-right-long"></i>
    </a>
  </div>

  <div class="cards-grid">
    <?php
      if (!empty($taxlist3)) {
        foreach ($taxlist3 as $getdata) {
          $category2 = $this->Common_model->getSingleRecordById('business',array('id'=> $getdata['business_id']));
    ?>
      <div class="market-card">
         <a href="<?php echo base_url();?>/Welcome/viewlisting/<?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?>" >
           <div class="card-image-wrap">
            <?php
$images = json_decode($getdata['image'], true);

if (!empty($images) && !empty($images[0])) {
    $imageFile = $images[0];

    $main_path = FCPATH . "upload/channels/" . $imageFile;
    $admin_path = FCPATH . "acquimerger_admin/upload/channels/" . $imageFile;

    if (file_exists($main_path)) {
        $image_url = base_url("upload/channels/") . $imageFile;
    } elseif (file_exists($admin_path)) {
        $image_url = base_url("acquimerger_admin/upload/channels/") . $imageFile;
    } else {
        $image_url = base_url("acquimerger_admin/dummy223.jpg");
    }
} else {
    $image_url = base_url("acquimerger_admin/dummy223.jpg");
}
?>


<img class="media" src="<?= $image_url ?>" alt="listing">

          </div>
        </a>
        <div class="meta">
          <h5><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></h5>
          <p>Price <strong><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?> <?php echo (!empty($getdata['opportunity_currency']) ? $getdata['opportunity_currency'] : 'none'); ?></strong></p>
          <p><i class="fa-solid fa-location-dot"></i> <?php echo (!empty($category2['headquater']) ? $category2['headquater'] : 'none'); ?></p>
        </div>
      </div>
    <?php
        }
      }
    ?>
  </div>
</section>

 
      <div class="referral-banner">
        <div style="flex:1;">
          <h2>Build Your Income With Acquimerge!</h2>
          <p>Join our referral program and earn <strong>20%</strong> from every deposit made by the customers you introduce.</p>
          <button class="get-started-btn" onclick="window.location.href='<?php echo base_url(); ?>contactus'">
    Get Started »
</button>

        </div>
        <div style="width:160px;">
          <img src="<?php echo base_url();?>/home/assets/img/me.jpg" alt="referral" style="width:100%; border-radius:10px; object-fit:cover;" />
        </div>
      </div>

      
<section class="section-block">
  <div class="section-title flex items-center justify-between">
    <div>
        <h3 style="text-transform: none;"><?= ucfirst(strtolower('TOP INVESTMENT OPPORTUNITIES')); ?></h3>

        
  
      <div class="section-sub" style="text-transform: capitalize !important;">Selected equity offerings</div>
    </div>

   
    <a href="<?php echo base_url(); ?>Welcome/pagelisting/3" class="view-all-link" title="View All">
      <i class="fa-solid fa-arrow-right-long"></i>
    </a>
  </div>

  <div class="cards-grid">
    <?php
      if (!empty($taxlist4)) {
        foreach ($taxlist4 as $getdata) {
          $category2 = $this->Common_model->getSingleRecordById('business', array('id'=> $getdata['business_id']));
    ?>
      <a href="<?php echo base_url();?>/Welcome/viewlisting/<?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?>"> 
        <div class="market-card">
          <div class="card-image-wrap">
            <?php
$images = json_decode($getdata['image'], true);

if (!empty($images) && !empty($images[0])) {
    // 🧠 Image filename
    $imageFile = $images[0];

    // 🧭 Define possible file paths
    $main_path = FCPATH . "upload/channels/" . $imageFile;
    $admin_path = FCPATH . "acquimerger_admin/upload/channels/" . $imageFile;

    // 🔍 Check where the image exists
    if (file_exists($main_path)) {
        $image_url = base_url("upload/channels/") . $imageFile;
    } elseif (file_exists($admin_path)) {
        $image_url = base_url("acquimerger_admin/upload/channels/") . $imageFile;
    } else {
        $image_url = base_url("acquimerger_admin/dummy223.jpg");
    }
} else {
    // ⚙️ Fallback dummy image if image not set or empty
    $image_url = base_url("acquimerger_admin/dummy223.jpg");
}
?>

<!-- 🖼 Display the image -->
<img class="media" src="<?= $image_url ?>" alt="listing">

          </div>
          <div class="meta">
            <h5><?php echo (!empty($getdata['opportunity_title']) ? $getdata['opportunity_title'] : 'none'); ?></h5>
            <p>Price <strong><?php echo (!empty($getdata['opportunity_offer_price']) ? $getdata['opportunity_offer_price'] : 'none'); ?> <?php echo (!empty($getdata['opportunity_currency']) ? $getdata['opportunity_currency'] : 'none'); ?></strong></p>
            <p><i class="fa-solid fa-location-dot"></i> <?php echo (!empty($category2['headquater']) ? $category2['headquater'] : 'none'); ?></p>
          </div>
        </div>
      </a>
    <?php
        }
      }
    ?>
  </div>
</section>

      <!-- WHY CHOOSE US -->
      <section class="section-block">
        <div class="section-title flex items-center justify-between" >
          <h3 style="text-transform: capitalize !important;">Why Choose Us?</h3>

          <div class="section-sub" style="color:#000;text-transform: capitalize !important;">Experience, scale and cross-industry expertise</div>

        </div>

        <div class="why-grid">
          <div class="why-card">
            <div class="icon-circle"><img src="<?php echo base_url();?>/home/assets/img/realstate (1).png" alt="" style="width:48px;height:48px;"></div>
            <h5>More Deal Choices</h5>
            <p>Successful buyouts, mergers & acquisitions across various sectors.</p>
          </div>

          <div class="why-card">
            <div class="icon-circle"><img src="<?php echo base_url();?>/home/assets/img/3213279_arrow_business_computer_solution_technology_icon.png" alt="" style="width:48px;height:48px;"></div>
            <h5>Quick Deal Closing</h5>
            <p>High-value transactions delivered through precision and trust.</p>
          </div>

          <div class="why-card">
            <div class="icon-circle"><img src="<?php echo base_url();?>/home/assets/img/12568686_lean_manufacturing_efficiency_production_optimization_icon.png" alt="" style="width:48px;height:48px;"></div>
            <h5>Cross-Industry Expertise</h5>
            <p>From tech to manufacturing — we understand diverse business ecosystems.</p>
          </div>
        </div>
      </section>

    </main>

    <!-- footer include -->
    <?php include('footer.php'); ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script>
      // category scroll buttons
      (function(){
        const scrollWrap = document.getElementById('categoryScroll');
        document.querySelector('.next-cat').addEventListener('click', ()=> scrollWrap.scrollBy({ left: 220, behavior:'smooth' }));
        document.querySelector('.prev-cat').addEventListener('click', ()=> scrollWrap.scrollBy({ left: -220, behavior:'smooth' }));
      })();

      // Owl: premium carousel
      $(document).ready(function(){
        $(".premium-carousel").owlCarousel({
          loop:true,
          margin:16,
          nav:true,
          dots:false,
          autoplay:false,
          navText:['<i class="fa-solid fa-chevron-left"></i>','<i class="fa-solid fa-chevron-right"></i>'],
          responsive:{
            0:{ items:1 },
            600:{ items:2 },
            1000:{ items:3 }
          }
        });
      });

      // Simple navbar shrink
      window.addEventListener('scroll', function(){
        const nav = document.querySelector('.navbar');
        if(!nav) return;
        if(window.scrollY>50){ nav.style.padding = '.45rem 1rem'; nav.style.boxShadow = '0 6px 20px rgba(17,24,39,0.06)'; }
        else { nav.style.padding = '.9rem 1rem'; nav.style.boxShadow = 'none'; }
      });
    </script>
    <script>
  function toggleCategoryButtons() {
    const scroll = document.getElementById("categoryScroll");
    const prevBtn = document.querySelector(".prev-cat");
    const nextBtn = document.querySelector(".next-cat");

    if (scroll.scrollWidth > scroll.clientWidth) {
      // ✅ Agar scrollable data hai
      prevBtn.style.display = "flex";
      nextBtn.style.display = "flex";
    } else {
      // ❌ Agar scrollable data nahi hai
      prevBtn.style.display = "none";
      nextBtn.style.display = "none";
    }
  }

  // Run on page load
  window.addEventListener("load", toggleCategoryButtons);
  // Run on resize (responsive case)
  window.addEventListener("resize", toggleCategoryButtons);
</script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  $(document).ready(function(){
    $(".premium-carousel").owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      dots: false,
      autoplay: false,
      smartSpeed: 600,
      navText: ['<i class="fa fa-chevron-left"></i>', '<i class="fa fa-chevron-right"></i>'],
      responsive: {
        0: { items: 1 },
        600: { items: 2 },
        1000: { items: 3 }
      }
    });
  });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // 🔍 Live Suggestion Feature
    $("#search").keyup(function() {
        var keyword = $(this).val().trim();
        if (keyword.length > 1) {
            $.ajax({
                url: "<?php echo base_url('welcome/search_suggestions'); ?>",
                method: "GET",
                data: { keyword: keyword },
                success: function(response) {
                    var data = JSON.parse(response);
                    var suggestionBox = $("#suggestions");
                    suggestionBox.empty();

                    if (data.length > 0) {
                        $.each(data, function(index, item) {
                            suggestionBox.append(`
                                <div class="suggest-item" 
                                     style="padding:8px; cursor:pointer; border-bottom:1px solid #eee;">
                                    <strong>${item.opportunity_title}</strong><br>
                                    <small>${item.opportunity_description.substring(0, 50)}...</small>
                                </div>
                            `);
                        });
                        suggestionBox.show();
                    } else {
                        suggestionBox.hide();
                    }
                }
            });
        } else {
            $("#suggestions").hide();
        }
    });

    // 🖱 Click on suggestion → select + auto-submit
    $(document).on("click", ".suggest-item", function() {
        var selectedText = $(this).find("strong").text();
        $("#search").val(selectedText);
        $("#suggestions").hide();
        $("#proposalForm").submit(); // Auto submit search form
    });

    // Click outside hides suggestion box
    $(document).click(function(e) {
        if (!$(e.target).closest("#search, #suggestions").length) {
            $("#suggestions").hide();
        }
    });
});
</script>

  </body>
</html>
