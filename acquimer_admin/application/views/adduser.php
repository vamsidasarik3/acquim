<?php
$page_title = 'Create Client Management';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Create Client Management
            
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">Advanced Elements</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">

              <div class="box box-danger">
                <div class="box-header">
                    <div style="float: right;">
                        <a href="<?php echo base_url();?>home/assets/pages/tables/data.html" >
                        <button  class="btn btn-danger">Back</button>
                      </a>
                      </div>
                </div>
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
    <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Client Source

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['client_source']) ? $tax_data['client_source'] : ''; ?>" name="client_source" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Source Description</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['sdecription']) ? $tax_data['sdecription'] : ''; ?>" name="sdecription" aria-describedby="emailHelp">
        </div>

    </div>
     <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Job Sector

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['job_sector']) ? $tax_data['job_sector'] : ''; ?>" name="job_sector" aria-describedby="emailHelp" >
        </div>
     
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Occupation</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['occupation']) ? $tax_data['occupation'] : ''; ?>" name="occupation" aria-describedby="emailHelp">
        </div>

    </div>
     <div class="row">

        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Company

</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['company']) ? $tax_data['company'] : ''; ?>" name="company" aria-describedby="emailHelp" >
        </div>
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

<div class="col-md-12 mt-3">
    <label for="ticket_descript">Note</label>
    <textarea name="note" id="note">
        <?php echo isset($tax_data['note']) ? $tax_data['note'] : ''; ?>
    </textarea>
</div>
</div>
 <br><br>
<script>
    // Initialize CKEditor 5 on the textarea with id 'note'
    ClassicEditor
        .create(document.querySelector('#note'))
        .catch(error => {
            console.error(error);
        });
</script>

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
            <label for="password">Visa Type</label>
<select class="custom-select2 form-control"  name="visa_type" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
                                                <?php 
                    if(!empty($taxlist2)){
                      foreach($taxlist2 as $key=> $value){
                          $duration1='';
                                if($value['id'] ==  $tax_data['name'] ){
                                     $duration1= 'selected';
								}          
  ?>
              
                          
<option>--Select Visa Type--</option>
      <option    value="<?php echo $value['id'];  ?>" <?php echo  $duration1; ?> <?php echo !empty($area_data['name']) && $area_data['name']==$value['name']    ?> ><?php echo $value['name']  ;?></option>
     
                                            <?php
                      }
                    }
                  ?>
                                                            </select>        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Current Visa Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['vexp_date']) ? $tax_data['vexp_date'] : ''; ?>" name="vexp_date" aria-describedby="emailHelp">
        </div>

    </div>
<div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Travel Conditions Valid To</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['condition_valid']) ? $tax_data['condition_valid'] : ''; ?>" name="condition_valid" aria-describedby="emailHelp">
        </div>
    </div>
    <h5>MEDICAL DETAIL<h5>
    <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">NZER#</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['nzer']) ? $tax_data['nzer'] : ''; ?>" name="nzer" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Medical Certificate Issue Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['mcid']) ? $tax_data['mcid'] : ''; ?>" name="condition_valid" aria-describedby="emailHelp">
        </div>
    </div>
     <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Medical Certificate Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['mced']) ? $tax_data['mced'] : ''; ?>" name="mced" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Medical Grading</label>
<select name="medical_g" class="form-control">
			<option class="form-control" value="A">A</option>
			<option class="form-control" value="AB">AB</option>
			<option class="form-control" value="B" >B</option>
			</select>        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Xray Issue Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['xray_issue_date']) ? $tax_data['xray_issue_date'] : ''; ?>" name="xray_issue_date" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Xray Expiry Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['xray_expiry_date']) ? $tax_data['xray_expiry_date'] : ''; ?>" name="xray_expiry_date" aria-describedby="emailHelp">
        </div>
    </div>
     <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Xray Grading</label>
<select name="xray_grading" class="form-control">
			<option class="form-control" value="A">A</option>
			<option class="form-control" value="AB">AB</option>
			<option class="form-control" value="B" >B</option>
			</select>     
               </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Medical Notes</label>
		<select name="medical_note" class="form-control">
			<option class="form-control" value="ASH">ASH</option>
			<option class="form-control" value="ASH With Condition">ASH With Condition</option>
			<option class="form-control" value="NOT ASH" >NOT ASH</option>
			</select>      
        </div>
    </div>
    <h5>POLICE CERTIFICATE INFO</h5>
     <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">POLICE CERTIFICATE Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['police_certificate']) ? $tax_data['police_certificate'] : ''; ?>" name="police_certificate" aria-describedby="emailHelp">
           
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Country</label>
<select name="certificate_country" class="form-control">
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
    <h5>INZ LOGIN DETAILS</h5>
 <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Client Number</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['client_number']) ? $tax_data['client_number'] : ''; ?>" name="client_number" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Username</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['username']) ? $tax_data['username'] : ''; ?>" name="username" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">Password</label>
            <input type="password" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['password']) ? $tax_data['password'] : ''; ?>" name="password" aria-describedby="emailHelp">
        </div>
    </div>

<br>
	
	    <h5>NZQA DETAILS</h5>
 <div class="row">
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">NZQA Online Submission Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['osd']) ? $tax_data['osd'] : ''; ?>" name="osd" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">NZQA Documents Submission Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['dsd']) ? $tax_data['dsd'] : ''; ?>" name="dsd" aria-describedby="emailHelp">
        </div>
        <div class="col-md-6 mt-3">
            <label for="exampleInputEmail1">NZQA Documents Returned Date</label>
            <input type="date" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['drd']) ? $tax_data['drd'] : ''; ?>" name="drd" aria-describedby="emailHelp">
        </div>
    </div>

<br>
        <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" name="submit" class="btn btn-primary mt-5">Submit</button>
</form>
               
              </div>

             

            </div><!-- /.col (left) -->
            <!-- /.col (right) -->
          </div><!-- /.row -->

        </section><!-- /.content -->

<?php $this->load->view('layouts/footer'); ?>
<script src="<?php echo base_url();?>home/assets/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    
    <script src="<?php echo base_url();?>home/assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- InputMask -->
    <script src="<?php echo base_url();?>home/assets/plugins/input-mask/jquery.inputmask.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/input-mask/jquery.inputmask.date.extensions.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/input-mask/jquery.inputmask.extensions.js" type="text/javascript"></script>
    <!-- date-range-picker -->
    <script src="<?php echo base_url();?>home/assets/plugins/daterangepicker/daterangepicker.js" type="text/javascript"></script>
    <!-- bootstrap color picker -->
    <script src="<?php echo base_url();?>home/assets/plugins/colorpicker/bootstrap-colorpicker.min.js" type="text/javascript"></script>
    <!-- bootstrap time picker -->
    <script src="<?php echo base_url();?>home/assets/plugins/timepicker/bootstrap-timepicker.min.js" type="text/javascript"></script>
    <!-- SlimScroll 1.3.0 -->
    <script src="<?php echo base_url();?>home/assets/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    <!-- iCheck 1.0.1 -->
    <script src="<?php echo base_url();?>home/assets/plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    
    <script src='<?php echo base_url();?>home/assets/plugins/fastclick/fastclick.min.js'></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/app.min.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
    <!-- Page script -->
    <script type="text/javascript">
      $(function () {
        //Datemask dd/mm/yyyy
        $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});
        //Datemask2 mm/dd/yyyy
        $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});
        //Money Euro
        $("[data-mask]").inputmask();

        //Date range picker
        $('#reservation').daterangepicker();
        //Date range picker with time picker
        $('#reservationtime').daterangepicker({timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A'});
        //Date range as a button
        $('#daterange-btn').daterangepicker(
                {
                  ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract('days', 1), moment().subtract('days', 1)],
                    'Last 7 Days': [moment().subtract('days', 6), moment()],
                    'Last 30 Days': [moment().subtract('days', 29), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1).endOf('month')]
                  },
                  startDate: moment().subtract('days', 29),
                  endDate: moment()
                },
        function (start, end) {
          $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        }
        );

        //iCheck for checkbox and radio inputs
        $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
          checkboxClass: 'icheckbox_minimal-blue',
          radioClass: 'iradio_minimal-blue'
        });
        //Red color scheme for iCheck
        $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
        //Flat red color scheme for iCheck
        $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
          checkboxClass: 'icheckbox_flat-green',
          radioClass: 'iradio_flat-green'
        });

        //Colorpicker
        $(".my-colorpicker1").colorpicker();
        //color picker with addon
        $(".my-colorpicker2").colorpicker();

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });
      });
    </script>

    
    <script src="<?php echo base_url();?>home/assets/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    
    <script src="<?php echo base_url();?>home/assets/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>home/assets/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/plugins/slimScroll/jquery.slimscroll.min.js" type="text/javascript"></script>
    
    <script src='<?php echo base_url();?>home/assets/plugins/fastclick/fastclick.min.js'></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/app.min.js" type="text/javascript"></script>
    
    <script src="<?php echo base_url();?>home/assets/dist/js/demo.js" type="text/javascript"></script>
    
    <script type="text/javascript">
$(document).ready(function(){
  $(function () {

    $('#example1').DataTable({

      "paging": true,

      "lengthChange": true,

      "searching": true,

"ordering": false,

      "info": true,

      "autoWidth": true

    });
  });
  $(".dropdown-itemm").click(function(e){
    var val = confirm("Are you sure, you want to delete Client?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'createuser',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
        dataType:'json',
        success: function(response) {
          if (response.status == 1){
            $.notify(response.msg, "success");
            setTimeout(function(){location.reload()},1000);
          }else{
            $.notify(response.msg, "error");
          }
        }
      });
    }
  });
  $(".deactive").click(function(e){
        var val = confirm("Are you sure, you want to Deactive Client ?");
        if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
        //e.preventDefault(); 
        var id = $(this).attr("href-data");
        //alert(href);
        //var btn = this;
        if(val){
            $.ajax({
              type: "POST",
              url: "<?php echo base_url();?>welcome/change_status",
              data:{tablename:'createuser',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
              dataType:'json',
              success: function(response) {
                if (response.status == 1){
                  $.notify(response.msg, "success");
                  setTimeout(function(){location.reload()},1000);
                }else{
                  $.notify(response.msg, "error");
                }
              }
          });
        }
  });
  $(".useractive").click(function(e){
    var val = confirm("Are you, sure you want to activate Client?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'createuser',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
        dataType:'json',
        success: function(response) {
          if (response.status == 1){
            $.notify(response.msg, "success");
            setTimeout(function(){location.reload()},1000);
          }else{
            $.notify(response.msg, "error");
          }
        }
      });
    }
  });
});
</script>
