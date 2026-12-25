<?php
$ci_ft =& get_instance();
if (!function_exists('am_sc_load_contact')) {
  $sc_def_ft = rtrim(FCPATH, '/\\') . '/site_content_defaults.php';
  if (is_file($sc_def_ft)) { require_once $sc_def_ft; }
}
$ft_cc = function_exists('am_sc_load_contact') ? am_sc_load_contact($ci_ft) : array();
$ft_inf = $ft_cc['info'] ?? array();
$ft_soc = $ft_cc['social'] ?? array();
$ft_e = function ($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$ft_company = !empty($ft_inf['company_name']) ? $ft_inf['company_name'] : 'AcquiMerge LLP';
$ft_addr = !empty($ft_inf['address_full']) ? $ft_inf['address_full'] : 'Surya Towers, 4th Floor, Opposite RTC Bus Stand, Thullur – 522237, Guntur District, Andhra Pradesh, India';
$ft_phones = array_filter(array($ft_inf['phone_primary'] ?? '+91 90521 09435', $ft_inf['phone_secondary'] ?? '+91 94932 29435'));
$ft_email = !empty($ft_inf['email_secondary']) ? $ft_inf['email_secondary'] : (!empty($ft_inf['email_primary']) ? $ft_inf['email_primary'] : 'info@acquimer.com');
$ft_tagline = !empty($ft_inf['footer_tagline']) ? $ft_inf['footer_tagline'] : 'AcquiMerge is a confidential marketplace connecting buyers, sellers, investors, and advisors for mergers, acquisitions, and strategic investments.';
?>
<footer class="amf-footer desktop-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <a class="amf-brand mb-3" href="<?php echo base_url('index'); ?>">
          <img src="<?php echo base_url('home/assets/img/acnewicon.png'); ?>" alt="AcquiMerge" class="amf-brand-img">
          <div class="amf-brand-text-wrap">
            <span class="amf-brand-name">AcquiMerge<sup>&reg;</sup></span>
            <span class="amf-brand-tag">Deals &middot; Mergers &middot; Wealth</span>
          </div>
        </a>
        <p style="color:rgba(255,255,255,0.74); font-size:13.5px; max-width:340px; margin-top:12px;">
          <?php echo $ft_e($ft_tagline); ?>
        </p>
        <div class="amf-social-links" aria-label="Social Links">
          <?php if (!empty($ft_soc['linkedin_url'])): ?>
            <a href="<?php echo $ft_e($ft_soc['linkedin_url']); ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <?php endif; ?>
          <?php if (!empty($ft_soc['facebook_url'])): ?>
            <a href="<?php echo $ft_e($ft_soc['facebook_url']); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <?php endif; ?>
          <?php if (!empty($ft_soc['instagram_url'])): ?>
            <a href="<?php echo $ft_e($ft_soc['instagram_url']); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty($ft_soc['twitter_url'])): ?>
            <a href="<?php echo $ft_e($ft_soc['twitter_url']); ?>" target="_blank" rel="noopener" aria-label="Twitter / X"><i class="fa-brands fa-x-twitter"></i></a>
          <?php endif; ?>
          <?php if (!empty($ft_soc['youtube_url'])): ?>
            <a href="<?php echo $ft_e($ft_soc['youtube_url']); ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <?php endif; ?>
          <a href="<?php echo base_url('contactus'); ?>" aria-label="Email Us"><i class="fa-solid fa-envelope"></i></a>
          <a href="<?php echo base_url('contactus'); ?>" aria-label="Call Us"><i class="fa-solid fa-phone"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-md-6">
        <h5>Opportunities</h5>
        <ul>
          <li><a href="<?php echo base_url('Welcome/pagelisting/1'); ?>">Businesses for Sale</a></li>
          <li><a href="<?php echo base_url('Welcome/pagelisting/2'); ?>">Merger Deals</a></li>
          <li><a href="<?php echo base_url('Welcome/pagelisting/3'); ?>">Investment Deals</a></li>
          <li><a href="<?php echo base_url('services'); ?>">M&amp;A Advisory</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-6">
        <h5>Company</h5>
        <ul>
          <li><a href="<?php echo base_url('Welcome/aboutus/4'); ?>">About Us</a></li>
          <li><a href="<?php echo base_url('Welcome/aboutus/5'); ?>">Leadership</a></li>
          <li><a href="<?php echo base_url('Welcome/privacy/14'); ?>">FAQ</a></li>
          <li><a href="<?php echo base_url('Welcome/privacy/1'); ?>">Privacy Policy</a></li>
          <li><a href="<?php echo base_url('Welcome/privacy/2'); ?>">Terms &amp; Conditions</a></li>
        </ul>
      </div>

      <div class="col-lg-4 col-md-6">
        <h5>Contact Us</h5>
        <ul>
          <li><i class="fas fa-map-marker-alt"></i><span><?php echo $ft_e($ft_company . ', ' . $ft_addr); ?></span></li>
          <?php if (!empty($ft_phones)): ?>
            <li><i class="fas fa-phone"></i><span><?php echo $ft_e(implode(' / ', $ft_phones)); ?></span></li>
          <?php endif; ?>
          <li><i class="fas fa-envelope"></i><span><?php echo $ft_e($ft_email); ?></span></li>
        </ul>
      </div>
    </div>

    <div class="amf-footer-bottom">
      <span>&copy; <?php echo date('Y'); ?> AcquiMerge&reg;. All rights reserved.</span>
      <span>Mergers &middot; Acquisitions &middot; Investments</span>
    </div>
  </div>
</footer>

<footer class="mobile-footer">
  <a href="<?php echo base_url('index'); ?>" aria-label="Home"><i class="fas fa-home"></i></a>
  <a href="<?php echo base_url('Welcome/pagelisting/1'); ?>" aria-label="Opportunities"><i class="fas fa-search"></i></a>
  <a href="<?php echo base_url('sellerpanel'); ?>" aria-label="List Business"><i class="fas fa-plus-circle"></i></a>
  <a href="<?php echo base_url('login'); ?>" aria-label="Account"><i class="fas fa-user"></i></a>
</footer>
