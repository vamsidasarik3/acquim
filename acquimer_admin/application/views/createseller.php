<?php
$page_title = 'Createseller';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<!-- Content Header (Page header) -->
        <section class="content-header" >
          <h1>
 Create Seller            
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
                        <a href="<?php echo base_url();?>categorylist" >
                        <button  class="btn btn-danger">Back</button>
                      </a>
                      </div>
                </div>
       <div class="box-body">
    <style>
        form {
  max-width: 800px;
  margin: auto;
}
.form-control {
  border-radius: 10px;
  box-shadow: none;
  border: 1px solid #ced4da;
  transition: all 0.2s ease;
}
.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
}
button.btn-primary {
  background: linear-gradient(90deg, #0d6efd, #007bff);
  border: none;
  font-weight: 600;
  letter-spacing: 0.5px;
}
button.btn-primary:hover {
  background: linear-gradient(90deg, #007bff, #0d6efd);
}

    </style>       
           
 <form role="form" enctype="multipart/form-data" method="post" action="" class="p-4 shadow-lg rounded bg-white">
  <h4 class="mb-4 text-primary text-center fw-bold">Seller Registration</h4>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="full_name" class="form-label">Seller Name <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="full_name" 
        name="full_name" 
        value="<?php echo !empty($tax_data['full_name']) ? $tax_data['full_name'] : ''; ?>" 
        placeholder="Enter Seller Name" required>
    </div>

    <div class="col-md-6 mb-3">
      <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
      <input type="email" class="form-control" id="email" 
        name="email" 
        value="<?php echo !empty($tax_data['email']) ? $tax_data['email'] : ''; ?>" 
        placeholder="Enter Email" required>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="user_id" class="form-label">User ID <span class="text-danger">*</span></label>
      <input type="text" class="form-control" id="user_id" 
        name="user_id" 
        value="<?php echo !empty($tax_data['user_id']) ? $tax_data['user_id'] : ''; ?>" 
        placeholder="Enter User ID" required>
    </div>

    <div class="col-md-6 mb-3">
      <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
      <input type="password" class="form-control" id="password" 
        name="password" 
        value="<?php echo !empty($tax_data['password']) ? $tax_data['password'] : ''; ?>" 
        placeholder="Enter Password" required>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="c_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
      <input type="password" class="form-control" id="c_password" 
        name="c_password" 
        value="<?php echo !empty($tax_data['c_password']) ? $tax_data['c_password'] : ''; ?>" 
        placeholder="Re-enter Password" required>
    </div>
     <div class="col-md-6 mb-3">
      <label for="c_password" class="form-label">Mobile Number <span class="text-danger">*</span></label>
      <input type="number" class="form-control" id="mobile_no" 
        name="mobile_no" 
        value="<?php echo !empty($tax_data['mobile_no']) ? $tax_data['mobile_no'] : ''; ?>" 
        placeholder="Mobile Number" required>
    </div>
  </div>

  <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

 <div class="text-center mt-5" style="margin-top: 30px;">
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
