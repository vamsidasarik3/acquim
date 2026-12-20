<?php
$page_title = 'Pending Financial Closure';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
             Pending Financial Closure
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Pending Financial Closure </a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Pending Financial Closure</h3>
                  <div style="float: right;">
                 
                  
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                 <table id="example1" class="table table-bordered table-striped">
                      <thead>
                                <tr>
                                    <th>S NO</th>
                                    <th>Deal ID</th>
                                    <th>Buyer Name</th>
                                    <th>Seller Name</th>
                                    <th>Agreement Status</th>
                                    <th>Agreement File</th>
                                    <th>Date Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 1;
                                if (!empty($pendingAgreementList)) {
                                    foreach ($pendingAgreementList as $row) {
                                        $buyer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['buyer_id']]);
                                        $seller = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['seller_id']]);
                                ?>
                                        <tr>
                                            <td><?= $count; ?></td>
                                            <td>DL00<?= (!empty($row['deal_id']) ? $row['deal_id'] : 'none'); ?></td>
                                            <td><?= (!empty($buyer['full_name']) ? $buyer['full_name'] : 'none'); ?></td>
                                            <td><?= (!empty($seller['full_name']) ? $seller['full_name'] : 'none'); ?></td>

                                            <!-- Agreement Status -->
                                            <td>
                                                <?php
                                                $status_map = [
                                                    '0' => ['label' => 'Pending', 'class' => 'badge bg-warning text-dark'],
                                                    '1' => ['label' => 'Signed', 'class' => 'badge bg-success'],
                                                    '2' => ['label' => 'Rejected', 'class' => 'badge bg-danger'],
                                                ];
                                                $current_status = $row['agreement_status'] ?? '0'; // default Pending
                                                $label = $status_map[$current_status]['label'];
                                                $class = $status_map[$current_status]['class'];
                                                ?>
                                                <span class="<?= $class; ?>"><?= $label; ?></span>
                                            </td>

                                            <!-- Agreement File Upload/View -->
                                            <td>
                                                <?php if (!empty($row['agreement_file'])) { ?>
                                                    <a href="<?= base_url('uploads/agreements/' . $row['agreement_file']); ?>" target="_blank" class="btn btn-xs btn-primary">
                                                        View File
                                                    </a>
                                                <?php } else { ?>
                                                    <form action="<?= base_url('Welcome/uploadPendingAgreement/' . $row['id']); ?>" method="post" enctype="multipart/form-data">
                                                        <input type="file" name="agreement_file" accept=".pdf,.doc,.docx" required>
                                                        <button type="submit" class="btn btn-xs btn-primary" style="margin-top:5px;">Upload</button>
                                                    </form>
                                                <?php } ?>
                                            </td>

                                            <!-- Created Date -->
                                            <td><?= (!empty($row['created_date']) ? $row['created_date'] : 'none'); ?></td>

                                            <!-- Action -->
                                            <td>
                                                <a href="<?= base_url('Welcome/sendAgreementReminder/' . $row['id']); ?>" class="btn btn-sm btn-success">
                                                    <i class="fa fa-paper-plane"></i> Send Reminder
                                                </a>
                                                <a href="<?= base_url('Welcome/editPendingAgreement/' . $row['id']); ?>" class="btn btn-sm btn-warning">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="javascript:void(0)" data-id="<?= $row['id']; ?>" class="btn btn-sm btn-danger deleteAgreement">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                <?php
                                        $count++;
                                    }
                                }
                                ?>      <tbody>
                                <?php
                                $count = 1;
                                if (!empty($pendingClosureList)) {
                                    foreach ($pendingClosureList as $row) {
                                        $buyer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['buyer_id']]);
                                        $seller = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['seller_id']]);

                                        // Only show pending or incomplete
                                        if ($row['payment_status'] == '0' || $row['payment_status'] == '1') {
                                ?>
                                            <tr>
                                                <td><?= $count; ?></td>
                                                <td>DL00<?= (!empty($row['deal_id']) ? $row['deal_id'] : 'none'); ?></td>
                                                <td><?= (!empty($buyer['full_name']) ? $buyer['full_name'] : 'none'); ?></td>
                                                <td><?= (!empty($seller['full_name']) ? $seller['full_name'] : 'none'); ?></td>
                                                <td><?= (!empty($row['transaction_value']) ? $row['transaction_value'] : '0'); ?> RS/-</td>

                                                <!-- Payment Status -->
                                                <td>
                                                    <?php
                                                    $status_map = [
                                                        '0' => ['label' => 'Pending', 'class' => 'badge bg-warning text-dark'],
                                                        '1' => ['label' => 'Partially Paid', 'class' => 'badge bg-info'],
                                                        '2' => ['label' => 'Completed', 'class' => 'badge bg-success'],
                                                        '3' => ['label' => 'Failed', 'class' => 'badge bg-danger'],
                                                    ];
                                                    $current_status = $row['payment_status'] ?? '0';
                                                    $label = $status_map[$current_status]['label'];
                                                    $class = $status_map[$current_status]['class'];
                                                    ?>
                                                    <span class="<?= $class; ?>"><?= $label; ?></span>
                                                </td>

                                                <!-- Closure File Upload / View -->
                                                <td>
                                                    <?php if (!empty($row['closure_file'])) { ?>
                                                        <a href="<?= base_url('uploads/closure/' . $row['closure_file']); ?>" target="_blank" class="btn btn-xs btn-primary">
                                                            View File
                                                        </a>
                                                    <?php } else { ?>
                                                        <form action="<?= base_url('Welcome/uploadClosureFile/' . $row['id']); ?>" method="post" enctype="multipart/form-data">
                                                            <input type="file" name="closure_file" accept=".pdf,.doc,.docx" required>
                                                            <button type="submit" class="btn btn-xs btn-primary" style="margin-top:5px;">Upload</button>
                                                        </form>
                                                    <?php } ?>
                                                </td>

                                                <td><?= (!empty($row['created_date']) ? $row['created_date'] : 'none'); ?></td>

                                                <!-- Action Buttons -->
                                                <td>
                                                    <a href="<?= base_url('Welcome/sendClosureReminder/' . $row['id']); ?>" class="btn btn-sm btn-success">
                                                        <i class="fa fa-paper-plane"></i> Reminder
                                                    </a>
                                                    <a href="<?= base_url('Welcome/editClosure/' . $row['id']); ?>" class="btn btn-sm btn-warning">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    <a href="javascript:void(0)" data-id="<?= $row['id']; ?>" class="btn btn-sm btn-danger deleteClosure">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                <?php
                                            $count++;
                                        }
                                    }
                                }
                                ?>
                            </tbody>
                            </tbody>
                     
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->

<?php $this->load->view('layouts/footer'); ?>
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
    var val = confirm("Are you sure, you want to delete?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'venders_ads',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
        var val = confirm("Are you sure, you want to Deactive?");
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
              data:{tablename:'venders_ads',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
    var val = confirm("Are you, sure you want to activate?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'venders_ads',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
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
