<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acquimerge</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css" />
  <style>
.about-container {
  max-width: 1000px;
  margin: 80px auto;
  background: #fff;
  padding: 40px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  line-height: 1.8;
}
.about-container h2, .about-container h3 {
  color: #222;
  margin-top: 20px;
}
</style>

</head>
<body>
  <!-- nav start -->
<?php
include('navbar.php');
?>
<div class="container mt-4"> 
  <div class="section-box">
    <h5>Interested Post</h5>

    <table class="table table-bordered table-striped">
      <thead class="table-light">
        <tr>
          <th>Post ID</th>
          <th>Category</th>
          <th>Opportunity Title</th>
          <th>Status</th>
          <th>Date of Interest</th>
          <th>Seller Name</th>
          <th>Company Name</th>
          <th>Bid Amount</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        // Debug mode: show errors (remove after testing)
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        if (!empty($taxlist)) {
            foreach ($taxlist as $getdata) { 

                // Fetch related records
                $category1 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $getdata['user_id']]);
                $category2 = $this->Common_model->getSingleRecordById('oppounity', ['id' => $getdata['deal_id']]);
                $category3 = $this->Common_model->getSingleRecordById('category', ['id' => $category2['category'] ?? 0]);
                $category4 = $this->Common_model->getSingleRecordById('customerlist', ['id' => $category2['user_id'] ?? 0]);
                $category5 = $this->Common_model->getSingleRecordById('business', ['id' => $category2['business_id'] ?? 0]);

                // Status mapping
                $statusMap = [
                    0 => 'Inactive',
                    1 => 'Active',
                    2 => 'Rejected',
                    3 => 'Complete',
                    4 => 'Process'
                ];
                $statusText = $statusMap[$getdata['status']] ?? 'Unknown';
        ?>
            <tr>
              <td>DL<?= !empty($getdata['deal_id']) ? $getdata['deal_id'] : 'N/A'; ?></td>
              <td><?= !empty($category3['category_name']) ? $category3['category_name'] : 'N/A'; ?></td>
              <td><?= !empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'N/A'; ?></td>
              <td><span class="badge bg-warning text-dark"><?= $statusText; ?></span></td>
              <td><?= !empty($getdata['created_date']) ? $getdata['created_date'] : 'N/A'; ?></td>
              <td><?= !empty($category4['full_name']) ? $category4['full_name'] : 'N/A'; ?></td>
              <td><?= !empty($category5['company_name']) ? $category5['company_name'] : 'N/A'; ?></td>
              <td><?= !empty($getdata['comment']) ? $getdata['comment'] : '0'; ?> Rs/-</td>
              <td>
                <a href="<?php echo base_url('Welcome/deleteinterest/'.$getdata['id']); ?>" 
           title="Delete"
           onclick="return confirm('Are you sure you want to delete this opportunity?');"
           style="text-decoration:none;">
           <i class="fa fa-trash" style="color:#dc3545; font-size:18px;"></i>
        </a>
              </td>
            </tr>
        <?php
            } // foreach end
        } else {
            echo "<tr><td colspan='9' class='text-center text-muted'>No records found</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
<?php include('footer.php'); ?>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
