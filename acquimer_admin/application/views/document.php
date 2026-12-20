<?php
$page_title = 'Documentt';
$this->load->view('layouts/head', array('page_title' => $page_title));
?>
<section class="content-header">
          <h1>
            Documentt         
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Document</a></li>
           
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <!-- /.box -->

              <div class="box">
                <div class="box-header" >
                  <h3 class="box-title">Document</h3>
                  <div style="float: right;">
              
                    <input type="file" id="realFileInput" style="display: none;" onchange="uploadSelectedFile()" />

                 
                  <!--  <button class="btn btn-primary" onclick="document.getElementById('realFileInput').click();">
                         Add Document
                      </button>-->




                  </div>
                </div><!-- /.box-header -->
                <div class="box-body">
            <div class="folder-grid">
  <!-- Folder 1 -->
  
  
   <?php 
if (!empty($taxlist)) {
    foreach ($taxlist as $getdata) { ?>
  <div class="folder-card" onclick="togglePopup(this, '<?= $getdata['id']; ?>')">
    <div class="folder-icon"></div>
    <div class="folder-name">User Files</div>
    <div class="user-info">
      ID: <?= !empty($getdata['id']) ? $getdata['id'] : 'none'; ?><br>
      User: <?= !empty($getdata['full_name']) ? $getdata['full_name'] : 'none'; ?><br>
    </div>
    <div class="file-popup"></div>
  </div>
<?php }
}
?>

  <!-- Folder 2 
  <div class="folder-card" onclick="togglePopup(this, 'user456')">
    <div class="folder-icon"></div>
    <div class="folder-name">Backup</div>
    <div class="user-info">
      ID: 456<br>
      User: Jane<br>
      Type: Seller
    </div>
    <div class="file-popup"></div>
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
    
    
<script>
 const fileData = <?php echo json_encode($userDocs); ?>;

function togglePopup(folderEl, userId) {
  document.querySelectorAll('.file-popup').forEach(p => {
    if (p !== folderEl.querySelector('.file-popup')) p.style.display = 'none';
  });

  const popup = folderEl.querySelector('.file-popup');
  const files = fileData[userId] || [];

  if (popup.style.display === 'block') {
    popup.style.display = 'none';
    return;
  }

  popup.innerHTML = '';
  if (files.length === 0) {
    popup.innerHTML = '<p>No files available.</p>';
  } else {
    files.forEach(file => {
      popup.innerHTML += `
        <div class="file-item">
          <div><strong>${file.type}:</strong> ${file.name}</div>
          <a href="${file.link}" download>
            <button class="btn btn-sm btn-outline-primary mt-1">Download</button>
          </a>
        </div>
      `;
    });
  }

  popup.style.display = 'block';
}

</script>
