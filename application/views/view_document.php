<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acquimerge</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet"/>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css"/>

       <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>/* Add spacing after navbar */
body {
  padding-top: 80px; /* adjust if navbar height is different */
}

/* Or apply directly to form */
#proposalForm {
  margin-top: 40px; /* adds gap from top */
}
</style>

</head>
<body>
     <div class="section-box" style="margin-top:20px;">
         
<div class="container mt-4">
  <h4 class="text-center mb-4">Uploaded Documents</h4>

  <?php if (!empty($documents)) { ?>
    <table class="table table-bordered text-center">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Document Type</th>
          <th>File</th>
                    <th>Action</th>

        </tr>
      </thead>
      <tbody>
        <?php foreach ($documents as $index => $doc): ?>
          <?php
            // Detect file path
            $file_name = $doc['pan_card']; // your uploaded file column
            $main_path = FCPATH . "upload/channels/" . $file_name;
            $admin_path = FCPATH . "acquimerger_admin/upload/channels/" . $file_name;

            if (file_exists($main_path)) {
                $file_url = base_url("upload/channels/" . $file_name);
            } elseif (file_exists($admin_path)) {
                $file_url = base_url("acquimerger_admin/upload/channels/" . $file_name);
            } else {
                $file_url = base_url("acquimerger_admin/dummy223.jpg");
            }

            // Document status
            $status = ($doc['status'] == 1) ? 'Verified ✅' : 'Pending ⏳';
          ?>
          <tr>
            <td><?= $index + 1 ?></td>
            <td><?= ucfirst($doc['document_type']) ?></td>
            <td>
              <a href="<?= $file_url ?>" target="_blank" class="btn btn-sm btn-info">View</a>
            </td>
             <td>
                <a href="<?php echo base_url('Welcome/deletedocument/'.$doc['id']); ?>" 
           title="Delete"
           onclick="return confirm('Are you sure you want to delete this Document?');"
           style="text-decoration:none;">
           <i class="fa fa-trash" style="color:#dc3545; font-size:18px;"></i>
        </a>
              </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php } else { ?>
    <div class="alert alert-warning text-center">
      No documents uploaded yet.
    </div>
  <?php } ?>
</div>

</div>
    <!-- nav start -->
<!-- nav start -->
<?php
include('navbar.php');
?>

<?php include('footer.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
