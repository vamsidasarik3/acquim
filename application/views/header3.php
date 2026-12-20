  
   <style>
   #subsubcategory-list {
    display: block !important;
    visibility: visible !important;
}
#subsubcategory-container {
    min-height: auto !important;
}
#subsubcategory-container {
    overflow: visible !important;
}
/*.search-bar fieldset{*/
/*    background-color: transparent !important;*/
/*}*/
/*.search-bar .form-group .form-control,{*/
/*  background-color: transparent !important;*/
/*}*/
/*.cssforwidthmobileanddesktopview{*/
/*    background-color: white;*/
/*}*/
.cssfordisplyflex{
    display: flex;
}
.cssforfieldcsstop1{
 width: 100%;
 width: 100%;
    height: 2.4rem;
    border: none;
    border-radius: 5px;
    
    outline: none;
}
.cssforwidth80{
    width: 80%;
}
.cssforwidth20{
    width: 20%;
}
.cssforfieldcsstop{
 width: 100%;
 width: 100%;
    height: 2.8rem;
   border: none;
    border-radius: 5px;
    padding-left: 10px;
    padding-right: 10px;
    outline: none;
}
.search-bar fieldset{
    background-color: transparent;
}
 @media (min-width: 768px) and (max-width: 1024px) {
  .hidefromdekstopview{
      display: none;
  }
}

/* Desktop view (min 1025px) */
@media (min-width: 1025px) {
 .hidefromdekstopview{
      display: none !important;
  }
}
@media (max-width: 768px) {
   
    .heightfromotherpages{
        display: none !important;
    }
    .cssfortopmargincol4{
        
        border-top: 2px solid gray;
    }
    .cssfordisplyflex{
    display: inline !important;
}
    .cssforwidth80{
    width: 100% !important;
}
.cssforwidth20{
    width: 100% !important;
}
   
 .cssforwidthmobileanddesktopview{
     width: 100% !important
     
     ;
      margin-top: 5px;
   
 }
 
 .search-bar .search-form{
     float: none !important;
     margin-top: 5px;
     
 }
 .search-bar .form-group{
      float: none !important;
       margin-top: 5px;
    
 }
 .search-bar .btn-common {
     position: relative;
      margin-top: 5px !important;
 }
}


</style>
 <style>
    .search-box00001 {
      display: flex;
      align-items: center;
      border: 1px solid #ccc;
      border-radius: 999px;
      padding: 8px 16px;
      max-width: 400px;
      background-color: #fff;
      box-shadow: 0 0 3px rgba(0,0,0,0.1);
    }

    .search-box00001 img {
      width: 20px;
      height: 20px;
      margin-right: 10px;
    }

    .search-box00001 input {
      flex: 1;
      border: none;
      outline: none;
      font-size: 16px;
      color: #333;
    }

    .search-box00001 .search-icon00001 {
      color: #666;
      font-size: 18px;
      cursor: pointer;
    }
  </style>

    <!-- Header Area wrapper Starts -->
    
    
    
      <?php
   $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
  ?>
    <header id="header-wrap" class="">
      <!-- Navbar Start -->
      <nav class="navbar navbar-expand-lg  ">
        <div class="container-fluid ">
          <!-- Brand and toggle get grouped for better mobile display -->
          <div class="navbar-header">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-navbar" aria-controls="main-navbar" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
              <span class="lni-menu"></span>
              <span class="lni-menu"></span>
              <span class="lni-menu"></span>
            </button>
            <a href="<?php echo base_url();?>index" class="navbar-brand"><img src="<?php echo base_url();?>home/assets/img/logo.png" alt=""></a>
          </div>
         <div class="collapse navbar-collapse">
    <ul class="navbar-nav mr-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" href="<?php echo base_url();?>/mybooking" style="text-transform: capitalize;">
           My Bookmark
            </a>
               </li>
              
              
              
              <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url(); ?>Welcome/myjobprofile/<?php echo $subscriber_id; ?>"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   My Job profile 
                </a>
              
              </li>
          
              
              <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url();?>/myjobapplication"  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                 MY job Application 
                </a>
              </li>
             
              <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url();?>/chat" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Chat 
                </a>
              </li>
               <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url();?>/Support" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Support 
                </a>
              </li>
                <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url(); ?>Welcome/accountsetting/<?php echo $subscriber_id; ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Account setting
                </a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link  " href="<?php echo base_url();?>/Welcome/logout" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Log Out
                </a>
              </li>
              
            
            </ul>
          
             <?php 
$userdata = $this->session->userdata(USER_SESSION);

if (!empty($userdata['id'])) { ?>
    <a class="nav-link  " href="#"   aria-haspopup="true" aria-expanded="false" id="openModal0001">
              <i class="lni-user"></i>Customer  Account</a>
              
<?php } else {  ?>
            <a class="nav-link  " href="https://clikkonn.com/clikkonn_web/login" style="color:orange" aria-haspopup="true" aria-expanded="false" id="openModal0001">
              <i class="lni-user"></i> Login / Sign Up</a>
              
              <?php } ?>
              
          
          </div>
        </div>
        <!-- Mobile Menu Start -->
        <ul class="mobile-menu">
          <div class="m-2"   style="
          display: flex;
          justify-content: center;
      ">
       
         
          
          
          </div>
          <li>
            <a href="#">
              Advertisement management
            </a>
            <ul class="dropdown">
              <li><a href="adlistinggrid.html">Ad Grid</a></li>
              <li><a href="adlistinglist.html">Ad Listing</a></li>
              <li><a href="ads-details.html">Listing Detail</a></li>
            </ul>
          </li>
          <li>
            <a href="#">Job listing</a>
            <ul class="dropdown">
              <li><a href="about.html">About Us</a></li>
              <li><a href="services.html">Services</a></li>
              <li><a href="ads-details.html">Ads Details</a></li>
              <li><a href="post-ads.html">Ads Post</a></li>
              <li><a href="pricing.html">Packages</a></li>
              <li><a href="testimonial.html">Testimonial</a></li>
              <li><a href="faq.html">FAQ</a></li>
              <li><a href="404.html">404</a></li>
            </ul>
          </li>
          <li>
            <a href="#">
              Enquiry</a>
            <ul class="dropdown">
              <li><a href="account-profile-setting.html"><i class="lni-home"></i> Account Home</a></li>
              <li><a href="account-myads.html"><i class="lni-wallet"></i> My Ads</a></li>
              <li><a href="account-favourite-ads.html"><i class="lni-heart"></i> Favourite ads</a></li>
              <li><a href="account-archived-ads.html"><i class="lni-folder"></i> Archived</a></li>
              <li><a href="login.html"><i class="lni-lock"></i> Log In</a></li>
              <li><a href="signup.html"><i class="lni-user"></i> Signup</a></li>
              <li><a href="forgot-password.html"><i class="lni-reload"></i> Forgot Password</a></li>
              <li><a href="account-close.html"><i class="lni-close"></i>Account close</a></li>
            </ul>
          </li>
          <li>
            <a href="#">
              Report</a>
            <ul class="dropdown">
              <li><a href="account-profile-setting.html"><i class="lni-home"></i> Account Home</a></li>
              <li><a href="account-myads.html"><i class="lni-wallet"></i> My Ads</a></li>
              <li><a href="account-favourite-ads.html"><i class="lni-heart"></i> Favourite ads</a></li>
              <li><a href="account-archived-ads.html"><i class="lni-folder"></i> Archived</a></li>
              <li><a href="login.html"><i class="lni-lock"></i> Log In</a></li>
              <li><a href="signup.html"><i class="lni-user"></i> Signup</a></li>
              <li><a href="forgot-password.html"><i class="lni-reload"></i> Forgot Password</a></li>
              <li><a href="account-close.html"><i class="lni-close"></i>Account close</a></li>
            </ul>
          </li>
          <li>
            <a href="#">
              Edity Profile</a>
          
          </li>
          <li>
            <a href="#">
              Log Out</a>
           
          </li>
          <div class="mt-4 m-2">
            <div style="display: flex;justify-content: space-between;color: #666666;">
              <div>
                App version:
              </div>
              <div>
                3.0.25
              </div>
            </div>
            <div class="social-icons" style="display: flex;justify-content: center;">
              <div style=" ">
                  <a href="" style="padding: 1px 1px;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 31 30" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M15.3475 0C7.20733 0 0.608398 6.59893 0.608398 14.7391C0.608398 22.8793 7.20733 29.4783 15.3475 29.4783C23.4877 29.4783 30.0867 22.8793 30.0867 14.7391C30.0867 6.59893 23.4877 0 15.3475 0ZM21.4899 9.67226C22.1664 9.85789 22.6992 10.4048 22.88 11.0994C23.2085 12.3583 23.2085 14.9849 23.2085 14.9849C23.2085 14.9849 23.2085 17.6114 22.88 18.8704C22.6992 19.565 22.1664 20.1119 21.4899 20.2976C20.264 20.6349 15.3476 20.6349 15.3476 20.6349C15.3476 20.6349 10.4313 20.6349 9.20527 20.2976C8.52879 20.1119 7.99604 19.565 7.81524 18.8704C7.48678 17.6114 7.48678 14.9849 7.48678 14.9849C7.48678 14.9849 7.48678 12.3583 7.81524 11.0994C7.99604 10.4048 8.52879 9.85789 9.20527 9.67226C10.4313 9.3349 15.3476 9.3349 15.3476 9.3349C15.3476 9.3349 20.264 9.3349 21.4899 9.67226Z"
                              fill="#667085" />
                          <path d="M13.873 17.687V12.7739L17.8035 15.2305L13.873 17.687Z" fill="#667085" />
                      </svg>
                  </a>
              </div>
              <div style=" ">
                  <a href="" style="padding: 1px 1px;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 34 34" fill="none">
                          <circle cx="17" cy="17" r="17" fill="#667085" />
                          <path
                              d="M20.8044 8H17.7709V20.2608C17.7709 21.7217 16.6041 22.9218 15.1522 22.9218C13.7003 22.9218 12.5335 21.7217 12.5335 20.2608C12.5335 18.8261 13.6743 17.6522 15.0744 17.6V14.5217C11.989 14.5739 9.5 17.1043 9.5 20.2608C9.5 23.4435 12.0409 26 15.1781 26C18.3153 26 20.8562 23.4174 20.8562 20.2608V13.9739C21.997 14.8087 23.3971 15.3044 24.875 15.3305V12.2522C22.5934 12.1739 20.8044 10.2957 20.8044 8Z"
                              fill="white" />
                      </svg>
                  </a>
              </div>
              <div style=" ">
                  <a href="" style="padding: 1px 1px;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 31 30" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M15.6522 0C7.51202 0 0.913086 6.59893 0.913086 14.7391C0.913086 22.8793 7.51202 29.4783 15.6522 29.4783C23.7924 29.4783 30.3913 22.8793 30.3913 14.7391C30.3913 6.59893 23.7924 0 15.6522 0ZM7.98878 12.2076H11.329V22.2436H7.98878V12.2076ZM11.5492 9.10307C11.5275 8.11905 10.8238 7.36957 9.68117 7.36957C8.5385 7.36957 7.79147 8.11905 7.79147 9.10307C7.79147 10.0667 8.51642 10.8378 9.63781 10.8378H9.65915C10.8238 10.8378 11.5492 10.0667 11.5492 9.10307ZM19.5291 11.9719C21.7271 11.9719 23.3749 13.4066 23.3749 16.4892L23.3748 22.2436H20.0347V16.8743C20.0347 15.5257 19.5513 14.6054 18.3422 14.6054C17.4194 14.6054 16.8697 15.2258 16.6283 15.825C16.54 16.0398 16.5183 16.339 16.5183 16.6389V22.2438H13.1777C13.1777 22.2438 13.2217 13.1496 13.1777 12.2079H16.5183V13.6294C16.9616 12.946 17.7556 11.9719 19.5291 11.9719Z"
                              fill="#667085" />
                      </svg>
                  </a>
              </div>
              <div style=" ">
                  <a href="" style="padding: 1px 1px;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 30 30" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M15.2606 0C7.12042 0 0.521484 6.59893 0.521484 14.7391C0.521484 22.8793 7.12042 29.4783 15.2606 29.4783C23.4008 29.4783 29.9997 22.8793 29.9997 14.7391C29.9997 6.59893 23.4008 0 15.2606 0ZM16.7971 15.3866V23.4054H13.4793V15.3869H11.8217V12.6235H13.4793V10.9644C13.4793 8.71008 14.4153 7.36957 17.0745 7.36957H19.2884V10.1332H17.9045C16.8694 10.1332 16.8009 10.5194 16.8009 11.2401L16.7971 12.6232H19.304L19.0107 15.3866H16.7971Z"
                              fill="#667085" />
                      </svg>
                  </a>
              </div>
              <div style=" ">
                  <a href="" style="padding: 1px 1px;">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 30 30" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M14.9569 0C6.81671 0 0.217773 6.59893 0.217773 14.7391C0.217773 22.8793 6.81671 29.4783 14.9569 29.4783C23.0971 29.4783 29.696 22.8793 29.696 14.7391C29.696 6.59893 23.0971 0 14.9569 0ZM11.7164 6.92587C12.5549 6.88772 12.8229 6.87838 14.9578 6.87838H14.9553C17.0909 6.87838 17.3578 6.88772 18.1963 6.92587C19.0332 6.9642 19.6047 7.09669 20.1059 7.29108C20.6234 7.4917 21.0606 7.76028 21.4979 8.19755C21.9352 8.63448 22.2038 9.07306 22.4052 9.59008C22.5984 10.0899 22.7311 10.6611 22.7704 11.498C22.8081 12.3365 22.8179 12.6044 22.8179 14.7393C22.8179 16.8742 22.8081 17.1415 22.7704 17.98C22.7311 18.8165 22.5984 19.3879 22.4052 19.8879C22.2038 20.4048 21.9352 20.8434 21.4979 21.2803C21.0611 21.7176 20.6232 21.9868 20.1064 22.1876C19.6062 22.382 19.0343 22.5145 18.1975 22.5528C17.359 22.5909 17.0918 22.6003 14.9568 22.6003C12.822 22.6003 12.5543 22.5909 11.7158 22.5528C10.8791 22.5145 10.3077 22.382 9.80753 22.1876C9.29083 21.9868 8.85226 21.7176 8.41548 21.2803C7.97838 20.8434 7.7098 20.4048 7.50885 19.8878C7.31462 19.3879 7.18213 18.8167 7.14365 17.9798C7.10565 17.1413 7.09615 16.8742 7.09615 14.7393C7.09615 12.6044 7.10598 12.3363 7.14348 11.4978C7.18115 10.6613 7.3138 10.0899 7.50869 9.58992C7.71013 9.07306 7.97871 8.63448 8.41598 8.19755C8.85291 7.76045 9.29149 7.49186 9.80851 7.29108C10.3083 7.09669 10.8796 6.9642 11.7164 6.92587Z"
                              fill="#667085" />
                          <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M14.2518 8.29493C14.3888 8.29472 14.5361 8.29479 14.695 8.29486L14.957 8.29493C17.0559 8.29493 17.3047 8.30247 18.1335 8.34013C18.9 8.37518 19.3159 8.50325 19.593 8.61085C19.9599 8.75333 20.2214 8.92365 20.4964 9.19878C20.7715 9.47391 20.9418 9.73594 21.0846 10.1028C21.1922 10.3796 21.3205 10.7955 21.3554 11.562C21.393 12.3907 21.4012 12.6396 21.4012 14.7375C21.4012 16.8354 21.393 17.0843 21.3554 17.913C21.3203 18.6794 21.1922 19.0954 21.0846 19.3722C20.9422 19.739 20.7715 20.0002 20.4964 20.2752C20.2213 20.5503 19.96 20.7206 19.593 20.8631C19.3163 20.9712 18.9 21.099 18.1335 21.134C17.3048 21.1717 17.0559 21.1799 14.957 21.1799C12.858 21.1799 12.6092 21.1717 11.7806 21.134C11.0141 21.0986 10.5981 20.9706 10.3209 20.863C9.95403 20.7205 9.692 20.5502 9.41687 20.275C9.14174 19.9999 8.97141 19.7385 8.82861 19.3715C8.72101 19.0947 8.59278 18.6788 8.5579 17.9123C8.52023 17.0836 8.5127 16.8347 8.5127 14.7355C8.5127 12.6363 8.52023 12.3887 8.5579 11.56C8.59294 10.7936 8.72101 10.3776 8.82861 10.1005C8.97109 9.73365 9.14174 9.47162 9.41687 9.19649C9.692 8.92135 9.95403 8.75103 10.3209 8.60823C10.598 8.50014 11.0141 8.3724 11.7806 8.33719C12.5057 8.30443 12.7868 8.29461 14.2518 8.29297V8.29493ZM19.1532 9.60012C18.6324 9.60012 18.2098 10.0222 18.2098 10.5431C18.2098 11.0639 18.6324 11.4864 19.1532 11.4864C19.6739 11.4864 20.0965 11.0639 20.0965 10.5431C20.0965 10.0223 19.6739 9.5998 19.1532 9.5998V9.60012ZM10.92 14.7393C10.92 12.51 12.7275 10.7025 14.9568 10.7024C17.1862 10.7024 18.9932 12.5099 18.9932 14.7393C18.9932 16.9687 17.1864 18.7754 14.957 18.7754C12.7276 18.7754 10.92 16.9687 10.92 14.7393Z"
                              fill="#667085" />
                          <path
                              d="M14.9572 12.1187C16.4043 12.1187 17.5775 13.2917 17.5775 14.739C17.5775 16.186 16.4043 17.3593 14.9572 17.3593C13.51 17.3593 12.3369 16.186 12.3369 14.739C12.3369 13.2917 13.51 12.1187 14.9572 12.1187Z"
                              fill="#667085" />
                      </svg>
                  </a>
              </div>
          </div>
          <div class="mt-2" style="display: flex;justify-content: space-between;color: #666666;">
            <div>
           <a href="">Terms & Conditions</a>
            </div>
            <div>
              <a href="">Privacy Policy</a>
               </div>
          </div>
          <div class="mt-2" style="text-align: center;">
            <span style="color:  #666666;">&copy; 2025 Clikkonn LLC. All rights reserved</span>
          </div>
          </div>
        </ul>
        <!-- Mobile Menu End -->
      </nav>
      <!-- Navbar End -->
      <!-- Hero Area Start -->
      <div class="container ">
           <div class="search-box00001 hidefromdekstopview">
    <!-- Replace the src with your red house icon path -->
    <img src="house-icon.png" alt="House Icon">
    <input type="text" placeholder="Search for anything">
    
    <svg xmlns="http://www.w3.org/2000/svg" class="fas fa-search00001 search-icon00001" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
      <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
    </svg>
  </div>
      </div>
      <div id="hero-area" class="heightfromotherpages">
        <div class="overlay"></div>
        <div class="container">
          <div class="row">
            <div class="col-md-12 col-lg-12 col-xs-12 text-center">
              <div class="contents">
                <h1 class="head-title">Welcome to <span class="year">clikkonn</span></h1>
                <p>India’s Marketplace to Get Konnected!</p>
                 <p>Looking to buy or sell? From used cars to smartphones, laptops to furniture — find it all, just around the corner.</p>
                 <p>Need a new home, job, or local service or want to list your business? We've got you covered — right here, in your city. Just a Click away.</p>
                  <p> 🔗 Clikk & Konnect</p>
                <div class="search-bar">
                  <fieldset>
                        <form class="search-form row" style="background-color:white;padding:5px">
                        
                      <div class="col-md-4 col-xl-4 col-lg-4 col-xs-12 col-12   " style=" padding-right:1px">
                        
                        <input type="text" name="customword" class="  cssforfieldcsstop" style="width:100%; " placeholder="What are you looking for">
                      </div>
                      
                      <div class="col-md-4 col-xl-4 col-lg-4 col-xs-12 col-12  cssfortopmargincol4" style="padding-left:1px !important ;padding-right:1px !important ">
                      
                        <div class=" " >
                          <select class="cssforfieldcsstop">
                            <option value="none">All Locations</option>
                            <option value="none">New York</option>
                            <option value="none">California</option>
                            <option value="none">Washington</option>
                            <option value="none">Birmingham</option>
                            <option value="none">Chicago</option>
                            <option value="none">Phoenix</option>
                          </select>
                        </div>
                      </div>
                     
                      <div class="col-md-4 col-xl-4 col-lg-4 col-xs-12 col-12 cssfordisplyflex " style="  padding-left:1px !important ;padding-right:1px !important">
                        <!--<i class="lni-layers"></i>-->
                        <div class="  cssforwidthmobileanddesktopview1 cssforwidth80 cssfortopmargincol4" style=" padding:1px !important">
                          <select class="cssforfieldcsstop" >
                            <option value="none">Select Categories</option>
                            <option value="none">Business Directory</option>
                            <option value="none">Job Listing</option>
                            <option value="none">Enquiry</option>
                            <option value="none">Real Estate</option>
                            <option value="none">Edit Profile</option>
                            <option value="none">Log Out</option>
                            <option value="none">Matrimonial</option>
                          </select>
                        </div>
                       
                      
                      
                   <div  class="cssforwidth20 cssfortopmargincol4" style="padding:1px !important">
                          <button  class="  cssforfieldcsstop1 " style="background-color:white" type="button">
                          <span>
                              <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
</svg>
                          </span>
                          </button>
                   </div>
                      </div>
                    </form>
                  </fieldset>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Hero Area End -->
    </header>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
