<?php
$page_title = 'Broker List';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
           Broker List           
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">    Broker List</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                   <h3 class="box-title">  Broker List   </h3>
                  <div style="float: right;">
                      
                      
                   <a href="<?php echo base_url();?>/createbroker">
                    <button  class="btn btn-primary">Create Broker</button>
                  </a>
                   
                  
                  </div>
           
                 
                  
               
                </div><!-- /.box-header -->
                <div class="box-body">
                 <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                                            <th>S NO</th>
                                          <th>Full Name</th>
                                           <th>Email</th>
                                           <th>Phone Number</th>
                                            <th>Experiance</th>
                                            <th>Prefer Area</th>
                                            <th>Prefer Location</th>
                                            <th>Current Zip Code</th>
                                            <th>Geographic Area</th>
                                        <th>Status</th>
                                            <th>Action</th>
                                            </tr>
                    </thead>
                   <tbody>
                       <?php
                $count = 1; 
                if (!empty($taxlist)) {
                    foreach ($taxlist as $getdata) { 
                                    
                    ?>
                   
                                    
                        <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                        <td><?php echo (!empty($getdata['full_name']) ? $getdata['full_name'] : 'none'); ?></td>
                        <td><?php echo (!empty($getdata['email']) ? $getdata['email'] : 'none'); ?></td>
                        <td><?php echo (!empty($getdata['phone_no']) ? $getdata['phone_no'] : 'none'); ?></td>
                    <td><?php echo (!empty($getdata['experiance']) ? $getdata['experiance'] : 'none'); ?></td>
                 
                      <td><?php echo (!empty($getdata['prefer_area']) ? $getdata['prefer_area'] : 'none'); ?></td>
                 
                 
                 <td><?php echo (!empty($getdata['prefer_location']) ? $getdata['prefer_location'] : 'none'); ?></td>
                 
                      <td><?php echo (!empty($getdata['zipcode']) ? $getdata['zipcode'] : 'none'); ?></td>
                      
                      <td><?php echo (!empty($getdata['geographical']) ? $getdata['geographical'] : 'none'); ?></td>
                 
                 <td>
                     
    <?php if($getdata['status'] == 0){ ?>
        <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="useractive" title="Change status">
            <i class="fa fa-toggle-off" aria-hidden="true"></i> Inactive
        </a>
        
        <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="suspenduser" title="Suspend Broker">
            <i class="fa fa-ban text-warning"></i> Suspend
        </a>
    <?php } elseif($getdata['status'] == 1){ ?>
        <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="deactive" title="Change status">
            <i class="fa fa-toggle-on" aria-hidden="true"></i> Active
        </a>
        
        <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="suspenduser" title="Suspend Broker">
            <i class="fa fa-ban text-warning"></i> Suspend
        </a>
    <?php } elseif($getdata['status'] == 2){ ?>
        <a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="useractive" title="Activate Broker">
            <i class="fa fa-user" aria-hidden="true"></i> Suspended
        </a>
    <?php } ?>


                  <td>
                    
                                                
               

  <a   style="margin-left:10px;" href="<?php echo base_url() ?>welcome/createbroker/<?php echo $getdata['id']; ?>" title="Edit">
                         <svg xmlns="http://www.w3.org/2000/svg"   width="25" height="25" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg></a>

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
    var val = confirm("Are you sure, you want to delete broker?");
    if (val == true){
     setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/deleteRecord",
        data:{table:'apply_broker',id:id,status:3,colwhr:'id',whrstatuscol:'status',action:"Delete"},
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
        var val = confirm("Are you sure, you want to Inactive this broker?");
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
              data:{tablename:'apply_broker',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
    var val = confirm("Are you, sure you want to activate this broker?");
    if (val == true){
       setTimeout(function(){location.reload()},1000);
    }
    
    var id = $(this).attr("href-data");
    if(val){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url();?>welcome/change_status",
        data:{tablename:'apply_broker',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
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
<!--suspent-->
<script>
$(".suspenduser").click(function(e){
    var val = confirm("Are you sure, you want to suspend this broker?");
    if (val == true){
        setTimeout(function(){location.reload()},1000);
    }

    var id = $(this).attr("href-data");
    if(val){
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>welcome/change_status",
            data:{tablename:'apply_broker',id:id,status:2,whrcol:'id',whrstatuscol:'status',action:"Suspend"},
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
</script>
