<?php
$page_title = 'Asset Closure';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
           Asset Closure
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Asset Closure </a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Asset Closure</h3>
                  <div style="float: right;">
                 
                  
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>S NO</th>
                                    <th>Asset ID</th>
                                    <th>Asset Name</th>
                                    <th>Buyer Name</th>
                                    <th>Seller Name</th>
                                    <th>Asset Value</th>
                                    <th>Closure Status</th>
                                    <th>Closure File</th>
                                    <th>Closure Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 1;
                                if (!empty($taxlist)) {
                                    foreach ($taxlist as $row) {
                                        $buyer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['buyer_id']]);
                                        $seller = $this->Common_model->getSingleRecordById('customerlist', ['id' => $row['seller_id']]);
                                         $oppounity = $this->Common_model->getSingleRecordById('oppounity', ['id' => $row['deal_id']]);
                                         $financial_closer = $this->Common_model->getSingleRecordById('financial_closer', ['deal_id' => $row['deal_id']]);
                                ?>
                                        <tr>
                                            <td><?= $count; ?></td>
                                            <td>DEL<?= (!empty($row['deal_id']) ? $row['deal_id'] : 'none'); ?></td>
                                            <td><?= (!empty($oppounity['opportunity_title']) ? $oppounity['opportunity_title'] : 'N/A'); ?></td>
                                            <td><?= (!empty($buyer['full_name']) ? $buyer['full_name'] : 'none'); ?></td>
                                            <td><?= (!empty($seller['full_name']) ? $seller['full_name'] : 'none'); ?></td>
                                            <td><?= (!empty($financial_closer['transation_value']) ? $financial_closer['transation_value'] : '0'); ?> RS/-</td>

                                            <!-- Closure Status -->
                                            <td>
                                                <?php
                                                $status_map = [
                                                    '0' => ['label' => 'Pending', 'class' => 'badge bg-warning text-dark'],
                                                    '1' => ['label' => 'In Progress', 'class' => 'badge bg-info'],
                                                    '2' => ['label' => 'Closed', 'class' => 'badge bg-success'],
                                                    '3' => ['label' => 'Cancelled', 'class' => 'badge bg-danger'],
                                                ];
                                                $current_status = $row['closure_status'] ?? '';
                                                $label = $status_map[$current_status]['label'] ?? 'None';
                                                $class = $status_map[$current_status]['class'] ?? 'badge bg-secondary';
                                                ?>
                                                <span class="<?= $class; ?>"><?= $label; ?></span>
                                            </td>

                                            <!-- Closure File Upload / View -->
     <td>
    <?php if (!empty($row['closer_file'])) { 
        $files = json_decode($row['closer_file'], true); // decode JSON array
        if (!empty($files)) {
            foreach ($files as $file) { ?>
              <a href="<?php echo base_url('upload/channels/'.$file); ?>" 
                 target="_blank" 
                 class="action-btn btn-sm btn-secondary mb-1"><img src="https://acquimer.com/upload/channels/download.png" 
             style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF"></a><br>
  <?php   }
        } else {
            echo "No File";
        }
    } else {
        echo "No File";
    } ?>
</td>

                                            <!-- Closure Date -->
                                            <td><?= (!empty($row['closure_date']) ? $row['closure_date'] : 'none'); ?></td>

                                            <!-- Actions -->
                                            <td>
                                                
                                                <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="dropdown-itemm"   title="Delete">
<svg xmlns="http://www.w3.org/2000/svg" width="25" color="red" height="25" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg>
</a>                                            </td>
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
    var val = confirm("Are you sure, you want to delete?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'assets_closer',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
