<?php
$page_title = 'Createbroker';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<!-- Content Header (Page header) -->
        <section class="content-header" >
          <h1>
Create Broker           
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
                        <a href="<?php echo base_url();?>opportunitefee" >
                        <button  class="btn btn-danger">Back</button>
                      </a>
                      </div>
                </div>
       <div class="box-body">
 <form role="form" enctype="multipart/form-data" method="post" action="">

  <div class="row">
    <!-- Status and Assigner Section -->
   

    <!-- Plan Details Section -->
    <div class="col-md-6 mt-3">
      <label for="plan_name" class="form-label">Full Name</label>
      <input type="text" class="form-control" id="full_name" name="full_name"
             value="<?php echo !empty($tax_data['full_name']) ? $tax_data['full_name'] : ''; ?>"
             placeholder="Enter Full Name" required>
    </div>

    <div class="col-md-6 mt-3">
      <label for="payment_amount" class="form-label">Email</label>
     <input type="text" class="form-control" id="email" name="email"
             value="<?php echo !empty($tax_data['email']) ? $tax_data['email'] : ''; ?>"
             placeholder="Enter email" required>
    </div>
     <div class="col-md-6 mt-3">
      <label for="plan_name" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password"
             value="<?php echo !empty($tax_data['password']) ? $tax_data['password'] : ''; ?>"
             placeholder="Enter password" required>
    </div>

   <div class="col-md-6 mt-3">
  <label for="features" class="form-label">Phone No</label>
 <input type="number" class="form-control" id="phone_no" name="phone_no"
             value="<?php echo !empty($tax_data['phone_no']) ? $tax_data['phone_no'] : ''; ?>"
             placeholder="Enter Phone No" required>
</div>
<div class="col-md-6 mt-3">
      <label for="plan_name" class="form-label">Experiance</label>
      <input type="text" class="form-control" id="experiance" name="experiance"
             value="<?php echo !empty($tax_data['experiance']) ? $tax_data['experiance'] : ''; ?>"
             placeholder="Enter experiance" required>
    </div>

   <div class="col-md-6 mt-3">
  <label for="features" class="form-label">Prefer Area</label>
 <input type="text" class="form-control" id="prefer_area" name="prefer_area"
             value="<?php echo !empty($tax_data['prefer_area']) ? $tax_data['prefer_area'] : ''; ?>"
             placeholder="Enter Prefer Area" required>
</div>




    <!-- Hidden ID Field -->
    <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">

    <!-- Submit Button -->
    <div class="col-12 text-center mt-5">
      <button type="submit" name="submit" class="btn btn-primary" style="margin-top:10px;">Submit</button>
    </div>
  </div>
  
</form>


</div>
               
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
