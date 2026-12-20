<!DOCTYPE html>
<html lang="en">

<head>
    <title>Create User</title>
   
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="description" content=""/>
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />
    <!-- Favicon icon -->
    <!-- <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon"> -->

    <!-- vendor css -->
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css">
    
    

</head>
<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->
	<?php 
include('header.php');
    ?>
	<!-- [ navigation menu ] end -->
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-blue">
		
			
				<div class="m-header">
					<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
					<a href="#!" class="b-brand">
						<!-- ========   change your logo hear   ============ -->
						<!-- <img src="assets/images/logo.png" alt="" class="logo">
						<img src="assets/images/logo-icon.png" alt="" class="logo-thumb"> -->
					</a>
					<a href="#!" class="mob-toggler">
						<i class="feather icon-more-vertical"></i>
					</a>
				</div>
				<div class="collapse navbar-collapse">
					<ul class="navbar-nav mr-auto">
						<li class="nav-item">
							<a href="#!" class="pop-search"><i class="feather icon-search"></i></a>
							<div class="search-bar">
								<input type="text" class="form-control border-0 shadow-none" placeholder="Search hear">
								<button type="button" class="close" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
						</li>
					</ul>
					<ul class="navbar-nav ml-auto">
						<li>
							<div class="dropdown">
								<a class="dropdown-toggle" href="#" data-toggle="dropdown"><i class="icon feather icon-bell"></i></a>
								<div class="dropdown-menu dropdown-menu-right notification">
									<div class="noti-head">
										<h6 class="d-inline-block m-b-0">Notifications</h6>
										<div class="float-right">
											<a href="#!" class="m-r-10">mark as read</a>
											<a href="#!">clear all</a>
										</div>
									</div>
									<ul class="noti-body">
										<li class="n-title">
											<p class="m-b-0">NEW</p>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>John Doe</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>5 min</span></p>
													<p>New ticket Added</p>
												</div>
											</div>
										</li>
										<li class="n-title">
											<p class="m-b-0">EARLIER</p>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>10 min</span></p>
													<p>Prchace New Theme and make payment</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-1.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Sara Soudein</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>12 min</span></p>
													<p>currently login</p>
												</div>
											</div>
										</li>
										<li class="notification">
											<div class="media">
												<img class="img-radius" src="assets/images/user/avatar-2.jpg" alt="Generic placeholder image">
												<div class="media-body">
													<p><strong>Joseph William</strong><span class="n-time text-muted"><i class="icon feather icon-clock m-r-10"></i>30 min</span></p>
													<p>Prchace New Theme and make payment</p>
												</div>
											</div>
										</li>
									</ul>
									<div class="noti-footer">
										<a href="#!">show all</a>
									</div>
								</div>
							</div>
						</li>
						<li>
							<div class="dropdown drp-user">
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<i class="feather icon-user"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-right profile-notification">
									<div class="pro-head">
										<img src="assets/images/user/avatar-1.jpg" class="img-radius" alt="User-Profile-Image">
										<span>John Doe</span>
										<a href="auth-signin.html" class="dud-logout" title="Logout">
											<i class="feather icon-log-out"></i>
										</a>
									</div>
									<ul class="pro-body">
										<li><a href="user-profile.html" class="dropdown-item"><i class="feather icon-user"></i> Profile</a></li>
										<li><a href="email_inbox.html" class="dropdown-item"><i class="feather icon-mail"></i> My Messages</a></li>
										<li><a href="auth-signin.html" class="dropdown-item"><i class="feather icon-lock"></i> Lock Screen</a></li>
									</ul>
								</div>
							</div>
						</li>
					</ul>
				</div>
				
			
	</header>
	<!-- [ Header ] end -->
	
	

<section class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Create User</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Components</a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Elements</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
            <!-- [ form-element ] start -->
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>PERSONAL INFORMATION</h5>
                    </div>
                    <div class="card-body">
                        
<form role="form" enctype="multipart/form-data" method="post" action=""> <!-- Ensure the action is the same page -->
     
  <div class="row">
        <div class="col-md-4">
            <div class="form-group">
                <label for="role">Image</label>
                <input type="file" class="form-control" id="role" placeholder="Enter Role" value="<?php echo !empty($tax_data['image']) ? $tax_data['image'] : ''; ?>" name="image">
            </div>
        </div>
    </div>
  
   <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Visa Country</label><br>
			<select class="form-control">
			<option class="form-control">NEW ZEALAND</option>
			</select>
        </div>
     
       <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Visa Type</label><br>
			<select class="form-control">
			<option class="form-control">Student</option>
			<option class="form-control">Visa</option>
			<option class="form-control">Unsuccessfull</option>
			</select>
        </div>

    </div>
   
    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">First Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['full_name']) ? $tax_data['full_name'] : ''; ?>" name="full_name" aria-describedby="emailHelp" placeholder="Enter First Name" required>
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Middle  Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['middle_name']) ? $tax_data['middle_name'] : ''; ?>" name="middle_name" aria-describedby="emailHelp" placeholder="Enter Middle Name" required>
        </div>

    </div>
<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Last Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['last_name']) ? $tax_data['last_name'] : ''; ?>" name="last_name" aria-describedby="emailHelp" placeholder="Enter Last Name" required>
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Other Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['othername']) ? $tax_data['othername'] : ''; ?>" name="othername" aria-describedby="emailHelp" placeholder="Enter Other Name" required>
        </div>

    </div>
    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Primary Email</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['email']) ? $tax_data['email'] : ''; ?>" name="email" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Secondary Email</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['semail']) ? $tax_data['semail'] : ''; ?>" name="semail" aria-describedby="emailHelp">
        </div>

    </div>

    <div class="row">
	 <div class="col-md-6 mt-3">
            <label for="attachment">Other Email</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['oemail']) ? $tax_data['oemail'] : ''; ?>" name="oemail" aria-describedby="emailHelp" required>
        </div><div class="col-md-6 mt-3">
            <label for="password">Gender</label>
<select name="gender" class="form-control">
<option class="form-control">--Select Gender--</option>
			<option value="male" class="form-control">Male</option>
						<option value="female" class="form-control">Female</option>

			</select>
			        </div>

       
    </div>
 <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Date OF Birth</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['dob']) ? $tax_data['dob'] : ''; ?>" name="dob" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Address</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['address']) ? $tax_data['address'] : ''; ?>" name="address" aria-describedby="emailHelp">
        </div>

    </div>
<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Deal Worth</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['deal_worth']) ? $tax_data['deal_worth'] : ''; ?>" name="deal_worth" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Mobile Phone</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['mobile_no']) ? $tax_data['mobile_no'] : ''; ?>" name="mobile_no" aria-describedby="emailHelp">
        </div>

    </div>
		<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Secondary  Mobile</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['smobile']) ? $tax_data['smobile'] : ''; ?>" name="smobile" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Overseas Mobile #</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['omobile']) ? $tax_data['omobile'] : ''; ?>" name="omobile" aria-describedby="emailHelp">
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Land Line
</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['landline']) ? $tax_data['landline'] : ''; ?>" name="landline" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Other Contact Information</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['ocontact']) ? $tax_data['ocontact'] : ''; ?>" name="ocontact" aria-describedby="emailHelp">
        </div>

    </div>
    <div class="row">

        
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Number Of Dependent Children
</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['dchidren']) ? $tax_data['dchidren'] : ''; ?>" name="dchidren" aria-describedby="emailHelp">
        </div>

    </div>
<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">National ID

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['nationalid']) ? $tax_data['nationalid'] : ''; ?>" name="nationalid" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Sale Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['sale_date']) ? $tax_data['sale_date'] : ''; ?>" name="sale_date" aria-describedby="emailHelp">
        </div>

    </div><br>
	                        <h5>BILLING ADDRESS</h5>
<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Contact Person

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['contact_person']) ? $tax_data['contact_person'] : ''; ?>" name="contact_person" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">House</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['house']) ? $tax_data['house'] : ''; ?>" name="house" aria-describedby="emailHelp">
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Street

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['street']) ? $tax_data['street'] : ''; ?>" name="street" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Suburb</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['Suburb']) ? $tax_data['Suburb'] : ''; ?>" name="Suburb" aria-describedby="emailHelp">
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">City

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['city']) ? $tax_data['city'] : ''; ?>" name="city" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Country</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['country']) ? $tax_data['country'] : ''; ?>" name="country" aria-describedby="emailHelp">
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Postal Code


</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['postal_code']) ? $tax_data['postal_code'] : ''; ?>" name="postal_code" aria-describedby="emailHelp" >
        </div>
</div>


<br>
	                        <h5>PASSPORT DETAIL</h5>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Passport Number
</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['passport_no']) ? $tax_data['passport_no'] : ''; ?>" name="passport_no" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Country Of Issue
</label>
<select name="country_of_issue" class="form-control">
    <option value="">--Select Country--</option>
    <option value="Afghanistan">Afghanistan</option>
    <option value="Albania">Albania</option>
    <option value="Algeria">Algeria</option>
    <option value="Andorra">Andorra</option>
    <option value="Angola">Angola</option>
    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
    <option value="Argentina">Argentina</option>
    <option value="Armenia">Armenia</option>
    <option value="Australia">Australia</option>
    <option value="Austria">Austria</option>
    <option value="Azerbaijan">Azerbaijan</option>
    <option value="Bahamas">Bahamas</option>
    <option value="Bahrain">Bahrain</option>
    <option value="Bangladesh">Bangladesh</option>
    <option value="Barbados">Barbados</option>
    <option value="Belarus">Belarus</option>
    <option value="Belgium">Belgium</option>
    <option value="Belize">Belize</option>
    <option value="Benin">Benin</option>
    <option value="Bhutan">Bhutan</option>
    <option value="Bolivia">Bolivia</option>
    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
    <option value="Botswana">Botswana</option>
    <option value="Brazil">Brazil</option>
    <option value="Brunei">Brunei</option>
    <option value="Bulgaria">Bulgaria</option>
    <option value="Burkina Faso">Burkina Faso</option>
    <option value="Burundi">Burundi</option>
    <option value="Cabo Verde">Cabo Verde</option>
    <option value="Cambodia">Cambodia</option>
    <option value="Cameroon">Cameroon</option>
    <option value="Canada">Canada</option>
    <option value="Central African Republic">Central African Republic</option>
    <option value="Chad">Chad</option>
    <option value="Chile">Chile</option>
    <option value="China">China</option>
    <option value="Colombia">Colombia</option>
    <option value="Comoros">Comoros</option>
    <option value="Congo (Congo-Brazzaville)">Congo</option>
    <option value="Congo (Congo-Kinshasa)">Congo (Kinshasa)</option>
    <option value="Costa Rica">Costa Rica</option>
    <option value="Croatia">Croatia</option>
    <option value="Cuba">Cuba</option>
    <option value="Cyprus">Cyprus</option>
    <option value="Czech Republic (Czechia)">Czech Republic</option>
    <option value="Denmark">Denmark</option>
    <option value="Djibouti">Djibouti</option>
    <option value="Dominica">Dominica</option>
    <option value="Dominican Republic">Dominican Republic</option>
    <option value="Ecuador">Ecuador</option>
    <option value="Egypt">Egypt</option>
    <option value="El Salvador">El Salvador</option>
    <option value="Equatorial Guinea">Equatorial Guinea</option>
    <option value="Eritrea">Eritrea</option>
    <option value="Estonia">Estonia</option>
    <option value="Eswatini (fmr. "Swaziland")">Eswatini</option>
    <option value="Ethiopia">Ethiopia</option>
    <option value="Fiji">Fiji</option>
    <option value="Finland">Finland</option>
    <option value="France">France</option>
    <option value="Gabon">Gabon</option>
    <option value="Gambia">Gambia</option>
    <option value="Georgia">Georgia</option>
    <option value="Germany">Germany</option>
    <option value="Ghana">Ghana</option>
    <option value="Greece">Greece</option>
    <option value="Grenada">Grenada</option>
    <option value="Guatemala">Guatemala</option>
    <option value="Guinea">Guinea</option>
    <option value="Guinea-Bissau">Guinea-Bissau</option>
    <option value="Guyana">Guyana</option>
    <option value="Haiti">Haiti</option>
    <option value="Honduras">Honduras</option>
    <option value="Hungary">Hungary</option>
    <option value="Iceland">Iceland</option>
    <option value="India">India</option>
    <option value="Indonesia">Indonesia</option>
    <option value="Iran">Iran</option>
    <option value="Iraq">Iraq</option>
    <option value="Ireland">Ireland</option>
    <option value="Israel">Israel</option>
    <option value="Italy">Italy</option>
    <option value="Jamaica">Jamaica</option>
    <option value="Japan">Japan</option>
    <option value="Jordan">Jordan</option>
    <option value="Kazakhstan">Kazakhstan</option>
    <option value="Kenya">Kenya</option>
    <option value="Kiribati">Kiribati</option>
    <option value="Korea (North)">North Korea</option>
    <option value="Korea (South)">South Korea</option>
    <option value="Kuwait">Kuwait</option>
    <option value="Kyrgyzstan">Kyrgyzstan</option>
    <option value="Laos">Laos</option>
    <option value="Latvia">Latvia</option>
    <option value="Lebanon">Lebanon</option>
    <option value="Lesotho">Lesotho</option>
    <option value="Liberia">Liberia</option>
    <option value="Libya">Libya</option>
    <option value="Liechtenstein">Liechtenstein</option>
    <option value="Lithuania">Lithuania</option>
    <option value="Luxembourg">Luxembourg</option>
    <option value="Madagascar">Madagascar</option>
    <option value="Malawi">Malawi</option>
    <option value="Malaysia">Malaysia</option>
    <option value="Maldives">Maldives</option>
    <option value="Mali">Mali</option>
    <option value="Malta">Malta</option>
    <option value="Marshall Islands">Marshall Islands</option>
    <option value="Mauritania">Mauritania</option>
    <option value="Mauritius">Mauritius</option>
    <option value="Mexico">Mexico</option>
    <option value="Micronesia">Micronesia</option>
    <option value="Moldova">Moldova</option>
    <option value="Monaco">Monaco</option>
    <option value="Mongolia">Mongolia</option>
    <option value="Montenegro">Montenegro</option>
    <option value="Morocco">Morocco</option>
    <option value="Mozambique">Mozambique</option>
    <option value="Myanmar (formerly Burma)">Myanmar</option>
    <option value="Namibia">Namibia</option>
    <option value="Nauru">Nauru</option>
    <option value="Nepal">Nepal</option>
    <option value="Netherlands">Netherlands</option>
    <option value="New Zealand">New Zealand</option>
    <option value="Nicaragua">Nicaragua</option>
    <option value="Niger">Niger</option>
    <option value="Nigeria">Nigeria</option>
    <option value="North Macedonia">North Macedonia</option>
    <option value="Norway">Norway</option>
    <option value="Oman">Oman</option>
    <option value="Pakistan">Pakistan</option>
    <option value="Palau">Palau</option>
    <option value="Panama">Panama</option>
    <option value="Papua New Guinea">Papua New Guinea</option>
    <option value="Paraguay">Paraguay</option>
    <option value="Peru">Peru</option>
    <option value="Philippines">Philippines</option>
    <option value="Poland">Poland</option>
    <option value="Portugal">Portugal</option>
    <option value="Qatar">Qatar</option>
    <option value="Romania">Romania</option>
    <option value="Russia">Russia</option>
    <option value="Rwanda">Rwanda</option>
    <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
    <option value="Saint Lucia">Saint Lucia</option>
    <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
    <option value="Samoa">Samoa</option>
    <option value="San Marino">San Marino</option>
    <option value="Sao Tome and Principe">Sao Tome and Principe</option>
    <option value="Saudi Arabia">Saudi Arabia</option>
    <option value="Senegal">Senegal</option>
    <option value="Serbia">Serbia</option>
    <option value="Seychelles">Seychelles</option>
    <option value="Sierra Leone">Sierra Leone</option>
    <option value="Singapore">Singapore</option>
    <option value="Slovakia">Slovakia</option>
    <option value="Slovenia">Slovenia</option>
    <option value="Solomon Islands">Solomon Islands</option>
    <option value="Somalia">Somalia</option>
    <option value="South Africa">South Africa</option>
    <option value="South Sudan">South Sudan</option>
    <option value="Spain">Spain</option>
    <option value="Sri Lanka">Sri Lanka</option>
    <option value="Sudan">Sudan</option>
    <option value="Suriname">Suriname</option>
    <option value="Sweden">Sweden</option>
    <option value="Switzerland">Switzerland</option>
    <option value="Syria">Syria</option>
    <option value="Taiwan">Taiwan</option>
    <option value="Tajikistan">Tajikistan</option>
    <option value="Tanzania">Tanzania</option>
    <option value="Thailand">Thailand</option>
    <option value="Timor-Leste">Timor-Leste</option>
    <option value="Togo">Togo</option>
    <option value="Tonga">Tonga</option>
    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
    <option value="Tunisia">Tunisia</option>
    <option value="Turkey">Turkey</option>
    <option value="Turkmenistan">Turkmenistan</option>
    <option value="Tuvalu">Tuvalu</option>
    <option value="Uganda">Uganda</option>
    <option value="Ukraine">Ukraine</option>
    <option value="United Arab Emirates">United Arab Emirates</option>
    <option value="United Kingdom">United Kingdom</option>
    <option value="United States of America">United States of America</option>
    <option value="Uruguay">Uruguay</option>
    <option value="Uzbekistan">Uzbekistan</option>
    <option value="Vanuatu">Vanuatu</option>
    <option value="Vatican City">Vatican City</option>
    <option value="Venezuela">Venezuela</option>
    <option value="Vietnam">Vietnam</option>
    <option value="Yemen">Yemen</option>
    <option value="Zambia">Zambia</option>
    <option value="Zimbabwe">Zimbabwe</option>
</select>
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Password Issue Date

</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['password_issue_date']) ? $tax_data['password_issue_date'] : ''; ?>" name="password_issue_date" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Passport Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['password_expiry_date']) ? $tax_data['password_expiry_date'] : ''; ?>" name="password_expiry_date" aria-describedby="emailHelp">
        </div>

    </div>
	 <h5>Second PASSPORT DETAIL</h5>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1"> Second Passport Number
</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['s_password_no']) ? $tax_data['s_password_no'] : ''; ?>" name="s_password_no" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Second Country Of Issue
</label>
<select name="scountry_of_issue" class="form-control">
    <option value="">--Select Country--</option>
    <option value="Afghanistan">Afghanistan</option>
    <option value="Albania">Albania</option>
    <option value="Algeria">Algeria</option>
    <option value="Andorra">Andorra</option>
    <option value="Angola">Angola</option>
    <option value="Antigua and Barbuda">Antigua and Barbuda</option>
    <option value="Argentina">Argentina</option>
    <option value="Armenia">Armenia</option>
    <option value="Australia">Australia</option>
    <option value="Austria">Austria</option>
    <option value="Azerbaijan">Azerbaijan</option>
    <option value="Bahamas">Bahamas</option>
    <option value="Bahrain">Bahrain</option>
    <option value="Bangladesh">Bangladesh</option>
    <option value="Barbados">Barbados</option>
    <option value="Belarus">Belarus</option>
    <option value="Belgium">Belgium</option>
    <option value="Belize">Belize</option>
    <option value="Benin">Benin</option>
    <option value="Bhutan">Bhutan</option>
    <option value="Bolivia">Bolivia</option>
    <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
    <option value="Botswana">Botswana</option>
    <option value="Brazil">Brazil</option>
    <option value="Brunei">Brunei</option>
    <option value="Bulgaria">Bulgaria</option>
    <option value="Burkina Faso">Burkina Faso</option>
    <option value="Burundi">Burundi</option>
    <option value="Cabo Verde">Cabo Verde</option>
    <option value="Cambodia">Cambodia</option>
    <option value="Cameroon">Cameroon</option>
    <option value="Canada">Canada</option>
    <option value="Central African Republic">Central African Republic</option>
    <option value="Chad">Chad</option>
    <option value="Chile">Chile</option>
    <option value="China">China</option>
    <option value="Colombia">Colombia</option>
    <option value="Comoros">Comoros</option>
    <option value="Congo (Congo-Brazzaville)">Congo</option>
    <option value="Congo (Congo-Kinshasa)">Congo (Kinshasa)</option>
    <option value="Costa Rica">Costa Rica</option>
    <option value="Croatia">Croatia</option>
    <option value="Cuba">Cuba</option>
    <option value="Cyprus">Cyprus</option>
    <option value="Czech Republic (Czechia)">Czech Republic</option>
    <option value="Denmark">Denmark</option>
    <option value="Djibouti">Djibouti</option>
    <option value="Dominica">Dominica</option>
    <option value="Dominican Republic">Dominican Republic</option>
    <option value="Ecuador">Ecuador</option>
    <option value="Egypt">Egypt</option>
    <option value="El Salvador">El Salvador</option>
    <option value="Equatorial Guinea">Equatorial Guinea</option>
    <option value="Eritrea">Eritrea</option>
    <option value="Estonia">Estonia</option>
    <option value="Eswatini (fmr. "Swaziland")">Eswatini</option>
    <option value="Ethiopia">Ethiopia</option>
    <option value="Fiji">Fiji</option>
    <option value="Finland">Finland</option>
    <option value="France">France</option>
    <option value="Gabon">Gabon</option>
    <option value="Gambia">Gambia</option>
    <option value="Georgia">Georgia</option>
    <option value="Germany">Germany</option>
    <option value="Ghana">Ghana</option>
    <option value="Greece">Greece</option>
    <option value="Grenada">Grenada</option>
    <option value="Guatemala">Guatemala</option>
    <option value="Guinea">Guinea</option>
    <option value="Guinea-Bissau">Guinea-Bissau</option>
    <option value="Guyana">Guyana</option>
    <option value="Haiti">Haiti</option>
    <option value="Honduras">Honduras</option>
    <option value="Hungary">Hungary</option>
    <option value="Iceland">Iceland</option>
    <option value="India">India</option>
    <option value="Indonesia">Indonesia</option>
    <option value="Iran">Iran</option>
    <option value="Iraq">Iraq</option>
    <option value="Ireland">Ireland</option>
    <option value="Israel">Israel</option>
    <option value="Italy">Italy</option>
    <option value="Jamaica">Jamaica</option>
    <option value="Japan">Japan</option>
    <option value="Jordan">Jordan</option>
    <option value="Kazakhstan">Kazakhstan</option>
    <option value="Kenya">Kenya</option>
    <option value="Kiribati">Kiribati</option>
    <option value="Korea (North)">North Korea</option>
    <option value="Korea (South)">South Korea</option>
    <option value="Kuwait">Kuwait</option>
    <option value="Kyrgyzstan">Kyrgyzstan</option>
    <option value="Laos">Laos</option>
    <option value="Latvia">Latvia</option>
    <option value="Lebanon">Lebanon</option>
    <option value="Lesotho">Lesotho</option>
    <option value="Liberia">Liberia</option>
    <option value="Libya">Libya</option>
    <option value="Liechtenstein">Liechtenstein</option>
    <option value="Lithuania">Lithuania</option>
    <option value="Luxembourg">Luxembourg</option>
    <option value="Madagascar">Madagascar</option>
    <option value="Malawi">Malawi</option>
    <option value="Malaysia">Malaysia</option>
    <option value="Maldives">Maldives</option>
    <option value="Mali">Mali</option>
    <option value="Malta">Malta</option>
    <option value="Marshall Islands">Marshall Islands</option>
    <option value="Mauritania">Mauritania</option>
    <option value="Mauritius">Mauritius</option>
    <option value="Mexico">Mexico</option>
    <option value="Micronesia">Micronesia</option>
    <option value="Moldova">Moldova</option>
    <option value="Monaco">Monaco</option>
    <option value="Mongolia">Mongolia</option>
    <option value="Montenegro">Montenegro</option>
    <option value="Morocco">Morocco</option>
    <option value="Mozambique">Mozambique</option>
    <option value="Myanmar (formerly Burma)">Myanmar</option>
    <option value="Namibia">Namibia</option>
    <option value="Nauru">Nauru</option>
    <option value="Nepal">Nepal</option>
    <option value="Netherlands">Netherlands</option>
    <option value="New Zealand">New Zealand</option>
    <option value="Nicaragua">Nicaragua</option>
    <option value="Niger">Niger</option>
    <option value="Nigeria">Nigeria</option>
    <option value="North Macedonia">North Macedonia</option>
    <option value="Norway">Norway</option>
    <option value="Oman">Oman</option>
    <option value="Pakistan">Pakistan</option>
    <option value="Palau">Palau</option>
    <option value="Panama">Panama</option>
    <option value="Papua New Guinea">Papua New Guinea</option>
    <option value="Paraguay">Paraguay</option>
    <option value="Peru">Peru</option>
    <option value="Philippines">Philippines</option>
    <option value="Poland">Poland</option>
    <option value="Portugal">Portugal</option>
    <option value="Qatar">Qatar</option>
    <option value="Romania">Romania</option>
    <option value="Russia">Russia</option>
    <option value="Rwanda">Rwanda</option>
    <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
    <option value="Saint Lucia">Saint Lucia</option>
    <option value="Saint Vincent and the Grenadines">Saint Vincent and the Grenadines</option>
    <option value="Samoa">Samoa</option>
    <option value="San Marino">San Marino</option>
    <option value="Sao Tome and Principe">Sao Tome and Principe</option>
    <option value="Saudi Arabia">Saudi Arabia</option>
    <option value="Senegal">Senegal</option>
    <option value="Serbia">Serbia</option>
    <option value="Seychelles">Seychelles</option>
    <option value="Sierra Leone">Sierra Leone</option>
    <option value="Singapore">Singapore</option>
    <option value="Slovakia">Slovakia</option>
    <option value="Slovenia">Slovenia</option>
    <option value="Solomon Islands">Solomon Islands</option>
    <option value="Somalia">Somalia</option>
    <option value="South Africa">South Africa</option>
    <option value="South Sudan">South Sudan</option>
    <option value="Spain">Spain</option>
    <option value="Sri Lanka">Sri Lanka</option>
    <option value="Sudan">Sudan</option>
    <option value="Suriname">Suriname</option>
    <option value="Sweden">Sweden</option>
    <option value="Switzerland">Switzerland</option>
    <option value="Syria">Syria</option>
    <option value="Taiwan">Taiwan</option>
    <option value="Tajikistan">Tajikistan</option>
    <option value="Tanzania">Tanzania</option>
    <option value="Thailand">Thailand</option>
    <option value="Timor-Leste">Timor-Leste</option>
    <option value="Togo">Togo</option>
    <option value="Tonga">Tonga</option>
    <option value="Trinidad and Tobago">Trinidad and Tobago</option>
    <option value="Tunisia">Tunisia</option>
    <option value="Turkey">Turkey</option>
    <option value="Turkmenistan">Turkmenistan</option>
    <option value="Tuvalu">Tuvalu</option>
    <option value="Uganda">Uganda</option>
    <option value="Ukraine">Ukraine</option>
    <option value="United Arab Emirates">United Arab Emirates</option>
    <option value="United Kingdom">United Kingdom</option>
    <option value="United States of America">United States of America</option>
    <option value="Uruguay">Uruguay</option>
    <option value="Uzbekistan">Uzbekistan</option>
    <option value="Vanuatu">Vanuatu</option>
    <option value="Vatican City">Vatican City</option>
    <option value="Venezuela">Venezuela</option>
    <option value="Vietnam">Vietnam</option>
    <option value="Yemen">Yemen</option>
    <option value="Zambia">Zambia</option>
    <option value="Zimbabwe">Zimbabwe</option>
</select>
        </div>

    </div>
	<div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1"> Second Password Issue Date

</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['spassword_issue_date']) ? $tax_data['spassword_issue_date'] : ''; ?>" name="spassword_issue_date" aria-describedby="emailHelp" >
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Second Passport Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['spassword_expiry_date']) ? $tax_data['spassword_expiry_date'] : ''; ?>" name="spassword_expiry_date" aria-describedby="emailHelp">
        </div>

    </div>
    <br>
    <h5>CURRENT VISA DETAIL<h5>
<div class="row">

               <div class="col-md-6 mt-3">
            <label for="password">unit</label>
<select class="custom-select2 form-control"  name="visa_type" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
                                                <?php 
                    if(!empty($taxlist2)){
                      foreach($taxlist2 as $key=> $value){
                          $duration1='';
                                if($value['id'] ==  $tax_data['name'] ){
                                     $duration1= 'selected';
								}          
  ?>
              
                          
<option>--select unit--</option>
      <option    value="<?php echo $value['id'];  ?>" <?php echo  $duration1; ?> <?php echo !empty($area_data['name']) && $area_data['name']==$value['unit']    ?> ><?php echo $value['unit']  ;?></option>
     
                                            <?php
                      }
                    }
                  ?>
                                                            </select>        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Second Passport Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['spassword_expiry_date']) ? $tax_data['spassword_expiry_date'] : ''; ?>" name="spassword_expiry_date" aria-describedby="emailHelp">
        </div>

    </div>

	
	
        <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" name="submit" class="btn btn-primary mt-5">Submit</button>
</form>

                             </div>
                            </div>
                        </div>



    <!-- Required Js -->
    <script src="<?php echo base_url();?>home/assets/js/vendor-all.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/plugins/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/ripple.js"></script>
    <script src="<?php echo base_url();?>home/assets/js/pcoded.min.js"></script>

<!-- Apex Chart -->
<script src="<?php echo base_url();?>home/assets/js/plugins/apexcharts.min.js"></script>


<!-- custom-chart js -->
<script src="<?php echo base_url();?>home/assets/js/pages/dashboard-main.js"></script>
<script>
    $(document).ready(function() {
        // Dummy data, replace with actual data from your controller
        var managers = <?php echo json_encode($taxlist3); ?>;
        var engineers = []; // Populate with actual data if available

        function updateDropdowns() {
            var selectedBusinessArea = $('#busi_area').val();

            // Clear existing options
            $('#assign_man').empty().append('<option value="">--select option--</option>');

            // Filter and populate Managers
            $.each(managers, function(index, manager) {
                if (manager.busi_area == selectedBusinessArea) {
                    var selected = (manager.id == <?php echo json_encode($tax_data['assign_man']); ?>) ? 'selected' : '';
                    $('#assign_man').append('<option value="'+manager.id+'" '+selected+'>'+manager.full_name+'</option>');
                }
            });

            // Optionally, populate Engineers if applicable
            $('#assign_engg').empty().append('<option value="">--select option--</option>');
            $.each(engineers, function(index, engineer) {
                if (engineer.busi_area == selectedBusinessArea) {
                    $('#assign_engg').append('<option value="'+engineer.id+'">'+engineer.full_name+'</option>');
                }
            });
        }

        // Call the function on page load
        updateDropdowns();

        // Bind the function to the change event of the Business Area dropdown
        $('#busi_area').change(function() {
            updateDropdowns();
        });
    });
</script>


</body>

</html>
