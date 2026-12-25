<?php
$ci_nav =& get_instance();
$seg1_nav = strtolower((string)$ci_nav->uri->segment(1));
$seg2_nav = strtolower((string)$ci_nav->uri->segment(2));
$active_route = ($seg1_nav === 'welcome' && $seg2_nav !== '') ? $seg2_nav : $seg1_nav;
if ($active_route === '') { $active_route = 'index'; }
$userdata = $this->session->userdata(USER_SESSION);
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-theme.css'); ?>?v=3.2">
<link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-portal.css'); ?>?v=1.0">
<link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-v2.css'); ?>?v=1.1">
<link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-motion.css'); ?>?v=1.2">
<link rel="stylesheet" href="<?php echo base_url('home/assets/css/acquimer-type-scale.css'); ?>?v=1.1">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?php echo base_url('home/assets/js/acquimer-theme.js'); ?>?v=3.0" defer></script>
<script src="<?php echo base_url('home/assets/js/acquimer-motion.js'); ?>?v=1.2" defer></script>

<nav class="navbar navbar-expand-lg amf-navbar fixed-top">
  <div class="container">
    <a class="amf-brand" href="<?php echo base_url('index'); ?>">
      <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge" class="amf-brand-img">
      <div class="amf-brand-text-wrap">
        <span class="amf-brand-name">AcquiMerge<sup>&reg;</sup></span>
        <span class="amf-brand-tag">Deals &middot; Mergers &middot; Wealth</span>
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#amfNavbar" aria-controls="amfNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="amfNavbar">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item">
          <a class="nav-link <?php echo ($active_route === 'index') ? 'is-active' : ''; ?>" href="<?php echo base_url('index'); ?>">Home</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($active_route, array('pagelisting','filterpage','viewlisting'), true) ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Opportunities <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo base_url('Welcome/pagelisting/1'); ?>">Businesses for Sale</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url('Welcome/pagelisting/2'); ?>">Merger Opportunities</a></li>
            <li><a class="dropdown-item" href="<?php echo base_url('Welcome/pagelisting/3'); ?>">Investment Deals</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo ($active_route === 'listingpage') ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Verticals <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <?php if (!empty($taxlist)): foreach ($taxlist as $getdata):
              $nav_cat_id = (int)$getdata['id'];
              $nav_subs = isset($ci_nav->db) ? $ci_nav->db->select('id, subcategory_name')->where('TRIM(category_name) =', (string)$nav_cat_id)->order_by('subcategory_name', 'ASC')->limit(5)->get('subcategory')->result_array() : array();
            ?>
              <li><a class="dropdown-item fw-medium" href="<?php echo base_url('Welcome/listingpage/' . $nav_cat_id); ?>"><?php echo htmlspecialchars(trim(!empty($getdata['category_name']) ? $getdata['category_name'] : 'Vertical'), ENT_QUOTES, 'UTF-8'); ?></a></li>
              <?php if (!empty($nav_subs)): foreach ($nav_subs as $ns): ?>
                <li><a class="dropdown-item ps-4" style="font-size:0.9em;opacity:0.88;" href="<?php echo base_url('Welcome/listingpage/' . $nav_cat_id . '?subcategory=' . (int)$ns['id']); ?>">&rsaquo; <?php echo htmlspecialchars(trim($ns['subcategory_name']), ENT_QUOTES, 'UTF-8'); ?></a></li>
              <?php endforeach; endif; ?>
            <?php endforeach; else: ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/pagelisting/1'); ?>">All Verticals</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($active_route, array('brokerage','investor'), true) ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Deal <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <?php if (!empty($taxlist51)): foreach ($taxlist51 as $getdata):
              $url = base_url('Welcome/pagelisting/' . $getdata['id']);
              if ($getdata['name'] === 'Brokerage Deal') { $url = base_url('brokerage'); }
              if ($getdata['name'] === 'Stressed Assets') { $url = base_url('investor'); }
            ?>
              <li><a class="dropdown-item" href="<?php echo $url; ?>"><?php echo htmlspecialchars(!empty($getdata['name']) ? $getdata['name'] : 'Deal', ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php endforeach; else: ?>
              <li><a class="dropdown-item" href="<?php echo base_url('brokerage'); ?>">Brokerage Deal</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('investor'); ?>">Stressed Assets</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($active_route, array('privacy','termsandcondition','faq'), true) ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Regulatory <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <?php if (!empty($taxlist52)): foreach ($taxlist52 as $getdata): ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/privacy/' . $getdata['id']); ?>"><?php echo htmlspecialchars(trim(!empty($getdata['name']) ? $getdata['name'] : 'Policy'), ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php endforeach; else: ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/privacy/1'); ?>">Privacy Policy</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/privacy/2'); ?>">Terms &amp; Conditions</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/privacy/14'); ?>">FAQ</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($active_route, array('services','maadvisory','businessvaluation','growthstrategy','investorrelations','dealstructuring','postmerger'), true) ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?php echo base_url('services'); ?>">All Services</a></li>
            <?php if (!empty($taxlist54)): foreach ($taxlist54 as $getdata): ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/maadvisory/' . $getdata['id']); ?>"><?php echo htmlspecialchars(trim(!empty($getdata['name']) ? $getdata['name'] : 'Service'), ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php endforeach; endif; ?>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?php echo in_array($active_route, array('aboutus','leadership'), true) ? 'is-active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">About Us <i class="fa-solid fa-chevron-down amf-chevron"></i></a>
          <ul class="dropdown-menu">
            <?php if (!empty($taxlist53)): foreach ($taxlist53 as $getdata): ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/aboutus/' . $getdata['id']); ?>"><?php echo htmlspecialchars(trim(!empty($getdata['name']) ? $getdata['name'] : 'About'), ENT_QUOTES, 'UTF-8'); ?></a></li>
            <?php endforeach; else: ?>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/aboutus/4'); ?>">About AcquiMerge</a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('Welcome/aboutus/5'); ?>">Leadership</a></li>
            <?php endif; ?>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link <?php echo ($active_route === 'contactus') ? 'is-active' : ''; ?>" href="<?php echo base_url('contactus'); ?>">Contact</a>
        </li>
      </ul>

      <div class="amf-nav-actions">
        <?php if (!empty($userdata) && !empty($userdata['full_name'])):
          $profile_image = !empty($userdata['profile_image']) ? $userdata['profile_image'] : 'pdummyicon.jpg';
          $is_buyer = (isset($userdata['type']) && $userdata['type'] === 'buyer');
          $panel_url = base_url($is_buyer ? 'buyerpanel' : 'sellerpanel');
          $panel_label = $is_buyer ? 'Buyer Dashboard' : 'Seller Dashboard';
        ?>
          <?php if ($is_buyer): ?>
            <a href="<?php echo base_url('interested'); ?>" class="amf-nav-cart" title="Interested Opportunities">
              <i class="fa-solid fa-cart-shopping"></i>
            </a>
          <?php endif; ?>
          <a href="<?php echo base_url('favorites'); ?>" class="amf-nav-cart" title="Saved Opportunities">
            <i class="fa-regular fa-bookmark"></i>
          </a>
          <div class="dropdown">
            <a class="amf-user-pill dropdown-toggle" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?php echo base_url('upload/channels/' . $profile_image); ?>" alt="Profile" class="amf-user-avatar" onerror="this.src='<?php echo base_url('home/assets/img/acnewicon.png'); ?>'">
              <span><?php echo htmlspecialchars($userdata['full_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
              <li><a class="dropdown-item" href="<?php echo $panel_url; ?>"><i class="fa-solid fa-gauge-high me-2"></i><?php echo $panel_label; ?></a></li>
              <li><a class="dropdown-item" href="<?php echo base_url('favorites'); ?>"><i class="fa-regular fa-bookmark me-2"></i>Saved Opportunities</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
          </div>
          <script>
            document.addEventListener("DOMContentLoaded", function() {
              var logoutBtn = document.getElementById("logoutBtn");
              if (!logoutBtn) return;
              logoutBtn.addEventListener("click", function(e) {
                e.preventDefault();
                var logoutUrl = "<?php echo base_url('Welcome/logout'); ?>";
                if (typeof window.Swal !== "undefined" && typeof window.Swal.fire === "function") {
                  Swal.fire({
                    title: "Sign Out?",
                    text: "Are you sure you want to log out of your AcquiMerge account?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#071B30",
                    cancelButtonColor: "#657184",
                    confirmButtonText: "Yes, Logout",
                    cancelButtonText: "Cancel"
                  }).then(function(result) {
                    if (result.isConfirmed) {
                      window.location.href = logoutUrl;
                    }
                  });
                } else if (window.confirm("Are you sure you want to log out of your AcquiMerge account?")) {
                  window.location.href = logoutUrl;
                }
              });
            });
          </script>
        <?php else: ?>
          <a href="<?php echo base_url('login'); ?>" class="amf-btn amf-btn-outline-light">Log In</a>
          <a href="<?php echo base_url('signup'); ?>" class="amf-btn amf-btn-gold">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
