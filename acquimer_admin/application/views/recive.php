<?php
$page_title = 'Recive';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
           Recive         
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Recive</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->
  <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Recive</h3>
                  <div style="float: right;">
                 
                  
                  </div>
             
                   <div class="box-body">
                  <!-- Reply Modal -->
<div id="replyModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999;">
  <div style="background:#fff; padding:20px; max-width:500px; margin:10% auto; border-radius:10px; position:relative;">
    <h5>Reply to <span id="modalEmail"></span></h5>
    <form id="replyForm">
      <div class="mb-3">
        <label for="replySubject" class="form-label">Subject</label>
        <input type="text" class="form-control" id="replySubject" name="replySubject" required>
      </div>
      <div class="mb-3">
        <label for="replyMessage" class="form-label">Message</label>
        <textarea class="form-control" id="replyMessage" name="replyMessage" rows="4" required></textarea>
      </div>
      <input type="hidden" id="replyToEmail" name="replyToEmail">
      <div class="text-end">
        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
        <button type="submit" class="btn btn-primary">Send</button>
      </div>
    </form>
  </div>
</div>
   <!-- Received Mails Table -->
<div class="table-responsive">
   <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>S No</th>
        <th>Sender Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>Rohit Mehta</td>
        <td>rohit@example.com</td>
        <td>Deal Inquiry</td>
        <td>Interested in business listing...</td>
        <td>2025-07-07</td>
        <td><span class="badge bg-warning text-dark">Unread</span></td>
        <td>
   <button class="btn btn-sm btn-success" onclick="openReplyModal('rohit@example.com', 'Deal Inquiry')">
  <i class="bi bi-reply-fill"></i> 
</button>
         <!--delete code --
    -->
<a href="javascript:void(0)" href-data="<?php echo  $getdata['id']; ?>" class="dropdown-itemm"   title="Delete">
   
          <button class="btn btn-sm btn-danger" title="Delete">
            <i class="bi bi-trash-fill"></i>
          </button>
</a> 
        </td>
      </tr>
      <!-- Add more rows similarly -->
    </tbody>
  </table>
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
    var val = confirm("Are you sure, you want to delete ?");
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
        var val = confirm("");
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
              data:{tablename:'',id:id,status:0,whrcol:'id',whrstatuscol:'status',action:"Deactive"},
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
    var val = confirm("");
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

<script>
  function openReplyModal(email, subject) {
    document.getElementById("replyModal").style.display = "block";
    document.getElementById("modalEmail").innerText = email;
    document.getElementById("replyToEmail").value = email;
    document.getElementById("replySubject").value = "Re: " + subject;
  }

  function closeModal() {
    document.getElementById("replyModal").style.display = "none";
    document.getElementById("replyForm").reset();
  }

  document.getElementById("replyForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const email = document.getElementById("replyToEmail").value;
    const subject = document.getElementById("replySubject").value;
    const message = document.getElementById("replyMessage").value;

    // Simulate sending (you can replace this with AJAX or backend integration)
    alert("Reply sent to: " + email + "\nSubject: " + subject + "\nMessage:\n" + message);

    closeModal();
  });
</script>
