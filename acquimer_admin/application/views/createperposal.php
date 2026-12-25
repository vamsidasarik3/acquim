<?php
$page_title = 'Createperposal';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<!-- Content Header (Page header) -->
        <section class="content-header" >
          <h1>
 Create Perposal            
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
                        <a href="<?php echo base_url();?>activeopportunitie">
                        <button  class="btn btn-danger">Back</button>
                      </a>
                      </div>
                </div>
       <div class="box-body">
 <form role="form" enctype="multipart/form-data" method="post" action="" class="p-4 shadow-lg rounded bg-white">
  <h4 class="mb-4 text-primary text-center fw-bold">Create / Edit Proposal</h4>

  <!-- Opportunity Info -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="opportunity_title" class="form-label">Opportunity Title <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="opportunity_title" name="opportunity_title"
             value="<?php echo !empty($tax_data['opportunity_title']) ? $tax_data['opportunity_title'] : ''; ?>"
             placeholder="Enter Opportunity Title" required>
    </div>

    <div class="col-md-6 mb-3">
      <label for="business_id" class="form-label">Business Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="business_id" name="business_id"
             value="<?php echo !empty($tax_data['business_id']) ? $tax_data['business_id'] : ''; ?>"
             placeholder="Enter Business Name" required>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="location" name="location"
             value="<?php echo !empty($tax_data['location']) ? $tax_data['location'] : ''; ?>"
             placeholder="Enter Location" required>
    </div>
    <div class="col-md-6 mb-3">
      <label>Proposal Currency *</label>
       <select class="custom-select2 form-control" name="opportunity_currency" class="form-control select2 select2-hidden-accessible" style="width: 100%;" tabindex="-1">
        <option value="INR">INR</option> 
        <option value="USD">USD</option> 
      </select>
    </div>
  </div>

  <div class="mb-3">
    <label for="opportunity_description" class="form-label">Opportunity Description</label>
    <textarea class="form-control" id="opportunity_description" name="opportunity_description"
              rows="4" placeholder="Enter Description"><?php echo !empty($tax_data['opportunity_description']) ? $tax_data['opportunity_description'] : ''; ?></textarea>
  </div>

  <!-- Category & Seller -->
  <div class="row">
    <div class="col-md-4 mb-3">
      <label for="cpCategory" class="form-label">Category Name</label>
      <select id="cpCategory"
              class="form-control custom-select2"
              name="category"
              data-subcategory-target="#cpSubcategory"
              data-subcategories-url="<?php echo base_url('get_subcategories'); ?>"
              style="width: 100%;">
        <option value="">Select Category</option>
        <?php 
          $cp_sel_cat = !empty($tax_data['category']) ? (int)$tax_data['category'] : 0;
          if(!empty($taxlist)){
            foreach($taxlist as $key => $value){
              $selected = ($cp_sel_cat === (int)$value['id']) ? 'selected' : '';
              echo "<option value='" . (int)$value['id'] . "' {$selected}>" . htmlspecialchars(trim($value['category_name']), ENT_QUOTES, 'UTF-8') . "</option>";
            }
          }
        ?>
      </select>
    </div>

    <div class="col-md-4 mb-3">
      <label for="cpSubcategory" class="form-label">Subcategory</label>
      <?php $cp_sel_sub = !empty($tax_data['subcategory_id']) ? (int)$tax_data['subcategory_id'] : 0; ?>
      <select id="cpSubcategory"
              class="form-control"
              name="subcategory_id"
              data-placeholder="Select Subcategory (Optional)"
              data-empty-label="No subcategories available"
              data-no-parent-label="Select category first"
              data-selected-subcategory="<?php echo $cp_sel_sub > 0 ? $cp_sel_sub : ''; ?>"
              style="width: 100%;" disabled>
        <option value="">Select category first</option>
      </select>
    </div>

    <div class="col-md-4 mb-3">
      <label for="user_id" class="form-label">Seller Name</label>
      <select class="form-control custom-select2" name="user_id" style="width: 100%;">
        <?php 
          if(!empty($taxlist2)){
            foreach($taxlist2 as $key => $value){
              $selected = (!empty($tax_data['user_id']) && (int)$value['id'] === (int)$tax_data['user_id']) ? 'selected' : '';
              echo "<option value='" . (int)$value['id'] . "' {$selected}>" . htmlspecialchars($value['full_name'], ENT_QUOTES, 'UTF-8') . "</option>";
            }
          }
        ?>
      </select>
    </div>
  </div>
  <script src="/home/assets/js/acquimer-category-cascade.js?v=1.0"></script>

  <!-- Proposal Category -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Proposal Category</label>
      <select class="form-control custom-select2" name="oppounity_category" style="width: 100%;">
        <option value="1" <?php echo ($tax_data['oppounity_category'] ?? '') == '1' ? 'selected' : ''; ?>>Acquisition</option> 
        <option value="2" <?php echo ($tax_data['oppounity_category'] ?? '') == '2' ? 'selected' : ''; ?>>Mergers</option> 
        <option value="3" <?php echo ($tax_data['oppounity_category'] ?? '') == '3' ? 'selected' : ''; ?>>Equity</option> 
      </select>
    </div>
  </div>

  <!-- Offer Details -->
  <div class="row">
    <div class="col-md-4 mb-3">
      <label for="opportunity_offer_price" class="form-label">Proposal Amount </label>
      <input type="text" class="form-control" id="opportunity_offer_price" name="opportunity_offer_price"
             value="<?php echo !empty($tax_data['opportunity_offer_price']) ? $tax_data['opportunity_offer_price'] : ''; ?>"
             placeholder="Enter Offer Price">
    </div>

    <div class="col-md-4 mb-3">
      <label for="offer_start_date" class="form-label">Offer Start Date</label>
      <input type="date" class="form-control" id="offer_start_date" name="offer_start_date"
             value="<?php echo !empty($tax_data['offer_start_date']) ? $tax_data['offer_start_date'] : ''; ?>">
    </div>

    <div class="col-md-4 mb-3">
      <label for="offer_end_date" class="form-label">Offer End Date</label>
      <input type="date" class="form-control" id="offer_end_date" name="offer_end_date"
             value="<?php echo !empty($tax_data['offer_end_date']) ? $tax_data['offer_end_date'] : ''; ?>">
    </div>
  </div>

  <!-- Broker Details -->
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="brokers_allowed" class="form-label">Brokers Allowed</label>
      <select name="brokers_allowed" id="brokers_allowed" class="form-control">
        <option value="Yes" <?php echo (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed'] == 'Yes') ? 'selected' : ''; ?>>Yes</option>
        <option value="No" <?php echo (!empty($tax_data['brokers_allowed']) && $tax_data['brokers_allowed'] == 'No') ? 'selected' : ''; ?>>No</option>
      </select>
    </div>

    <div class="col-md-6 mb-3">
      <label for="commission_percentage" class="form-label">Commission Percentage (%)</label>
      <input type="number" class="form-control" id="commission_percentage" name="commission_percentage"
             value="<?php echo !empty($tax_data['commission_percentage']) ? $tax_data['commission_percentage'] : ''; ?>"
             placeholder="Enter Commission Percentage">
    </div>
  </div>

  <hr>

  <!-- Deal Manager -->
  <h5 class="fw-bold text-secondary mt-3 mb-3">Deal Manager Details</h5>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label for="deal_manager_name" class="form-label">Name</label>
      <input type="text" class="form-control" id="deal_manager_name" name="deal_manager_name"
             value="<?php echo !empty($tax_data['deal_manager_name']) ? $tax_data['deal_manager_name'] : ''; ?>"
             placeholder="Enter Name">
    </div>

    <div class="col-md-4 mb-3">
      <label for="deal_manager_phone" class="form-label">Phone</label>
      <input type="text" class="form-control" id="deal_manager_phone" name="deal_manager_phone"
             value="<?php echo !empty($tax_data['deal_manager_phone']) ? $tax_data['deal_manager_phone'] : ''; ?>"
             placeholder="Enter Phone Number">
    </div>

    <div class="col-md-4 mb-3">
      <label for="deal_manager_email" class="form-label">Email</label>
      <input type="email" class="form-control" id="deal_manager_email" name="deal_manager_email"
             value="<?php echo !empty($tax_data['deal_manager_email']) ? $tax_data['deal_manager_email'] : ''; ?>"
             placeholder="Enter Email">
    </div>
  </div>

  <hr>

  <!-- File Uploads -->
  <h5 class="fw-bold text-secondary mt-3 mb-3">Upload Files</h5>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="image" class="form-label">Images</label>
      <input type="file" class="form-control" name="image" id="image">
      <?php if (!empty($tax_data['image'])): ?>
        <?php $images = json_decode($tax_data['image'], true); ?>
        <?php if (!empty($images)): ?>
          <div class="mt-2">
            <img src="https://acquimer.com/acquimerger_admin/upload/channels/<?php echo $images[0]; ?>" 
                 alt="Uploaded Image" style="width:100px; border-radius:8px;">
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <div class="col-md-6 mb-3">
      <label for="perposal_doc" class="form-label">Proposal Document (PDF)</label>
      <input type="file" class="form-control" name="perposal_doc" id="perposal_doc" accept=".pdf">
      <?php if (!empty($tax_data['perposal_doc'])): ?>
        <?php $docs = json_decode($tax_data['perposal_doc'], true); ?>
        <?php if (!empty($docs)): ?>
          <div class="mt-2">
            <a href="https://acquimer.com/acquimerger_admin/upload/channels/<?php echo $docs[0]; ?>" target="_blank">
              <i class="fas fa-file-pdf text-danger"></i> <?php echo $docs[0]; ?>
            </a>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Hidden ID + Submit -->
  <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

  <div class="text-center mt-4">
    <button type="submit" name="submit" class="btn btn-primary px-5 py-2 rounded-pill">
      <i class="bi bi-save"></i> Submit
    </button>
  </div>
</form>



               
              </div>

             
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
