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

</head>
<body>
     <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
<div class="buyercontainer">
  <h2 class="mb-4 text-center">Buyer Panel</h2>
  <?php if ($this->session->flashdata('show_tab') === 'interestedpost'): ?>
  <script>
    window.addEventListener('DOMContentLoaded', function () {
      showTab('interestedpost'); 
      });
  </script>
<?php endif; ?>

  
 <div class="d-flex flex-nowrap overflow-auto mb-4" >
  <div class="d-flex gap-2 mx-auto">
    <button class="buyer-tab-btn active" onclick="showTab('editprofile')">Edit Profile</button>
    <button class="buyer-tab-btn" onclick="showTab('interestedpost')">Interested Post</button>
    <button class="buyer-tab-btn" onclick="showTab('assigneddeal')">Assigned Deal</button>
    <button class="buyer-tab-btn" onclick="showTab('dealstatus')">Deal Status</button>
    
    <button class="buyer-tab-btn" onclick="showTab('agree')">Assigned Agreement</button>
    <button class="buyer-tab-btn" onclick="showTab('dealpayment')">Deal Payment</button>
    <button class="buyer-tab-btn" onclick="showTab('assetclosure')">Asset Closure</button>
    <button class="buyer-tab-btn" onclick="showTab('notifications')">Notifications</button>
    <button class="buyer-tab-btn" onclick="showTab('logout')">Logout</button>
  </div>
</div>
  <!-- Edit Profile -->
 <div id="editprofile" class="buyer-tab-content active">
  <div class="section-box">
    <h5 class="text-center mb-3">Edit Profile</h5>
<form method="post" action="<?= base_url('Welcome/buyerprofile') ?>" enctype="multipart/form-data" class="p-4">
  <div class="card shadow-sm">
    
    <div class="card-body">
      <?php $userdata = $userdata ?? []; ?>
      <input type="hidden" name="email" value="<?= htmlspecialchars($userdata['email'] ?? '') ?>">

      <div class="row g-3">
        <!-- Name -->
        <div class="col-md-4">
          <label class="form-label">Name</label>
          <input type="text" name="first_name" value="<?= htmlspecialchars($userdata['full_name'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter your name" />
        </div>

        <!-- Phone -->
        <div class="col-md-4">
          <label class="form-label">Phone No.</label>
          <input type="number" name="mobile_no" value="<?= htmlspecialchars($userdata['mobile_no'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter your number" />
        </div>

        <!-- Email (readonly) -->
        <div class="col-md-4">
          <label class="form-label">Email ID</label>
          <input type="email" disabled value="<?= htmlspecialchars($userdata['email'] ?? '') ?>" class="form-control form-control-sm" readonly>
        </div>

        <!-- Address -->
        <div class="col-md-6">
          <label class="form-label">Address</label>
          <input type="text" name="address" value="<?= htmlspecialchars($userdata['address'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter your address" />
        </div>

        <!-- State -->
        <div class="col-md-3">
          <label class="form-label">State</label>
          <input type="text" name="state" value="<?= htmlspecialchars($userdata['state'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter state" />
        </div>

        <!-- City -->
        <div class="col-md-3">
          <label class="form-label">City</label>
          <input type="text" name="city" value="<?= htmlspecialchars($userdata['city'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter city" />
        </div>

        <!-- Zip Code -->
        <div class="col-md-3">
          <label class="form-label">Zip Code</label>
          <input type="text" name="zipcode" value="<?= htmlspecialchars($userdata['zipcode'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter zip code" />
        </div>

        <!-- Password (readonly) -->
        <div class="col-md-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" value="<?= htmlspecialchars($userdata['password'] ?? '') ?>" class="form-control form-control-sm" readonly>
        </div>

        <!-- Profile Picture -->
        <div class="col-md-6">
          <label class="form-label">Profile Picture</label>
          <input type="file" name="profile_image" class="form-control form-control-sm">
          <?php if (!empty($userdata['profile_image'])): ?>
            <div class="mt-2">
              <img src="<?php echo base_url(); ?>upload/channels/<?= $userdata['profile_image'] ?>" alt="Uploaded Image" style="width: 100px; height: auto; border-radius: 5px;">
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="card-footer text-center">
      <button type="submit" class="btn btn-success" style="width:144px;">Update Profile</button>
    </div>
  </div>
</form>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
  title: 'Success!',
  text: '<?= $this->session->flashdata('success'); ?>',
  icon: 'success',
  confirmButtonColor: '#3085d6',
  confirmButtonText: 'OK'
});
</script>
<?php endif; ?>

  </div>
</div>


 <!-- Interested Post Section -->
<div id="interestedpost" class="buyer-tab-content">
  <div class="section-box">
    <h5>Interested Post</h5>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Post ID</th>
          <th>Category</th>
           <th>Opportunity Tittle</th>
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
$count = 1; 
if (!empty($taxlist1)) {
    foreach ($taxlist1 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                     case 4:
                    $statusText = 'Process';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
        <tr>
          <td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
          <td><?php echo (!empty($category3['category_name']) ? $category3['category_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'none'); ?></td>
          <td><span class="buyer-badge bg-warning"><?php echo $statusText; ?></span></td>
          <td><?php echo (!empty($getdata['created_date']) ? $getdata['created_date'] : 'none'); ?></td>
          <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td>
          
          <td><?php echo (!empty($getdata['comment']) ? $getdata['comment'] : 'none'); ?> RS/-</td>
       
          <td>
        
             <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
       <?php 
        $count++;
    }
}
?>
      </tbody>
    </table>
  </div>
</div>
  <!-- Assigned Deal Section (moved out) -->
  <div id="assigneddeal" class="buyer-tab-content">
        <div class="section-box">
      <h5>Assigned Deal</h5>
       <table class="table table-bordered">
      <thead>
        <thead>
                      <tr>
                                            <th>S NO</th>
                                            <th>Deal Id</th>
                                            <th>Oppounity Tittle</th>
                                           <th>Buyer Name</th>
                                           <th>Buyer Phone No</th>
                                           <th>Seller Name</th>
                                           <th>Seller Company Name</th>
                                            <th>Action</th>
                                            </tr>
                    </thead>
                     <?php
$count = 1; 
if (!empty($taxlist2)) {
    foreach ($taxlist2 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
                   <tbody>
             
                                    <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                        <td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
                        
                        <td><?php echo (!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'none'); ?></td>
                        
                        <td><?php echo (!empty($category1['full_name']) ? $category1['full_name'] : 'none'); ?></td>
                        <td><?php echo (!empty($category1['mobile_no']) ? $category1['mobile_no'] : 'none'); ?></td>
                    <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
                    <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td><td>
                    
           
            <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
      </tbody>
      
      <?php 
        $count++;
    }
}
?>
    </table>

    </div>
  </div>
  
  <!-- Deal Status -->
  <div id="dealstatus" class="buyer-tab-content">
    <div class="section-box">
      <h5>Status of Deals</h5>
      <ul class="list-group">
              <?php
$count = 1; 
if (!empty($taxlist2)) {
    foreach ($taxlist2 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        
       ?> 
        <li class="list-group-item d-flex justify-content-between">
          <span>Deal <?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></span>
          <span class="buyer-badge bg-primary">
  <?php echo ($getdata['status'] == 1) ? 'Active' : 'Inactive'; ?>
</span>
        </li>
        <?php 
        $count++;
    }
}
?>
      <!--  <li class="list-group-item d-flex justify-content-between">
          <span>Deal #102</span>
          <span class="buyer-badge bg-success">Closed</span>
        </li>-->
      </ul>
    </div>
  </div>

  <!-- Notifications -->
  <div id="notifications" class="buyer-tab-content">
    <div class="section-box">
      <h5>Notifications</h5>
         <table class="table table-bordered">
      <thead>
        <thead>
                      <tr>
                                            <th>S NO</th>
                                            <th>Deal Id</th>
                                            <th>Oppounity Tittle</th>
                                           <th>Buyer Name</th>
                                           <th>Buyer Phone No</th>
                                           <th>Seller Name</th>
                                           <th>Seller Company Name</th>
                                            <th>Action</th>
                                            </tr>
                    </thead>
                     <?php
$count = 1; 
if (!empty($taxlist2)) {
    foreach ($taxlist2 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['user_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('category', array('id' => $category2['category']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $category2['user_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
        
        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?> 
                   <tbody>
             
                                    <td><?php echo (!empty($getdata['id']) ? $getdata['id'] : 'none'); ?></td>
                        <td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
                        
                        <td><?php echo (!empty($category2['opportunity_title']) ? $category2['opportunity_title'] : 'none'); ?></td>
                        
                        <td><?php echo (!empty($category1['full_name']) ? $category1['full_name'] : 'none'); ?></td>
                        <td><?php echo (!empty($category1['mobile_no']) ? $category1['mobile_no'] : 'none'); ?></td>
                    <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
                    <td><?php echo (!empty($category5['company_name']) ? $category5['company_name'] : 'none'); ?></td><td>
                    
           
            <button class="action-btn btn-sm btn-outline-danger"><i class="fas fa-trash-alt"></i></button>
          </td>
        </tr>
      </tbody>
      
      <?php 
        $count++;
    }
}
?>
    </table>
    </div>
  </div>
  
  
  
  

  <!-- Messages -->
  <div id="messages" class="buyer-tab-content">
    <div class="section-box"style="margin-left: 10%; margin-right: 10%;">
      <h5>Messages</h5>
      <textarea class="form-control mb-3" rows="3" placeholder="Type your message..." style="width: 90%;"></textarea>
      <div class="text-center">
        <button class="buyer-submite-btn">Send Message</button>
      </div>
    </div>
  </div>
  
      
   <!-- Assign Agreeement-->
  <div id="agree" class="buyer-tab-content">
   <div class="section-box">
      <h5>Assign Agreeement</h5>
     <table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Deal Id</th>
<th>Agreement</th>
<th>Admin Approved Status</th>
<th>Seller Signed Status</th>
<th>Status</th>
<th>Upload Signed</th>
</tr>
</thead>
<tbody>
 <?php
                                $count = 1;
                                if (!empty($taxlist5)) {
                                    foreach ($taxlist5 as $getdata) {
                                        $category1 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
                                        $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
                                        
                                        $category3 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $getdata['deal_id']));
                                ?>
                               
<tr>
<td>1</td>
<td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
<td>
    <?php if (!empty($getdata['document'])): ?>
        <a href="<?php echo (base_url('upload/channels/') . $getdata['document']); ?>" target="_blank">
            <img src="<?php echo base_url(); ?>upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?>
    
<a href="<?php echo (base_url('upload/channels/') . $getdata['document']); ?>" download class="btn btn-sm btn-outline-primary">Download</a>
<div class="small-note mt-1"><?php echo (!empty($getdata['document']) ? $getdata['document'] : 'none'); ?></div>
</td>
 <?php if (!empty($getdata['status']) && $getdata['status'] == 1): ?>

<td> <span>Complete</span>
        <?php else: ?>
            <span>Pending</span>
        <?php endif; ?>
        </td>
<td>
            <?php if (!empty($getdata['seller_status']) && $getdata['seller_status'] == 1): ?>
            <span>Complete</span>
 <?php else: ?>
            <span>Pending</span>
        <?php endif; ?>
<td>
     <form role="form" enctype="multipart/form-data" method="post" action="<?php echo base_url();?>/Welcome/assignbuyeragreement">


                                            </td>
                                            <td>
                                                
                                                 <input type="hidden" name="deal_id" value="<?php echo !empty($getdata['deal_id']) ? $getdata['deal_id'] : ''; ?>">
                                                 <input type="hidden" name="buyer_id" value="<?php echo !empty($getdata['user_id']) ? $getdata['user_id'] : ''; ?>">
                                                
                                           <input type="hidden" name="seller_id" value="<?php echo !empty($getdata['seller_id']) ? $getdata['seller_id'] : ''; ?>">      
                                                

<input type="file" class="form-control" id="exampleInputEmail1" value="<?php echo !empty($tax_data['buyer_assign']) ? $tax_data['buyer_assign'] : ''; ?>" name="buyer_assign" aria-describedby="emailHelp" placeholder="Enter  Document Name" required> 

 <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
    <button type="submit" name="submit" class="btn btn-primary mt-5">Upload</button> 
</form>


</td>
</tr>
 
        <!-- Row 2 -->
<?php
                                        $count++;
                                    }
                                }
                                ?>
 
      
</tbody>
</table>
    </div>
  </div>

<!--payment-->
<!-- ===== Deal Payments Table ===== -->
<div id="dealpayment" class="buyer-tab-content">
  <div class="section-box">
    <h5>Deal Payments</h5>

    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>Deal ID</th>
            <th>Deal Amount</th>
            <th>Seller Name</th>
            <th>Buyer Name</th>
            <th>Agreement File</th>
            <th>Paid Payment</th>
            <th>Due Payment</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
   <?php
$count = 1; 
if (!empty($taxlist6)) {
    foreach ($taxlist6 as $getdata) { 
        
      $category1 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
      
      $category2 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
      
       $category3 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id']));
        
        $category4 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));
        
         $category5 = $this->Common_model->getSingleRecordById('business', array('id' => $category2['business_id']));
         
         $category6 = $this->Common_model->getSingleRecordById('deal_payment', array('deal_id' => $getdata['deal_id']));
        
     
    $this->db->select("COALESCE(SUM(payment_amount),0) as total_paid");
$this->db->from("deal_payment");
$this->db->where("deal_id", $getdata['deal_id']);
$totalPayment = $this->db->get()->row_array();

$sum  = $totalPayment['total_paid'];          
$sum1 = $category3['comment'] - $sum;        

        
        // Status mapping
        $statusText = 'none';
        if (isset($getdata['status'])) {
            switch ($getdata['status']) {
                case 0:
                    $statusText = 'Inactive';
                    break;
                case 1:
                    $statusText = 'Active';
                    break;
                case 2:
                    $statusText = 'Rejected';
                    break;
                case 3:
                    $statusText = 'Complete';
                    break;
                default:
                    $statusText = 'Unknown';
                    break;
            }
        }
?>
          <tr>
            <td>DL<?php echo (!empty($getdata['deal_id']) ? $getdata['deal_id'] : 'none'); ?></td>
            <td><?php echo (!empty($category3['comment']) ? $category3['comment'] : 'none'); ?></td>
            <td><?php echo (!empty($category1['full_name']) ? $category1['full_name'] : 'none'); ?></td>
            <td><?php echo (!empty($category4['full_name']) ? $category4['full_name'] : 'none'); ?></td>
           <td>  <?php if (!empty($getdata['seller_assign'])): ?>
        <a href="<?php echo (base_url('upload/channels/') . $getdata['seller_assign']); ?>" target="_blank">
            <img src="<?php echo base_url(); ?>upload/channels/download.png" 
                 style="width: 50px; height: 50px; object-fit:cover;" title="Download PDF">
        </a>
    <?php else: ?>
        <span>No File</span>
    <?php endif; ?></td>
            <td><?php echo $sum; ?></td>
            <td><?php echo $sum1; ?></td>
            <td>Pending</td>
            
               <td>
   <a   style="margin-left:10px;" href="<?php echo base_url() ?>welcome/payment/<?php echo $getdata['deal_id']; ?>" title="Edit">
                         <svg xmlns="http://www.w3.org/2000/svg"   width="25" height="25" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg></a>
   <button class="action-btn btn-sm btn-secondary">Reject</button>
</td>

               
            </td>
          </tr>
<?php
                                        $count++;
                                    }
                                }
                                ?>
         
        </tbody>
      </table>
    </div>
  </div>
</div>


<!-- ===== Modal for Deal 1 ===== -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" enctype="multipart/form-data" action="<?php echo base_url();?>/Welcome/payment">
        <div class="modal-header">
          <h5 class="modal-title">Edit Payment - <span id="dealIdText"></span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Deal ID</label>
              <input type="text" id="dealIdInput" value="<?php echo !empty($tax_data['deal_id']) ? $tax_data['deal_id'] : ''; ?>" name="deal_id" class="form-control form-control-sm" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Amount</label>
              <input type="number" id="amountInput"  value="<?php echo !empty($tax_data['payment_amount']) ? $tax_data['payment_amount'] : ''; ?>"  name="payment_amount" class="form-control form-control-sm">
            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Status</label>
              <select id="statusInput" name="payment_status" class="form-control form-control-sm">
    <option value="1" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 1) ? 'selected' : ''; ?>>Partial</option>
    <option value="2" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 2) ? 'selected' : ''; ?>>Completed</option>
    <option value="3" <?php echo (!empty($tax_data['payment_status']) && $tax_data['payment_status'] == 3) ? 'selected' : ''; ?>>Failed</option>
</select>

            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Proof</label>
              <div id="fileInputs">
                <input type="file" class="form-control form-control-sm mb-2" name="payment_proof[]">
              </div>
              <button type="button" class="btn btn-sm btn-secondary" onclick="addFileInput()">+ Add More</button>
            </div>
            <div class="col-md-4">
              <label class="form-label">Payment Date</label>
              <input type="date" id="dateInput" 
       name="payment_date" 
       class="form-control form-control-sm"
       value="<?php echo !empty($tax_data['payment_date']) ? $tax_data['payment_date'] : ''; ?>">

            </div>
          </div>
        </div>
        <div class="modal-footer">
            <input type="hidden" name="id" value="<?php echo !empty($tax_data['id']) ? $tax_data['id'] : ''; ?>">
           <button type="submit" class="btn btn-success">Update Payment</button>
        </div>
      </form>
    </div>
  </div>
</div>





<script>
document.addEventListener("DOMContentLoaded", function() {
  const editButtons = document.querySelectorAll(".editBtn");

  editButtons.forEach(btn => {
    btn.addEventListener("click", function() {
      let dealId = this.dataset.dealid;
      let amount = this.dataset.amount;
      let status = this.dataset.status;
      let date   = this.dataset.date;

      // Modal ke andar set karo
      document.getElementById("dealIdText").innerText = dealId;
      document.getElementById("dealIdInput").value = dealId;
      document.getElementById("amountInput").value = amount;
      document.getElementById("statusInput").value = status;
      document.getElementById("dateInput").value = date;
    });
  });
});
</script>

<!-- asset closure -->
<div id="assetclosure" class="buyer-tab-content">
  <div class="section-box">
    <h5>Asset Closure</h5>
    <table class="table table-bordered">
      <thead>
        <tr>
            
          <th>Deal ID</th>
          <th>Asset Name</th>
          <th>Buyer Name</th>
          <th>Seller Name</th>
          <th>Asset Value</th>
          <th>Closure Status</th>
          <th>Closure File(s)</th>
          <th>Closure Date</th>
          <th>Comment</th>
          <th>Asset File(s)</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $count = 1; 
        if (!empty($taxlist10)) {
          foreach ($taxlist10 as $getdata) { 
            $category2 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['seller_id']));
            $category3 = $this->Common_model->getSingleRecordById('customerlist', array('id' => $getdata['buyer_id']));
            $category4 = $this->Common_model->getSingleRecordById('oppounity', array('id' => $getdata['deal_id']));
            $category5 = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $getdata['deal_id']));
            $category6 = $this->Common_model->getSingleRecordById('assets_closer', array('deal_id' => $getdata['deal_id']));
             $category7 = $this->Common_model->getSingleRecordById('financial_closer', array('deal_id' => $getdata['deal_id']));
        ?>
        <tr>
          <td>DL<?php echo (!empty($category4['id']) ? $category4['id'] : 'none'); ?></td>
          <td><?php echo (!empty($category4['opportunity_title']) ? $category4['opportunity_title'] : 'none'); ?></td>
          <td><?php echo (!empty($category3['full_name']) ? $category3['full_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category2['full_name']) ? $category2['full_name'] : 'none'); ?></td>
          <td><?php echo (!empty($category7['transation_value']) ? $category7['transation_value'] : 'none'); ?></td>
          <td id="closureStatus">Complete</td>
          <td>
            <?php if (!empty($category7['agreement_file'])) { ?>
              <a href="<?php echo base_url('upload/channels/'.$category7['agreement_file']); ?>" target="_blank" class="action-btn btn-sm btn-secondary">View</a>
            <?php } else { echo "No File"; } ?>
          </td>
          <td><?php echo (!empty($category6['closure_date']) ? $category6['closure_date'] : 'none'); ?></td>
          
          <td><?php echo (!empty($category6['comment']) ? $category6['comment'] : 'No Comment'); ?></td>
          <td>
  <?php if (!empty($category6['closer_file'])) { 
        $files = json_decode($category6['closer_file'], true); // decode JSON array
        if (!empty($files)) {
            foreach ($files as $file) { ?>
              <a href="<?php echo base_url('upload/channels/'.$file); ?>" 
                 target="_blank" 
                 class="action-btn btn-sm btn-secondary mb-1">View</a><br>
  <?php   }
        } else {
            echo "No File";
        }
    } else {
        echo "No File";
    } ?>
</td>

          <td>
            <!-- Edit button with modal trigger -->
   <a   style="margin-left:10px;" href="<?php echo base_url() ?>welcome/buyerassetscloser/<?php echo $getdata['deal_id']; ?>" title="Edit">
                         <svg xmlns="http://www.w3.org/2000/svg"   width="25" height="25" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
  <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
  <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
</svg></a>
</td>
        </tr>
        <?php
            $count++;
          }
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="editClosureModal" tabindex="-1" aria-labelledby="editClosureLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="<?php echo base_url('Welcome/buyerassetscloser'); ?>" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title" id="editClosureLabel">Edit Asset Closure</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

          <div class="mb-3">
            <label for="closureStatus" class="form-label">Closure Status</label>
            <select name="closure_status" id="modalStatus" class="form-control">
              <option value="0">Pending</option>
              <option value="1">In-Progress</option>
              <option value="2">Completed</option>
              <option value="3">Cancelled</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="closureComment" class="form-label">Comment</label>
            <textarea name="buyer_comment" class="form-control" rows="2" placeholder="Enter your comment"><?php echo !empty($tax_data['buyer_comment']) ? $tax_data['buyer_comment'] : ''; ?></textarea>
          </div>

        </div>
        <div class="modal-footer">
             <input type="hidden" name="deal_id" value="<?php echo !empty($tax_data['deal_id']) ? $tax_data['deal_id'] : ''; ?>">


          <button type="submit" class="btn btn-success">Save Changes</button>
        
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Pass row data into modal
  var editModal = document.getElementById('editClosureModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var assetId = button.getAttribute('data-id');
    var status = button.getAttribute('data-status');
    var comment = button.getAttribute('data-comment');

    document.getElementById('modalAssetId').value = assetId;
    document.getElementById('modalStatus').value = status;
    document.getElementById('modalComment').value = comment;
  });
</script>


<script>
  function sendClosure(event) {
    const fileInput = document.getElementById("closureFile");
    const statusCell = document.getElementById("closureStatus");
    const dateCell = document.getElementById("closureDate");
    const commentInput = document.getElementById("closureComment");

    if (fileInput.files.length === 0) {
      alert("Please upload a closure file before sending.");
      return;
    }

    const fileName = fileInput.files[0].name;
    const comment = commentInput.value.trim();

    // Update status
    statusCell.innerHTML = `<span style="color: green; font-weight: bold;">Closed (${fileName})</span>`;

    // Update closure date
    const today = new Date();
    const formattedDate = today.toLocaleDateString();
    dateCell.innerText = formattedDate;

    // Disable button after submission
    event.target.disabled = true;
    event.target.innerText = "Sent ✔";

    alert("Closure submitted!\n\nComment: " + (comment || "No comment"));
  }
</script>
  <!-- Logout -->
  <div id="logout" class="buyer-tab-content">
    <div class="section-box text-center">
      <p>You have been logged out.</p>
<!-- Login Again Button -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<button type="button" class="buyer-submite-btn" id="loginAgainBtn">Login Again</button>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const loginAgainBtn = document.getElementById("loginAgainBtn");

    loginAgainBtn.addEventListener("click", function(e) {
        e.preventDefault();

        Swal.fire({
            title: "Are you sure?",
            text: "You will be logged out and redirected to the login page.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, logout!",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ Redirect to logout
                window.location.href = "<?= base_url('Welcome/logout'); ?>";
            }
        });
    });
});
</script>


    </div>
  </div>
</div>
 <!-- Footer -->
      
<?php
include('footer.php');
?>
       
   


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function showTab(tabId) {
    document.querySelectorAll(".buyer-tab-btn").forEach(btn => btn.classList.remove("active"));
    document.querySelectorAll(".buyer-tab-content").forEach(content => content.classList.remove("active"));
    document.querySelector(`[onclick="showTab('${tabId}')"]`).classList.add("active");
    document.getElementById(tabId).classList.add("active");
  }
</script>

<script>
// Dummy agreements (normally admin would upload, here pre-filled)
const agreements = [
  {
    id: "1",
    name: "NDA Agreement",
    adminFile: { name: "nda.pdf", url: "#" },
    userFile: null,
    status: "Pending"
  },
  {
    id: "2",
    name: "Brokerage Agreement",
    adminFile: { name: "brokerage.pdf", url: "#" },
    userFile: null,
    status: "Pending"
  }
];

// Render Seller Table
function renderTable() {
  const tbody = document.getElementById("agreementsTbody");
  tbody.innerHTML = "";

  agreements.forEach((ag, idx) => {
    const tr = document.createElement("tr");

    tr.innerHTML = `
      <td>${idx + 1}</td>
      <td>${ag.name}</td>
      <td>
        <a href="${ag.adminFile.url}" download="${ag.adminFile.name}" class="btn btn-sm btn-outline-primary">Download</a>
        <div class="small-note mt-1">${ag.adminFile.name}</div>
      </td>
      <td>
        ${ag.userFile 
          ? `<a href="${ag.userFile.url}" download="${ag.userFile.name}" class="btn btn-sm btn-outline-success">Download Signed</a>
             <div class="small-note mt-1">${ag.userFile.name}</div>`
          : `<span class="text-warning">Pending</span>`
        }
      </td>
      <td>${ag.status}</td>
      <td>
        <input type="file" id="signed_${ag.id}" class="form-control form-control-sm mb-2" accept=".pdf,.doc,.docx,.png,.jpg"/>
        <button class="btn btn-sm btn-dark" onclick="uploadSigned('${ag.id}')">Upload</button>
      </td>
    `;

    tbody.appendChild(tr);
  });
}

// Upload Signed File (seller action)
function uploadSigned(id) {
  const fileInput = document.getElementById("signed_" + id);
  if (!fileInput.files.length) {
    alert("Please select a signed file.");
    return;
  }
  const file = fileInput.files[0];
  const reader = new FileReader();
  reader.onload = function(e) {
    const ag = agreements.find(a => a.id === id);
    ag.userFile = { name: file.name, url: e.target.result };
    ag.status = "Signed";
    renderTable();
    alert("Signed agreement uploaded successfully.");
  };
  reader.readAsDataURL(file);
}

// Init
renderTable();
</script>

<script>
function addFileInput() {
  var div = document.createElement("div");
  div.innerHTML = '<input type="file" class="form-control form-control-sm mb-2" name="payment_proof[]">';
  document.getElementById("fileInputs").appendChild(div);
}
</script>
</body>
</html>