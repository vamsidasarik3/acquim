<?php
$page_title = 'Compose';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
           Compose        
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Compose</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  
                  <div style="float: right;">
                 
                  
                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
             
<div class="container mt-5" style="max-width: 750px;">
  <div class="border rounded shadow p-4 bg-white">
    <h4 class="mb-4 text-primary">📨 Compose New Email</h4>
    <form id="customComposeForm" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="composeTo" class="form-label">To <span class="text-danger">*</span></label>
          <input type="email" class="form-control" id="composeTo" name="to" placeholder="recipient@example.com" required>
        </div>

        <div class="col-md-12">
          <label for="composeSubject" class="form-label">Subject</label>
          <input type="text" class="form-control" id="composeSubject" name="subject" placeholder="Subject of the email">
        </div>

        <div class="col-md-12">
          <label for="composeMessage" class="form-label">Message</label>
          <textarea class="form-control" id="composeMessage" name="message" rows="6" placeholder="Write your message here..." required></textarea>
        </div>

        <div class="col-md-12">
          <label for="composeAttachment" class="form-label">Attachment</label>
          <input type="file" class="form-control" id="composeAttachment" name="attachment">
          <small class="text-muted">Allowed formats: PDF, DOCX, JPG, PNG</small>
        </div>
      </div>

      <div class="text-end mt-4">
        <button type="reset" class="btn btn-outline-secondary me-2">Clear</button>
        <button type="submit" class="btn btn-success">Send Email</button>
      </div>
    </form>
  </div>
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
    
    
<!-- JS -->

<script>
  document.getElementById("customComposeForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const to = document.getElementById("composeTo").value;
    const subject = document.getElementById("composeSubject").value;
    const message = document.getElementById("composeMessage").value;
    const fileInput = document.getElementById("composeAttachment");
    const file = fileInput.files[0];

    let fileInfo = file ? `📎 Attached File: ${file.name} (${Math.round(file.size / 1024)} KB)` : "📎 No file attached.";

    alert(`✅ Email Sent To: ${to}\nSubject: ${subject}\n\nMessage:\n${message}\n\n${fileInfo}`);

    this.reset();
  });
</script>
