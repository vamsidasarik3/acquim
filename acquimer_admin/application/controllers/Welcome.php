<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
  function __construct()

	{
	parent::__construct();
    
    	$this->load->library('session');

		$this->load->database('admin');
		$this->db->query("SET time_zone = '+00:00'");
     	$this->load->helper('url');
     		$this->load->model('Common_model');

		$migrator = dirname(rtrim(FCPATH, '/\\')) . '/database_category_subcategory_auto.php';
		if (is_file($migrator)) {
			require_once $migrator;
			if (function_exists('acquimer_ensure_category_subcategory_schema')) {
				acquimer_ensure_category_subcategory_schema($this->db);
			}
		}

		$sc_migrator = dirname(rtrim(FCPATH, '/\\')) . '/database_site_content_auto.php';
		if (is_file($sc_migrator)) {
			require_once $sc_migrator;
			if (function_exists('acquimer_ensure_site_content_schema')) {
				acquimer_ensure_site_content_schema($this->db);
			}
		}

		$eo_migrator = dirname(rtrim(FCPATH, '/\\')) . '/database_email_otp_auto.php';
		if (is_file($eo_migrator)) {
			require_once $eo_migrator;
			if (function_exists('acquimer_ensure_email_otp_schema')) {
				acquimer_ensure_email_otp_schema($this->db);
			}
		}

		$tg_migrator = dirname(rtrim(FCPATH, '/\\')) . '/database_tags_auto.php';
		if (is_file($tg_migrator)) {
			require_once $tg_migrator;
			if (function_exists('acquimer_ensure_tags_schema')) {
				acquimer_ensure_tags_schema($this->db);
			}
		}
		$this->load->model('Tag_model');

		$ui_migrator = dirname(rtrim(FCPATH, '/\\')) . '/database_user_integrity_auto.php';
		if (is_file($ui_migrator)) {
			require_once $ui_migrator;
			if (function_exists('acquimer_ensure_user_integrity_schema')) {
				acquimer_ensure_user_integrity_schema($this->db);
			}
		}

		// Centralized Admin authentication guard for all Admin endpoints except login/logout
		$method = strtolower((string)$this->router->fetch_method());
		$public_methods = array('index', 'logout');
		if (!in_array($method, $public_methods, true)) {
			$is_json = $this->input->is_ajax_request() || preg_match('/^(get_|tag_|user_|opportunity_|activate_user|change_status|deleteRecord|changepaymentstatus|changebidstatus|statusupdate)/i', $method);
			$this->_require_admin((bool)$is_json);
		}
    
	}

	private function _require_admin($json = false)
	{
		$userdata = $this->session->userdata(ADMIN_SESSION);
		$admin_id = !empty($userdata['id']) ? (int)$userdata['id'] : 0;
		$db_admin = $admin_id > 0 ? $this->db->where('id', $admin_id)->where('status', 1)->limit(1)->get('admin')->row_array() : array();
		if (empty($db_admin)) {
			$this->session->unset_userdata(ADMIN_SESSION);
			if ($json) {
				http_response_code(401);
				header('Content-Type: application/json');
				echo json_encode(array('status' => 0, 'msg' => 'Unauthorized session. Please login again.'));
				exit;
			}
			redirect(base_url());
			exit;
		}
		unset($db_admin['password'], $db_admin['c_password']);
		return $db_admin;
	}

	public function get_subcategories_by_category($category_id = "")
	{
		$this->_require_admin(true);
		header('Content-Type: application/json; charset=utf-8');
		$this->load->model('Category_model');

		$raw_id = $category_id;
		if ($raw_id === '' || $raw_id === null) {
			$raw_id = $this->input->get('category_id', TRUE);
		}
		if ($raw_id === '' || $raw_id === null) {
			$raw_id = $this->input->post('category_id', TRUE);
		}

		$cat_id = (int)$raw_id;
		if ($cat_id <= 0) {
			echo json_encode(array('status' => 1, 'category_id' => 0, 'subcategories' => array()));
			exit;
		}

		$cat = $this->Category_model->get_category($cat_id);
		if (empty($cat)) {
			http_response_code(400);
			echo json_encode(array('status' => 0, 'msg' => 'Invalid category ID.', 'subcategories' => array()));
			exit;
		}

		$rows = $this->Category_model->get_subcategories_by_category($cat_id);
		$list = array();
		foreach ($rows as $r) {
			$list[] = array(
				'id'               => (int)$r['id'],
				'category_id'      => $cat_id,
				'subcategory_name' => trim((string)$r['subcategory_name']),
				'note'             => trim((string)$r['note'])
			);
		}

		echo json_encode(array('status' => 1, 'category_id' => $cat_id, 'subcategories' => $list));
		exit;
	}

	private function _validate_admin_category_pair($raw_category_id, $raw_subcategory_id, $require_category = false)
	{
		$this->load->model('Category_model');
		$cat_id = (int)$raw_category_id;
		$sub_raw = trim((string)$raw_subcategory_id);

		if ($cat_id <= 0) {
			if ($require_category) {
				return array('ok' => false, 'error' => 'Please select a valid category.');
			}
			if ($sub_raw !== '' && $sub_raw !== '0') {
				return array('ok' => false, 'error' => 'Please select a parent category first.');
			}
			return array('ok' => true, 'category_id' => 0, 'subcategory_id' => null);
		}

		if (empty($this->Category_model->get_category($cat_id))) {
			return array('ok' => false, 'error' => 'Selected category does not exist.');
		}

		if ($sub_raw === '' || $sub_raw === '0') {
			return array('ok' => true, 'category_id' => $cat_id, 'subcategory_id' => null);
		}

		if (!ctype_digit($sub_raw)) {
			return array('ok' => false, 'error' => 'Selected subcategory is invalid.');
		}

		$sub = $this->Category_model->get_subcategory((int)$sub_raw);
		if (empty($sub) || trim((string)$sub['category_name']) !== (string)$cat_id) {
			return array('ok' => false, 'error' => 'Selected subcategory does not belong to the chosen category.');
		}

		return array('ok' => true, 'category_id' => $cat_id, 'subcategory_id' => (int)$sub['id']);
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



public function file($filename = '')
    {
        $this->_require_admin();
        $safe = basename(rawurldecode((string)$filename));
        if ($safe === '' || $safe === '.' || $safe === '..' || preg_match('/\.(php[0-9]?|phtml|phar|sh|exe)$/i', $safe)) {
            show_404();
            return;
        }
        $baseDir = realpath(dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'channels');
        if ($baseDir === FALSE) {
            show_404();
            return;
        }
        $path = realpath($baseDir . DIRECTORY_SEPARATOR . $safe);
        if ($path === FALSE || strpos($path, $baseDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
            show_404();
            return;
        }
        $mime = function_exists('mime_content_type') ? (string)@mime_content_type($path) : 'application/octet-stream';
        header('Content-Type: ' . ($mime ?: 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $safe) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

     public function managerlist() {
    $whr = array('1' => '1');  // Correct array syntax
    
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('manager', 'id', 'DESC', $whr);

    $this->load->view('managerlist', $data);
}




public function userdetails($id="") {
     $this->_require_admin();
     $uid = (int)$id;
     if ($uid <= 0) {
         show_404();
         return;
     }
     $whr1 = array('user_id' => $uid);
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
    $this->_require_admin();
    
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
    $this->_require_admin();
    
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
     $type      = strtolower(trim((string)$this->input->post('type', TRUE)));
     $status    = ($this->input->post('status') !== null) ? (int)$this->input->post('status') : 1;
     $password  = (string)$this->input->post('password');
     $company   = trim((string)$this->input->post('company_name', TRUE));

     if ($full_name === '' || $email === '' || $type === '') {
         echo json_encode(array('status' => 0, 'msg' => 'Full name, email, and user type are required.'));
         exit;
     }
     if (!in_array($type, array('seller', 'buyer'), true)) {
         echo json_encode(array('status' => 0, 'msg' => 'Invalid user type. Allowed values are Seller or Buyer.'));
         exit;
     }
     if (!in_array($status, array(0, 1), true)) {
         $status = 0;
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
         $payload['password']   = password_hash($password, PASSWORD_DEFAULT);
         $payload['c_password'] = '';
     }
     $payload['updated_at'] = date('Y-m-d H:i:s');

     if (!empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['size'] > 0) {
         $upload_dir = FCPATH . 'upload/channels/';
         if (!is_dir($upload_dir)) {
             mkdir($upload_dir, 0755, true);
         }
         $tmp_path = $_FILES['profile_image']['tmp_name'];
         $allowed_mimes = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
         $detected_mime = '';
         if (function_exists('finfo_open')) {
             $finfo = finfo_open(FILEINFO_MIME_TYPE);
             if ($finfo) {
                 $detected_mime = (string)finfo_file($finfo, $tmp_path);
                 finfo_close($finfo);
             }
         } elseif (function_exists('mime_content_type')) {
             $detected_mime = (string)@mime_content_type($tmp_path);
         }
         $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
         if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'), true) || !in_array($detected_mime, $allowed_mimes, true) || @getimagesize($tmp_path) === FALSE) {
             echo json_encode(array('status' => 0, 'msg' => 'Invalid profile image format.'));
             exit;
         }
         if ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
             echo json_encode(array('status' => 0, 'msg' => 'Profile image must be under 2 MB.'));
             exit;
         }
         $fname = 'user_' . ($id > 0 ? $id . '_' : '') . bin2hex(random_bytes(8)) . '.' . $ext;
         if (move_uploaded_file($tmp_path, $upload_dir . $fname)) {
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
             'msg'    => "Cannot delete user: {$opp_cnt} proposal(s) and {$biz_cnt} business(es) are linked to this account. Deactivate the user instead."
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
    $this->_require_admin(true);
    header('Content-Type: application/json');
    $user_id = (int)$this->input->post('id');
    if ($user_id <= 0) {
        http_response_code(400);
        echo json_encode(array('status' => 0, 'msg' => 'Invalid user ID.'));
        return;
    }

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
    $this->_require_admin();
    $data = array();

    if (isset($_POST) && !empty($_POST)) {
        $edit_id   = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $full_name = trim((string)$this->input->post('full_name', TRUE));
        $email     = strtolower(trim((string)$this->input->post('email', TRUE)));
        $user_id   = trim((string)$this->input->post('user_id', TRUE));
        $mobile_no = trim((string)$this->input->post('mobile_no', TRUE));
        $password  = (string)$this->input->post('password');

        if ($full_name === '' || $email === '' || $user_id === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Valid name, email, and User ID are required.');
            redirect(base_url('createseller' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        // Check email & user_id uniqueness
        $this->db->where('LOWER(email) =', $email);
        if ($edit_id > 0) $this->db->where('id !=', $edit_id);
        if ($this->db->count_all_results('customerlist') > 0) {
            echo "<script>alert('Email already exists! Please choose a different one.'); window.history.back();</script>";
            exit;
        }

        $this->db->where('user_id', $user_id);
        if ($edit_id > 0) $this->db->where('id !=', $edit_id);
        if ($this->db->count_all_results('customerlist') > 0) {
            echo "<script>alert('User ID already exists! Please choose a different one.'); window.history.back();</script>";
            exit;
        }

        $insert_data = array(
            'full_name'  => $full_name,
            'email'      => $email,
            'user_id'    => $user_id,
            'mobile_no'  => $mobile_no,
            'type'       => 'seller',
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if ($password !== '') {
            $insert_data['password']   = password_hash($password, PASSWORD_DEFAULT);
            $insert_data['c_password'] = '';
        } elseif ($edit_id === 0) {
            echo "<script>alert('Password is required for new sellers.'); window.history.back();</script>";
            exit;
        }

        if ($edit_id > 0) {
            $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $edit_id));
        } else {
            $insert_data['created_by'] = 'Admin';
            $insert_data['status']     = '1';
            $insert_data['plan_id']    = '1';
            $insert_data['verify_otp'] = '1';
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
    $this->_require_admin();
    $data = array();

    if ($this->input->post()) {
        $deal_id = (int)$this->input->post("deal_id");
        $buyer_id = (int)$this->input->post("user_id");
        $amount = trim((string)$this->input->post("comment", TRUE));
        $edit_id = (int)$this->input->post('id');

        if ($deal_id <= 0 || $buyer_id <= 0 || $amount === '' || !is_numeric($amount) || (float)$amount <= 0) {
            $this->session->set_flashdata('error', 'Valid proposal, buyer, and positive bid amount are required.');
            redirect(base_url('createbid' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $exists = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        $buyer  = $this->Common_model->getSingleRecordById('customerlist', array('id' => $buyer_id, 'type' => 'buyer'));
        if (empty($exists) || empty($buyer)) {
            $this->session->set_flashdata('error', 'Invalid proposal or buyer selected.');
            redirect(base_url('createbid' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $insert_data = array(
            'deal_id'      => $deal_id,
            'user_id'      => $buyer_id,
            'comment'      => $amount,
            'seller_id'    => (int)$exists['user_id'],
            'status'       => 1,
            'created_date' => date('Y-m-d'),
        );

        if ($edit_id > 0) {
            $bid_row = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $edit_id));
            if (empty($bid_row)) {
                show_404();
                return;
            }
            $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('id' => $edit_id));
        } else {
            $result_id = $this->Common_model->addRecords('deals_interest', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('allbids'));
            return;
        }
    }

    if (!empty($id)) {
        $whr = array('id' => (int)$id);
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
    $this->_require_admin();
    $data = array();
    if ($this->input->post()) {
        $name = trim((string)$this->input->post("name", TRUE));
        $edit_id = (int)$this->input->post('id');
        if ($name === '') {
            $this->session->set_flashdata('error', 'Deal drop name is required.');
            redirect(base_url('createdealsdrop' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }
        $insert_data = array('name' => $name);
        if ($edit_id > 0) {
            $exists = $this->Common_model->getSingleRecordById('dealdrop', array('id' => $edit_id));
            if (empty($exists)) {
                show_404();
                return;
            }
            $result_id = $this->Common_model->updateRecords('dealdrop', $insert_data, array('id' => $edit_id));
        } else {
            $result_id = $this->Common_model->addRecords('dealdrop', $insert_data);
        }
        if ($result_id) {
            redirect(base_url('dealsdroplist'));
            return;
        }
    }
    if (!empty($id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('dealdrop', array('id' => (int)$id));
    }
    $this->load->view('createdealsdrop', $data);
}






private function _upload_category_image($field_name)
{
    if (empty($_FILES[$field_name]) || empty($_FILES[$field_name]['name'])) {
        return array('ok' => true, 'filename' => '');
    }

    $file = $_FILES[$field_name];
    if (!empty($file['error']) && (int)$file['error'] !== UPLOAD_ERR_OK) {
        if ((int)$file['error'] === UPLOAD_ERR_NO_FILE) {
            return array('ok' => true, 'filename' => '');
        }
        return array('ok' => false, 'error' => 'File upload failed. Please try again.');
    }

    if ((int)$file['size'] <= 0) {
        return array('ok' => false, 'error' => 'Uploaded image file is empty.');
    }

    if ((int)$file['size'] > 2 * 1024 * 1024) {
        return array('ok' => false, 'error' => 'Image size must be 2 MB or smaller.');
    }

    $allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_exts, true)) {
        return array('ok' => false, 'error' => 'Invalid image format. Allowed: JPG, JPEG, PNG, GIF, WEBP.');
    }

    $img_info = @getimagesize($file['tmp_name']);
    if ($img_info === false) {
        return array('ok' => false, 'error' => 'The uploaded file is not a valid image.');
    }

    $upload_dir = FCPATH . 'upload/channels/';
    if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
        return array('ok' => false, 'error' => 'Upload directory could not be created.');
    }

    $base = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $base = substr(trim($base, '_'), 0, 40);
    if ($base === '') {
        $base = 'cat_img';
    }
    $filename = $base . '_' . time() . '_' . mt_rand(100, 999) . '.' . $ext;
    $dest = $upload_dir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return array('ok' => false, 'error' => 'Failed to save uploaded image.');
    }

    return array('ok' => true, 'filename' => $filename);
}

public function createcategory($id = "")
{
    $this->_require_admin();
    $this->load->model('Category_model');

    $edit_id = (int)$id;
    $existing = null;
    if ($edit_id > 0) {
        $existing = $this->Category_model->get_category($edit_id);
        if (empty($existing)) {
            $this->session->set_flashdata('error', 'Category not found.');
            redirect(base_url('categorylist'));
            return;
        }
    }

    $data = array(
        'tax_data'   => !empty($existing) ? $existing : array(),
        'form_error' => ''
    );

    if ($this->input->method() === 'post') {
        $post_id = (int)$this->input->post('id');
        if ($post_id > 0) {
            $edit_id = $post_id;
            $existing = $this->Category_model->get_category($edit_id);
            if (empty($existing)) {
                $this->session->set_flashdata('error', 'Category not found.');
                redirect(base_url('categorylist'));
                return;
            }
        }

        $category_name = trim((string)$this->input->post('category_name', TRUE));
        $note          = trim((string)$this->input->post('note', TRUE));

        $submitted_view_data = array(
            'id'            => $edit_id > 0 ? $edit_id : '',
            'category_name' => $category_name,
            'note'          => $note,
            'images'        => !empty($existing['images']) ? $existing['images'] : ''
        );

        if ($category_name === '') {
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'Category name is required.';
            $this->load->view('createcategory', $data);
            return;
        }

        if (strlen($category_name) > 255) {
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'Category name must not exceed 255 characters.';
            $this->load->view('createcategory', $data);
            return;
        }

        if (strlen($note) > 255) {
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'Description must not exceed 255 characters.';
            $this->load->view('createcategory', $data);
            return;
        }

        if ($this->Category_model->category_exists($category_name, $edit_id)) {
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'A category with this name already exists.';
            $this->load->view('createcategory', $data);
            return;
        }

        $upload = $this->_upload_category_image('images');
        if (!$upload['ok']) {
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = $upload['error'];
            $this->load->view('createcategory', $data);
            return;
        }

        $save_data = array(
            'category_name' => $category_name,
            'note'          => $note
        );

        if ($upload['filename'] !== '') {
            $save_data['images'] = $upload['filename'];
        } elseif ($edit_id <= 0) {
            $save_data['images'] = '';
        }

        if ($edit_id > 0) {
            $save_data['updated_at'] = time();
            $ok = $this->Common_model->updateRecords('category', $save_data, array('id' => $edit_id));
            if ($ok) {
                if ($upload['filename'] !== '' && !empty($existing['images']) && $existing['images'] !== $upload['filename']) {
                    $old_path = FCPATH . 'upload/channels/' . basename($existing['images']);
                    if (is_file($old_path)) {
                        @unlink($old_path);
                    }
                }
                $this->session->set_flashdata('success', 'Category updated successfully.');
                redirect(base_url('categorylist'));
                return;
            }
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'Unable to update category. Please try again.';
        } else {
            $save_data['updated_at'] = time();
            $new_id = $this->Common_model->addRecords('category', $save_data);
            if ($new_id) {
                $this->session->set_flashdata('success', 'Category created successfully.');
                redirect(base_url('categorylist'));
                return;
            }
            $data['tax_data']   = $submitted_view_data;
            $data['form_error'] = 'Unable to create category. Please try again.';
        }
    }

    $this->load->view('createcategory', $data);
}

public function createperposal($id = "")
{
    $this->_require_admin();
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
        $pair = $this->_validate_admin_category_pair(
            $this->input->post('category'),
            $this->input->post('subcategory_id'),
            false
        );
        if (!$pair['ok']) {
            $this->session->set_flashdata('error', $pair['error']);
            redirect(base_url('createperposal' . (!empty($_POST['id']) ? '/' . (int)$_POST['id'] : '')));
            return;
        }

        $insert_data['category'] = $pair['category_id'];
        $insert_data['subcategory_id'] = $pair['subcategory_id'];
        $insert_data['user_id'] = $_POST["user_id"];
        $insert_data['oppounity_category'] = $_POST["oppounity_category"];
                $insert_data['created_by'] = 'Admin';

        $insert_data['status'] = 1;
        $insert_data['payment'] = 1;

        $edit_id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $tag_check = $this->Tag_model->validate_proposal_tag_ids($this->input->post('tag_ids'), $edit_id);
        if (!$tag_check['ok']) {
            $this->session->set_flashdata('error', $tag_check['error']);
            redirect(base_url('createperposal' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        // Insert or update inside a transaction with tags
        $this->db->trans_start();
        if ($edit_id > 0) {
            $this->Common_model->updateRecords('oppounity', $insert_data, array('id' => $edit_id));
            $saved_proposal_id = $edit_id;
        } else {
            $saved_proposal_id = (int)$this->Common_model->addRecords('oppounity', $insert_data);
        }
        if ($saved_proposal_id > 0) {
            $this->Tag_model->sync_proposal_tags($saved_proposal_id, $tag_check['tag_ids']);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE && $saved_proposal_id > 0) {
            redirect(base_url('activeopportunitie'));
        }
    }

    // Edit Mode Data
    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
    }
    $data['available_tags'] = $this->Tag_model->get_selectable_tags_for_proposal((int)$id);
    $data['selected_tag_ids'] = !empty($id) ? $this->Tag_model->get_proposal_tag_ids((int)$id) : array();

    $whr1 = array('1' => '1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr1);

    $whr2 = array('1' => '1', 'created_by' => 'Admin');
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr2);

    $this->load->view('createperposal', $data);
}





public function createemployee($id = "")
{
    $this->_require_admin();
    $data = array();
    if ($this->input->post()) {
        $edit_id = (int)$this->input->post('id');
        $name    = trim((string)$this->input->post("employee_name", TRUE));
        $doj     = trim((string)$this->input->post("date_of_joining", TRUE));
        $phone   = trim((string)$this->input->post("phone_no", TRUE));
        $email   = strtolower(trim((string)$this->input->post("email", TRUE)));

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Valid employee name and email address are required.');
            redirect(base_url('createemployee' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
            $this->session->set_flashdata('error', 'Invalid phone number format.');
            redirect(base_url('createemployee' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $insert_data = array(
            'employee_name'   => $name,
            'date_of_joining' => $doj,
            'phone_no'        => $phone,
            'email'           => $email,
        );

        if ($edit_id > 0) {
            $existing = $this->Common_model->getSingleRecordById('employee', array('id' => $edit_id));
            if (empty($existing)) {
                show_404();
                return;
            }
            $result_id = $this->Common_model->updateRecords('employee', $insert_data, array('id' => $edit_id));
        } else {
            $insert_data['reset_token'] = $this->generateToken();
            $result_id = $this->Common_model->addRecords('employee', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('allemployee'));
            return;
        }
    }

    if (!empty($id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('employee', array('id' => (int)$id));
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


public function subcategorylist($category_id = "")
{
    $this->_require_admin();
    $this->load->model('Category_model');

    if (strtolower(trim((string)$category_id)) === 'unassigned' || (string)$this->input->get('unassigned') === '1') {
        $data = array(
            'is_unassigned'  => true,
            'category'       => array(
                'id'            => 0,
                'category_name' => 'Unassigned / Legacy Subcategories',
                'note'          => 'Subcategories referencing removed category IDs — edit to assign to an active category or delete if unused.',
                'images'        => ''
            ),
            'subcategories'  => $this->Category_model->get_unassigned_subcategories(),
            'all_categories' => $this->Category_model->get_all_categories()
        );
        $this->load->view('subcategorylist', $data);
        return;
    }

    $cat_id = (int)$category_id;
    if ($cat_id <= 0) {
        $cat_id = (int)$this->input->get('category_id');
    }

    if ($cat_id <= 0) {
        $this->session->set_flashdata('error', 'Please select a category to manage its subcategories.');
        redirect(base_url('categorylist'));
        return;
    }

    $category = $this->Category_model->get_category($cat_id);
    if (empty($category)) {
        $this->session->set_flashdata('error', 'Selected category was not found.');
        redirect(base_url('categorylist'));
        return;
    }

    $data = array(
        'is_unassigned'  => false,
        'category'       => $category,
        'subcategories'  => $this->Category_model->get_subcategories_by_category($cat_id),
        'all_categories' => $this->Category_model->get_all_categories()
    );

    $this->load->view('subcategorylist', $data);
}
public function postjoblist(){
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC', $whr1);


            $this->load->view('postjoblist', $data);
}

public function categorylist()
{
    $this->_require_admin();
    $this->load->model('Category_model');

    $categories = $this->Category_model->get_all_categories_with_counts();
    $data = array(
        'categories'       => $categories,
        'taxlist'          => $categories,
        'unassigned_count' => $this->Category_model->count_unassigned_subcategories()
    );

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
    $this->_require_admin();
    $this->load->model('Category_model');

    $edit_id = (int)$id;
    $existing = null;
    if ($edit_id > 0) {
        $existing = $this->Category_model->get_subcategory($edit_id);
        if (empty($existing)) {
            $this->session->set_flashdata('error', 'Subcategory not found.');
            redirect(base_url('categorylist'));
            return;
        }
    }

    $all_categories = $this->Category_model->get_all_categories();
    if (empty($all_categories)) {
        $this->session->set_flashdata('error', 'Please create a category before adding subcategories.');
        redirect(base_url('categorylist'));
        return;
    }

    $selected_category_id = 0;
    if (!empty($existing)) {
        $selected_category_id = (int)$existing['category_name'];
    } elseif ((int)$this->input->get('category_id') > 0) {
        $selected_category_id = (int)$this->input->get('category_id');
    }

    $parent_category = $selected_category_id > 0 ? $this->Category_model->get_category($selected_category_id) : null;
    if ($selected_category_id > 0 && empty($parent_category) && empty($existing)) {
        $this->session->set_flashdata('error', 'Selected parent category does not exist.');
        redirect(base_url('categorylist'));
        return;
    }

    $data = array(
        'tax_data'             => !empty($existing) ? $existing : array(),
        'all_categories'       => $all_categories,
        'selected_category_id' => $selected_category_id,
        'parent_category'      => $parent_category,
        'form_error'           => ''
    );

    if ($this->input->method() === 'post') {
        $post_id = (int)$this->input->post('id');
        if ($post_id > 0) {
            $edit_id = $post_id;
            $existing = $this->Category_model->get_subcategory($edit_id);
            if (empty($existing)) {
                $this->session->set_flashdata('error', 'Subcategory not found.');
                redirect(base_url('categorylist'));
                return;
            }
        }

        $parent_id = (int)$this->input->post('category_name');
        if ($parent_id <= 0) {
            $parent_id = (int)$this->input->post('category_id');
        }
        $subcategory_name = trim((string)$this->input->post('subcategory_name', TRUE));
        $note             = trim((string)$this->input->post('note', TRUE));

        $submitted_view_data = array(
            'id'               => $edit_id > 0 ? $edit_id : '',
            'category_name'    => (string)$parent_id,
            'subcategory_name' => $subcategory_name,
            'note'             => $note,
            'image'            => !empty($existing['image']) ? $existing['image'] : ''
        );

        $parent_category = $this->Category_model->get_category($parent_id);
        $data['tax_data']             = $submitted_view_data;
        $data['selected_category_id'] = $parent_id;
        $data['parent_category']      = $parent_category;

        if (empty($parent_category)) {
            $data['form_error'] = 'Please select a valid parent category.';
            $this->load->view('subcategorycreate', $data);
            return;
        }

        if ($subcategory_name === '') {
            $data['form_error'] = 'Subcategory name is required.';
            $this->load->view('subcategorycreate', $data);
            return;
        }

        if (strlen($subcategory_name) > 255) {
            $data['form_error'] = 'Subcategory name must not exceed 255 characters.';
            $this->load->view('subcategorycreate', $data);
            return;
        }

        if (strlen($note) > 255) {
            $data['form_error'] = 'Description must not exceed 255 characters.';
            $this->load->view('subcategorycreate', $data);
            return;
        }

        if ($this->Category_model->subcategory_exists($parent_id, $subcategory_name, $edit_id)) {
            $data['form_error'] = 'A subcategory with this name already exists under "' . $parent_category['category_name'] . '".';
            $this->load->view('subcategorycreate', $data);
            return;
        }

        $upload = $this->_upload_category_image('image');
        if (!$upload['ok']) {
            $data['form_error'] = $upload['error'];
            $this->load->view('subcategorycreate', $data);
            return;
        }

        $save_data = array(
            'category_name'    => (string)$parent_id,
            'subcategory_name' => $subcategory_name,
            'note'             => $note,
            'updated_at'       => time()
        );

        if ($upload['filename'] !== '') {
            $save_data['image'] = $upload['filename'];
        } elseif ($edit_id <= 0) {
            $save_data['image'] = '';
        }

        if ($edit_id > 0) {
            $ok = $this->Common_model->updateRecords('subcategory', $save_data, array('id' => $edit_id));
            if ($ok) {
                if ($upload['filename'] !== '' && !empty($existing['image']) && $existing['image'] !== $upload['filename']) {
                    $old_path = FCPATH . 'upload/channels/' . basename($existing['image']);
                    if (is_file($old_path)) {
                        @unlink($old_path);
                    }
                }
                $this->session->set_flashdata('success', 'Subcategory updated successfully.');
                redirect(base_url('subcategorylist/' . $parent_id));
                return;
            }
            $data['form_error'] = 'Unable to update subcategory. Please try again.';
        } else {
            $save_data['created_at'] = time();
            $new_id = $this->Common_model->addRecords('subcategory', $save_data);
            if ($new_id) {
                $this->session->set_flashdata('success', 'Subcategory created successfully.');
                redirect(base_url('subcategorylist/' . $parent_id));
                return;
            }
            $data['form_error'] = 'Unable to create subcategory. Please try again.';
        }
    }

    $this->load->view('subcategorycreate', $data);
}
public function editsubscribe($id = "")
{
    $this->_require_admin();
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $target_id = !empty($id) ? (int)$id : (int)$this->input->post('id');
        if ($target_id <= 0) {
            $this->session->set_flashdata('error', 'Invalid subscriber ID.');
            redirect(base_url('subscriberlist'));
            return;
        }
        $insert_data = array('plan_id' => (int)$this->input->post('plan_id'));
        $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $target_id));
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
    $this->_require_admin();
    $data = array();

    if ($this->input->post()) {
        $post_id = (int)$this->input->post("id");
        $status  = trim((string)$this->input->post("status"));
        if ($post_id <= 0 || !in_array($status, array('0', '1', '2', '3'), true)) {
            show_error('Invalid payment ID or status.', 400);
            return;
        }
        $existing = $this->Common_model->getSingleRecordById('deal_payment', array('id' => $post_id));
        if (empty($existing)) {
            show_404();
            return;
        }

        $result_id = $this->Common_model->updateRecords('deal_payment', array('status' => (int)$status), array('id' => $post_id));
        if ($result_id) {
            redirect(base_url('dealpayment'));
            return;
        }
    }

    if (!empty($id)) {
        $pid = (int)$id;
        if ($pid <= 0) {
            show_404();
            return;
        }
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deal_payment', array('id' => $pid));
        if (empty($data['tax_data'])) {
            show_404();
            return;
        }
    }

    $this->load->view('changepaymentstatus', $data);
}

public function changebidstatus($id = "") {
    $this->_require_admin();
    $data = array();

    if ($this->input->post()) {
        $post_id = (int)$this->input->post("id");
        if ($post_id <= 0) {
            $post_id = (int)$id;
        }
        $status  = trim((string)$this->input->post("status"));
        $comment = trim((string)$this->input->post("comment", TRUE));

        if ($post_id <= 0 || !in_array($status, array('0', '1', '2', '3', '4'), true)) {
            show_error('Invalid bid ID or status.', 400);
            return;
        }
        $existing = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $post_id));
        if (empty($existing)) {
            show_404();
            return;
        }

        $insert_data = array('status' => (int)$status);
        if ($comment !== '') {
            $insert_data['comment'] = $comment;
        }

        $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('id' => $post_id));
        if ($result_id) {
            redirect(base_url('openbids'));
            return;
        }
    }

    if (!empty($id)) {
        $bid_id = (int)$id;
        if ($bid_id <= 0) {
            show_404();
            return;
        }
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
        if (empty($data['tax_data'])) {
            show_404();
            return;
        }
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
    $this->db->select('o.id, o.unique_id, o.user_id, o.category, o.subcategory_id, o.company_name, o.opportunity_title, o.opportunity_offer_price, o.opportunity_description, o.offer_start_date, o.offer_end_date, o.status, o.industry, u.full_name as user_name, c.category_name, s.subcategory_name');
    $this->db->join('subcategory s', 's.id = o.subcategory_id', 'left');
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
        echo json_encode(array('status' => 0, 'msg' => 'Invalid proposal ID.'));
        exit;
    }

    $this->db->select('o.*, u.full_name as user_name, u.email as user_email, c.category_name, s.subcategory_name');
    $this->db->from('oppounity o');
    $this->db->join('customerlist u', 'u.id = o.user_id', 'left');
    $this->db->join('category c', 'c.id = o.category', 'left');
    $this->db->join('subcategory s', 's.id = o.subcategory_id', 'left');
    $this->db->where('o.id', $oid);
    $opp = $this->db->get()->row_array();

    if (empty($opp)) {
        echo json_encode(array('status' => 0, 'msg' => 'Proposal not found.'));
        exit;
    }

    $opp['tags'] = $this->Tag_model->get_proposal_tags($oid);
    $opp['tag_ids'] = array_map(function ($t) { return (int)$t['id']; }, $opp['tags']);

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
        echo json_encode(array('status' => 0, 'msg' => 'Proposal title and category are required.'));
        exit;
    }

    $pair = $this->_validate_admin_category_pair($category, $this->input->post('subcategory_id'), true);
    if (!$pair['ok']) {
        echo json_encode(array('status' => 0, 'msg' => $pair['error']));
        exit;
    }

    $tag_check = $this->Tag_model->validate_proposal_tag_ids($this->input->post('tag_ids'), $id);
    if (!$tag_check['ok']) {
        echo json_encode(array('status' => 0, 'msg' => $tag_check['error']));
        exit;
    }

    $payload = array(
        'user_id'                 => $user_id,
        'category'                => $pair['category_id'],
        'subcategory_id'          => $pair['subcategory_id'],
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
        $saved_id = $id;
        $msg = 'Proposal updated successfully.';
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
        $saved_id = (int)$this->Common_model->addRecords('oppounity', $insert_payload);
        $msg = 'Proposal created successfully.';
    }
    if ($saved_id > 0) {
        $this->Tag_model->sync_proposal_tags($saved_id, $tag_check['tag_ids']);
    }
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode(array('status' => 0, 'msg' => 'Failed to save proposal.'));
        exit;
    }

    echo json_encode(array('status' => 1, 'msg' => $msg));
    exit;
}

// =========================================================================
// Proposal Tags Management (Admin)
// =========================================================================
public function taglist()
{
    $this->_require_admin();
    $search = trim((string)$this->input->get('q', TRUE));
    $status = $this->input->get('status', TRUE);
    $data['tags'] = $this->Tag_model->get_all_tags($search, ($status === '0' || $status === '1') ? $status : null);
    $this->load->view('taglist', $data);
}

public function get_tags_json()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');
    $search = trim((string)$this->input->get('q', TRUE));
    echo json_encode(array('status' => 1, 'tags' => $this->Tag_model->get_active_tags($search)));
    exit;
}

public function tag_save()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');
    $id          = (int)$this->input->post('id');
    $name        = (string)$this->input->post('name', TRUE);
    $slug        = (string)$this->input->post('slug', TRUE);
    $description = (string)$this->input->post('description', TRUE);
    $status      = $this->input->post('status', TRUE);

    $res = $this->Tag_model->save_tag($name, $slug, $description, ($status === '0' ? 0 : 1), $id);
    if (!$res['ok']) {
        http_response_code(422);
        echo json_encode(array('status' => 0, 'msg' => $res['msg']));
        exit;
    }
    echo json_encode(array('status' => 1, 'id' => $res['id'], 'msg' => $res['msg']));
    exit;
}

public function tag_status()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');
    $id     = (int)$this->input->post('id');
    $status = (int)$this->input->post('status');
    $res = $this->Tag_model->set_tag_status($id, $status);
    if (!$res['ok']) {
        http_response_code(422);
        echo json_encode(array('status' => 0, 'msg' => $res['msg']));
        exit;
    }
    echo json_encode(array('status' => 1, 'new_status' => $res['status'], 'msg' => $res['msg']));
    exit;
}

public function tag_delete()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');
    $id = (int)$this->input->post('id');
    $res = $this->Tag_model->delete_tag($id);
    if (!$res['ok']) {
        http_response_code(409);
        echo json_encode(array('status' => 0, 'msg' => $res['msg']));
        exit;
    }
    echo json_encode(array('status' => 1, 'msg' => $res['msg']));
    exit;
}

public function opportunity_delete()
{
    $this->_require_admin(true);
    header('Content-Type: application/json');

    $id = (int)$this->input->post('id');
    if ($id <= 0) {
        echo json_encode(array('status' => 0, 'msg' => 'Invalid proposal ID.'));
        exit;
    }

    $this->db->trans_start();
    $this->Common_model->deleteRecords('oppounity', array('id' => $id));
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode(array('status' => 0, 'msg' => 'Failed to delete proposal.'));
        exit;
    }

    echo json_encode(array('status' => 1, 'msg' => 'Proposal deleted successfully.'));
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

public function downloadDocument($id = 0)
{
    $this->_require_admin();
    $doc_id = (int)$id;
    if ($doc_id <= 0) {
        show_404();
        return;
    }

    $category3 = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => $doc_id));
    if (empty($category3['document'])) {
        show_404();
        return;
    }

    $safe = basename(trim((string)$category3['document']));
    if ($safe === '' || $safe === '.' || $safe === '..' || preg_match('/\.(php[0-9]?|phtml|phar|sh|exe)$/i', $safe)) {
        show_404();
        return;
    }

    $baseDir = realpath(dirname(rtrim(FCPATH, '/\\')) . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'channels');
    if ($baseDir === FALSE) {
        show_404();
        return;
    }
    $filePath = realpath($baseDir . DIRECTORY_SEPARATOR . $safe);
    if ($filePath === FALSE || strpos($filePath, $baseDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($filePath)) {
        show_404();
        return;
    }

    $this->load->helper('download');
    force_download($safe, file_get_contents($filePath));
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
    $this->_require_admin();
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);
    $this->load->view('documentationdeal', $data);
}
public function confirmdeal() {
    $this->_require_admin();
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);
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
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'c_password' => ''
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
            $allowed_mimes = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
            $tmp_path = $_FILES['profile_image']['tmp_name'];
            $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
            $detected_mime = '';
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $detected_mime = (string)finfo_file($finfo, $tmp_path);
                    finfo_close($finfo);
                }
            } elseif (function_exists('mime_content_type')) {
                $detected_mime = (string)@mime_content_type($tmp_path);
            }
            if (!in_array($ext, $allowed_exts, true) || !in_array($detected_mime, $allowed_mimes, true) || @getimagesize($tmp_path) === FALSE) {
                $this->session->set_flashdata('error', 'Invalid image format. Allowed: JPG, JPEG, PNG, GIF, WEBP.');
                redirect(base_url('Welcome/editprofile/' . $target_id));
                return;
            }
            if ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Profile image must be smaller than 2 MB.');
                redirect(base_url('Welcome/editprofile/' . $target_id));
                return;
            }

            $new_filename = 'admin_' . $target_id . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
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
		$this->_require_admin();
		$data = array();

		if ($this->input->post()) {
			$edit_id = (int)$this->input->post('id');
			$deal_id = (int)$this->input->post('deal_id');
			if ($deal_id <= 0) {
				show_error('Valid proposal/deal ID is required.', 400);
				return;
			}
			$opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
			if (empty($opp)) {
				show_404();
				return;
			}

			$insert_data = array(
				'deal_id'   => $deal_id,
				'seller_id' => (int)$opp['user_id'],
			);
			$req_buyer_id = (int)$this->input->post('buyer_id');
			$accepted_whr = array('deal_id' => $deal_id, 'accept_status' => 1);
			if ($req_buyer_id > 0) {
				$accepted_whr['user_id'] = $req_buyer_id;
			}
			$accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', $accepted_whr);
			if (empty($accepted_bid)) {
				show_error('No accepted bid found for this proposal and buyer.', 400);
				return;
			}
			$verified_buyer_id = (int)$accepted_bid['user_id'];
			$insert_data['buyer_id'] = $verified_buyer_id;

			if ($edit_id <= 0) {
				$dup_ag = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id, 'buyer_id' => $verified_buyer_id));
				if (!empty($dup_ag)) {
					show_error('An agreement already exists for this proposal and buyer.', 409);
					return;
				}
			}

			if (isset($_FILES['document']) && (int)($_FILES['document']['size'] ?? 0) > 0) {
				$upload_data = $this->uploadchannelfile('document');
				if (is_string($upload_data) && $upload_data !== '') {
					$insert_data['document'] = $upload_data;
				} else {
					$this->session->set_flashdata('error_fileupload', 'Error uploading file!');
					redirect(base_url('assignagreement'));
					return;
				}
			}

			if ($edit_id > 0) {
				$existing = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => $edit_id));
				if (empty($existing)) {
					show_404();
					return;
				}
				$result_id = $this->Common_model->updateRecords('assign_ageeement', $insert_data, array('id' => $edit_id));
			} else {
				$result_id = $this->Common_model->addRecords('assign_ageeement', $insert_data);
			}
			if ($result_id) {
				redirect(base_url('assignagreement'));
				return;
			}
		}

		if (!empty($id)) {
			$data['tax_data'] = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => (int)$id));
		}

		$this->load->view('createagreement', $data);
	}
	
	
		public function bannerlist()
	{
		$this->_require_admin();
		$whr1 = array('1'=>'1');
		$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('banner', 'id', 'DESC',$whr1);
		$this->load->view('bannerlist',$data);
	}
	

public function contactuslist() {
    $this->_require_admin();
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
    $this->_require_admin();
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
        $edit_id   = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
        $full_name = trim((string)$this->input->post('full_name', TRUE));
        $email     = strtolower(trim((string)($this->input->post('email', TRUE) ?: $this->input->post('email_id', TRUE))));
        $mobile_no = trim((string)($this->input->post('mobile_no', TRUE) ?: $this->input->post('phone_no', TRUE)));
        $raw_type  = strtolower(trim((string)$this->input->post('type', TRUE)));

        if ($full_name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Please enter a valid full name and email address.');
            redirect(base_url('createcustomer' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        // Enforce email uniqueness
        $this->db->where('LOWER(email) =', $email);
        if ($edit_id > 0) $this->db->where('id !=', $edit_id);
        if ($this->db->count_all_results('customerlist') > 0) {
            $this->session->set_flashdata('error', 'An account with this email address already exists.');
            redirect(base_url('createcustomer' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $insert_data = array(
            'full_name'  => $full_name,
            'email'      => $email,
            'mobile_no'  => $mobile_no,
            'country'    => trim((string)$this->input->post('country', TRUE)),
            'city'       => trim((string)$this->input->post('city', TRUE)),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if (in_array($raw_type, array('buyer', 'seller'), true)) {
            $insert_data['type'] = $raw_type;
        } elseif ($edit_id === 0) {
            $insert_data['type'] = 'buyer';
        }

        if ($edit_id > 0) {
            $result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $edit_id));
        } else {
            $insert_data['created_by'] = 'Admin';
            $insert_data['status']     = 1;
            $insert_data['verify_otp'] = 1;
            $result_id = $this->Common_model->addRecords('customerlist', $insert_data);
        }

        if ($result_id) {
            redirect(base_url('alluserlist'));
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

        $email    = trim((string)$this->input->post('email', TRUE));
        $plain_pw = (string)$this->input->post('password');

        $chkreturnrequest = $this->Common_model->getSingleRecordById(
            'admin',
            array('email' => $email)
        );

        $pw_ok = false;
        if ($chkreturnrequest && !empty($chkreturnrequest['password'])) {
            $stored = (string)$chkreturnrequest['password'];
            if (password_verify($plain_pw, $stored)) {
                $pw_ok = true;
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $this->Common_model->updateRecords(
                        'admin',
                        array('password' => password_hash($plain_pw, PASSWORD_DEFAULT)),
                        array('id' => (int)$chkreturnrequest['id'])
                    );
                }
            } elseif (preg_match('/^[a-f0-9]{32}$/i', $stored) && hash_equals(strtolower($stored), md5($plain_pw))) {
                $pw_ok = true;
                $this->Common_model->updateRecords(
                    'admin',
                    array('password' => password_hash($plain_pw, PASSWORD_DEFAULT), 'c_password' => ''),
                    array('id' => (int)$chkreturnrequest['id'])
                );
            }
        }

        if ($pw_ok) {

            if ((int)$chkreturnrequest['status'] === 1) {

                // Set session safely without password hashes
                $this->session->sess_regenerate(TRUE);
                unset($chkreturnrequest['password'], $chkreturnrequest['c_password']);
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
    $this->_require_admin();
    $data = array();

    if ($this->input->post()) {
        $post_id = (int)$this->input->post("id");
        if ($post_id <= 0) {
            $post_id = (int)$id;
        }
        $status  = trim((string)$this->input->post("status"));
        $comment = trim((string)$this->input->post("comment", TRUE));

        if ($post_id <= 0 || !in_array($status, array('0', '1', '2', '3', '4'), true)) {
            show_error('Invalid bid ID or status.', 400);
            return;
        }
        $existing = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $post_id));
        if (empty($existing)) {
            show_404();
            return;
        }

        $insert_data = array('status' => (int)$status);
        if ($comment !== '') {
            $insert_data['comment'] = $comment;
        }

        $result_id = $this->Common_model->updateRecords('deals_interest', $insert_data, array('id' => $post_id));
        if ($result_id) {
            redirect(base_url('openbids'));
            return;
        }
    }

    if (!empty($id)) {
        $bid_id = (int)$id;
        if ($bid_id <= 0) {
            show_404();
            return;
        }
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
        if (empty($data['tax_data'])) {
            show_404();
            return;
        }
    }

    $this->load->view('changebidstatus', $data);
}



public function addbusiness($id = "")
{
    $this->_require_admin();
    $this->load->model('Category_model');

    $edit_id = (int)$id;
    $existing = null;
    if ($edit_id > 0) {
        $existing = $this->Common_model->getSingleRecordById('business', array('id' => $edit_id));
        if (empty($existing)) {
            $this->session->set_flashdata('error', 'Business record not found.');
            redirect(base_url('businesslist'));
            return;
        }
    }

    $file_fields = array(
        'article_of_incorporation', 'shareholder_agree', 'ip_registration', 'litigation_history',
        'regularity_filings', 'audited_finance', 'p&l_document', 'balance_sheet',
        'tax_return', 'bank_statement', 'financial_projection', 'auditor_report',
        'market_analysis', 'customer_contract', 'sales_data_crm', 'compititive_podition',
        'org_chart', 'facility_info', 'it_intrastructure', 'vendor_constract', 'industry_data'
    );

    if ($this->input->method() === 'post') {
        $post_id = (int)$this->input->post('id');
        if ($post_id > 0) {
            $edit_id = $post_id;
        }

        $company_name = trim((string)$this->input->post('company_name', TRUE));
        if ($company_name === '') {
            $this->session->set_flashdata('error', 'Company name is required.');
            redirect(base_url('Welcome/addbusiness' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $pair = $this->_validate_admin_category_pair(
            $this->input->post('category'),
            $this->input->post('subcategory_id'),
            false
        );
        if (!$pair['ok']) {
            $this->session->set_flashdata('error', $pair['error']);
            redirect(base_url('Welcome/addbusiness' . ($edit_id > 0 ? '/' . $edit_id : '')));
            return;
        }

        $save_data = array(
            'company_name'    => $company_name,
            'type'            => trim((string)$this->input->post('type', TRUE)),
            'industry'        => trim((string)$this->input->post('industry', TRUE)),
            'country'         => trim((string)$this->input->post('country', TRUE)),
            'headquater'      => trim((string)$this->input->post('headquater', TRUE)),
            'leger_structure' => trim((string)$this->input->post('leger_structure', TRUE)),
            'cin'             => trim((string)$this->input->post('cin', TRUE)),
            'no_of_employee'  => trim((string)$this->input->post('no_of_employee', TRUE)),
            'additional_info' => trim((string)$this->input->post('additional_info', TRUE)),
            'category'        => $pair['category_id'],
            'subcategory_id'  => $pair['subcategory_id'],
            'updated_at'      => date('Y-m-d'),
        );

        foreach ($file_fields as $field) {
            if (!empty($_FILES[$field]['name']) && (int)$_FILES[$field]['size'] > 0) {
                $uploaded = $this->uploadchannelfile($field);
                if (!empty($uploaded) && is_string($uploaded) && $uploaded !== 'Your uploaded image file is blank.') {
                    $save_data[$field] = $uploaded;
                }
            }
        }

        if ($edit_id > 0) {
            $ok = $this->Common_model->updateRecords('business', $save_data, array('id' => $edit_id));
            if ($ok) {
                $this->session->set_flashdata('success', 'Business updated successfully.');
                redirect(base_url('businesslist'));
                return;
            }
            $this->session->set_flashdata('error', 'Unable to update business.');
            redirect(base_url('Welcome/addbusiness/' . $edit_id));
            return;
        }

        $new_id = $this->Common_model->addRecords('business', $save_data);
        if ($new_id) {
            $this->session->set_flashdata('success', 'Business created successfully.');
            redirect(base_url('businesslist'));
            return;
        }
        $this->session->set_flashdata('error', 'Unable to create business.');
        redirect(base_url('Welcome/addbusiness'));
        return;
    }

    $data = array(
        'tax_data'    => !empty($existing) ? $existing : array(),
        'categories'  => $this->Category_model->get_all_categories(),
        'taxlist'     => $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', array('1' => '1', 'status' => 1)),
        'broker_list' => array(),
    );

    if ($edit_id > 0) {
        $this->db->select('bi.broker_id, c.full_name');
        $this->db->from('broker_interest bi');
        $this->db->join('customerlist c', 'c.id = bi.broker_id', 'left');
        $this->db->where('bi.deal_id', $edit_id);
        $this->db->group_by('bi.broker_id');
        $data['broker_list'] = $this->db->get()->result_array();
    }

    $this->load->view('addbusiness', $data);
}




public function statusupdateoppounity($id = "")
{
    $this->_require_admin();
    $data = array();

    if ($this->input->post()) {
        $opp_id   = (int)$this->input->post("id");
        $status   = trim((string)$this->input->post("status"));
        $assigner = trim((string)$this->input->post("assigner"));

        if ($opp_id <= 0 || !in_array($status, array('0', '1', '2', '3', '4'), true)) {
            show_error('Invalid opportunity ID or status.', 400);
            return;
        }
        if (!in_array($assigner, array('', 'broker', 'employee'), true)) {
            show_error('Invalid assigner type.', 400);
            return;
        }
        $existing = $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id));
        if (empty($existing)) {
            show_404();
            return;
        }

        $insert_data = array(
            'status'   => $status,
            'assigner' => $assigner,
        );

        $inv_id = (int)$this->input->post("investor_id");
        if ($inv_id > 0) {
            $inv = $this->Common_model->getSingleRecordById('investor', array('id' => $inv_id, 'status' => 1));
            if (empty($inv)) {
                show_error('Selected investor is invalid or inactive.', 400);
                return;
            }
            $insert_data['investor_id'] = $inv_id;
        } else {
            $insert_data['investor_id'] = 0;
        }

        if ($assigner === 'broker') {
            $broker_id = (int)$this->input->post("broker_id");
            if ($broker_id <= 0 || empty($this->Common_model->getSingleRecordById('apply_broker', array('id' => $broker_id, 'status' => 1)))) {
                show_error('Selected broker is invalid or inactive.', 400);
                return;
            }
            $insert_data['broker_id'] = $broker_id;
            $insert_data['employee_id'] = 0;
        } elseif ($assigner === 'employee') {
            $emp_id = (int)$this->input->post("employee_id");
            if ($emp_id <= 0 || empty($this->Common_model->getSingleRecordById('employee', array('id' => $emp_id, 'status' => 1)))) {
                show_error('Selected employee is invalid or inactive.', 400);
                return;
            }
            $insert_data['employee_id'] = $emp_id;
            $insert_data['broker_id'] = 0;
        }

        $result_id = $this->Common_model->updateRecords('oppounity', $insert_data, array('id' => $opp_id));
        if ($result_id) {
            redirect(base_url('activeopportunitie'));
            return;
        }
    }

    if (!empty($id)) {
        $opp_id = (int)$id;
        if ($opp_id <= 0) {
            show_404();
            return;
        }
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id));
        if (empty($data['tax_data'])) {
            show_404();
            return;
        }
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
		$this->_require_admin();
		$data = array();
		if(isset($_POST) && !empty($_POST)){
			$edit_id = !empty($_POST['id']) ? (int)$_POST['id'] : 0;
			$insert_data = array();
			$filearray = array();

			foreach (array('profile_image', 'company_logo') as $imgKey) {
				if (!empty($_FILES[$imgKey]['name']) && $_FILES[$imgKey]['size'] > 0) {
					$imgRes = $this->_validate_and_store_customer_image($imgKey, $edit_id);
					if (isset($imgRes['error'])) {
						$this->session->set_flashdata('error', $imgRes['error']);
						redirect(base_url('Welcome/activeuseredit/' . $edit_id));
						return;
					}
					$filearray[$imgKey] = $imgRes['file_name'];
				}
			}

			foreach ($_FILES as $key => $value){
				if (in_array($key, array('profile_image', 'company_logo'), true)) {
					continue;
				}
				if($value['size'] > 0) {
					$filearraydata = $this->uploadchannelfile($key);
					if (!empty($filearraydata) && is_string($filearraydata)) {
						$filearray[$key] = $filearraydata;
					}
				}
			}

			if(isset($filearray['profile_image'])) {
				$insert_data['profile_image'] = $filearray['profile_image'];
			}
			if(isset($filearray['company_logo'])) {
				$insert_data['company_logo'] = $filearray['company_logo'];
			}

			$insert_data['full_name']           = trim((string)$this->input->post("full_name", TRUE));
			$insert_data['email']               = strtolower(trim((string)$this->input->post("email", TRUE)));
			$insert_data['person_podition']     = trim((string)$this->input->post("person_podition", TRUE));
			$insert_data['company_category']    = trim((string)$this->input->post("company_category", TRUE));
			$insert_data['founded_date']        = trim((string)$this->input->post("founded_date", TRUE));
			$insert_data['no_employees']        = trim((string)$this->input->post("no_employees", TRUE));
			$insert_data['company_email']       = trim((string)$this->input->post("company_email", TRUE));
			$insert_data['company_register_no'] = trim((string)$this->input->post("company_register_no", TRUE));
			$insert_data['company_address']     = trim((string)$this->input->post("company_address", TRUE));
			$insert_data['city']                = trim((string)$this->input->post("city", TRUE));
			$insert_data['state']               = trim((string)$this->input->post("state", TRUE));
			$insert_data['zipcode']             = trim((string)$this->input->post("zipcode", TRUE));
			$insert_data['updated_at']          = date('Y-m-d H:i:s');

			$new_pw = (string)$this->input->post('password');
			if ($new_pw !== '') {
				$insert_data['password']   = password_hash($new_pw, PASSWORD_DEFAULT);
				$insert_data['c_password'] = '';
			}

			$posted_type = strtolower(trim((string)$this->input->post('type', TRUE)));
			if (in_array($posted_type, array('seller', 'buyer'), true)) {
				$insert_data['type'] = $posted_type;
			} elseif ($edit_id === 0) {
				$insert_data['type'] = 'seller';
			}

			if ($edit_id > 0){
				$result_id = $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $edit_id));
			} else {
				$insert_data['created_by'] = 'Admin';
				$insert_data['verify_otp'] = '1';
				$insert_data['status']     = '1';
				$result_id = $this->Common_model->addRecords('customerlist', $insert_data);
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

	private function _validate_and_store_customer_image($field_name, $customer_id = 0)
	{
		if (empty($_FILES[$field_name]['name']) || !isset($_FILES[$field_name]['tmp_name'])) {
			return array('error' => 'Please choose an image file to upload.');
		}
		if ((int)($_FILES[$field_name]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
			return array('error' => 'Upload failed. Please try a smaller image file (max 2 MB).');
		}
		$tmp_path = $_FILES[$field_name]['tmp_name'];
		$allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp');
		$allowed_mimes = array('image/jpeg', 'image/png', 'image/gif', 'image/webp');
		$ext = strtolower(pathinfo($_FILES[$field_name]['name'], PATHINFO_EXTENSION));
		$detected_mime = '';
		if (function_exists('finfo_open')) {
			$finfo = finfo_open(FILEINFO_MIME_TYPE);
			if ($finfo) {
				$detected_mime = (string)finfo_file($finfo, $tmp_path);
				finfo_close($finfo);
			}
		} elseif (function_exists('mime_content_type')) {
			$detected_mime = (string)@mime_content_type($tmp_path);
		}
		if (!in_array($ext, $allowed_exts, true) || !in_array($detected_mime, $allowed_mimes, true) || @getimagesize($tmp_path) === FALSE) {
			return array('error' => 'Invalid image format. Only JPG, JPEG, PNG, GIF, or WEBP images are allowed.');
		}
		if ((int)$_FILES[$field_name]['size'] > 2 * 1024 * 1024) {
			return array('error' => 'Image file must be smaller than 2 MB.');
		}
		$upload_dir = dirname(FCPATH) . '/upload/channels/';
		if (!is_dir($upload_dir)) {
			@mkdir($upload_dir, 0755, true);
		}
		$prefix = ($field_name === 'company_logo') ? 'logo_' : 'user_';
		$fname = $prefix . ($customer_id > 0 ? (int)$customer_id . '_' : '') . bin2hex(random_bytes(8)) . '.' . $ext;
		if (!move_uploaded_file($tmp_path, $upload_dir . $fname)) {
			return array('error' => 'Failed to save uploaded image.');
		}
		return array('file_name' => $fname);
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

				'encrypt_name' => TRUE,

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


	
	
	
public function homepage_settings()
{
    $admin = $this->_require_admin();
    $admin_id = (int)$admin['id'];
    $this->load->model('Site_content_model');

    $defaults_file = dirname(rtrim(FCPATH, '/\\')) . '/site_content_defaults.php';
    if (is_file($defaults_file)) {
        require_once $defaults_file;
    }

    $current = $this->Site_content_model->get_home_sections();
    $allowed_tabs = array('hero', 'search', 'deals', 'how_it_works', 'why_choose', 'referral', 'partner_network', 'faqs');
    $active_tab = trim((string)$this->input->get('tab', TRUE));
    if (!in_array($active_tab, $allowed_tabs, true)) {
        $active_tab = 'hero';
    }

    if ($this->input->method() === 'post') {
        $section_key = trim((string)$this->input->post('section_key', TRUE));
        $return_tab  = trim((string)$this->input->post('return_tab', TRUE));
        if (!in_array($return_tab, $allowed_tabs, true)) {
            $return_tab = 'hero';
        }

        $redirect_url = base_url('homepage_settings?tab=' . $return_tab);
        $valid_sections = array(
            'seo', 'hero', 'search', 'stats', 'industries',
            'deals_acq', 'deals_mrg', 'deals_inv',
            'how_it_works', 'why_choose', 'trust_band',
            'referral', 'partner_network', 'faqs'
        );

        if (!in_array($section_key, $valid_sections, true)) {
            $this->session->set_flashdata('error', 'Unknown homepage section.');
            redirect($redirect_url);
            return;
        }

        $existing = isset($current[$section_key]) ? $current[$section_key] : array();
        $payload  = array();
        $text = function ($key, $max = 1000) {
            $v = trim((string)$this->input->post($key, FALSE));
            return function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
        };
        $flag = function ($key) {
            return $this->input->post($key) ? 1 : 0;
        };
        $safe_url_val = function ($key, $fallback = '') {
            $u = trim((string)$this->input->post($key, FALSE));
            if ($u === '') return '';
            if (preg_match('/^(javascript|data|vbscript):/i', $u)) {
                return $fallback;
            }
            return $u;
        };
        $safe_icon_val = function ($val, $fallback = 'fa-solid fa-circle-check') {
            $v = trim((string)$val);
            return ($v !== '' && preg_match('/^[a-z0-9\-\s]+$/i', $v)) ? $v : $fallback;
        };
        $safe_hex = function ($key) {
            $v = trim((string)$this->input->post($key, FALSE));
            return preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $v) ? $v : '';
        };

        $old_image_to_delete = '';

        switch ($section_key) {
            case 'seo':
                $meta_title = $text('meta_title', 160);
                if ($meta_title === '') {
                    $this->session->set_flashdata('error', 'Page title is required.');
                    redirect($redirect_url);
                    return;
                }
                $payload = array(
                    'meta_title'       => $meta_title,
                    'meta_description' => $text('meta_description', 320),
                );
                break;

            case 'hero':
                $title = $text('title', 200);
                if ($title === '') {
                    $this->session->set_flashdata('error', 'Hero heading is required.');
                    redirect($redirect_url);
                    return;
                }

                $bg_image = !empty($existing['bg_image']) ? (string)$existing['bg_image'] : '';
                if ($this->input->post('remove_bg_image')) {
                    if ($bg_image !== '') $old_image_to_delete = $bg_image;
                    $bg_image = '';
                } else {
                    $up = $this->Site_content_model->upload_cms_image('bg_image', 'home_hero');
                    if (!$up['ok']) {
                        $this->session->set_flashdata('error', $up['error']);
                        redirect($redirect_url);
                        return;
                    }
                    if ($up['filename'] !== '') {
                        if ($bg_image !== '') $old_image_to_delete = $bg_image;
                        $bg_image = $up['filename'];
                    }
                }

                $trust_icons = $this->input->post('trust_icon', FALSE);
                $trust_texts = $this->input->post('trust_text', FALSE);
                $trust_items = array();
                if (is_array($trust_texts)) {
                    foreach ($trust_texts as $idx => $tt) {
                        $lbl = trim((string)$tt);
                        if ($lbl === '') continue;
                        $ic = isset($trust_icons[$idx]) ? $safe_icon_val($trust_icons[$idx], 'fa-solid fa-circle-check') : 'fa-solid fa-circle-check';
                        $trust_items[] = array('icon' => $ic, 'text' => substr($lbl, 0, 80));
                    }
                }

                $payload = array(
                    'enabled'             => $flag('enabled'),
                    'eyebrow'             => $text('eyebrow', 120),
                    'title'               => $title,
                    'subtitle'            => $text('subtitle', 500),
                    'primary_btn_text'    => $text('primary_btn_text', 60),
                    'primary_btn_url'     => $safe_url_val('primary_btn_url', '#businessesForSale'),
                    'secondary_btn_text'  => $text('secondary_btn_text', 60),
                    'secondary_btn_url'   => $safe_url_val('secondary_btn_url', 'sellerpanel'),
                    'floating_card_label' => $text('floating_card_label', 60),
                    'bg_image'            => $bg_image,
                    'bg_color'            => $safe_hex('bg_color'),
                    'trust_items'         => $trust_items,
                );
                break;

            case 'search':
                $payload = array(
                    'enabled'              => $flag('enabled'),
                    'tab_all'              => $text('tab_all', 60),
                    'tab_acq'              => $text('tab_acq', 60),
                    'tab_mrg'              => $text('tab_mrg', 60),
                    'tab_inv'              => $text('tab_inv', 60),
                    'keyword_placeholder'  => $text('keyword_placeholder', 100),
                    'location_placeholder' => $text('location_placeholder', 100),
                    'button_text'          => $text('button_text', 40),
                );
                break;

            case 'stats':
                $payload = array(
                    'enabled'     => $flag('enabled'),
                    'label_opps'  => $text('label_opps', 80),
                    'label_users' => $text('label_users', 80),
                    'label_deals' => $text('label_deals', 80),
                    'label_cats'  => $text('label_cats', 80),
                );
                break;

            case 'industries':
                $payload = array(
                    'enabled'  => $flag('enabled'),
                    'heading'  => $text('heading', 160),
                    'subtitle' => $text('subtitle', 300),
                );
                break;

            case 'deals_acq':
            case 'deals_inv':
                $payload = array(
                    'enabled'        => $flag('enabled'),
                    'tag'            => $text('tag', 80),
                    'heading'        => $text('heading', 140),
                    'subtitle'       => $text('subtitle', 300),
                    'view_all_text'  => $text('view_all_text', 40),
                    'view_all_url'   => $safe_url_val('view_all_url', 'Welcome/pagelisting/1'),
                    'promo_tag'      => $text('promo_tag', 60),
                    'promo_heading'  => $text('promo_heading', 140),
                    'promo_text'     => $text('promo_text', 400),
                    'promo_btn_text' => $text('promo_btn_text', 60),
                    'promo_btn_url'  => $safe_url_val('promo_btn_url', 'sellerpanel'),
                );
                break;

            case 'deals_mrg':
                $payload = array(
                    'enabled'        => $flag('enabled'),
                    'tag'            => $text('tag', 80),
                    'heading'        => $text('heading', 140),
                    'subtitle'       => $text('subtitle', 300),
                    'view_all_text'  => $text('view_all_text', 40),
                    'view_all_url'   => $safe_url_val('view_all_url', 'Welcome/pagelisting/2'),
                    'empty_heading'  => $text('empty_heading', 140),
                    'empty_text'     => $text('empty_text', 350),
                    'empty_btn_text' => $text('empty_btn_text', 60),
                    'empty_btn_url'  => $safe_url_val('empty_btn_url', 'sellerpanel'),
                );
                break;

            case 'how_it_works':
                $titles = $this->input->post('item_title', FALSE);
                $descs  = $this->input->post('item_desc', FALSE);
                $steps  = array();
                if (is_array($titles)) {
                    foreach ($titles as $idx => $t) {
                        $tt = trim((string)$t);
                        $dd = isset($descs[$idx]) ? trim((string)$descs[$idx]) : '';
                        if ($tt === '' && $dd === '') continue;
                        $steps[] = array(
                            'title'       => substr($tt, 0, 120),
                            'description' => substr($dd, 0, 400),
                        );
                    }
                }
                $payload = array(
                    'enabled'  => $flag('enabled'),
                    'heading'  => $text('heading', 160),
                    'subtitle' => $text('subtitle', 300),
                    'steps'    => $steps,
                );
                break;

            case 'why_choose':
            case 'trust_band':
            case 'partner_network':
                $icons  = $this->input->post('item_icon', FALSE);
                $colors = $this->input->post('item_color', FALSE);
                $titles = $this->input->post('item_title', FALSE);
                $descs  = $this->input->post('item_desc', FALSE);
                $items  = array();
                if (is_array($titles)) {
                    foreach ($titles as $idx => $t) {
                        $tt = trim((string)$t);
                        $dd = isset($descs[$idx]) ? trim((string)$descs[$idx]) : '';
                        if ($tt === '' && $dd === '') continue;
                        $entry = array(
                            'icon'        => $safe_icon_val(isset($icons[$idx]) ? $icons[$idx] : '', 'fa-solid fa-star'),
                            'title'       => substr($tt, 0, 120),
                            'description' => substr($dd, 0, 400),
                        );
                        if ($section_key === 'partner_network') {
                            $cval = isset($colors[$idx]) ? trim((string)$colors[$idx]) : '';
                            if (preg_match('/^(#[0-9a-fA-F]{3,6}|var\(--[a-z0-9\-]+\))$/', $cval)) {
                                $entry['color'] = $cval;
                            } else {
                                $entry['color'] = 'var(--am-gold-dark)';
                            }
                        }
                        $items[] = $entry;
                    }
                }
                $payload = array(
                    'enabled'  => $flag('enabled'),
                    'heading'  => $text('heading', 160),
                    'subtitle' => $text('subtitle', 300),
                    'items'    => $items,
                );
                if ($section_key === 'trust_band') {
                    $payload['eyebrow']  = $text('eyebrow', 100);
                    $payload['bg_color'] = $safe_hex('bg_color');
                }
                break;

            case 'referral':
                $banner_image = !empty($existing['banner_image']) ? (string)$existing['banner_image'] : '';
                if ($this->input->post('remove_banner_image')) {
                    if ($banner_image !== '') $old_image_to_delete = $banner_image;
                    $banner_image = '';
                } else {
                    $up = $this->Site_content_model->upload_cms_image('banner_image', 'home_referral');
                    if (!$up['ok']) {
                        $this->session->set_flashdata('error', $up['error']);
                        redirect($redirect_url);
                        return;
                    }
                    if ($up['filename'] !== '') {
                        if ($banner_image !== '') $old_image_to_delete = $banner_image;
                        $banner_image = $up['filename'];
                    }
                }

                $raw_desc = (string)$this->input->post('description', FALSE);
                $safe_desc = function_exists('am_sc_sanitize_richtext') ? am_sc_sanitize_richtext($raw_desc) : strip_tags($raw_desc);

                $payload = array(
                    'enabled'      => $flag('enabled'),
                    'eyebrow'      => $text('eyebrow', 100),
                    'heading'      => $text('heading', 160),
                    'description'  => substr($safe_desc, 0, 2000),
                    'btn_text'     => $text('btn_text', 60),
                    'btn_url'      => $safe_url_val('btn_url', 'contactus'),
                    'bg_color'     => $safe_hex('bg_color'),
                    'banner_image' => $banner_image,
                );
                break;

            case 'faqs':
                $qs = $this->input->post('faq_q', FALSE);
                $as = $this->input->post('faq_a', FALSE);
                $items = array();
                if (is_array($qs)) {
                    foreach ($qs as $idx => $q) {
                        $qq = trim((string)$q);
                        $aa = isset($as[$idx]) ? trim((string)$as[$idx]) : '';
                        if ($qq === '' && $aa === '') continue;
                        $items[] = array(
                            'q' => substr($qq, 0, 240),
                            'a' => substr($aa, 0, 1200),
                        );
                    }
                }
                $payload = array(
                    'enabled'  => $flag('enabled'),
                    'heading'  => $text('heading', 160),
                    'subtitle' => $text('subtitle', 300),
                    'items'    => $items,
                );
                break;
        }

        $saved = $this->Site_content_model->save_section('home', $section_key, $payload, $admin_id);
        if ($saved) {
            if ($old_image_to_delete !== '') {
                $this->Site_content_model->remove_cms_image($old_image_to_delete);
            }
            $nice_label = ucwords(str_replace('_', ' ', $section_key));
            $this->session->set_flashdata('success', $nice_label . ' section saved successfully. Changes are now live on the Home Page.');
        } else {
            $this->session->set_flashdata('error', 'Unable to save section changes. Please try again.');
        }

        redirect($redirect_url);
        return;
    }

    $data = array(
        'hc'         => $current,
        'active_tab' => $active_tab
    );
    $this->load->view('homepage_settings', $data);
}

public function contactpage_settings()
{
    $admin = $this->_require_admin();
    $admin_id = (int)$admin['id'];
    $this->load->model('Site_content_model');

    $defaults_file = dirname(rtrim(FCPATH, '/\\')) . '/site_content_defaults.php';
    if (is_file($defaults_file)) {
        require_once $defaults_file;
    }

    $current = $this->Site_content_model->get_contact_sections();
    $allowed_tabs = array('header', 'info', 'form', 'map', 'social', 'trust');
    $active_tab = trim((string)$this->input->get('tab', TRUE));
    if (!in_array($active_tab, $allowed_tabs, true)) {
        $active_tab = 'header';
    }

    if ($this->input->method() === 'post') {
        $section_key = trim((string)$this->input->post('section_key', TRUE));
        $return_tab  = trim((string)$this->input->post('return_tab', TRUE));
        if (!in_array($return_tab, $allowed_tabs, true)) {
            $return_tab = 'header';
        }
        $redirect_url = base_url('contactpage_settings?tab=' . $return_tab);

        $valid_sections = array('seo', 'header', 'info', 'form', 'map', 'social', 'trust');
        if (!in_array($section_key, $valid_sections, true)) {
            $this->session->set_flashdata('error', 'Unknown Contact Us section.');
            redirect($redirect_url);
            return;
        }

        $existing = isset($current[$section_key]) ? $current[$section_key] : array();
        $payload  = array();
        $text = function ($key, $max = 1000) {
            $v = trim((string)$this->input->post($key, FALSE));
            return function_exists('mb_substr') ? mb_substr($v, 0, $max) : substr($v, 0, $max);
        };
        $flag = function ($key) {
            return $this->input->post($key) ? 1 : 0;
        };
        $validate_http_url = function ($url, $label) {
            $u = trim((string)$url);
            if ($u === '') return array('ok' => true, 'val' => '');
            if (!filter_var($u, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $u)) {
                return array('ok' => false, 'error' => $label . ' must be a valid URL starting with https:// or http://.');
            }
            return array('ok' => true, 'val' => $u);
        };
        $old_image_to_delete = '';

        switch ($section_key) {
            case 'seo':
                $meta_title = $text('meta_title', 160);
                if ($meta_title === '') {
                    $this->session->set_flashdata('error', 'Page title is required.');
                    redirect($redirect_url);
                    return;
                }
                $payload = array(
                    'meta_title'       => $meta_title,
                    'meta_description' => $text('meta_description', 320),
                );
                break;

            case 'header':
                $title = $text('title', 180);
                if ($title === '') {
                    $this->session->set_flashdata('error', 'Header heading is required.');
                    redirect($redirect_url);
                    return;
                }
                $bg_image = !empty($existing['bg_image']) ? (string)$existing['bg_image'] : '';
                if ($this->input->post('remove_bg_image')) {
                    if ($bg_image !== '') $old_image_to_delete = $bg_image;
                    $bg_image = '';
                } else {
                    $up = $this->Site_content_model->upload_cms_image('bg_image', 'contact_hero');
                    if (!$up['ok']) {
                        $this->session->set_flashdata('error', $up['error']);
                        redirect($redirect_url);
                        return;
                    }
                    if ($up['filename'] !== '') {
                        if ($bg_image !== '') $old_image_to_delete = $bg_image;
                        $bg_image = $up['filename'];
                    }
                }
                $payload = array(
                    'eyebrow'     => $text('eyebrow', 100),
                    'title'       => $title,
                    'subtitle'    => $text('subtitle', 180),
                    'description' => $text('description', 500),
                    'bg_image'    => $bg_image,
                );
                break;

            case 'info':
                $email1 = $text('email_primary', 255);
                $email2 = $text('email_secondary', 255);
                if ($email1 === '' || !filter_var($email1, FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata('error', 'Please enter a valid primary company email address.');
                    redirect($redirect_url);
                    return;
                }
                if ($email2 !== '' && !filter_var($email2, FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata('error', 'Please enter a valid secondary email address (or leave it empty).');
                    redirect($redirect_url);
                    return;
                }

                $days  = $this->input->post('hour_day', FALSE);
                $times = $this->input->post('hour_time', FALSE);
                $hours = array();
                if (is_array($days)) {
                    foreach ($days as $idx => $d) {
                        $dd = trim((string)$d);
                        $tt = isset($times[$idx]) ? trim((string)$times[$idx]) : '';
                        if ($dd === '' && $tt === '') continue;
                        $hours[] = array('day' => substr($dd, 0, 80), 'time' => substr($tt, 0, 80));
                    }
                }

                $payload = array(
                    'company_name'    => $text('company_name', 120),
                    'email_primary'   => $email1,
                    'email_secondary' => $email2,
                    'phone_primary'   => $text('phone_primary', 40),
                    'phone_secondary' => $text('phone_secondary', 40),
                    'address_short'   => $text('address_short', 300),
                    'address_full'    => $text('address_full', 400),
                    'additional_info' => $text('additional_info', 500),
                    'footer_tagline'  => $text('footer_tagline', 350),
                    'hours'           => $hours,
                );
                break;

            case 'form':
                $rec_email = $text('recipient_email', 255);
                if ($rec_email === '' || !filter_var($rec_email, FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata('error', 'Please enter a valid recipient email address to receive enquiries.');
                    redirect($redirect_url);
                    return;
                }
                $payload = array(
                    'enabled'              => $flag('enabled'),
                    'heading'              => $text('heading', 140),
                    'description'          => $text('description', 350),
                    'submit_text'          => $text('submit_text', 60),
                    'success_message'      => $text('success_message', 400),
                    'confidentiality_note' => $text('confidentiality_note', 200),
                    'recipient_email'      => $rec_email,
                    'disabled_message'     => $text('disabled_message', 350),
                );
                break;

            case 'map':
                $embed_raw = trim((string)$this->input->post('embed_url', FALSE));
                if ($embed_raw !== '' && !preg_match('#^https://(www\.google\.com/maps|maps\.google\.com/)#i', $embed_raw)) {
                    $this->session->set_flashdata('error', 'Google Maps embed URL must start with https://www.google.com/maps or https://maps.google.com/.');
                    redirect($redirect_url);
                    return;
                }
                $payload = array(
                    'enabled'        => $flag('enabled'),
                    'heading'        => $text('heading', 140),
                    'subtitle'       => $text('subtitle', 250),
                    'location_query' => $text('location_query', 300),
                    'embed_url'      => $embed_raw,
                );
                break;

            case 'social':
                $checks = array(
                    'facebook_url'  => 'Facebook URL',
                    'linkedin_url'  => 'LinkedIn URL',
                    'instagram_url' => 'Instagram URL',
                    'twitter_url'   => 'Twitter / X URL',
                    'youtube_url'   => 'YouTube URL',
                    'other_url'     => 'Other Social URL',
                );
                $payload = array('other_label' => $text('other_label', 60));
                foreach ($checks as $field => $label) {
                    $res = $validate_http_url($this->input->post($field, FALSE), $label);
                    if (!$res['ok']) {
                        $this->session->set_flashdata('error', $res['error']);
                        redirect($redirect_url);
                        return;
                    }
                    $payload[$field] = $res['val'];
                }
                break;

            case 'trust':
                $icons  = $this->input->post('item_icon', FALSE);
                $titles = $this->input->post('item_title', FALSE);
                $descs  = $this->input->post('item_desc', FALSE);
                $items  = array();
                if (is_array($titles)) {
                    foreach ($titles as $idx => $t) {
                        $tt = trim((string)$t);
                        $dd = isset($descs[$idx]) ? trim((string)$descs[$idx]) : '';
                        if ($tt === '' && $dd === '') continue;
                        $ic = isset($icons[$idx]) ? trim((string)$icons[$idx]) : 'fa-solid fa-lock';
                        if ($ic === '' || !preg_match('/^[a-z0-9\-\s]+$/i', $ic)) {
                            $ic = 'fa-solid fa-lock';
                        }
                        $items[] = array(
                            'icon'        => $ic,
                            'title'       => substr($tt, 0, 120),
                            'description' => substr($dd, 0, 400),
                        );
                    }
                }
                $payload = array(
                    'enabled'  => $flag('enabled'),
                    'heading'  => $text('heading', 180),
                    'subtitle' => $text('subtitle', 320),
                    'items'    => $items,
                );
                break;
        }

        $saved = $this->Site_content_model->save_section('contact', $section_key, $payload, $admin_id);
        if ($saved) {
            if ($old_image_to_delete !== '') {
                $this->Site_content_model->remove_cms_image($old_image_to_delete);
            }
            $nice_label = ucwords(str_replace('_', ' ', $section_key));
            $this->session->set_flashdata('success', 'Contact Us "' . $nice_label . '" section saved successfully. Changes are now live.');
        } else {
            $this->session->set_flashdata('error', 'Unable to save Contact Us changes. Please try again.');
        }

        redirect($redirect_url);
        return;
    }

    $data = array(
        'cc'         => $current,
        'active_tab' => $active_tab
    );
    $this->load->view('contactpage_settings', $data);
}

public function email_settings()
{
    $admin = $this->_require_admin();
    $admin_id = (int)$admin['id'];
    $this->load->model('Site_content_model');

    $helper = dirname(rtrim(FCPATH, '/\\')) . '/site_email_helper.php';
    if (is_file($helper)) {
        require_once $helper;
    }

    $current = function_exists('acquimer_get_email_settings')
        ? acquimer_get_email_settings($this->db, false)
        : array();

    if ($this->input->method() === 'post') {
        $enabled    = $this->input->post('enabled') ? 1 : 0;
        $host       = trim((string)$this->input->post('smtp_host', TRUE));
        $port       = (int)$this->input->post('smtp_port');
        $crypto     = strtolower(trim((string)$this->input->post('smtp_crypto', TRUE)));
        $user       = trim((string)$this->input->post('smtp_user', TRUE));
        $plain_pass = (string)$this->input->post('smtp_pass', FALSE);
        $from_name           = trim((string)$this->input->post('from_name', TRUE));
        $from_email          = trim((string)$this->input->post('from_email', TRUE));
        $admin_notify_raw    = trim((string)$this->input->post('admin_notify_emails', TRUE));
        $valid_notify_emails = array();
        if ($admin_notify_raw !== '') {
            foreach (explode(',', $admin_notify_raw) as $ne) {
                $ne = strtolower(trim($ne));
                if ($ne === '') continue;
                if (!filter_var($ne, FILTER_VALIDATE_EMAIL)) {
                    $this->session->set_flashdata('error', 'Invalid Admin Notification Email: ' . $ne);
                    redirect(base_url('email_settings'));
                    return;
                }
                $valid_notify_emails[$ne] = $ne;
            }
        }

        if (!in_array($crypto, array('ssl', 'tls', 'none'), true)) {
            $crypto = 'ssl';
        }

        if ($host === '' || $port <= 0 || $port > 65535) {
            $this->session->set_flashdata('error', 'Please enter a valid SMTP Host and Port (1–65535).');
            redirect(base_url('email_settings'));
            return;
        }
        if ($user === '') {
            $this->session->set_flashdata('error', 'SMTP Username is required.');
            redirect(base_url('email_settings'));
            return;
        }
        if ($from_email === '' || !filter_var($from_email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Please enter a valid Sender Email address.');
            redirect(base_url('email_settings'));
            return;
        }
        if ($from_name === '') {
            $from_name = 'AcquiMerge';
        }

        $pass_enc = !empty($current['smtp_pass_enc']) ? (string)$current['smtp_pass_enc'] : '';
        if (trim($plain_pass) !== '') {
            $pass_enc = acquimer_encrypt_smtp_password($plain_pass);
            if ($pass_enc === '') {
                $this->session->set_flashdata('error', 'Failed to encrypt SMTP password. Check OpenSSL extension.');
                redirect(base_url('email_settings'));
                return;
            }
        }

        $payload = array(
            'enabled'       => $enabled,
            'smtp_host'     => substr($host, 0, 180),
            'smtp_port'     => $port,
            'smtp_crypto'   => $crypto,
            'smtp_user'     => substr($user, 0, 180),
            'smtp_pass_enc' => $pass_enc,
            'from_name'           => substr($from_name, 0, 120),
            'from_email'          => substr($from_email, 0, 255),
            'admin_notify_emails' => substr(implode(', ', array_values($valid_notify_emails)), 0, 500),
        );

        $saved = $this->Site_content_model->save_section('settings', 'email', $payload, $admin_id);
        if ($saved) {
            $this->session->set_flashdata('success', 'SMTP Email settings saved successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to save SMTP Email settings.');
        }
        redirect(base_url('email_settings'));
        return;
    }

    $this->load->view('email_settings', array('es' => $current));
}

public function email_settings_test_connection()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');

    $helper = dirname(rtrim(FCPATH, '/\\')) . '/site_email_helper.php';
    if (is_file($helper)) {
        require_once $helper;
    }

    $saved = acquimer_get_email_settings($this->db, true);
    $plain_pass = (string)$this->input->post('smtp_pass', FALSE);

    $test_cfg = array(
        'smtp_host'   => trim((string)($this->input->post('smtp_host', TRUE) ?: ($saved['smtp_host'] ?? ''))),
        'smtp_port'   => (int)($this->input->post('smtp_port') ?: ($saved['smtp_port'] ?? 465)),
        'smtp_crypto' => strtolower(trim((string)($this->input->post('smtp_crypto', TRUE) ?: ($saved['smtp_crypto'] ?? 'ssl')))),
        'smtp_user'   => trim((string)($this->input->post('smtp_user', TRUE) ?: ($saved['smtp_user'] ?? ''))),
        'smtp_pass'   => (trim($plain_pass) !== '') ? $plain_pass : (string)($saved['smtp_pass'] ?? ''),
    );

    $res = acquimer_test_smtp_connection($test_cfg);
    echo json_encode(array(
        'status' => !empty($res['ok']) ? 1 : 0,
        'msg'    => $res['msg'] ?? 'Connection test completed.',
    ));
    exit;
}

public function email_settings_send_test()
{
    $this->_require_admin(true);
    header('Content-Type: application/json; charset=utf-8');

    $helper = dirname(rtrim(FCPATH, '/\\')) . '/site_email_helper.php';
    if (is_file($helper)) {
        require_once $helper;
    }

    $to = trim((string)$this->input->post('test_recipient', TRUE));
    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(array('status' => 0, 'msg' => 'Please enter a valid test recipient email address.'));
        exit;
    }

    $html = '<div style="font-family:Inter,Arial,sans-serif;max-width:560px;margin:0 auto;padding:24px;border:1px solid #E2E8F0;border-radius:10px;">'
        . '<h2 style="color:#071B30;margin:0 0 12px;">AcquiMerge SMTP Test Email</h2>'
        . '<p style="color:#334155;font-size:14px;line-height:1.6;">This is a test email sent from <strong>AcquiMerge Admin &rarr; Settings &rarr; Email Settings</strong>.</p>'
        . '<p style="color:#64748B;font-size:12.5px;margin-top:20px;">Sent at: ' . date('Y-m-d H:i:s T') . '</p>'
        . '</div>';

    $res = acquimer_send_email($this, $to, 'AcquiMerge — SMTP Test Email', $html);
    echo json_encode(array(
        'status' => !empty($res['ok']) ? 1 : 0,
        'msg'    => !empty($res['ok']) ? ('Test email sent successfully to ' . $to . '.') : ($res['error'] ?? 'Failed to send test email.'),
    ));
    exit;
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
    $this->_require_admin(true);
    header('Content-Type: application/json');
    $tablename    = trim((string)$this->input->post('tablename', TRUE));
    $id           = $this->input->post('id', TRUE);
    $status       = $this->input->post('status', TRUE);
    $whrcol       = trim((string)$this->input->post('whrcol', TRUE));
    $whrstatuscol = trim((string)$this->input->post('whrstatuscol', TRUE));

    $allowed_tables = array('customerlist', 'oppounity', 'business', 'apply_broker', 'employee', 'investor', 'deals_interest', 'category', 'subcategory', 'tags');
    $allowed_cols   = array('id', 'status', 'accept_status', 'new_status', 'payment', 'verify_otp');
    if (!in_array($tablename, $allowed_tables, true) || !in_array($whrcol, $allowed_cols, true) || !in_array($whrstatuscol, $allowed_cols, true) || $id === null || $id === '') {
        http_response_code(400);
        echo json_encode(array('status' => 0, 'msg' => 'Invalid status update request.'));
        exit();
    }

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
        $this->_require_admin(true);
        header('Content-Type: application/json');

        $id     = $this->input->post('id', TRUE);
        $table  = trim((string)$this->input->post('table', TRUE));
        $colwhr = trim((string)$this->input->post('colwhr', TRUE));

        if ($id === null || $id === '' || $table === '' || $colwhr === '') {
            echo json_encode(array('status' => 0, 'msg' => 'Invalid delete request.'));
            exit();
        }

        if ($table === 'category') {
            $this->load->model('Category_model');
            $cat_id = (int)$id;
            $category = $this->Category_model->get_category($cat_id);
            if (empty($category)) {
                echo json_encode(array('status' => 0, 'msg' => 'Category not found.'));
                exit();
            }

            $deps = $this->Category_model->get_category_dependencies($cat_id);
            if ($deps['total'] > 0) {
                $parts = array();
                if ($deps['subcategories'] > 0) {
                    $parts[] = $deps['subcategories'] . ' subcategor' . ($deps['subcategories'] === 1 ? 'y' : 'ies');
                }
                if ($deps['proposals'] > 0) {
                    $parts[] = $deps['proposals'] . ' proposal' . ($deps['proposals'] === 1 ? '' : 's');
                }
                if ($deps['businesses'] > 0) {
                    $parts[] = $deps['businesses'] . ' business' . ($deps['businesses'] === 1 ? '' : 'es');
                }
                echo json_encode(array(
                    'status'       => 0,
                    'msg'          => 'Cannot delete "' . trim($category['category_name']) . '" because it is linked to ' . implode(', ', $parts) . '. Please remove or reassign those records first.',
                    'dependencies' => $deps
                ));
                exit();
            }

            $this->Common_model->deleteRecords('category', array('id' => $cat_id));
            echo json_encode(array('status' => 1, 'msg' => 'Category deleted successfully!'));
            exit();
        }

        if ($table === 'subcategory') {
            $this->load->model('Category_model');
            $sub_id = (int)$id;
            $sub = $this->Category_model->get_subcategory($sub_id);
            if (empty($sub)) {
                echo json_encode(array('status' => 0, 'msg' => 'Subcategory not found.'));
                exit();
            }

            $this->Common_model->deleteRecords('subcategory', array('id' => $sub_id));
            echo json_encode(array('status' => 1, 'msg' => 'Subcategory deleted successfully!'));
            exit();
        }

        $this->Common_model->deleteRecords($table, array($colwhr => $id));

        echo json_encode(array('status' => 1, 'msg' => 'Deleted successfully!'));
        exit();
    }

    public function logout()
	{
		$this->session->unset_userdata(ADMIN_SESSION);
		$this->session->sess_destroy();
		if (!headers_sent()) {
			$cookieName = $this->config->item('sess_cookie_name') ?: 'am_admin_sess';
			$cookiePath = $this->config->item('cookie_path') ?: '/acquimer_admin';
			$cookieDomain = (string) $this->config->item('cookie_domain');
			$cookieSecure = (bool) $this->config->item('cookie_secure');
			setcookie($cookieName, '', array(
				'expires' => time() - 3600,
				'path' => $cookiePath,
				'domain' => $cookieDomain,
				'secure' => $cookieSecure,
				'httponly' => TRUE,
				'samesite' => 'Lax',
			));
		}
		redirect(base_url(""),'refresh');
	}
  
    
}
