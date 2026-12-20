<?php
$page_title = 'All Deals';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
              All Deals           
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">All Deals </a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">All Deals</h3>
                  <div style="float: right;">
                 
                  
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
                 <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                                            <th>S NO</th>
                                            <th>Deal Id</th>
                                           <th>Buyer Name</th>
                                           <th>Seller Name</th>
                                           <th>Bid Ammount</th>
                                           <th>Status</th>
                                           <th>Seller Status</th>
                                           <th>Buyer Status</th>
                                           
                                           
                                            <th>Action</th>
                                            </tr>
                    </thead>
                   <tbody>
                      <?php
$count = 1; 
if (!empty($taxlist)) {
    foreach ($taxlist as $getdata) {
               $category1 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                
                
                $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
                
                $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
                
                $category4 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $getdata['deal_id']));
                
        ?> 
                  <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
        <td>DEL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
        <td><?php echo (!empty($category2['full_name']) ? $category2['full_name'] : 'none'); ?></td>
        <td><?php echo (!empty($category3['full_name']) ? $category3['full_name'] : 'none'); ?></td>
        <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?></td>
        <td><span class="badge bg-warning text-dark">Approved</span></td>
      <td>
    <?php 
    if (!empty($category4)) {
        echo ($category4['seller_status'] == 1) 
            ? '<span class="badge bg-success">Complete</span>' 
            : '<span class="badge bg-danger">Pending</span>';
    } else {
        echo 'none';
    }
    ?>
</td>

        <td>
    <?php 
    if (!empty($category4)) {
        echo ($category4['buyer_status'] == 1) 
            ? '<span class="badge bg-success">Complete</span>' 
            : '<span class="badge bg-danger">Pending</span>';
    } else {
        echo 'none';
    }
    ?>
</td>

     
                                                
        <td>    

<!--delete code --
    -->
<a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="dropdown-itemm"   title="Delete">
<svg xmlns="http://www.w3.org/2000/svg" width="25" color="red" height="25" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg>
</a>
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
        data:{table:'deals_interest',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
