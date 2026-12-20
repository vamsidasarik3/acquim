<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
  function __construct()

	{
	parent::__construct();
    
    	$this->load->library('session');

		$this->load->database('admin');
     	$this->load->helper('url');
     		$this->load->model('Common_model');
    
	}

	private function _require_admin($json = false)
	{
		$userdata = $this->session->userdata(ADMIN_SESSION);
		if (empty($userdata) || empty($userdata['id'])) {
			if ($json) {
				header('Content-Type: application/json');
				echo json_encode(array('status' => 0, 'msg' => 'Unauthorized session. Please login again.'));
				exit;
			}
			redirect(base_url());
			exit;
		}
		return $userdata;
	}

	/**
	 * Index Page for this controller.            'total_amount' => $record->total_amount,

	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */



public function file($filename)
    {
        $path = FCPATH . 'upload/channels/' . $filename;

        if (file_exists($path)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            exit;
        } else {
            show_404();
        }
    }

     public function managerlist() {
    $whr = array('1' => '1');  // Correct array syntax
    
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('manager', 'id', 'DESC', $whr);

    $this->load->view('managerlist', $data);
}




public function userdetails($id="") {
     
        
     $whr1 = array('user_id'=>$id);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr1);
            
    $this->load->view('userdetails', $data);
}


public function userinvestment() {
     
        
     $whr1 = array('1'=>1);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('myinvest', 'id', 'DESC', $whr1);
            
    $this->load->view('myinvestment', $data);
}




 public function subscriberlist() {
    
 $whr = array('plan_id !=' => 0);
 
       $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC',$whr);

    $this->load->view('subscriberlist', $data);
}


  
  public function deactiveuserlist(){
      $this->_require_admin();
      $data['default_status'] = '0';
      $this->load->view('alluserlist', $data);
  }

 public function investorlist(){
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
      
        $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('investor', 'id', 'DESC', $whr1);
      

            $this->load->view('investorlist',$data);
}




  public function pendingfinancialclosure(){
      

            $this->load->view('pendingfinancialclosure', $data);
}
  public function pendingassetclosure(){
      

            $this->load->view('pendingassetclosure', $data);
}



public function addlisting($id="") {
    
    $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			      
                    	$insert_data['unique_id'] = $_POST["unique_id"];
                    	$insert_data['opportunity_title'] = $_POST["opportunity_title"];
                    	$insert_data['opportunity_description'] = $_POST["opportunity_description"];
                    	
                    	
          	$insert_data['category'] = $_POST["category"];
            $insert_data['oppounity_category'] = $_POST["oppounity_category"];
                    	          	
                    	                    	$insert_data['opportunity_offer_price'] = $_POST["opportunity_offer_price"];
                    	                    		$insert_data['offer_start_date'] = $_POST["offer_start_date"];
                    	                    			$insert_data['offer_end_date'] = $_POST["offer_end_date"];
$insert_data['brokers_allowed'] = $_POST["brokers_allowed"];
$insert_data['commission_percentage'] = $_POST["commission_percentage"];

$insert_data['deal_manager_name'] = $_POST["deal_manager_name"];
$insert_data['deal_manager_phone'] = $_POST["deal_manager_phone"];

$insert_data['deal_manager_email'] = $_POST["deal_manager_email"];


                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('oppounity',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('oppounity',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('activeopportunitie'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
	    
		}
     $whr1 = array('1'=>'1','status'=>1);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);
            
     $whr2 = array('1'=>'1','status'=>1);  
            $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('investor', 'id', 'DESC', $whr2);        
            
            // Fetch brokers who have shown interest for a deal
$deal_id = $id; // or from $_GET / route parameter
$this->db->select('bi.broker_id, c.full_name');
$this->db->from('broker_interest bi');
$this->db->join('customerlist c', 'c.id = bi.broker_id', 'left');
$this->db->where('bi.deal_id', $deal_id);
$this->db->group_by('bi.broker_id');
$query = $this->db->get();
$data['broker_list'] = $query->result_array();



$whr10 = array('1'=>'1');  
            $data['category'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr10);
            
     $whr21 = array('1'=>'1');  
            $data['deals'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'DESC', $whr21); 
$this->load->view('addlisting', $data);
}
public function inactiveedit($id="") {
    
    $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
		 foreach ($_FILES as $key => $value){
			        
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			    	
			
			if(isset($filearray['image'])) {
				$insert_data['image'] = $filearray['image'];
			}
			if(isset($filearray['perposal_doc1'])) {
				$insert_data['perposal_doc1'] = $filearray['perposal_doc1'];
			}
			
                  
                    	$insert_data['company_name'] = $_POST["company_name"];
                    	$insert_data['type'] = $_POST["type"];
                    	
                    	$insert_data['category'] = $_POST["category"];
                    	$insert_data['oppounity_category'] = $_POST["oppounity_category"];
                    	
                    	
                    	$insert_data['industry'] = $_POST["industry"];
                    	                    	$insert_data['country'] = $_POST["country"];
                    	                    		$insert_data['headquater'] = $_POST["headquater"];
                    	                    			$insert_data['leger_structure'] = $_POST["leger_structure"];
$insert_data['cin'] = $_POST["cin"];
$insert_data['no_of_employee'] = $_POST["no_of_employee"];


                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('oppounity',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('oppounity',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('activeopportunitie'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
	    
		}
     $whr1 = array('1'=>'1','status'=>1);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);
            $whr2 = array('1'=>'1','status'=>1);  
            $data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('apply_broker', 'id', 'DESC', $whr2);
    
    
    $whr10 = array('1'=>'1');  
            $data['category'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr10);
            
     $whr21 = array('1'=>'1');  
            $data['deals'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'DESC', $whr21);      
   
    $this->load->view('inactiveedit', $data);
}

public function dashboard(){
    $this->_require_admin();
    $this->load->view('dashboard');
}

 public function alluserlist(){
     $this->_require_admin();
     $status = $this->input->get('status', TRUE);
     $data['default_status'] = ($status === '0' || $status === '1') ? $status : '';
     $this->load->view('alluserlist', $data);
 }

 public function users_data()
 {
     $this->_require_admin(true);
     header('Content-Type: application/json');

     $page      = max(1, (int)$this->input->get('page'));
     $per_page  = max(5, min(100, (int)($this->input->get('per_page') ?: 10)));
     $search    = trim((string)$this->input->get('search', TRUE));
     $type      = trim((string)$this->input->get('type', TRUE));
     $status    = trim((string)$this->input->get('status', TRUE));
     $date_from = trim((string)$this->input->get('date_from', TRUE));
     $date_to   = trim((string)$this->input->get('date_to', TRUE));
     $sort_by   = (string)$this->input->get('sort_by', TRUE);
     $sort_dir  = strtoupper((string)$this->input->get('sort_dir', TRUE)) === 'ASC' ? 'ASC' : 'DESC';

     $allowed_sorts = array('id', 'full_name', 'type', 'email', 'mobile_no', 'status', 'created_at');
     if (!in_array($sort_by, $allowed_sorts, true)) {
         $sort_by = 'id';
     }

     $apply_filters = function($db) use ($search, $type, $status, $date_from, $date_to) {
         $db->from('customerlist');
         $db->where('verify_otp', 1);
         if ($search !== '') {
             $db->group_start();
             $db->like('full_name', $search);
             $db->or_like('email', $search);
             $db->or_like('mobile_no', $search);
             $db->or_like('user_id', $search);
             $db->group_end();
         }
         if ($type !== '' && $type !== 'all') {
             $db->where('type', $type);
         }
         if ($status !== '' && $status !== 'all') {
             $db->where('status', (int)$status);
         }
         if ($date_from !== '') {
             $db->where('DATE(created_at) >=', $date_from);
         }
         if ($date_to !== '') {
             $db->where('DATE(created_at) <=', $date_to);
         }
     };

     $apply_filters($this->db);
     $total = (int)$this->db->count_all_results();

     $offset = ($page - 1) * $per_page;
     $apply_filters($this->db);
     $this->db->select('id, user_id, full_name, email, mobile_no, type, status, profile_image, company_name, created_at');
     $this->db->order_by($sort_by, $sort_dir);
     $this->db->limit($per_page, $offset);
     $rows = $this->db->get()->result_array();

     echo json_encode(array(
         'status'   => 1,
         'total'    => $total,
         'page'     => $page,
         'per_page' => $per_page,
         'rows'     => $rows
     ));
     exit;
 }

 public function user_detail($id = "")
 {
     $this->_require_admin(true);
     header('Content-Type: application/json');
     $uid = (int)$id;
     if ($uid <= 0) {
         echo json_encode(array('status' => 0, 'msg' => 'Invalid user ID.'));
         exit;
     }

     $user = $this->Common_model->getSingleRecordById('customerlist', array('id' => $uid));
     if (empty($user)) {
         echo json_encode(array('status' => 0, 'msg' => 'User not found.'));
         exit;
     }
     unset($user['password'], $user['c_password']);

     $opp_count = (int)$this->db->where('user_id', $uid)->count_all_results('oppounity');
     $biz_count = (int)$this->db->where('user_id', $uid)->count_all_results('business');
     $recent_opps = $this->db->select('id, opportunity_title, company_name, opportunity_offer_price, status')
                             ->where('user_id', $uid)
                             ->order_by('id', 'DESC')
                             ->limit(5)
                             ->get('oppounity')
                             ->result_array();

     echo json_encode(array(
         'status' => 1,
         'user'   => $user,
         'stats'  => array(
             'opportunities' => $opp_count,
             'businesses'    => $biz_count
         ),
         'recent_opportunities' => $recent_opps
     ));
     exit;
 }

 public function user_save()
 {
     $this->_require_admin(true);
     header('Content-Type: application/json');

     $id        = (int)$this->input->post('id');
     $full_name = trim((string)$this->input->post('full_name', TRUE));
     $email     = trim((string)$this->input->post('email', TRUE));
     $mobile_no = trim((string)$this->input->post('mobile_no', TRUE));
     $type      = trim((string)$this->input->post('type', TRUE));
     $status    = ($this->input->post('status') !== null) ? (int)$this->input->post('status') : 1;
     $password  = (string)$this->input->post('password');
     $company   = trim((string)$this->input->post('company_name', TRUE));

     if ($full_name === '' || $email === '' || $type === '') {
         echo json_encode(array('status' => 0, 'msg' => 'Full name, email, and user type are required.'));
         exit;
     }
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
         echo json_encode(array('status' => 0, 'msg' => 'Please enter a valid email address.'));
         exit;
     }
     if ($mobile_no !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile_no)) {
         echo json_encode(array('status' => 0, 'msg' => 'Please enter a valid mobile number.'));
         exit;
     }

     // Check email uniqueness
     $this->db->where('email', $email);
     if ($id > 0) {
         $this->db->where('id !=', $id);
     }
     if ($this->db->count_all_results('customerlist') > 0) {
         echo json_encode(array('status' => 0, 'msg' => 'A user with this email address already exists.'));
         exit;
     }

     if ($id === 0 && strlen($password) < 6) {
         echo json_encode(array('status' => 0, 'msg' => 'Password must be at least 6 characters for new users.'));
         exit;
     }
     if ($id > 0 && $password !== '' && strlen($password) < 6) {
         echo json_encode(array('status' => 0, 'msg' => 'New password must be at least 6 characters.'));
         exit;
     }

     $payload = array(
         'full_name'    => $full_name,
         'email'        => $email,
         'mobile_no'    => $mobile_no,
         'type'         => $type,
         'status'       => $status,
         'company_name' => $company
     );

     if ($password !== '') {
         $payload['password']   = md5($password);
         $payload['c_password'] = md5($password);
     }

     if (!empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['size'] > 0) {
         $upload_dir = FCPATH . 'upload/channels/';
         if (!is_dir($upload_dir)) {
             mkdir($upload_dir, 0755, true);
         }
         $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
         if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true)) {
             echo json_encode(array('status' => 0, 'msg' => 'Invalid profile image format.'));
             exit;
         }
         if ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
             echo json_encode(array('status' => 0, 'msg' => 'Profile image must be under 2 MB.'));
             exit;
         }
         $fname = 'user_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
         if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_dir . $fname)) {
             $payload['profile_image'] = $fname;
         }
     }

     $this->db->trans_start();
     if ($id > 0) {
         $this->Common_model->updateRecords('customerlist', $payload, array('id' => $id));
         $msg = 'User updated successfully.';
     } else {
         $payload['user_id']    = 'USR' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6));
         $payload['created_by'] = 'Admin';
         $payload['verify_otp'] = 1;
         $payload['plan_id']    = 1;
         $this->Common_model->addRecords('customerlist', $payload);
         $msg = 'User created successfully.';
     }
     $this->db->trans_complete();

     if ($this->db->trans_status() === FALSE) {
         echo json_encode(array('status' => 0, 'msg' => 'Database error while saving user.'));
         exit;
     }

     echo json_encode(array('status' => 1, 'msg' => $msg));
     exit;
 }

 public function user_delete()
 {
     $this->_require_admin(true);
     header('Content-Type: application/json');

     $id = (int)$this->input->post('id');
     if ($id <= 0) {
         echo json_encode(array('status' => 0, 'msg' => 'Invalid user ID.'));
         exit;
     }

     $opp_cnt = (int)$this->db->where('user_id', $id)->count_all_results('oppounity');
     $biz_cnt = (int)$this->db->where('user_id', $id)->count_all_results('business');
     if ($opp_cnt > 0 || $biz_cnt > 0) {
         echo json_encode(array(
             'status' => 0,
             'msg'    => "Cannot delete user: {$opp_cnt} opportunity(ies) and {$biz_cnt} business(es) are linked to this account. Deactivate the user instead."
         ));
         exit;
     }

     $this->db->trans_start();
     $this->Common_model->deleteRecords('customerlist', array('id' => $id));
     $this->db->trans_complete();

     if ($this->db->trans_status() === FALSE) {
         echo json_encode(array('status' => 0, 'msg' => 'Failed to delete user.'));
         exit;
     }

     echo json_encode(array('status' => 1, 'msg' => 'User deleted successfully.'));
     exit;
 }

public function activate_user() {
    $user_id = $this->input->post('id');

    // Update broker status to 1 (active)
    $this->db->where('id', $user_id);
    $this->db->update('apply_broker', ['status' => 1]);

    // ✅ Fetch broker data INCLUDING full_name and email
    $this->db->select('id, full_name, email'); // Add the required fields
    $this->db->from('apply_broker');
    $this->db->where('id', $user_id);
    $user = $this->db->get()->row_array();

    if ($user && $user['email']) {
        // ✅ Send email
        $to = $user['email'];
        $subject = "Your Account is Now Active!";
        $message = '
        <html>
        <head>
            <style>
                .email-container {
                    font-family: Arial, sans-serif;
                    max-width: 600px;
                    margin: auto;
                    padding: 20px;
                    border: 1px solid #eeeeee;
                    background-color: #f9f9f9;
                }
                .header {
                    text-align: center;
                    padding-bottom: 20px;
                }
                .footer {
                    margin-top: 30px;
                    font-size: 13px;
                    color: #999999;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="email-container">
                <div class="header">
                    <img src="https://clikkonn.com/clikkonn_web/assets/logo.png" alt="Clikkonn Logo" height="50">
                    <h2>Account Activated</h2>
                </div>
                <p>Hi <strong>' . $user['full_name'] . '</strong>,</p>
                <p>Your account has been <strong>activated successfully</strong>. You can now login to your account:</p>

                <p><a href="https://clikkonn.com/clikkonn_web/login" style="color:#007bff;">Click here to login</a></p>

                <p>Cheers,<br><strong>Team Clikkonn</strong></p>

                <div class="footer">
                    &copy; ' . date('Y') . ' Clikkonn. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ';

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: support@clikkonn.com\r\n";

        mail($to, $subject, $message, $headers);

        echo 'success';
    } else {
        echo 'error';
    }
}




public function opportunitefee() {
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
     $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('plan', 'id', 'DESC', $whr1);

   
    $this->load->view('opportunitefee',$data);
}



public function brokerlist() {
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
     $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('apply_broker', 'id', 'DESC', $whr1);

   
    $this->load->view('brokerlist',$data);
}

 public function newcategorylist(){
    
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC', $whr1);


            $this->load->view('categorylist', $data);
}

public function contentlist(){
    
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'DESC', $whr1);


            $this->load->view('contentlist', $data);
}

// public function createcategory($id = "")
// {
//     $data = array();
//     if (isset($_POST) && !empty($_POST)) {
//         $insert_data = array();
//         $insert_data['category_name'] = $_POST["category_name"];
//         $insert_data['thumbnail_images'] = $_POST["thumbnail_images"];
//         $insert_data['note'] = $_POST["note"];
        
//         if (isset($_POST['id']) && !empty($_POST['id'])) {
//             $result_id = $this->Common_model->updateRecords('category', $insert_data, array('id' => $_POST['id']));
//         } else {
//             $result_id = $this->Common_model->addRecords('category', $insert_data);
//         }

//         if ($result_id) {
//             redirect(base_url('newcategorylist'));
//         }
//     }

//     if (!empty($id)) {
//         $whr = array('id' => $id);
//         $data['tax_data'] = $this->Common_model->getSingleRecordById('category', $whr);
//     }



//     $this->load->view('createcategory', $data);
// }

public function createseller($id = "")
{
    $data = array();

    if (isset($_POST) && !empty($_POST)) {

        $insert_data = array(
            'full_name'   => $_POST["full_name"],
            'email'       => $_POST["email"],
            'user_id'     => $_POST["user_id"],
            'mobile_no'     => $_POST["mobile_no"],
            'password'    => md5($_POST["password"]),
            'c_password'  => md5($_POST["c_password"]),
            'type'        => 'seller',
            'created_by'  => 'Admin',
            'status'      => '1',
            'plan_id'     => '1',
            'verify_otp'  => '1'
        );

        if (empty($_POST['id'])) {
            $exists = $this->Common_model->getSingleRecordById('customerlist', array('user_id' => $_POST['user_id']));
            if (!empty($exists)) {
                // Show an alert message and stop execution
                echo "<script>alert('User ID already exists! Please choose a different one.'); window.history.back();</script>";
                exit;
            }
        }

        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('customerlist', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('activeuserlist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('customerlist', $whr);
    }

    $this->load->view('createseller', $data);
}
public function createbid($id = "")
{
    $data = array();

    if (!empty($_POST)) {

        
                    	  $insert_data['deal_id'] = $_POST["deal_id"];
                    	  $insert_data['user_id'] = $_POST["user_id"];
                    	  $insert_data['comment'] = $_POST["comment"];

$exists = $this->Common_model->getSingleRecordById('oppounity', array('id' => $_POST["deal_id"]));
                    	  $insert_data['seller_id'] = $exists["user_id"];
                    	  $insert_data['seller_id'] = $exists["user_id"];
                    	  $insert_data['status'] = 1;
                    	  $insert_data['created_date'] = date('Y-m-d');
      
        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('deals_interest', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('allbids'));
            return;
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deals_interest', $whr);
    }

    $whr1 = array('status' => '1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr1);

    $whr2 = array('type' => 'buyer');
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr2);

    $this->load->view('createbid', $data);
}



public function createdealsdrop($id = "")
{
     $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
		 
                    	$insert_data['name'] = $_POST["name"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('dealdrop',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('dealdrop',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('dealsdroplist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('dealdrop', $whr);
	    
		}
	  
    
    
        $this->load->view('createdealsdrop', $data);
}






public function createcategory($id = "")
{
     $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
		 foreach ($_FILES as $key => $value){
			        
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			    	
				if(isset($filearray['images'])) {
				$insert_data['images'] = $filearray['images'];
			}
                    	$insert_data['category_name'] = $_POST["category_name"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('category',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('category',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('categorylist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('category', $whr);
	    
		}
	  
    
    
        $this->load->view('createcategory', $data);
}

public function createperposal($id = "")
{
    $data = array();

    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $filearray = array();

        // Handle file uploads
        foreach ($_FILES as $key => $value) {
            if ($value['size'] > 0) {
                $filearraydata = $this->uploadchannelfile($key); // your upload helper
                if (!empty($filearraydata)) {
                    // Wrap each uploaded filename in a JSON array
                    $filearray[$key] = json_encode([$filearraydata]);
                }
            } else {
                $this->session->set_flashdata('error_fileupload', 'File size is empty!');
            }
        }

        // Save file paths to insert_data
        if (isset($filearray['image'])) {
            $insert_data['image'] = $filearray['image']; // stores as ["filename.jpg"]
        }

        if (isset($filearray['perposal_doc'])) {
            $insert_data['perposal_doc'] = $filearray['perposal_doc']; // stores as ["filename.pdf"]
        }

        // Other form data
        $insert_data['unique_id'] = 'OPP' . time() . rand(100, 999);
        $insert_data['opportunity_title'] = $_POST["opportunity_title"];
                $insert_data['opportunity_currency'] = $_POST["opportunity_currency"];

        $insert_data['business_id'] = $_POST["business_id"];
        $insert_data['location'] = $_POST["location"];
        $insert_data['opportunity_description'] = $_POST["opportunity_description"];
        $insert_data['opportunity_offer_price'] = $_POST["opportunity_offer_price"];
        $insert_data['offer_start_date'] = $_POST["offer_start_date"];
        $insert_data['offer_end_date'] = $_POST["offer_end_date"];
        $insert_data['brokers_allowed'] = $_POST["brokers_allowed"];
        $insert_data['commission_percentage'] = $_POST["commission_percentage"];
        $insert_data['deal_manager_name'] = $_POST["deal_manager_name"];
        $insert_data['deal_manager_phone'] = $_POST["deal_manager_phone"];
        $insert_data['deal_manager_email'] = $_POST["deal_manager_email"];
        $insert_data['category'] = $_POST["category"];
        $insert_data['user_id'] = $_POST["user_id"];
        $insert_data['oppounity_category'] = $_POST["oppounity_category"];
                $insert_data['created_by'] = 'Admin';

        $insert_data['status'] = 1;
        $insert_data['payment'] = 1;

        // Insert or update
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('oppounity', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('oppounity', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('activeopportunitie'));
        }
    }

    // Edit Mode Data
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
    }

    $whr1 = array('1' => '1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr1);

    $whr2 = array('1' => '1', 'created_by' => 'Admin');
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr2);

    $this->load->view('createperposal', $data);
}





public function createemployee($id = "")
{
    $data = array();
    if(isset($_POST) && !empty($_POST)){
        $insert_data = array();

        $insert_data['employee_name']   = $_POST["employee_name"];
        $insert_data['date_of_joining'] = $_POST["date_of_joining"];
        $insert_data['phone_no']        = $_POST["phone_no"];
        $insert_data['email']           = $_POST["email"];

        if (isset($_POST['id']) && !empty($_POST['id'])){
            // Update case
            $result_id = $this->Common_model->updateRecords('employee', $insert_data, array('id'=>$_POST['id']));
        } else {
            // Insert case
            $insert_data['reset_token'] = $this->generateToken(); // token generate
            $result_id = $this->Common_model->addRecords('employee', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('allemployee'));
        }
    }

    if(!empty($id)) {
        $whr = array('id'=>$id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('employee', $whr);
    }

    $this->load->view('createemployee', $data);
}

// Token generate helper
private function generateToken()
{
    return bin2hex(random_bytes(16));
}






public function postjob($id = "")
{
    $data = array();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $insert_data = array();
        
        
        	if (isset($_FILES)) {
			    //echo '<pre>';print_r($_FILES);die();
			    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			}   
			
			
            
             	
				if(isset($filearray['image'])) {
				$insert_data['image'] = $filearray['image'];
			}
        
        $insert_data['vendor_id'] = $_POST["vendor_id"];
        $insert_data['category_id'] = $_POST["category_id"];
        
          $insert_data['subcategory_id'] = $_POST["subcategory_id"];
        $insert_data['job_name'] = $_POST["job_name"];
        
          $insert_data['salary_range'] = $_POST["salary_range"];
        $insert_data['date'] = $_POST["date"];
        
          $insert_data['description'] = $_POST["description"];
        $insert_data['place'] = $_POST["place"];
        
                $insert_data['skill'] = $_POST["skill"];

        

        // Update ya insert ka check
        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('postjob', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('postjob', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('postjoblist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('postjob', $whr);
    }
    
    
    
    
    $whr3 = array('category_name'=>2);

$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);

$whr4 = array('sub_id' => 24);

$data['taxlist4'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$whr4);

    
 $whr5 = array('1'=>1);

$data['taxlist5'] = $this->Common_model->getAllRecordsOrderById('vendorlist', 'id', 'ASC',$whr5);

    $this->load->view('postjob', $data);
}


public function createplan($id=""){
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
    $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			        	$insert_data['plan_name'] = $_POST["plan_name"];
			        	$insert_data['price'] = $_POST["price"];
			        	$insert_data['oppounity_limit'] = $_POST["oppounity_limit"];
			        	$insert_data['features'] = $_POST["features"];
               $insert_data['created_date'] = date('Y-m-d');

                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('plan',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('plan',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('opportunitefee'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('plan', $whr);
	    
		}
	        $this->load->view('createplan',$data);
}


public function createbroker($id=""){
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
    $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			        	$insert_data['full_name'] = $_POST["full_name"];
			        	$insert_data['email'] = $_POST["email"];
			        	$insert_data['password'] = $_POST["password"];
			        	$insert_data['phone_no'] = $_POST["phone_no"];
	                    $insert_data['experiance'] = $_POST["experiance"];
			        	$insert_data['prefer_area'] = $_POST["prefer_area"];

                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('apply_broker',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('apply_broker',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('brokerlist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('apply_broker', $whr);
	    
		}
	        $this->load->view('createbroker',$data);
}


public function createsubsubcategory($id = "")
{
    $data = array();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $insert_data = array();
        $insert_data['sub_id'] = $_POST["sub_id"];
        $insert_data['name'] = $_POST["name"];

        // Update ya insert ka check
        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('subsubcategory', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('subsubcategory', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('subcategorylist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('subcategory', $whr);
    }
    
    
    
    
    $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr2);

    

    $this->load->view('createsubsubcategory', $data);
}


public function subcategorylist(){
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', $whr1);


            $this->load->view('subcategorylist', $data);
}
public function postjoblist(){
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC', $whr1);


            $this->load->view('postjoblist', $data);
}

public function categorylist() {
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }

    $subscriber_id = $userdata['id'];

    $whr1 = array('1' => '1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC', $whr1);

    $this->load->view('categorylist', $data);
}
public function dealsdroplist() {
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }

    $subscriber_id = $userdata['id'];

    $whr1 = array('1' => '1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC', $whr1);

    $this->load->view('dealsdroplist', $data);
}


public function employeelist(){
    
    $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'ASC', $whr1);

            $this->load->view('employeelist',$data);
}

public function createsubcategory($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['category_name'] = $_POST["category_name"];
        $insert_data['subcategory_name'] = $_POST["subcategory_name"];
        $insert_data['image'] = $_POST["image"];
        $insert_data['note'] = $_POST["note"];
       
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('subcategory', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('subcategory', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('subcategorylist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('category', $whr);
    }

    $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('createuser', 'id', 'DESC',$whr2);

    $this->load->view('subcategorycreate', $data);
}
public function editsubscribe($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['plan_id'] = $_POST["plan_id"];
        
        if (isset($id) && !empty($id)) {
            $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('customerlist', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('subscriberlist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('customerlist', $whr);
    }

    $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('plan', 'id', 'DESC',$whr2);



    $this->load->view('editsubscribe', $data);
}




public function createmanager($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['full_name'] = $_POST["full_name"];
        $insert_data['email_id'] = $_POST["email_id"];
        $insert_data['phone_no'] = $_POST["phone_no"];
        $insert_data['password'] = $_POST["password"];
        $insert_data['designation'] = $_POST["designation"];
        
        
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('manager', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('manager', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('managerlist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('manager', $whr);
    }



    $this->load->view('createmanager', $data);
}

  public function allemployee() {
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('allemployee', $data);
}


public function changepaymentstatus($id = "")
{
    $data = array();
    
    if ($this->input->post()) {
        $insert_data = array();
        $insert_data['status'] = $this->input->post("status");
        $post_id = $this->input->post("id");        
        $result_id = false;

        if (!empty($post_id)) {
            $result_id = $this->Common_model->updateRecords('deal_payment', $insert_data, array('id' => $post_id));
        }

        if (!empty($result_id)) {
            redirect(base_url('dealpayment'));
        }
    }

    // Load record for editing
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deal_payment', $whr);
    }

    $this->load->view('changepaymentstatus', $data);
}






public function changebidstatus($id="") {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   
   $data = array();     

    if ($this->input->post()) {
        $insert_data = array();
        $insert_data['status'] = $this->input->post("status");
                $insert_data['comment'] = $this->input->post("comment");


        $post_id = $this->input->post("deal_id");
        $result_id = false;

        if (!empty($post_id)) {
            $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('deal_id' => $post_id));
        }

        if (!empty($result_id)) {
            redirect(base_url('openbids'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deals_interest', $whr);
    }
   
       $this->load->view('changebidstatus', $data);
}

  public function activeemployee() {
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
    $whr1 = array('status'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('activeemployee', $data);   
}

  public function inactiveemployee() {
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
    $whr1 = array('status'=>'0');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('inactiveemployee', $data);
}






  public function activeuserlist() {
    $this->_require_admin();
    $data['default_status'] = '1';
    $this->load->view('alluserlist', $data);
}



  public function assetscloser() {
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('assets_closer', 'id', 'DESC', $whr1);

  
    $this->load->view('incompliancedeals', $data);
}
  
public function allopportunities() {
    $this->activeopportunitie();
}

public function activeopportunitie() {
    $this->_require_admin();
    $status = $this->input->get('status', TRUE);
    $data['default_status'] = ($status !== null && in_array($status, array('0','1','2','3','4'), true)) ? $status : 'all';
    $data['categories'] = $this->Common_model->getAllRecordsOrderById('category', 'category_name', 'ASC', array('1' => '1'));
    $data['sellers'] = $this->db->select('id, full_name, email')->where('verify_otp', 1)->order_by('full_name', 'ASC')->get('customerlist')->result_array();
    $this->load->view('activeopportunitie', $data);
}

public function opportunities_data()
{
    $this->_require_admin(true);
    header('Content-Type: application/json');

    $page      = max(1, (int)$this->input->get('page'));
    $per_page  = max(5, min(100, (int)($this->input->get('per_page') ?: 10)));
    $search    = trim((string)$this->input->get('search', TRUE));
    $status    = trim((string)$this->input->get('status', TRUE));
    $category  = trim((string)$this->input->get('category', TRUE));
    $date_from = trim((string)$this->input->get('date_from', TRUE));
    $date_to   = trim((string)$this->input->get('date_to', TRUE));
    $sort_by   = (string)$this->input->get('sort_by', TRUE);
    $sort_dir  = strtoupper((string)$this->input->get('sort_dir', TRUE)) === 'ASC' ? 'ASC' : 'DESC';

    $allowed_sorts = array('id', 'opportunity_title', 'opportunity_offer_price', 'offer_start_date', 'offer_end_date', 'status');
    $sort_col = in_array($sort_by, $allowed_sorts, true) ? 'o.' . $sort_by : 'o.id';

    $apply_filters = function($db) use ($search, $status, $category, $date_from, $date_to) {
        $db->from('oppounity o');
        $db->join('customerlist u', 'u.id = o.user_id', 'left');
        $db->join('category c', 'c.id = o.category', 'left');
        if ($search !== '') {
            $db->group_start();
            $db->like('o.opportunity_title', $search);
            $db->or_like('o.company_name', $search);
            $db->or_like('o.opportunity_description', $search);
            $db->or_like('o.unique_id', $search);
            $db->or_like('u.full_name', $search);
            $db->group_end();
        }
        if ($status !== '' && $status !== 'all') {
            $db->where('o.status', $status);
        }
        if ($category !== '' && $category !== 'all') {
            $db->where('o.category', (int)$category);
        }
        if ($date_from !== '') {
            $db->where('o.offer_start_date >=', $date_from);
        }
        if ($date_to !== '') {
            $db->where('o.offer_end_date <=', $date_to);
        }
    };

    $apply_filters($this->db);
    $total = (int)$this->db->count_all_results();

    $offset = ($page - 1) * $per_page;
    $apply_filters($this->db);
    $this->db->select('o.id, o.unique_id, o.user_id, o.category, o.company_name, o.opportunity_title, o.opportunity_offer_price, o.opportunity_description, o.offer_start_date, o.offer_end_date, o.status, o.industry, u.full_name as user_name, c.category_name');
    $this->db->order_by($sort_col, $sort_dir);
    $this->db->limit($per_page, $offset);
    $rows = $this->db->get()->result_array();

    echo json_encode(array(
        'status'   => 1,
        'total'    => $total,
        'page'     => $page,
        'per_page' => $per_page,
        'rows'     => $rows
    ));
    exit;
}

public function opportunity_detail($id = "")
{
    $this->_require_admin(true);
    header('Content-Type: application/json');
    $oid = (int)$id;
    if ($oid <= 0) {
        echo json_encode(array('status' => 0, 'msg' => 'Invalid opportunity ID.'));
        exit;
    }

    $this->db->select('o.*, u.full_name as user_name, u.email as user_email, c.category_name');
    $this->db->from('oppounity o');
    $this->db->join('customerlist u', 'u.id = o.user_id', 'left');
    $this->db->join('category c', 'c.id = o.category', 'left');
    $this->db->where('o.id', $oid);
    $opp = $this->db->get()->row_array();

    if (empty($opp)) {
        echo json_encode(array('status' => 0, 'msg' => 'Opportunity not found.'));
        exit;
    }

    echo json_encode(array('status' => 1, 'opportunity' => $opp));
    exit;
}

public function opportunity_save()
{
    $this->_require_admin(true);
    header('Content-Type: application/json');

    $id          = (int)$this->input->post('id');
    $user_id     = (int)$this->input->post('user_id');
    $category    = (int)$this->input->post('category');
    $title       = trim((string)$this->input->post('opportunity_title', TRUE));
    $company     = trim((string)$this->input->post('company_name', TRUE));
    $price       = trim((string)$this->input->post('opportunity_offer_price', TRUE));
    $description = trim((string)$this->input->post('opportunity_description', TRUE));
    $start_date  = trim((string)$this->input->post('offer_start_date', TRUE));
    $end_date    = trim((string)$this->input->post('offer_end_date', TRUE));
    $status      = trim((string)$this->input->post('status', TRUE));

    if ($title === '' || $category <= 0) {
        echo json_encode(array('status' => 0, 'msg' => 'Opportunity title and category are required.'));
        exit;
    }

    $payload = array(
        'user_id'                 => $user_id,
        'category'                => $category,
        'opportunity_title'       => $title,
        'company_name'            => $company,
        'opportunity_offer_price' => $price,
        'opportunity_description' => $description,
        'offer_start_date'        => $start_date,
        'offer_end_date'          => $end_date,
        'status'                  => ($status !== '' ? $status : '1')
    );

    $this->db->trans_start();
    if ($id > 0) {
        $this->Common_model->updateRecords('oppounity', $payload, array('id' => $id));
        $msg = 'Opportunity updated successfully.';
    } else {
        $defaults = array(
            'unique_id' => 'OPP' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6)),
            'business_id' => '', 'type' => '', 'industry' => '', 'country' => '', 'headquater' => '',
            'leger_structure' => '', 'cin' => '', 'no_of_employee' => '', 'article_of_incorporation' => '',
            'shareholder_agree' => '', 'ip_registration' => '', 'litigation_history' => '', 'regularity_filings' => '',
            'additional_info' => '', 'audited_finance' => '', 'p&l_document' => '', 'balance_sheet' => '',
            'tax_return' => '', 'bank_statement' => '', 'financial_projection' => '', 'auditor_report' => '',
            'market_analysis' => '', 'customer_contract' => '', 'sales_data_crm' => '', 'compititive_podition' => '',
            'org_chart' => '', 'facility_info' => '', 'it_intrastructure' => '', 'vendor_constract' => '',
            'industry_data' => '', 'assigner' => '', 'employee_id' => '',
            'investor_id' => 0, 'plan_id' => 0, 'payment' => '', 'new_status' => 0, 'broker_id' => 0,
            'payment_date' => date('Y-m-d'), 'opportunity_id' => '', 'oppounity_category' => '',
            'custom_currency' => 'USD', 'brokers_allowed' => '', 'commission_percentage' => '', 'no_of_broker' => 0,
            'deal_manager_name' => '', 'country_code' => '', 'deal_manager_phone' => '', 'deal_manager_email' => '',
            'perposal_doc' => '', 'image' => '', 'location' => '', 'perposal_doc1' => '', 'images1' => '',
            'created_date' => date('Y-m-d'), 'time' => date('H:i:s'), 'created_by' => 'Admin'
        );
        $insert_payload = array_merge($defaults, $payload);
        $insert_payload['opportunity_offer_price'] = (int)preg_replace('/[^0-9]/', '', (string)$price);
        $this->Common_model->addRecords('oppounity', $insert_payload);
        $msg = 'Opportunity created successfully.';
    }
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode(array('status' => 0, 'msg' => 'Failed to save opportunity.'));
        exit;
    }

    echo json_encode(array('status' => 1, 'msg' => $msg));
    exit;
}

public function opportunity_delete()
{
    $this->_require_admin(true);
    header('Content-Type: application/json');

    $id = (int)$this->input->post('id');
    if ($id <= 0) {
        echo json_encode(array('status' => 0, 'msg' => 'Invalid opportunity ID.'));
        exit;
    }

    $this->db->trans_start();
    $this->Common_model->deleteRecords('oppounity', array('id' => $id));
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode(array('status' => 0, 'msg' => 'Failed to delete opportunity.'));
        exit;
    }

    echo json_encode(array('status' => 1, 'msg' => 'Opportunity deleted successfully.'));
    exit;
}

public function businesslist()
{
    $userdata = $this->session->userdata(ADMIN_SESSION);

    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url(''));
        exit;
    }

    $where = array('1' => '1');

    // Latest record first
    $data['taxlist'] = $this->Common_model
        ->getAllRecordsOrderById('business', 'id', 'DESC', $where);

    $this->load->view('businesslist', $data);
}



public function inactivebusiness() {
    
      $whr1 = array('status'=>'0');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'ASC',$whr1);
   
   
    $this->load->view('inactiveopportunitie',$data);
}

public function inactiveopportunitie() {
    $this->_require_admin();
    $data['default_status'] = '0';
    $data['categories'] = $this->Common_model->getAllRecordsOrderById('category', 'category_name', 'ASC', array('1' => '1'));
    $data['sellers'] = $this->db->select('id, full_name, email')->where('verify_otp', 1)->order_by('full_name', 'ASC')->get('customerlist')->result_array();
    $this->load->view('activeopportunitie', $data);
}

public function rejectedopportunitie() {
    $this->_require_admin();
    $data['default_status'] = '2';
    $data['categories'] = $this->Common_model->getAllRecordsOrderById('category', 'category_name', 'ASC', array('1' => '1'));
    $data['sellers'] = $this->db->select('id, full_name, email')->where('verify_otp', 1)->order_by('full_name', 'ASC')->get('customerlist')->result_array();
    $this->load->view('activeopportunitie', $data);
}

public function completedopportunitie() {
    $this->_require_admin();
    $data['default_status'] = '3';
    $data['categories'] = $this->Common_model->getAllRecordsOrderById('category', 'category_name', 'ASC', array('1' => '1'));
    $data['sellers'] = $this->db->select('id, full_name, email')->where('verify_otp', 1)->order_by('full_name', 'ASC')->get('customerlist')->result_array();
    $this->load->view('activeopportunitie', $data);
}

public function assingopportunitie() {
    $this->_require_admin();
    $data['default_status'] = '4';
    $data['categories'] = $this->Common_model->getAllRecordsOrderById('category', 'category_name', 'ASC', array('1' => '1'));
    $data['sellers'] = $this->db->select('id, full_name, email')->where('verify_otp', 1)->order_by('full_name', 'ASC')->get('customerlist')->result_array();
    $this->load->view('activeopportunitie', $data);
}

public function alllisting() {
    
    $this->load->view('alllisting');
}


  public function assignagreement(){
      		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
		   
		   if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
		   
		   
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			  if (isset($_FILES['document']) && $_FILES['document']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('document'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['document'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }
			
		 $insert_data['deal_id'] = $_POST["deal_id"];
		 
		 $insert_data['seller_id'] = $_POST["seller_id"];
            
            
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('assign_ageeement',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('assign_ageeement',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('assignagreement'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('assign_ageeement', $whr);
	    
		}
      
      
      
    $whr1 = array('1'=>'1','accept_status'=>1);  
    
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr1);

   
    $this->load->view('assignagreement', $data);
}

public function downloadDocument($id)
{
    // DB se record nikaalo
    $category3 = $this->Common_model->getSingleRecordById('assign_ageeement', ['id' => $id]);

    if (!empty($category3['document'])) {
        $fileName = $category3['document']; // original file name
        $filePath = FCPATH . 'upload/channels/' . $fileName; // full path on server

        if (file_exists($filePath)) {
            $this->load->helper('download');
            // File ko asli naam ke saath forcefully download karna
            force_download($fileName, file_get_contents($filePath));
        } else {
            show_404();
        }
    } else {
        show_404();
    }
}


  public function alldeals() {
            $userdata = $this->session->userdata(ADMIN_SESSION);

      if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    $whr1 = array('1'=>'1','accept_status' => '1');  
   
   
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr1);

   
    $this->load->view('alldeals', $data);
}

  public function dealpayment() {
      
      $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
      
    $whr1 = array('1'=>'1');  
    
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deal_payment', 'id', 'DESC', $whr1);

    $this->load->view('pendingdeal', $data);
}
public function finacialcloser() {
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('financial_closer', 'id', 'DESC', $whr1);

  
    $this->load->view('progressdeal', $data);
}
public function documentationdeal() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('documentationdeal', $data);
}
public function confirmdeal() {
    
     $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo   
    $this->load->view('confirmdeal', $data);
}
public function completedeal() {
    
     $userdata = $this->session->userdata(ADMIN_SESSION);

      if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    $whr1 = array('1'=>'1','status' => '3');  
   
   
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr1);
    $this->load->view('completedeal', $data);
}

public function document() {
    $userdata = $this->session->userdata(ADMIN_SESSION);

    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }

    // customer list
    $whr1 = array('1' => '1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

    // user documents
    $whr2 = array('1' => '1');  
    $docs = $this->Common_model->getAllRecordsOrderById('doc_upload', 'id', 'DESC', $whr2);

    // user_id => documents mapping
    $userDocs = [];
    foreach ($docs as $doc) {
        if (!empty($doc['pan_card'])) {
            $files = [
                'type' => ucfirst($doc['document_type']), // PAN / Aadhaar / Financial / NDA
                'name' => $doc['pan_card'],
                'link' => base_url("upload/channels/" . $doc['pan_card']),
            ];

            if (!isset($userDocs[$doc['user_id']])) {
                $userDocs[$doc['user_id']] = [];
            }
            $userDocs[$doc['user_id']][] = $files;
        }
    }

    $data['userDocs'] = $userDocs;

    $this->load->view('document', $data);
}


public function ticketopen() {
    
     $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo   
    $this->load->view('ticketopen', $data);
} 

public function ticketclose() {
    
     $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo   
    $this->load->view('ticketclose', $data);
} 
	
	
	public function inquiry() {
	    
	    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
	    
	    
     $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('contactus', 'id', 'DESC', $whr1);

    $this->load->view('inquiry', $data);
} 

public function allbids(){
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
    
        $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC', $whr1);

            $this->load->view('allbids', $data);
}
//public function allbids(){
  //      $userdata = $this->session->userdata(EMPLOYEE_SESSION);
  //    $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
       
   //  $whr1 = array('employee_id'=>$subscriber_id);
  //  $allDeals = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr1);

  //  $filteredDeals = array();
  //  foreach ($allDeals as $deal) {
   //     $dealInterest = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal['id']));
    //    if (!empty($dealInterest)) {
     //       $filteredDeals[] = $deal;
     //   }
    //}

  //  $data['taxlist'] = $filteredDeals;
  
    
      //      $this->load->view('allbids', $data);
//}


public function assingbids() {
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
     $whr1 = array('1'=>'1','status'=>4);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC', $whr1);

    $this->load->view('assingbids',$data);
} 
public function openbids() {
    
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
     $whr1 = array('1'=>1);  
    $allDeals = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'ASC', $whr1);

    $filteredDeals = array();
    foreach ($allDeals as $deal) {
        $dealInterest = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal['id']));
        if (!empty($dealInterest)) {
            $filteredDeals[] = $deal;
        }
    }

    $data['taxlist'] = $filteredDeals;
  
    $this->load->view('openbids',$data);
} 
public function rejectedbids() {
    
    $userdata = $this->session->userdata(ADMIN_SESSION);

    
    if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
    
   $whr1 = array('1'=>'1','status'=>2);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC', $whr1);

    $this->load->view('rejectedbids',$data);
} 



public function send() {
    
  
    $this->load->view('send');
} 


public function recive() {
    
  
    $this->load->view('recive');
} 
public function compose() {
    
  
    $this->load->view('compose');
} 


public function changepassword($id = "")
{
    $userdata = $this->_require_admin();
    $target_id = !empty($id) ? (int)$id : (int)$userdata['id'];
    if ($target_id !== (int)$userdata['id']) {
        $target_id = (int)$userdata['id'];
    }

    $data = array();

    if ($this->input->post()) {
        $password         = (string)$this->input->post('password');
        $c_password       = (string)$this->input->post('c_password');

        $admin = $this->Common_model->getSingleRecordById('admin', array('id' => $target_id));
        if (empty($admin)) {
            $this->session->set_flashdata('error', 'Administrator account not found.');
            redirect(base_url('Welcome/changepassword/' . $target_id));
            return;
        }

        if (strlen($password) < 8) {
            $this->session->set_flashdata('error', 'New password must be at least 8 characters long.');
            redirect(base_url('Welcome/changepassword/' . $target_id));
            return;
        }

        if ($password !== $c_password) {
            $this->session->set_flashdata('error', 'New password and confirm password do not match.');
            redirect(base_url('Welcome/changepassword/' . $target_id));
            return;
        }

        $update_data = array(
            'password'   => md5($password),
            'c_password' => md5($c_password)
        );

        $result = $this->Common_model->updateRecords('admin', $update_data, array('id' => $target_id));

        if ($result) {
            $this->session->set_flashdata('success', 'Password changed successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to update password. Please try again.');
        }
        redirect(base_url('Welcome/changepassword/' . $target_id));
        return;
    }

    $admin_row = $this->Common_model->getSingleRecordById('admin', array('id' => $target_id));
    if (!empty($admin_row)) {
        unset($admin_row['password'], $admin_row['c_password']);
    }
    $data['edit_data'] = $admin_row;

    $this->load->view('changepassword', $data);
}

public function editprofile($id = "")
{
    $userdata = $this->_require_admin();
    $target_id = !empty($id) ? (int)$id : (int)$userdata['id'];
    if ($target_id !== (int)$userdata['id']) {
        $target_id = (int)$userdata['id'];
    }

    $data = array();

    if ($this->input->post()) {
        $full_name = trim((string)$this->input->post('full_name', TRUE));
        $email     = trim((string)$this->input->post('email', TRUE));
        $mobile_no = trim((string)$this->input->post('mobile_no', TRUE));

        if ($full_name === '' || $email === '') {
            $this->session->set_flashdata('error', 'Full name and email address are required.');
            redirect(base_url('Welcome/editprofile/' . $target_id));
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Please enter a valid email address.');
            redirect(base_url('Welcome/editprofile/' . $target_id));
            return;
        }

        $update_data = array(
            'full_name' => $full_name,
            'email'     => $email,
            'mobile_no' => $mobile_no
        );

        // Handle Profile Photo Upload
        if (!empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['size'] > 0) {
            $upload_dir = FCPATH . 'upload/admin/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp');
            $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_exts, true)) {
                $this->session->set_flashdata('error', 'Invalid image format. Allowed: JPG, JPEG, PNG, GIF, WEBP.');
                redirect(base_url('Welcome/editprofile/' . $target_id));
                return;
            }
            if ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Profile image must be smaller than 2 MB.');
                redirect(base_url('Welcome/editprofile/' . $target_id));
                return;
            }

            $new_filename = 'admin_' . $target_id . '_' . time() . '.' . $ext;
            $dest = $upload_dir . $new_filename;
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $dest)) {
                $existing = $this->Common_model->getSingleRecordById('admin', array('id' => $target_id));
                if (!empty($existing['profile_image']) && file_exists($upload_dir . $existing['profile_image'])) {
                    @unlink($upload_dir . $existing['profile_image']);
                }
                $update_data['profile_image'] = $new_filename;
            } else {
                $this->session->set_flashdata('error', 'Failed to upload profile image.');
                redirect(base_url('Welcome/editprofile/' . $target_id));
                return;
            }
        }

        $result = $this->Common_model->updateRecords('admin', $update_data, array('id' => $target_id));

        if ($result) {
            $fresh_admin = $this->Common_model->getSingleRecordById('admin', array('id' => $target_id));
            if (!empty($fresh_admin)) {
                $this->session->set_userdata(ADMIN_SESSION, $fresh_admin);
            }
            $this->session->set_flashdata('success', 'Profile updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to update profile.');
        }

        redirect(base_url('Welcome/editprofile/' . $target_id));
        return;
    }

    $admin_row = $this->Common_model->getSingleRecordById('admin', array('id' => $target_id));
    if (!empty($admin_row)) {
        unset($admin_row['password'], $admin_row['c_password']);
    }
    $data['edit_data'] = !empty($admin_row) ? $admin_row : array();

    $this->load->view('editprofile', $data);
}






	
	public function createagreement($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			  if (isset($_FILES['document']) && $_FILES['document']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('document'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['document'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }
			
		
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('assign_ageeement',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('assign_ageeement',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('bannerlist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('banner', $whr);
	    
		}
		
	
	  
    	
    		$this->load->view('createagreement',$data);
	}
	
	
		public function bannerlist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('banner', 'id', 'DESC',$whr1);
	
    		$this->load->view('bannerlist',$data);
	}
	

public function contactuslist() {
    
  
    $this->load->view('contactuslist');
} 
public function createvendor($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['full_name'] = $_POST["full_name"];
        $insert_data['email_id'] = $_POST["email_id"];
        $insert_data['phone_no'] = $_POST["phone_no"];
        $insert_data['country'] = $_POST["country"];
        $insert_data['city'] = $_POST["city"];
        $insert_data['address'] = $_POST["address"];
        $insert_data['category'] = $_POST["category"];
        $insert_data['subcategory'] = $_POST["subcategory"];
        $insert_data['business_name'] = $_POST["business_name"];
        $insert_data['plantype'] = $_POST["plantype"];
        
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('vendorlist', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('vendorlist', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('vendorlist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('vendorlist', $whr);
    }

$whr2 = array('1' => '1');
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr2);

    $whr3 = array('1' => '1');
    $data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC', $whr3);

    $this->load->view('createvendor', $data);
}






public function createcustomer($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['full_name'] = $_POST["full_name"];
        $insert_data['email_id'] = $_POST["email_id"];
        $insert_data['phone_no'] = $_POST["phone_no"];
        $insert_data['country'] = $_POST["country"];
        $insert_data['city'] = $_POST["city"];
        $insert_data['status'] = 1;
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('customerlist', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('customerlist'));
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('customerlist', $whr);
    }



    $this->load->view('createcustomer', $data);
}


 

  
public function index()
{
    $data = array();

    if (!empty($_POST)) {

        $email    = $this->input->post('email');
        $password = md5($this->input->post('password')); // ✅ MD5 added

        // Fetch admin with md5 password
        $chkreturnrequest = $this->Common_model->getSingleRecordById(
            'admin',
            array(
                'email'    => $email,
                'password' => $password
            )
        );

        if ($chkreturnrequest) {

            if ($chkreturnrequest['status'] == 1) {

                // Set session
                $this->session->set_userdata(ADMIN_SESSION, $chkreturnrequest);
                $data['success'] = "Successfully logged in";

                // Role based redirect
                if ($chkreturnrequest['role'] == 'user') {
                    redirect(base_url('productlist'));
                } else {
                    redirect(base_url('dashboard'));
                }

            } else {
                $data['error'] = "Account is inactive. Please contact the administrator.";
            }

        } else {
            $data['error'] = "Invalid Credentials, please try again";
        }
    }

    $this->load->view('login1', $data);
}


public function pageindex()
	{
    		$this->load->view('index');
	}
	public function createchecklist()
	{
    		$this->load->view('createchecklist');
	}
	
	public function maincategory($id="")
	{
		 $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
                    	$insert_data['category_name'] = $_POST["category_name"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('main_category',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('main_category',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/maincategorylist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('main_category', $whr);
	    
		}
	  
    		$this->load->view('maincategory',$data);
	}
public function statusupdatebids($id = "") {
    $data = array();     

    if ($this->input->post()) {
        $insert_data = array();
        $insert_data['status'] = $this->input->post("status");
        $insert_data['comment'] = $this->input->post("comment");

        
        $post_id = $this->input->post("id");
        $result_id = false;

        if (!empty($post_id)) {
            $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('id' => $post_id));
        }

        if (!empty($result_id)) {
            redirect(base_url('openbids'));
        }
    }

    
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deals_interest', $whr);
    }

    $this->load->view('changebidstatus', $data);
}



public function addbusiness($id = "")
{
     $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
		 foreach ($_FILES as $key => $value){
			        
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			    	
				if(isset($filearray['article_of_incorporation'])) {
				$insert_data['article_of_incorporation'] = $filearray['article_of_incorporation'];
			}
				if(isset($filearray['shareholder_agree'])) {
				$insert_data['shareholder_agree'] = $filearray['shareholder_agree'];
			}
				if(isset($filearray['ip_registration'])) {
				$insert_data['ip_registration'] = $filearray['ip_registration'];
			}
			
			if(isset($filearray['litigation_history'])) {
				$insert_data['litigation_history'] = $filearray['litigation_history'];
			}
			
			if(isset($filearray['regularity_filings'])) {
				$insert_data['regularity_filings'] = $filearray['regularity_filings'];
			}
				if(isset($filearray['audited_finance'])) {
				$insert_data['audited_finance'] = $filearray['audited_finance'];
			}
				if(isset($filearray['p&l_document'])) {
				$insert_data['p&l_document'] = $filearray['p&l_document'];
			}
			
				if(isset($filearray['balance_sheet'])) {
				$insert_data['balance_sheet'] = $filearray['balance_sheet'];
			}
				if(isset($filearray['bank_statement'])) {
				$insert_data['bank_statement'] = $filearray['bank_statement'];
			}
			if(isset($filearray['tax_return'])) {
				$insert_data['tax_return'] = $filearray['tax_return'];
			}
			
			if(isset($filearray['financial_projection'])) {
				$insert_data['financial_projection'] = $filearray['financial_projection'];
			}
			
			if(isset($filearray['auditor_report'])) {
				$insert_data['auditor_report'] = $filearray['auditor_report'];
			}
			
				if(isset($filearray['financial_projection'])) {
				$insert_data['financial_projection'] = $filearray['financial_projection'];
			}
			
			if(isset($filearray['auditor_report'])) {
				$insert_data['auditor_report'] = $filearray['auditor_report'];
			}
				if(isset($filearray['market_analysis'])) {
				$insert_data['market_analysis'] = $filearray['market_analysis'];
			}
			if(isset($filearray['customer_contract'])) {
				$insert_data['customer_contract'] = $filearray['customer_contract'];
			}
			if(isset($filearray['sales_data_crm'])) {
				$insert_data['sales_data_crm'] = $filearray['sales_data_crm'];
			}
			if(isset($filearray['org_chart'])) {
				$insert_data['org_chart'] = $filearray['org_chart'];
			}
			if(isset($filearray['facility_info'])) {
				$insert_data['facility_info'] = $filearray['facility_info'];
			}
			if(isset($filearray['it_intrastructure'])) {
				$insert_data['it_intrastructure'] = $filearray['it_intrastructure'];
			}
			
                  
                    	$insert_data['company_name'] = $_POST["company_name"];
                    	$insert_data['type'] = $_POST["type"];
                    	$insert_data['industry'] = $_POST["industry"];
                    	                    	$insert_data['country'] = $_POST["country"];
                    	                    		$insert_data['headquater'] = $_POST["headquater"];
                    	                    			$insert_data['leger_structure'] = $_POST["leger_structure"];
$insert_data['cin'] = $_POST["cin"];
$insert_data['no_of_employee'] = $_POST["no_of_employee"];


                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('business',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('business',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('activeopportunitie'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('business', $whr);
	    
		}
     $whr1 = array('1'=>'1','status'=>1);  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);
            
            // Fetch brokers who have shown interest for a deal
$deal_id = $id; // or from $_GET / route parameter
$this->db->select('bi.broker_id, c.full_name');
$this->db->from('broker_interest bi');
$this->db->join('customerlist c', 'c.id = bi.broker_id', 'left');
$this->db->where('bi.deal_id', $deal_id);
$this->db->group_by('bi.broker_id');
$query = $this->db->get();
$data['broker_list'] = $query->result_array();

    
   

    $this->load->view('addbusiness', $data);
}




public function statusupdateoppounity($id = "")
{
    $data = array();

    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();

        $assigner = $_POST["assigner"];
        $insert_data['status'] = $_POST["status"];
            $insert_data['investor_id'] = $_POST["investor_id"];
        $insert_data['assigner'] = $assigner;

        // Conditional assignment
        if ($assigner == 'broker') {
            $insert_data['broker_id'] = $_POST["broker_id"];
            $insert_data['employee_id'] = 0; // optional: clear other field
        } elseif ($assigner == 'employee') {
            $insert_data['employee_id'] = $_POST["employee_id"];
            $insert_data['broker_id'] = 0; // optional: clear other field
        }

        // Use ID from POST data
        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('oppounity', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('oppounity', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('activeopportunitie'));
        }
    }

    // If ID passed in URL for edit view
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
    }
    
    
    

    $this->load->view('addlisting', $data);
}


	public function createtemplate($id = "")
{
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['name'] = $_POST["name"];
        $insert_data['description'] = $_POST["description"];
        $insert_data['stage'] = $_POST["stage"];
        $insert_data['amount'] = $_POST["amount"];
        
        // Calculate 15% tax
        $tax = ($_POST["amount"] * 15) / 100;
        $insert_data['tax'] = $tax;

        // Add tax to total
        $insert_data['total'] = $_POST["amount"] + $tax;

        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('template', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('template', $insert_data);
        }

        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/templatelist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('template', $whr);
    }

    $whr2 = array('1' => 1);
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('createuser', 'id', 'DESC', $whr2);

    $this->load->view('createtemplate', $data);
}


    public function schoolmanagement($id="")
	{
		 $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
  if (isset($_FILES['agreement']) && $_FILES['agreement']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('agreement'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['agreement'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }                    	$insert_data['type'] = $_POST["type"];
						$insert_data['name'] = $_POST["name"];
						$insert_data['city'] = $_POST["city"];
						$insert_data['address'] = $_POST["address"];
						$insert_data['website'] = $_POST["website"];
						$insert_data['email'] = $_POST["email"];
						$insert_data['note'] = $_POST["note"];

						$insert_data['contact_name'] = $_POST["contact_name"];
						$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_desc'] = $_POST["contact_desc"];
						$insert_data['name_level'] = $_POST["name_level"];
						$insert_data['desc_level'] = $_POST["desc_level"];
						$insert_data['commission_level'] = $_POST["commission_level"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('school_manage',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('school_manage',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/schoolmanagelist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('school_manage', $whr);
	    
		}
	  
    		$this->load->view('schoolmanagement',$data);
	}

	
	public function templatelist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('template', 'id', 'DESC',$whr1);
	
    		$this->load->view('templatelist',$data);
	}

	public function schoolmanagelist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('school_manage', 'id', 'DESC',$whr1);
	
    		$this->load->view('schoolmanagelist',$data);
	}

	public function maincategorylist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('main_category', 'id', 'DESC',$whr1);
	
    		$this->load->view('maincategorylist',$data);
	}

	public function addchecklist($id="")
{
    $data = array();
    if(isset($_POST) && !empty($_POST)){
        $insert_data = array();
        $insert_data['category'] = $_POST["category"];
        $insert_data['check_name'] = $_POST["check_name"];
        $insert_data['task_name'] = $_POST["task_name"];
        $insert_data['task_descpt'] = $_POST["task_descpt"];
        
        if (isset($_POST['id']) && !empty($_POST['id'])){
            $result_id = $this->Common_model->updateRecords('checklist', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('checklist', $insert_data);
        }

        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/checklist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('checklist', $whr);
    }

    $whr2 = array('1' => 1);
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('main_category', 'id', 'DESC', $whr2);

    $this->load->view('addchecklist', $data);
}

	public function checklist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('checklist', 'id', 'DESC',$whr1);
	
    		$this->load->view('checklist',$data);
	}
	
public function task()
	{
		 $whr1 = array('complete_status'=>'pending');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('tasks', 'id', 'DESC',$whr1);
	
    		$this->load->view('tasks',$data);
	}
	public function completetask()
	{
		 $whr1 = array('complete_status'=>'complete');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('tasks', 'id', 'DESC',$whr1);
	
    		$this->load->view('completetask',$data);
	}
	public function createtask($id="")
	{
		  $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
         //   $insert_data['user_id'] = $subscriber_id;
                    	$insert_data['tittle'] = $_POST["tittle"];
                       $insert_data['description'] = $_POST["description"];
					   $insert_data['followers'] = $_POST["followers"];
					   $insert_data['complete_status'] = $_POST["complete_status"];
					   $insert_data['created_date'] = $_POST["created_date"];
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('tasks',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('tasks',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/task');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('tasks', $whr);
	    
		}
	  
    		$this->load->view('createtask',$data);
	}

		public function potentialclient($id="")
	{
		  $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
         //   $insert_data['user_id'] = $subscriber_id;
                    	$insert_data['client_tag'] = $_POST["client_tag"];
                       $insert_data['firstname'] = $_POST["firstname"];
					   $insert_data['lastname'] = $_POST["lastname"];
					   $insert_data['email'] = $_POST["email"];
$insert_data['dob'] = $_POST["dob"];
                      $insert_data['address'] = $_POST["address"];
                       $insert_data['mobile_no'] = $_POST["mobile_no"];
					   $insert_data['land_line'] = $_POST["land_line"];
					   $insert_data['current_visa'] = $_POST["current_visa"];

					    $insert_data['interested_visa'] = $_POST["interested_visa"];
                       $insert_data['contact_date'] = $_POST["contact_date"];
					   $insert_data['deal_worth'] = $_POST["deal_worth"];
					   $insert_data['sales_person'] = $_POST["sales_person"];

					    $insert_data['client_source'] = $_POST["client_source"];
                       $insert_data['source_description'] = $_POST["source_description"];
					   $insert_data['occupation'] = $_POST["occupation"];
					   $insert_data['note'] = $_POST["note"];
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('potential_client',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('potential_client',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/potentiallist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('potential_client', $whr);
	    
		}
	  
    		$this->load->view('potentialclient',$data);
	}
	public function potentiallist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('potential_client', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('potentiallist',$data);
	}
		public function potentialemployee($id="")
	{
		  $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			// Handling file upload if a file is selected
        if (isset($_FILES['agreement']) && $_FILES['agreement']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('agreement'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['agreement'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }
                    	$insert_data['type'] = $_POST["type"];
                       $insert_data['name'] = $_POST["name"];
					   $insert_data['business'] = $_POST["business"];
					   $insert_data['email'] = $_POST["email"];
$insert_data['contact_no'] = $_POST["contact_no"];
                      $insert_data['city'] = $_POST["city"];
                       $insert_data['address'] = $_POST["address"];
					   $insert_data['contact_person'] = $_POST["contact_person"];
					   $insert_data['mobile_no'] = $_POST["mobile_no"];

					    $insert_data['website'] = $_POST["website"];
                       $insert_data['job_sector'] = $_POST["job_sector"];
					   $insert_data['nzbn'] = $_POST["nzbn"];
					   $insert_data['occupation'] = $_POST["occupation"];

					    $insert_data['company_size'] = $_POST["company_size"];
                       $insert_data['many_year'] = $_POST["many_year"];
					   $insert_data['occupation'] = $_POST["occupation"];
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('potentialemployee',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('potentialemployee',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/potentialemployeelist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('potentialemployee', $whr);
	    
		}
	  
    		$this->load->view('potentialemployee',$data);
	}

    function generateEmployerId()
{
    $prefix = 'EMP-';
    $random_part = strtoupper(substr(md5(uniqid(rand(), true)), 0, 4)); // generates a random part for the ID (e.g., EF75)
    $timestamp_part = strtoupper(substr(md5(time()), 0, 4)); // generates another random part using current timestamp (e.g., 7USF)
    return $prefix . $random_part . '-' . $timestamp_part;
}


public function createemployer($id = "")
{
    $data = array();
    
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();

        // Handling file upload if a file is selected
        if (isset($_FILES['agreement']) && $_FILES['agreement']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('agreement'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['agreement'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }

        
            $insert_data['ezm_id'] = rand(1000,9999);  
                $insert_data['type'] = $_POST["type"];
        $insert_data['name'] = $_POST["name"];
        $insert_data['business'] = $_POST["business"];
        $insert_data['email'] = $_POST["email"];
        $insert_data['contact_no'] = $_POST["contact_no"];
        $insert_data['city'] = $_POST["city"];
        $insert_data['address'] = $_POST["address"];
        $insert_data['contact_person'] = $_POST["contact_person"];
        $insert_data['mobile_no'] = $_POST["mobile_no"];
        $insert_data['website'] = $_POST["website"];
        $insert_data['job_sector'] = $_POST["job_sector"];
        $insert_data['nzbn'] = $_POST["nzbn"];
        $insert_data['occupation'] = $_POST["occupation"];
        $insert_data['company_size'] = $_POST["company_size"];
        $insert_data['many_year'] = $_POST["many_year"];
        $insert_data['occupation'] = $_POST["occupation"];

        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('employers', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('employers', $insert_data);
        }

        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/employerslist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('employers', $whr);
    }

    $this->load->view('createemployer', $data);
}


	public function potentialemployeelist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('potentialemployee', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('potentialemployeelist',$data);
	}
    
	public function addcase()
	{
		 $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('case_n', 'id', 'DESC',$whr1);
	
	
        $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('visa_status', 'id', 'DESC',$whr2);
        
		$this->load->view('addcase',$data);
	}

    public function employerslist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employers', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('employerslist',$data);
	}

public function studentlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('studentlist', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('studentlist',$data);
	}
    public function userlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('createuser', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('userlist',$data);
	}
    public function agentlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('agent', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('agentlist',$data);
	}
	  public function activeuseredit($id="")
	{
 $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
		 foreach ($_FILES as $key => $value){
			        
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    foreach ($_FILES as $key => $value){
			        
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			    	
				if(isset($filearray['profile_image'])) {
				$insert_data['profile_image'] = $filearray['profile_image'];
			}
				if(isset($filearray['company_logo'])) {
				$insert_data['company_logo'] = $filearray['company_logo'];
			}
                    	$insert_data['full_name'] = $_POST["full_name"];
                    	$insert_data['email'] = $_POST["email"];
                    	$insert_data['password'] = $_POST["password"];
                    	$insert_data['person_podition'] =$_POST["person_podition"];
                    		$insert_data['company_category'] =$_POST["company_category"];
                    			$insert_data['founded_date'] =$_POST["founded_date"];
                    			$insert_data['no_employees'] =$_POST["no_employees"];
                    				$insert_data['company_email'] =$_POST["company_email"];
                    	
                    		$insert_data['company_register_no'] =$_POST["company_register_no"];
                    		$insert_data['company_address'] =$_POST["company_address"];
                    			$insert_data['city'] =$_POST["city"];
                    			$insert_data['state'] =$_POST["state"];
                    	$insert_data['zipcode'] =$_POST["zipcode"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('customerlist',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('customerlist',$insert_data);
			
			}
			        if ($result_id) {
            redirect(base_url('activeuserlist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('customerlist', $whr);
	    
		}
	 
	    
		$this->load->view('activeuseredit',$data);
	}
public function webassessment()
	{
     $whr1 = array('type'=>'inquiry');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('web_assessment', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('webassessment',$data);
	}
public function questionnaire()
	{
     $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('questionnairies', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('questionnaire',$data);
	}
	public function webinquiry()
	{
     $whr1 = array('type'=>'assessment');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('web_assessment', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('webinquiry',$data);
	}
public function createuser($id = "")
{
    $data = array();

    // If the form is submitted
    if ($this->input->post()) {

        $insert_data = array();

        // Handling file upload if a file is selected
        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('image'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['image'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }

        // Handling form fields
        $insert_data['full_name'] = $this->input->post("full_name");
        $insert_data['middle_name'] = $this->input->post("middle_name");
        $insert_data['last_name'] = $this->input->post("last_name");
        $insert_data['othername'] = $this->input->post("othername");
        $insert_data['email'] = $this->input->post("email");
        $insert_data['oemail'] = $this->input->post("oemail");
        $insert_data['semail'] = $this->input->post("semail");
        $insert_data['dob'] = $this->input->post("dob");
        $insert_data['gender'] = $this->input->post("gender");
        $insert_data['address'] = $this->input->post("address");
        $insert_data['deal_worth'] = $this->input->post("deal_worth");
        $insert_data['smobile'] = $this->input->post("smobile");
        $insert_data['omobile'] = $this->input->post("omobile");
        $insert_data['landline'] = $this->input->post("landline");
        $insert_data['ocontact'] = $this->input->post("ocontact");
      //  $insert_data['marital_status'] = $this->input->post("marital_status");
        $insert_data['dchidren'] = $this->input->post("dchidren");
        $insert_data['nationalid'] = $this->input->post("nationalid");
        $insert_data['sale_date'] = $this->input->post("sale_date");

$insert_data['client_source'] = $this->input->post("client_source");
        $insert_data['sdecription'] = $this->input->post("sdecription");
        $insert_data['job_sector'] = $this->input->post("job_sector");
 $insert_data['occupation'] = $this->input->post("occupation");
        $insert_data['company'] = $this->input->post("company");
		        $insert_data['note'] = $this->input->post("note");




      
        $insert_data['mobile_no'] = $this->input->post("mobile_no");

          $insert_data['contact_person'] = $this->input->post("contact_person");
      
        $insert_data['house'] = $this->input->post("house");
                  $insert_data['contact_person'] = $this->input->post("contact_person");
      
        $insert_data['street'] = $this->input->post("street");
        $insert_data['Suburb'] = $this->input->post("Suburb");

         $insert_data['city'] = $this->input->post("city");
        $insert_data['country'] = $this->input->post("country");
        $insert_data['postal_code'] = $this->input->post("postal_code");
 $insert_data['passport_no'] = $this->input->post("passport_no");
           $insert_data['country_of_issue'] = $this->input->post("country_of_issue");
        $insert_data['password_issue_date'] = $this->input->post("password_issue_date");
        $insert_data['password_expiry_date'] = $this->input->post("password_expiry_date");

        $insert_data['s_password_no'] = $this->input->post("s_password_no");
           $insert_data['scountry_of_issue'] = $this->input->post("scountry_of_issue");
        $insert_data['spassword_issue_date'] = $this->input->post("spassword_issue_date");
        $insert_data['spassword_expiry_date'] = $this->input->post("spassword_expiry_date");

 $insert_data['visa_type'] = $this->input->post("visa_type");
        $insert_data['vexp_date'] = $this->input->post("vexp_date");
        $insert_data['condition_valid'] = $this->input->post("condition_valid");

		$insert_data['nzer'] = $this->input->post("nzer");
        $insert_data['mcid'] = $this->input->post("mcid");
        $insert_data['mced'] = $this->input->post("mced");
		$insert_data['medical_g'] = $this->input->post("medical_g");
        $insert_data['xray_issue_date'] = $this->input->post("xray_issue_date");
        $insert_data['xray_expiry_date'] = $this->input->post("xray_expiry_date");
		 $insert_data['xray_grading'] = $this->input->post("xray_grading");
        $insert_data['medical_note'] = $this->input->post("medical_note");

		   $insert_data['client_number'] = $this->input->post("client_number");
		 $insert_data['username'] = $this->input->post("username");
        $insert_data['password'] = $this->input->post("password");

		 $insert_data['osd'] = $this->input->post("osd");
		 $insert_data['dsd'] = $this->input->post("dsd");
        $insert_data['drd'] = $this->input->post("drd");
               $insert_data['created_date'] = date('Y-m-d');

        if (!empty($id)) {
            // Update existing user
            $result_id = $this->Common_model->updateRecords('createuser', $insert_data, array('id' => $id));
        } else {
            // Insert new user
            $result_id = $this->Common_model->addRecords('createuser', $insert_data);
        }

        // Redirect after success
        redirect('http://krystalfashionjewellery.in/visaproject1/userlist');
        exit;
    }

    // If we are editing an existing user, load the current data
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('createuser', $whr);
    }

$whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('visa_type', 'id', 'DESC',$whr2);
    // Load the view
    $this->load->view('adduser', $data);
}
public function vendorads($id="")
	{
          $data = array();

          
       
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			if (isset($_FILES)) {
			    //echo '<pre>';print_r($_FILES);die();
			    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			}   
			if (isset($_FILES)) {
			    //echo '<pre>';print_r($_FILES);die();
			    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			}   
				if (isset($_FILES)) {
			    //echo '<pre>';print_r($_FILES);die();
			    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			}   
			
			
            
             	
				if(isset($filearray['image'])) {
				$insert_data['image'] = $filearray['image'];
			}
                 if(isset($filearray['image1'])) {
				$insert_data['image1'] = $filearray['image1'];
			}
                 if(isset($filearray['image2'])) {
				$insert_data['image2'] = $filearray['image2'];
			}
                 
                 
                 
                    	$insert_data['title'] = $_POST["title"];
                        $insert_data['category'] = $_POST["category"];
                        $insert_data['subcategory'] = $_POST["subcategory"];

                        $insert_data['unit'] = $_POST["unit"];
                        $insert_data['subunit'] = $_POST["subunit"];
                                                $insert_data['price'] = $_POST["price"];


			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('createproduct',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('createproduct',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://localhost/demo1/demo/productlist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('createproduct', $whr);
	    
		}

$whr2 = array('1'=>1);

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('unit', 'id', 'DESC',$whr2);

$whr2 = array('1'=>1);

	$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subunit', 'id', 'DESC',$whr2);
	  
		$this->load->view('vendorads',$data);
	}

public function createunit($id="")
	{
          $data = array();

          
       
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
         //   $insert_data['user_id'] = $subscriber_id;
                    	$insert_data['unit'] = $_POST["unit"];
                       ;
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('unit',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('unit',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://localhost/demo1/demo/unitlist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('unit', $whr);
	    
		}
	  
		$this->load->view('createunit',$data);
	}
public function createsubunit($id="")
	{
          $data = array();

          
       
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
         //   $insert_data['user_id'] = $subscriber_id;
                    	$insert_data['unit_id'] = $_POST["unit_id"];
                    	$insert_data['subunit'] = $_POST["subunit"];
                       ;
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('subunit',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('subunit',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://localhost/demo1/demo/subunitlist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('subunit', $whr);
	    
		}


$whr2 = array('1'=>1);

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('unit', 'id', 'DESC',$whr2);
	  
		$this->load->view('createsubunit',$data);
	}

public function productlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('createproduct', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('productlist',$data);
	}


public function unitlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('unit', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('unitlist',$data);
	}

public function subunitlist()
	{
     $whr1 = array('1'=>1);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subunit', 'id', 'DESC',$whr1);
	
	    
		$this->load->view('subunitlist',$data);
	}

function uploadchannelfile($key)

	{

		$message = array();

		$data = array();

		if($_FILES[$key]['size'] > 0)

		{

			$config = array(

				'upload_path' => "./upload/channels/",

				'allowed_types' => "gif|jpg|png|jpeg|pdf|mp4",

				/*'overwrite' => TRUE*/

				'max_size' => 60000,

				'max_height' => "",

				'max_width' => ""

			);

			$config['remove_spaces'] = true;

			$this->load->library('upload', $config);

			$this->upload->initialize($config);



			if($this->upload->do_upload($key))

			{

			//$data = array('upload_data' => $this->upload->data());

				$uploadData = $this->upload->data();

				//$this->resizeImage($uploadData['file_name']);

				$image_name = $uploadData['file_name'];

				return $image_name;

			}

			else

			{

				echo $this->upload->display_errors();

			}

		}

		else

		{

			return 'Your uploaded image file is blank.';

		}

	}


	
	
	
		public function contentcreater($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			
						$insert_data['tab_id'] = $_POST["tab_id"];

						$insert_data['name'] = $_POST["name"];

			$insert_data['note'] = $_POST["note"];
                    
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('changecontent',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('changecontent',$insert_data);
			}
			        if ($result_id) {
            redirect(base_url('contentlist'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('changecontent', $whr);
	    
		}
	  
    		$this->load->view('contentcreater',$data);
	}
	
	
	
	public function aboutus($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			$insert_data['note'] = $_POST["note"];
                    
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('aboutus',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('aboutus',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('Welcome/aboutus/1'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('aboutus', $whr);
	    
		}
	  
    		$this->load->view('aboutus',$data);
	}
	
	
		public function privacypolicy($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			$insert_data['note'] = $_POST["note"];
                    
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('privacy',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('privacy',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('Welcome/privacypolicy/1'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('privacy', $whr);
	    
		}
	  
    		$this->load->view('privacypolicy',$data);
	}
	
	
		public function frauddisclaim($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			$insert_data['note'] = $_POST["note"];
                    
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('frard_desclaimer',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('frard_desclaimer',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('Welcome/frauddisclaim/1'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('frard_desclaimer', $whr);
	    
		}
	  
    		$this->load->view('frauddisclaim',$data);
	}
	
	
	
	
	
	
	
	
	
		public function termcondition($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(ADMIN_SESSION);
		   
		   if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
		   
		   
		   if (empty($userdata) || empty($userdata['id'])) {
        redirect(base_url('')); 
        exit;
    }
		   
		   
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			$insert_data['note'] = $_POST["note"];
                    
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('termcondition',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('termcondition',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect(base_url('Welcome/termcondition/1'));
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('termcondition', $whr);
	    
		}
	  
    		$this->load->view('termcondition',$data);
	}




    
   
	
	

    

	
  	
	
	
public function change_status() {
    $tablename = $this->input->post('tablename');
    $id = $this->input->post('id');
    $status = $this->input->post('status');
    $whrcol = $this->input->post('whrcol');
    $whrstatuscol = $this->input->post('whrstatuscol');

    // Update status in DB
    $this->db->where($whrcol, $id);
    $update = $this->db->update($tablename, [$whrstatuscol => $status]);

    if ($update) {
        // ✅ 1. If activating broker, send email
        if ($status == 1 && $tablename == 'apply_broker') {
            $user = $this->db->get_where('apply_broker', ['id' => $id])->row_array();
            if ($user && $user['email']) {
                $to = $user['email'];
                $subject = "Your Account is Now Active!";
                $message = '
                <html>
                <head><style>/* same styles */</style></head>
                <body>
                    <div class="email-container">
                        <div class="header">
                            <img src="https://acquimer.com/acquimerge_web/home/assets/img/companylogo.jpeg" alt="Clikkonn Logo" height="50">
                            <h2>Account Activated</h2>
                        </div>
                        <p>Hi <strong>' . $user['full_name'] . '</strong>,</p>
                        <p>You have been invited to join <strong>Acquimerge</strong>. To access your account, please create a password using the button below:</p>
                        <p><a href="https://acquimer.com/acquimerge_web/create_password" style="color:#007bff;">Click here to login</a></p>
                        <p class="note">If you did not expect this invitation, you can safely ignore this email.<br>This link will expire in 24 hours for security reasons.</p>
                        <p>Cheers,<br><strong>Team Acquimerge</strong></p>
                        <div class="footer">&copy; ' . date('Y') . ' Acquimerge All rights reserved.</div>
                    </div>
                </body>
                </html>';

                $headers  = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: support@acquimerge.com\r\n";

                mail($to, $subject, $message, $headers);
            }

        // ✅ 2. If activating employee, send email
        } elseif ($status == 1 && $tablename == 'employee') {
            $emp = $this->db->get_where('employee', ['id' => $id])->row_array();
            if ($emp && $emp['email']) {
                $to = $emp['email'];
                $subject = "Your Employee Account is Now Active!";
                $message = '
                <html>
                <head><style>/* same styles */</style></head>
                <body>
                    <div class="email-container">
                        <div class="header">
                            <img src="https://acquimer.com/acquimerge_web/home/assets/img/companylogo.jpeg" alt="Clikkonn Logo" height="50">
                            <h2>Employee Account Activated</h2>
                        </div>
                        <p>Hi <strong>' . $emp['employee_name'] . '</strong>,</p>
                        <p>Your account has been activated. Please set your password to login.</p>
                        <p><a href="https://acquimer.com/acquimerge_web/employee_password" style="color:#007bff;">Click here to set password</a></p>
                        <p>This link will expire in 24 hours for security reasons.</p>
                        <p>Cheers,<br><strong>Team Acquimerge</strong></p>
                        <div class="footer">&copy; ' . date('Y') . ' Acquimerge All rights reserved.</div>
                    </div>
                </body>
                </html>';

                $headers  = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: support@acquimerge.com\r\n";

                mail($to, $subject, $message, $headers);
            }
        }  elseif ($status == 1 && $tablename == 'customerlist') {
            $emp = $this->db->get_where('customerlist', ['id' => $id])->row_array();
            if ($emp && $emp['email']) {
                $to = $emp['email'];
                $subject = "Your User Account is Now Active!";
                $message = '
                <html>
                <head><style>/* same styles */</style></head>
                <body>
                    <div class="email-container">
                        <div class="header">
                            <img src="https://acquimer.com/home/assets/img/companylogo.jpeg" alt="Acquiremerge Logo" height="50">
                            <h2> Account Activated</h2>
                        </div>
                        <p>Hi <strong>' . $emp['full_name'] . '</strong>,</p>
                        <p>Your account has been activated. Please login now.</p>
                       
                        <p>Cheers,<br><strong>Team Acquimerge</strong></p>
                        <div class="footer">&copy; ' . date('Y') . ' Acquimerge All rights reserved.</div>
                    </div>
                </body>
                </html>';

                $headers  = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: support@acquimerge.com\r\n";

                mail($to, $subject, $message, $headers);
            }
        }
elseif ($status == 1 && $tablename == 'investor') {
            $emp = $this->db->get_where('investor', ['id' => $id])->row_array();
            if ($emp && $emp['email']) {
                $to = $emp['email'];
                $subject = "Your Investor Account is Now Active!";
                $message = '
                <html>
                <head><style>/* same styles */</style></head>
                <body>
                    <div class="email-container">
                        <div class="header">
                            <img src="https://acquimer.com/acquimerge_web/home/assets/img/companylogo.jpeg" alt="Clikkonn Logo" height="50">
                            <h2>Employee Account Activated</h2>
                        </div>
                        <p>Hi <strong>' . $emp['full_name'] . '</strong>,</p>
                        <p>Your account has been activated. Please set your password to login.</p>
                        <p><a href="https://acquimer.com/acquimerge_web/investor_password" style="color:#007bff;">Click here to set password</a></p>
                        <p>This link will expire in 24 hours for security reasons.</p>
                        <p>Cheers,<br><strong>Team Acquimerge</strong></p>
                        <div class="footer">&copy; ' . date('Y') . ' Acquimerge All rights reserved.</div>
                    </div>
                </body>
                </html>';

                $headers  = "MIME-Version: 1.0\r\n";
                $headers .= "Content-type: text/html; charset=UTF-8\r\n";
                $headers .= "From: support@acquimerge.com\r\n";

                mail($to, $subject, $message, $headers);
            }
        }         
        
        
        
        
        
        

        echo json_encode(['status' => 1, 'msg' => 'Status updated successfully.']);
    } else {
        echo json_encode(['status' => 0, 'msg' => 'Failed to update status.']);
    }
}






 

  public function deleteRecord()   
    {
    
        $id = $_POST['id'];

        $table = $_POST['table'];

        $colwhr = $_POST['colwhr'];

      	$this->Common_model->deleteRecords($table,array($colwhr=>$id));
      	
      	$msg = array('status'=>1, 'msg'=>'Deleted successfully!');

		echo json_encode($msg);

		exit();

     	// redirect(base_url().'adminnew/Service_list', 'refresh');

    }

    public function logout()

	{
		$this->session->unset_userdata(ADMIN_SESSION);

		redirect(base_url(""),'refresh');

	}
  
    
}
