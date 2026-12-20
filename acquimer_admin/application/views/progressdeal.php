<?php
$page_title = 'Financial Closure';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
             Financial Closure        
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#"> Financial Closure</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title"> Financial Closure </h3>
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
                                    <th>Transaction Value</th>
                                    <th>Payment Status</th>
                                    <th>Agreement File</th>
                                    <th>Closure Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 1;
                                if (!empty($taxlist)) {
                                    foreach ($taxlist as $getdata) {
                                       
                                        $buyer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['buyer_id']]);
                                        
                                        $seller = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['seller_id']]);
                                ?>
                                        <tr>
                                            <td><?= $count; ?></td>
                                            <td>DEL<?= (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
                                            <td><?= (!empty($buyer['full_name']) ? $buyer['full_name'] : 'none'); ?></td>
                                            <td><?= (!empty($seller['full_name']) ? $seller['full_name'] : 'none'); ?></td>
                                            <td><?= (!empty($getdata['transation_value']) ? $getdata['transation_value'] : '0'); ?> RS/-</td>
                                            <td>
    <?php
    // Map according to your <select> values
    $status_map = [
        '1' => ['label' => 'Pending',   'class' => 'badge bg-warning text-dark'],
        '2' => ['label' => 'Completed', 'class' => 'badge bg-success'],
        '3' => ['label' => 'Failed',    'class' => 'badge bg-danger'],
    ];

    $current_status = $getdata['payment_status'] ?? '';
    $label = $status_map[$current_status]['label'] ?? 'None';
    $class = $status_map[$current_status]['class'] ?? 'badge bg-secondary';
    ?>
    <span class="<?= $class; ?>"><?= $label; ?></span>
</td>


                                            <!-- Payment Proof Upload / View -->
                                           
                                                <td>
    <?php if (!empty($getdata['agreement_file'])): ?>
        <a href="<?php echo ('https://acquimer.com/upload/channels/' . $getdata['agreement_file']); ?>" target="_blank">
            <img src="https://acquimer.com/upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?>
</td>
                                            </td>

                                            <!-- Payment Date -->
                                            <td><?= (!empty($getdata['closer_date']) ? $getdata['closer_date'] : 'none'); ?></td>

                                            <!-- Actions -->
                                            <td>
                                               <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="dropdown-itemm"   title="Delete">
<svg xmlns="http://www.w3.org/2000/svg" width="25" color="red" height="25" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg>
</a>
                                            </td>
                                        </tr>
                                <?php
                                        $count++;
                                    }
                                }
                                ?>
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
    var val = confirm("Are you sure, you want to delete Vendor ads?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'financial_closer',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
        var val = confirm("Are you sure, you want to Deactive venders ads ?");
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
    var val = confirm("Are you, sure you want to activate venders ads?");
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
