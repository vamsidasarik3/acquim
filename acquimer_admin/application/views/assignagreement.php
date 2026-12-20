<?php
$page_title = 'Send Agreement';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
        <h1>
            Send Agreement
        </h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Send Agreement</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">

                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Send Agreement</h3>
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>S NO</th>
                                    <th>Deal Id</th>
                                    <th>Seller Name</th>
                                    <th>Seller Email</th>
                                    <th> Phone No</th>
                                    <th>Date of Accept</th>
                                    <th>Bid Amount</th>
                                    <th>Unsigned Agreement</th>
                                    <th>Buyer signed Agreement</th>
                                    <th>Seller signed Agreement</th>
                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 1;
                                if (!empty($taxlist)) {
                                    foreach ($taxlist as $getdata) {
                                        $category1 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                                        $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
                                        
                                        $category3 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $getdata['deal_id']));
                                ?>
                                        <tr>
                                            <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                                            <td>DL00<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
                                            <td><?php echo (!empty($category2['full_name']) ? $category2['full_name'] : 'none'); ?></td>
                                            <td><?php echo (!empty($category2['email']) ? $category2['email'] : 'none'); ?></td>
                                            <td><?php echo (!empty($category2['mobile_no']) ? $category2['mobile_no'] : 'none'); ?></td>
                                            <td><?php echo (!empty($getdata['created_date']) ? $getdata['created_date'] : 'none'); ?></td>
                                            <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?> RS/-</td>
    <td>
    <?php if (!empty($category3['document'])): ?>
        <a href="<?php echo ('https://acquimer.com/upload/channels/' . $category3['document']); ?>" target="_blank">
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?>
</td>
 <td>
    <?php if (!empty($category3['buyer_assign'])): ?>
        <a href="<?php echo ('https://acquimer.com/upload/channels/' . $category3['buyer_assign']); ?>" target="_blank">
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?>
</td>

<td>
    <?php if (!empty($category3['seller_assign'])): ?>
        <a href="<?php echo ('https://acquimer.com/upload/channels/' . $category3['seller_assign']); ?>" target="_blank">
            <img src="https://acquimer.com/acquimerge_web/upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?>
</td>

<td>  <?php if($category3['status'] == 0){ ?>
                          <a href="javascript:void(0)" href-data="<?php echo  $category3['id']; ?>" class="useractive" title="Change status"><i  class="fa fa-toggle-off" aria-hidden="true"></i>Reject</a>
                        <?php } if($category3['status'] == 1){?>
                          <a href="javascript:void(0)" href-data="<?php echo  $category3['id']; ?>" class="deactive" title="Change status"><i  class="fa fa-toggle-on" aria-hidden="true"></i>Approved</a>
                        <?php } ?></td>    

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
            </div>
        </div>
    </section>
</div>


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
        if(val){
            $.ajax({
              type: "POST",
              url: "<?php echo base_url();?>welcome/change_status",
              data:{tablename:'assign_ageeement',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
        data:{tablename:'assign_ageeement',id:id,status:1,whrcol:'id',whrstatuscol:'status',action:"Active"},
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
