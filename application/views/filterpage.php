<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>acquimerger</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
 
</head>
<body>
   <!-- nav start -->
   <?php include('navbar.php'); ?>
   <!-- nav end -->

   <!-- Breadcrumb -->
   <div class="breadcrumb-container-785">
       <div class="container">
           <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0">
                   <?php
                   if (!empty($taxlist1)) {
                       foreach ($taxlist1 as $getdata) { 
                           $category3 = $this->Common_model->getSingleRecordById('category',array('id'=> $getdata['category']));
                           ?>
                           <li class="breadcrumb-item">
                               <a href="listingpage" class="text-decoration-none">
                                   <?php echo $category3['category_name'] ?? 'none'; ?>
                               </a>
                           </li>
                       <?php }
                   } ?>
               </ol>
           </nav>
       </div>
   </div>

   <!-- Main Content -->
   <div class="container">
       <div class="title-section-912">
           <?php
           if (!empty($taxlist1)) {
               $firstCategoryId = $taxlist1[0]['category'];
               $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $firstCategoryId));
               if (!empty($category3)) {
                   echo '<h1 class="title-main-348" style="text-align: center;">'.$category3['category_name'].'</h1>';
               }
           }
           ?>
       </div>

       <!-- Category Tabs -->
       <div class="category-tabs-567 d-flex">
           <?php
           $category_name = '';
           if (!empty($taxlist1)) {
               $firstCategoryId = $taxlist1[0]['category'];
               $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $firstCategoryId));
               if (!empty($category3)) {
                   $category_name = $category3['category_name'];
               }
           }
           ?>
           <button class="tab-item-134 active-829" onclick="switchTab(this, 'motors')">
               <i class="fa-regular fa-building"></i> <?= $category_name ?: 'Category' ?>
           </button>
       </div>

       <div class="row">
           <button class="filter-toggle-btn d-lg-none" onclick="toggleFilter()">☰ Filters</button>
           
           <!-- Filters Sidebar -->
            <div class="col-lg-3 mb-4 filter-sidebar-wrapper" id="filterSidebar">
    <div class="filters-sidebar-623">
        <h2 class="filter-title-807 text-center">Filters</h2>

        <!-- Search -->
        <div class="filter-group-951">
            <div class="search-box">
<input type="text" name="search" placeholder="Proposal Name" value="<?= htmlspecialchars($search ?? ''); ?>">
                <button type="button" class="search-icon" onclick="applyFilters()">
                </button>
            </div>
        </div>

        <!-- Categories -->
        <div class="filter-group-951">
<ul class="filter-list">
    <?php if (!empty($taxlist)) {
        foreach ($taxlist as $getdata) {
            $checked = (!empty($categories) && in_array($getdata['id'], $categories)) ? 'checked' : '';
            ?>
            <li>
                <input type="checkbox" name="categories[]" value="<?= $getdata['id']; ?>" id="cat_<?= $getdata['id']; ?>" <?= $checked; ?>>
                <label for="cat_<?= $getdata['id']; ?>">
                    <?= $getdata['category_name'] ?? 'none'; ?>
                </label>
            </li>
    <?php }
    } ?>
</ul>
        </div>

        <!-- Price -->
        <div class="filter-group-951">
            <div class="price-filter">
                <h4 class="filter-title-807">Price</h4>
                <div class="price-range-inputs">
                    <div class="price-input">
                        <label>Min (INR)</label>
                       <input type="number" min="0" name="min_price" class="price-box" style="width:100px;"
       value="<?= htmlspecialchars($min_price ?? ''); ?>" />
                    </div>
                    <div class="price-input">
                        <label>Max (INR)</label>
                        <input type="number" min="0" name="max_price" class="price-box" style="width:100px;"
       value="<?= htmlspecialchars($max_price ?? ''); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Company Status -->

        <!-- Ads Posted -->
        <div class="filter-group-951">
 <h4 class="filter-title-807">
        Proposal Posted <span style="color: red;">*</span>
    </h4>            <select class="filter-select-729" name="ads_posted" required>

    <option value="">Anytime</option>
    <option value="today" <?= ($adsPosted == 'today') ? 'selected' : ''; ?>>Today</option>
    <option value="24h" <?= ($adsPosted == '24h') ? 'selected' : ''; ?>>within 24 hours</option>
    <option value="7d" <?= ($adsPosted == '7d') ? 'selected' : ''; ?>>within 7 days</option>
    <option value="15d" <?= ($adsPosted == '15d') ? 'selected' : ''; ?>>within 15 days</option>
    <option value="30d" <?= ($adsPosted == '30d') ? 'selected' : ''; ?>>within 30 days</option>
</select>

        </div>

        <button class="btn btn-apply-184" type="button" onclick="applyFilters()">Apply Filter</button>
    </div>
</div>


<script>
function applyFilters() {
    let params = new URLSearchParams();

    
    let search = document.querySelector('input[name="search"]').value;
    if (search) params.append('search', search);

   
    document.querySelectorAll('input[name="categories[]"]:checked').forEach(cb => {
        params.append('categories[]', cb.value);
    });

   
    let minPrice = document.querySelector('input[name="min_price"]').value;
    let maxPrice = document.querySelector('input[name="max_price"]').value;
    if (minPrice) params.append('min_price', minPrice);
    if (maxPrice) params.append('max_price', maxPrice);

   
   
   
    let adsPosted = document.querySelector('select[name="ads_posted"]').value;
    if (adsPosted) params.append('ads_posted', adsPosted);

       window.location.href = "<?= base_url('welcome/filterpage'); ?>?" + params.toString();
}
</script>

           <!-- Listings -->
           <div class="col-lg-9">
               <div class="listings-header-375">
                   <div class="results-count-692">
                       <strong>List of <?= $category_name ?: 'Category' ?> Proposal's</strong><br>
                   </div>
                   <select class="filter-select-729" style="width: auto; min-width: 200px;" id="sortFilter">
                       <option value="newest">Newest First</option>
                       <option value="oldest">Oldest First</option>
                       <option value="price-low">Price: Low to High</option>
                       <option value="price-high">Price: High to Low</option>
                      
                   </select>
               </div>
<div class="row" id="carListings">
    <?php
    if (!empty($taxlist1)) {
        foreach ($taxlist1 as $getdata) {
            $category3 = $this->Common_model->getSingleRecordById('category', ['id' => $getdata['category']]);
            $category2 = $this->Common_model->getSingleRecordById('business', ['id' => $getdata['business_id']]);
            $viewUrl = base_url() . "Welcome/viewlisting/" . (!empty($getdata['id']) ? $getdata['id'] : 'none');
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
        <div class="col-md-6 col-xl-4">
            <div class="car-card-518 card-link" onclick="window.location.href='<?php echo $viewUrl; ?>'">
                <div class="car-image-container-836">
                    <img src="<?php echo $image_url; ?>" style="height:100%; width:100%; object-fit:cover; border-radius:6px;">
                    <div class="car-actions-659">
                        <button class="action-btn-421 like-btn"
                            data-id="<?php echo $getdata['id']; ?>"
                            data-title="<?php echo $category3['category_name'] ?? 'none'; ?>"
                            data-image="<?php echo !empty($images[0]) ? base_url('upload/channels/').$images[0] : ''; ?>"
                            data-location="<?php echo $getdata['location'] ?? 'none'; ?>"
                            data-category="<?php echo $category3['category_name'] ?? 'none'; ?>"
                            title="Favorite"
                            onclick="event.stopPropagation();">
                            <i class="far fa-heart"></i>
                        </button>
                        <button class="action-btn-421 share-btn"
                            data-id="<?php echo $getdata['id']; ?>"
                            title="Share"
                            onclick="event.stopPropagation();">
                            <i class="fas fa-share-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="car-details-783">
                    <h3 class="car-title-192"><?php echo $category3['category_name'] ?? 'none'; ?></h3>
                    <p class="car-location-549">
                        <i class="fas fa-map-marker-alt"></i>
                        <?php 
                        if (!empty($getdata['location'])) {
                            echo $getdata['location'];
                        } elseif (!empty($getdata['location'])) {
                            echo $getdata['location'];
                        } else {
                            echo '';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php } else { ?>
        <div class="col-12 text-center">
            <h3>No Proposals Found</h3>
        </div>
    <?php } ?>
</div>

<!-- ✅ अगर कुछ categories में data नहीं मिला -->
<?php if (!empty($no_data_categories)) { ?>
    <div class="col-12 mt-4 text-center">
        <h4 style="color:#d9534f;">No proposals found in the following categories:</h4>
        <ul style="list-style:none; padding:0;">
            <?php foreach ($no_data_categories as $catName) { ?>
                <li style="color:#555; font-weight:500;">⚠️ <?php echo $catName; ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

               <!-- Pagination -->
               <div class="pagination-container">
                   <ul class="pagination"></ul>
               </div>
           </div>
       </div>
   </div>

   <?php include('footer.php'); ?>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

   <script>
   function toggleFilter() {
       document.getElementById("filterSidebar").classList.toggle("active");
   }
   </script>

   <!-- Like + Share -->
   <script>
   document.addEventListener('DOMContentLoaded', function() {
       document.querySelectorAll('.share-btn').forEach(btn => {
           btn.addEventListener('click', function() {
               const listingId = this.dataset.id;
               const url = '<?php echo base_url();?>/Welcome/viewlisting/' + listingId;
               if (navigator.share) {
                   navigator.share({ title: 'Check out this listing!', url: url });
               } else {
                   navigator.clipboard.writeText(url).then(() => alert('Listing URL copied: ' + url));
               }
           });
       });

       let favorites = JSON.parse(localStorage.getItem('favorites')) || [];
       document.querySelectorAll('.like-btn').forEach(btn => {
           const id = btn.dataset.id;
           const icon = btn.querySelector('i');
           const listingData = {
               id: id,
               title: btn.dataset.title,
               image: btn.dataset.image,
               location: btn.dataset.location,
               category: btn.dataset.category
           };
           if (favorites.find(f => f.id === id)) {
               icon.classList.remove('far');
               icon.classList.add('fas', 'text-danger');
           }
           btn.addEventListener('click', function() {
               const index = favorites.findIndex(f => f.id === id);
               if (index > -1) {
                   favorites.splice(index, 1);
                   icon.classList.remove('fas', 'text-danger');
                   icon.classList.add('far');
               } else {
                   favorites.push(listingData);
                   icon.classList.remove('far');
                   icon.classList.add('fas', 'text-danger');
               }
               localStorage.setItem('favorites', JSON.stringify(favorites));
           });
       });
   });
   </script>


   <!-- Pagination  and filter-->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const listingsContainer = document.getElementById("carListings");
    const sortSelect = document.getElementById("sortFilter");
    const paginationContainer = document.querySelector(".pagination");

    // Get all listing items
    const items = Array.from(listingsContainer.querySelectorAll('.col-md-6.col-xl-4'));

    // 🩵 FIX: If no items exist, don't run pagination/sorting — keeps "No proposals found" visible
    if (items.length === 0) return;

    const itemsPerPage = 6;
    let currentPage = 1;
    let sortedItems = [...items];

    // Sorting logic
    function sortListings(criteria) {
        sortedItems = [...items]; // reset every time

        sortedItems.sort((a, b) => {
            let aPrice = parseFloat(a.querySelector('.fa-indian-rupee-sign')?.parentElement.textContent.replace(/[^\d]/g, '')) || 0;
            let bPrice = parseFloat(b.querySelector('.fa-indian-rupee-sign')?.parentElement.textContent.replace(/[^\d]/g, '')) || 0;

            let aId = parseInt(a.querySelector('.like-btn')?.dataset.id) || 0;
            let bId = parseInt(b.querySelector('.like-btn')?.dataset.id) || 0;

            switch (criteria) {
                case "newest": return bId - aId;
                case "oldest": return aId - bId;
                case "price-low": return aPrice - bPrice;
                case "price-high": return bPrice - aPrice;
                default: return 0;
            }
        });

        currentPage = 1;
        renderPage();
        renderPagination();
    }

    // Render one page
    function renderPage() {
        listingsContainer.innerHTML = "";
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;

        sortedItems.slice(start, end).forEach(item => listingsContainer.appendChild(item));
    }

    // Render pagination
    function renderPagination() {
        paginationContainer.innerHTML = "";
        const totalPages = Math.ceil(sortedItems.length / itemsPerPage);

        if (totalPages <= 1) return;

        // Previous button
        const prev = document.createElement("li");
        prev.className = "page-item" + (currentPage === 1 ? " disabled" : "");
        prev.innerHTML = `<a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>`;
        prev.addEventListener("click", e => {
            e.preventDefault();
            if (currentPage > 1) {
                currentPage--;
                renderPage();
                renderPagination();
            }
        });
        paginationContainer.appendChild(prev);

        // Page numbers
        for (let i = 1; i <= totalPages; i++) {
            const li = document.createElement("li");
            li.className = "page-item" + (i === currentPage ? " active" : "");
            li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
            li.addEventListener("click", e => {
                e.preventDefault();
                currentPage = i;
                renderPage();
                renderPagination();
            });
            paginationContainer.appendChild(li);
        }

        // Next button
        const next = document.createElement("li");
        next.className = "page-item" + (currentPage === totalPages ? " disabled" : "");
        next.innerHTML = `<a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>`;
        next.addEventListener("click", e => {
            e.preventDefault();
            if (currentPage < totalPages) {
                currentPage++;
                renderPage();
                renderPagination();
            }
        });
        paginationContainer.appendChild(next);
    }

    // Sort dropdown listener
    sortSelect.addEventListener("change", function () {
        sortListings(this.value);
    });

    // Default load
    sortListings("newest");
});
</script>



</body>
</html>
