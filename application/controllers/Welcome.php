<?php
defined('BASEPATH') OR exit('No direct script access allowed');

ini_set('upload_max_filesize', '100M');
ini_set('post_max_size', '120M');
ini_set('max_execution_time', '300');
ini_set('max_input_time', '300');

class Welcome extends CI_Controller {
  function __construct()

	{
	parent::__construct();
    
    	$this->load->library('session');

		$this->load->database('admin');
		$this->db->query("SET time_zone = '+00:00'");
     	$this->load->helper('url');
     		$this->load->model('Common_model');

		$migrator = rtrim(FCPATH, '/\\') . '/database_category_subcategory_auto.php';
		if (is_file($migrator)) {
			require_once $migrator;
			if (function_exists('acquimer_ensure_category_subcategory_schema')) {
				acquimer_ensure_category_subcategory_schema($this->db);
			}
		}

		$sc_migrator = rtrim(FCPATH, '/\\') . '/database_site_content_auto.php';
		if (is_file($sc_migrator)) {
			require_once $sc_migrator;
			if (function_exists('acquimer_ensure_site_content_schema')) {
				acquimer_ensure_site_content_schema($this->db);
			}
		}

		$eo_migrator = rtrim(FCPATH, '/\\') . '/database_email_otp_auto.php';
		if (is_file($eo_migrator)) {
			require_once $eo_migrator;
			if (function_exists('acquimer_ensure_email_otp_schema')) {
				acquimer_ensure_email_otp_schema($this->db);
			}
		}

		$tg_migrator = rtrim(FCPATH, '/\\') . '/database_tags_auto.php';
		if (is_file($tg_migrator)) {
			require_once $tg_migrator;
			if (function_exists('acquimer_ensure_tags_schema')) {
				acquimer_ensure_tags_schema($this->db);
			}
		}
		$this->load->model('Tag_model');

		$ui_migrator = rtrim(FCPATH, '/\\') . '/database_user_integrity_auto.php';
		if (is_file($ui_migrator)) {
			require_once $ui_migrator;
			if (function_exists('acquimer_ensure_user_integrity_schema')) {
				acquimer_ensure_user_integrity_schema($this->db);
			}
		}

	}

	/**
	 * Enforces authenticated USER_SESSION, DB account validity (status=1, verify_otp=1),
	 * and allowed role ('buyer' / 'seller') verified against aqua.customerlist.
	 */
	private function _require_customer_role($allowed_roles = array(), $json = false)
	{
		$userdata = $this->session->userdata(USER_SESSION);
		$uid = !empty($userdata['id']) ? (int)$userdata['id'] : 0;
		$db_user = $uid > 0 ? $this->db->where('id', $uid)->limit(1)->get('customerlist')->row_array() : array();

		if (empty($db_user) || (int)$db_user['status'] !== 1 || (int)$db_user['verify_otp'] !== 1) {
			$this->session->unset_userdata(USER_SESSION);
			if ($json) {
				$this->output->set_status_header(401)
					->set_content_type('application/json')
					->set_output(json_encode(array('success' => false, 'message' => 'Your session has expired. Please sign in again.')));
				exit;
			}
			redirect(base_url('login'));
			exit;
		}

		$role = strtolower(trim((string)($db_user['type'] ?? '')));
		if (!in_array($role, array('buyer', 'seller'), true)) {
			$this->session->unset_userdata(USER_SESSION);
			if ($json) {
				$this->output->set_status_header(403)
					->set_content_type('application/json')
					->set_output(json_encode(array('success' => false, 'message' => 'Invalid account role.')));
				exit;
			}
			redirect(base_url('login'));
			exit;
		}

		if (!empty($allowed_roles) && !in_array($role, $allowed_roles, true)) {
			if ($json) {
				$this->output->set_status_header(403)
					->set_content_type('application/json')
					->set_output(json_encode(array('success' => false, 'message' => 'You do not have permission to perform this action.')));
				exit;
			}
			$fallback = ($role === 'buyer') ? 'buyerpanel' : 'sellerpanel';
			$this->session->set_flashdata('error', 'Access restricted for your account role.');
			redirect(base_url($fallback));
			exit;
		}

		unset($db_user['password'], $db_user['c_password']);
		return $db_user;
	}

	private function _get_subcategories_for_category($category_id)
	{
		$cat_id = (int)$category_id;
		if ($cat_id <= 0) {
			return array();
		}
		return $this->db
			->select('id, category_name, subcategory_name, note, image')
			->from('subcategory')
			->where('TRIM(category_name) =', (string)$cat_id)
			->order_by('subcategory_name', 'ASC')
			->get()
			->result_array();
	}

	private function _get_subcategories_with_counts($category_ids = array())
	{
		$clean_cat_ids = array();
		if (!empty($category_ids) && is_array($category_ids)) {
			foreach ($category_ids as $cid) {
				$cid = (int)$cid;
				if ($cid > 0) {
					$clean_cat_ids[$cid] = $cid;
				}
			}
		}
		$clean_cat_ids = array_values($clean_cat_ids);

		$target_cat_ids = array();
		if (!empty($clean_cat_ids)) {
			$target_cat_ids = array_map('strval', $clean_cat_ids);
		} else {
			$valid_cats = $this->db->select('id')->from('category')->get()->result_array();
			foreach ($valid_cats as $vc) {
				$target_cat_ids[] = (string)(int)$vc['id'];
			}
			if (empty($target_cat_ids)) {
				return array();
			}
		}

		$this->db->select('s.id, s.category_name, s.subcategory_name, s.note, s.image');
		$this->db->from('subcategory s');
		$this->db->where_in('TRIM(s.category_name)', $target_cat_ids);
		$this->db->order_by('s.subcategory_name', 'ASC');
		$subs = $this->db->get()->result_array();
		if (empty($subs)) {
			return array();
		}

		// Compute live listing counts in a single GROUP BY query
		$sub_ids = array_map(function ($r) { return (int)$r['id']; }, $subs);
		$counts = array();
		$this->db->select('subcategory_id, COUNT(*) AS total');
		$this->db->from('oppounity');
		$this->db->where('payment', 1);
		$this->db->where_in('status', array(1, 4));
		$this->db->where_in('subcategory_id', $sub_ids);
		if (!empty($clean_cat_ids)) {
			$this->db->where_in('category', $clean_cat_ids);
		}
		$this->db->group_by('subcategory_id');
		$cnt_rows = $this->db->get()->result_array();
		foreach ($cnt_rows as $cr) {
			$counts[(int)$cr['subcategory_id']] = (int)$cr['total'];
		}

		foreach ($subs as &$s) {
			$sid = (int)$s['id'];
			$s['category_id'] = (int)trim((string)$s['category_name']);
			$s['listing_count'] = isset($counts[$sid]) ? $counts[$sid] : 0;
		}
		unset($s);

		return $subs;
	}

	private function _resolve_category_id($raw_value)
	{
		$val = trim((string)$raw_value);
		if ($val === '') {
			return 0;
		}
		if (ctype_digit($val)) {
			$row = $this->db->select('id')->from('category')->where('id', (int)$val)->get()->row_array();
			return !empty($row['id']) ? (int)$row['id'] : 0;
		}
		$row = $this->db->select('id')->from('category')->where('LOWER(TRIM(category_name)) =', strtolower($val))->get()->row_array();
		return !empty($row['id']) ? (int)$row['id'] : 0;
	}

	private function _validate_category_pair($raw_category_id, $raw_subcategory_id, $require_category = false)
	{
		$cat_raw = trim((string)$raw_category_id);
		$sub_raw = trim((string)$raw_subcategory_id);

		if ($cat_raw === '' || $cat_raw === '0') {
			if ($require_category) {
				return array('ok' => false, 'error' => 'Please select a valid category.');
			}
			if ($sub_raw !== '' && $sub_raw !== '0') {
				return array('ok' => false, 'error' => 'Please select a parent category before selecting a subcategory.');
			}
			return array('ok' => true, 'category_id' => 0, 'subcategory_id' => null);
		}

		$cat_id = $this->_resolve_category_id($cat_raw);
		if ($cat_id <= 0) {
			return array('ok' => false, 'error' => 'Selected category does not exist.');
		}

		if ($sub_raw === '' || $sub_raw === '0') {
			return array('ok' => true, 'category_id' => $cat_id, 'subcategory_id' => null);
		}

		if (!ctype_digit($sub_raw)) {
			return array('ok' => false, 'error' => 'Selected subcategory is invalid.');
		}

		$sub_id = (int)$sub_raw;
		$sub = $this->db
			->select('id, category_name')
			->from('subcategory')
			->where('id', $sub_id)
			->get()
			->row_array();

		if (empty($sub)) {
			return array('ok' => false, 'error' => 'Selected subcategory does not exist.');
		}

		if (trim((string)$sub['category_name']) !== (string)$cat_id) {
			return array('ok' => false, 'error' => 'Selected subcategory does not belong to the chosen category.');
		}

		return array('ok' => true, 'category_id' => $cat_id, 'subcategory_id' => $sub_id);
	}

	public function get_subcategories_by_category($category_id = "")
	{
		header('Content-Type: application/json; charset=utf-8');

		$raw_ids = $this->input->get('category_ids', TRUE);
		if (empty($raw_ids)) {
			$raw_ids = $this->input->post('category_ids', TRUE);
		}

		$cat_ids = array();
		if (!empty($raw_ids)) {
			$arr = is_array($raw_ids) ? $raw_ids : explode(',', (string)$raw_ids);
			foreach ($arr as $rv) {
				$rv = trim((string)$rv);
				if ($rv === '') continue;
				$cid = $this->_resolve_category_id($rv);
				if ($cid > 0) {
					$cat_ids[$cid] = $cid;
				}
			}
			$cat_ids = array_values($cat_ids);
			if (empty($cat_ids)) {
				http_response_code(400);
				echo json_encode(array('status' => 0, 'msg' => 'Invalid category ID.', 'subcategories' => array()));
				exit;
			}
		} else {
			$raw_id = $category_id;
			if ($raw_id === '' || $raw_id === null) {
				$raw_id = $this->input->get('category_id', TRUE);
			}
			if ($raw_id === '' || $raw_id === null) {
				$raw_id = $this->input->post('category_id', TRUE);
			}
			$raw_id = trim((string)$raw_id);
			if ($raw_id !== '') {
				$cid = $this->_resolve_category_id($raw_id);
				if ($cid <= 0) {
					http_response_code(400);
					echo json_encode(array('status' => 0, 'msg' => 'Invalid category ID.', 'subcategories' => array()));
					exit;
				}
				$cat_ids = array($cid);
			}
		}

		$rows = $this->_get_subcategories_with_counts($cat_ids);
		$list = array();
		foreach ($rows as $r) {
			$list[] = array(
				'id'               => (int)$r['id'],
				'category_id'      => (int)$r['category_id'],
				'subcategory_name' => trim((string)$r['subcategory_name']),
				'note'             => trim((string)$r['note']),
				'listing_count'    => (int)$r['listing_count']
			);
		}

		echo json_encode(array(
			'status'        => 1,
			'category_id'   => count($cat_ids) === 1 ? $cat_ids[0] : 0,
			'category_ids'  => $cat_ids,
			'subcategories' => $list
		));
		exit;
	}

	/**
	 * Index Page for this controller.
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

     public function managerlist() {
    $whr = array('1' => '1');  // Correct array syntax
    
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('manager', 'id', 'DESC', $whr);

    $this->load->view('managerlist', $data);
}


public function auraforgetcheck() {
  
    $this->load->view('auraforgetcheck');
}


public function deleteoppounity($id)
{
    $userdata = $this->_require_customer_role(array('seller'));
    $this->db->where('id', (int)$id)->where('user_id', (int)$userdata['id']);
    $this->db->delete('oppounity');

    $this->session->set_flashdata('success', 'Proposal deleted successfully');
    redirect(base_url('sellerpanel/'));
}

public function deleteinterest($id)
{
    $userdata = $this->_require_customer_role(array('buyer'));
    $this->db->where('id', (int)$id)->where('user_id', (int)$userdata['id']);
    $this->db->delete('deals_interest');

    $this->session->set_flashdata('success', 'Proposal deleted successfully');
    redirect(base_url('interested'));
}
public function deletedocument($id)
{
    $userdata = $this->_require_customer_role(array('seller', 'buyer'));
    $this->db->where('id', (int)$id)->where('user_id', (int)$userdata['id']);
    $this->db->delete('doc_upload');

    $this->session->set_flashdata('success', 'Document deleted successfully');
    redirect(base_url('Welcome/view_document'));
}

public function delete($id)
{
    $userdata = $this->_require_customer_role(array('seller'));
    $this->db->where('id', (int)$id)->where('user_id', (int)$userdata['id']);
    $this->db->delete('business');

    $this->session->set_flashdata('success', 'Company deleted successfully');
    redirect(base_url('sellerpanel/'));
}




  
  public function google_login()
{
    $this->_start_oauth('google');
}

public function google_callback()
{
    $this->_handle_oauth_callback('google');
}

public function linkedin_login()
{
    $this->_start_oauth('linkedin');
}

public function linkedin_callback()
{
    $this->_handle_oauth_callback('linkedin');
}

private function _start_oauth($provider)
{
    $this->load->library('OAuthService', NULL, 'oauth_service');
    if (!$this->oauth_service->is_configured($provider)) {
        $this->session->set_flashdata('error', ucfirst($provider) . ' login is not configured yet on this server.');
        redirect(base_url('login'));
        return;
    }

    try {
        $intent = ($this->input->get('intent', TRUE) === 'signup') ? 'signup' : 'login';

        // If a user lands on www.acquimer.com while redirect_uri targets acquimer.com,
        // bounce to the canonical callback host BEFORE creating the OAuth session txn.
        $current_host = !empty($_SERVER['HTTP_HOST']) ? strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'])) : '';
        $this->config->load('oauth', TRUE);
        $oauth_all = $this->config->item('oauth', 'oauth');
        $redir_uri = (!empty($oauth_all[$provider]['redirect_uri'])) ? $oauth_all[$provider]['redirect_uri'] : '';
        $redir_host = $redir_uri !== '' ? strtolower((string)parse_url($redir_uri, PHP_URL_HOST)) : '';
        if ($current_host === 'www.acquimer.com' && $redir_host === 'acquimer.com') {
            $target = 'https://acquimer.com/Welcome/' . $provider . '_login' . ($intent === 'signup' ? '?intent=signup' : '');
            redirect($target, 'location', 302);
            return;
        }

        $auth_url = $this->oauth_service->create_authorization_url($provider, $intent);
        redirect($auth_url);
        return;
    } catch (\Throwable $e) {
        log_message('error', 'OAuth start failed for ' . $provider . ': ' . $e->getMessage());
        $this->session->set_flashdata('error', ucfirst($provider) . ' is temporarily unavailable. Please try again.');
        redirect(base_url('login'));
        return;
    }
}

private function _handle_oauth_callback($provider)
{
    $this->load->library('OAuthService', NULL, 'oauth_service');
    $this->load->model('Customer_oauth_model');

    try {
        $profile = $this->oauth_service->handle_callback($provider, $this->input->get(NULL, TRUE));
    } catch (\Throwable $e) {
        $this->session->set_flashdata('error', $e->getMessage());
        redirect(base_url('login'));
        return;
    }

    $sub   = $profile['provider_user_id'];
    $email = $profile['email'];

    // 1. Check if this provider identity is already linked in customer_oauth
    $linked = $this->Customer_oauth_model->find_by_provider_user($provider, $sub);
    if (!empty($linked)) {
        $user = $this->Common_model->getSingleRecordById('customerlist', array('id' => (int)$linked['customer_id']));
        if (empty($user)) {
            $this->session->set_flashdata('error', 'Linked account not found. Please contact support.');
            redirect(base_url('login'));
            return;
        }
        if ((int)$user['verify_otp'] !== 1) {
            $this->session->set_flashdata('error', 'Email verification is required before accessing your account.');
            redirect(base_url('login'));
            return;
        }
        if ((int)$user['status'] !== 1) {
            $this->session->set_flashdata('error', 'Your account is inactive and awaiting administrator approval.');
            redirect(base_url('login'));
            return;
        }

        $user_type = strtolower(trim((string)($user['type'] ?? '')));
        if (!in_array($user_type, array('seller', 'buyer'), true)) {
            $this->session->set_flashdata('error', 'Your account role is incomplete and requires administrator review before login.');
            redirect(base_url('login'));
            return;
        }

        $this->session->sess_regenerate(TRUE);
        unset($user['password'], $user['c_password']);
        $this->session->set_userdata(USER_SESSION, $user);
        $this->session->set_flashdata('success', 'Login successful! Redirecting...');
        redirect(base_url());
        return;
    }

    // 2. Not linked yet: check if email already exists in customerlist
    $existing_email = $this->Common_model->getSingleRecordById('customerlist', array('email' => $email));
    $intent = (!empty($profile['intent']) && $profile['intent'] === 'signup') ? 'signup' : 'login';
    if (!empty($existing_email)) {
        if ($intent === 'signup') {
            $this->session->set_flashdata('error', 'An account with this email is already registered. Please log in instead.');
            redirect(base_url('login'));
            return;
        }
        if ((int)$existing_email['verify_otp'] !== 1) {
            $this->session->set_flashdata('error', 'Email verification is required before accessing your account.');
            redirect(base_url('login'));
            return;
        }
        if ((int)$existing_email['status'] !== 1) {
            $this->session->set_flashdata('error', 'Your account is inactive and awaiting administrator approval.');
            redirect(base_url('login'));
            return;
        }

        // Link provider to existing account and log in directly
        $this->db->trans_start();
        $linked_ok = $this->Customer_oauth_model->link_provider(
            (int)$existing_email['id'],
            $provider,
            $sub,
            $email,
            !empty($profile['email_verified']) ? 1 : 0
        );
        $this->db->trans_complete();

        if (!$linked_ok || $this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'This ' . ucfirst($provider) . ' account is already linked to another user.');
            redirect(base_url('login'));
            return;
        }

        $this->session->sess_regenerate(TRUE);
        unset($existing_email['password'], $existing_email['c_password']);
        $this->session->set_userdata(USER_SESSION, $existing_email);
        $this->session->set_flashdata('success', 'Login successful! Redirecting...');
        redirect(base_url());
        return;
    }

    // 3. New customer: on Sign In show error; on Sign Up prepopulate Signup form
    if ($intent === 'login') {
        $this->session->set_flashdata('error', 'User does not exist. Please sign up first.');
        redirect(base_url('login'));
        return;
    }

    $this->session->set_userdata('oauth_signup_profile', $profile);
    redirect(base_url('signup'));
    return;
}

public function favorites(){
       

            $this->load->view('favorites');
}
  
    public function maadvisory($id=""){
        
        
        
    $whr1 = array('1'=>'1');
$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);



	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
       $whr1 = array('id'=>$id);

	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr1);  
       

            $this->load->view('maadvisory',$data);
}
  
  public function businessvaluation(){
       

            $this->load->view('businessvaluation');
}
  
  public function growthstrategy(){
       

            $this->load->view('growthstrategy');
}
  
  public function investorrelations(){
       

            $this->load->view('investorrelations');
}
  
  public function dealstructuring(){
       

            $this->load->view('dealstructuring');
}
  
  
      public function postmerger(){
       

            $this->load->view('postmerger');
}
  
  public function vendorlist(){
        $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('vendorlist', 'id', 'DESC', $whr1);

            $this->load->view('vendorlist', $data);
}


 public function newcategorylist(){
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'DESC', $whr1);


            $this->load->view('categorylist', $data);
}


public function termsandcondition(){
    
    	$whr2 = array('1'=>'1');

	$data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr2);
	
    $whr1 = array('1'=>'1');
$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);

    
    $whr2 = array('1'=>1);
	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('termcondition', 'id', 'ASC',$whr2);
            $this->load->view('termsandcondition',$data);
}

public function services(){
    
            $this->load->view('services');
}

public function financialclosureedit($id = "")
{
    $data = array();
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $deal_id = (int)$this->input->post("deal_id");
        $opp_owner = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        $category1 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id));
        $is_seller_owner = (!empty($opp_owner) && (int)$opp_owner['user_id'] === $subscriber_id)
            || (!empty($category1) && (int)$category1['seller_id'] === $subscriber_id);
        if ($deal_id <= 0 || !$is_seller_owner) {
            show_error('You are not authorized to submit financial closure for this deal.', 403);
            return;
        }

        $insert_data = array();

foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }

	if(isset($filearray['agreement_file'])) {
				$insert_data['agreement_file'] = $filearray['agreement_file'];
			}
        $insert_data['seller_id']      = $subscriber_id;
        $insert_data['deal_id']        = $deal_id;
        $insert_data['transation_value'] = $this->input->post("transation_value");
        $insert_data['payment_status'] = $this->input->post("payment_status");
        $insert_data['closer_date']    = $this->input->post("closer_date");
        $insert_data['comment']        = $this->input->post("comment");
        $insert_data['buyer_id']       = !empty($category1['buyer_id']) ? (int)$category1['buyer_id'] : 0;
       
            $this->Common_model->addRecords('financial_closer', $insert_data);
       
 
        redirect(base_url('sellerpanel'));
    }

    if (!empty($id)) {
        $whr = array('deal_id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('deal_payment', $whr);
    }

    $this->load->view('financialclosureedit', $data);
}

private function _log_bid_history($bid_id, $deal_id, $actor_role, $actor_id, $event_type, $amount = null, $note = null, $prev_status = null, $new_status = null, $prev_amount = null) {
    $bid_id = (int)$bid_id;
    if ($bid_id <= 0 || !$this->db->table_exists('bid_history')) {
        return;
    }
    $this->db->insert('bid_history', array(
        'bid_id'      => $bid_id,
        'deal_id'     => (int)$deal_id,
        'actor_role'  => (string)$actor_role,
        'actor_id'    => (int)$actor_id,
        'event_type'  => (string)$event_type,
        'prev_status' => ($prev_status !== null && $prev_status !== '') ? (string)$prev_status : NULL,
        'new_status'  => ($new_status !== null && $new_status !== '') ? (string)$new_status : NULL,
        'prev_amount' => ($prev_amount !== null && $prev_amount !== '') ? (string)$prev_amount : NULL,
        'amount'      => ($amount !== null && $amount !== '') ? (string)$amount : NULL,
        'note'        => ($note !== null && trim((string)$note) !== '') ? mb_substr(trim((string)$note), 0, 500) : NULL,
        'created_at'  => gmdate('Y-m-d H:i:s'),
    ));
}

public function bid_details($bid_id = 0) {
    $userdata = $this->_require_customer_role(array('buyer', 'seller'));
    $uid = (int)$userdata['id'];
    $role = strtolower(trim((string)($userdata['type'] ?? '')));
    $bid_id = (int)$bid_id;

    if ($bid_id <= 0) {
        show_404();
        return;
    }
    $bid = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
    if (empty($bid)) {
        show_404();
        return;
    }
    $opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => (int)$bid['deal_id']));
    $is_buyer = ((int)$bid['user_id'] === $uid);
    $is_seller = ((int)$bid['seller_id'] === $uid) || (!empty($opp) && (int)$opp['user_id'] === $uid);
    if (!$is_buyer && !$is_seller) {
        show_error('You are not authorized to view this bid.', 403);
        return;
    }

    $data = array(
        'bid'         => $bid,
        'proposal'    => $opp,
        'buyer'       => $this->Common_model->getSingleRecordById('customerlist', array('id' => (int)$bid['user_id'])),
        'seller'      => $this->Common_model->getSingleRecordById('customerlist', array('id' => (int)$bid['seller_id'])),
        'viewer_role' => $role,
        'history'     => $this->db->table_exists('bid_history')
            ? $this->db->from('bid_history')->where('bid_id', $bid_id)->order_by('id', 'ASC')->get()->result_array()
            : array(),
    );
    $this->load->view('bid_details', $data);
}

public function buyer_counter_bid() {
    $userdata = $this->_require_customer_role(array('buyer'), true);
    $buyer_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    $amount_raw = trim((string)$this->input->post('amount', TRUE));
    $note = mb_substr(trim((string)$this->input->post('note', TRUE)), 0, 500);
    $expected_ver = $this->input->post('version');

    if ($bid_id <= 0 || $amount_raw === '' || !is_numeric($amount_raw) || (float)$amount_raw <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Please enter a valid positive amount.']));
        return;
    }

    $this->db->trans_begin();
    $bid = $this->db->query('SELECT * FROM deals_interest WHERE id = ? FOR UPDATE', array($bid_id))->row_array();
    if (empty($bid) || (int)$bid['user_id'] !== $buyer_id) {
        $this->db->trans_rollback();
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }
    if ((int)$bid['accept_status'] === 1 || ($bid['workflow_stage'] ?? '') === 'withdrawn') {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Accepted or withdrawn bids cannot be modified.']));
        return;
    }
    if ($expected_ver !== NULL && $expected_ver !== '' && (int)$expected_ver !== (int)($bid['version'] ?? 1)) {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'This bid was updated by the other party. Please refresh and try again.']));
        return;
    }

    $new_amt = (string)(float)$amount_raw;
    $prev_status = (string)($bid['workflow_stage'] ?: 'pending_review');
    $prev_amt = (string)($bid['comment'] ?? '');
    $is_counter = !empty($bid['counter_amount']) || $prev_status === 'counter_offered';
    $event_type = $is_counter ? 'counter_offered' : 'bid_updated';
    $new_stage = $is_counter ? 'buyer_counter_offered' : 'pending_review';
    $new_ver = (int)($bid['version'] ?? 1) + 1;

    $this->db->where('id', $bid_id)->where('user_id', $buyer_id)->update('deals_interest', array(
        'comment'        => $new_amt,
        'status'         => 0,
        'accept_status'  => 0,
        'workflow_stage' => $new_stage,
        'last_offer_by'  => 'buyer',
        'version'        => $new_ver,
        'updated_at'     => gmdate('Y-m-d H:i:s'),
    ));

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Failed to update bid.']));
        return;
    }

    $this->db->trans_commit();
    $this->_log_bid_history($bid_id, (int)$bid['deal_id'], 'buyer', $buyer_id, $event_type, $new_amt, $note, $prev_status, $new_stage, $prev_amt);
    $this->output->set_content_type('application/json')->set_output(json_encode([
        'status' => 'success', 'workflow_stage' => $new_stage, 'amount' => $new_amt, 'version' => $new_ver,
        'message' => $is_counter ? 'Revised counteroffer sent to Seller.' : 'Bid amount updated successfully.',
    ]));
}

public function withdraw_bid() {
    $userdata = $this->_require_customer_role(array('buyer'), true);
    $buyer_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    $note = mb_substr(trim((string)$this->input->post('note', TRUE)), 0, 500);
    if ($bid_id <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID.']));
        return;
    }

    $this->db->trans_begin();
    $bid = $this->db->query('SELECT * FROM deals_interest WHERE id = ? FOR UPDATE', array($bid_id))->row_array();
    if (empty($bid) || (int)$bid['user_id'] !== $buyer_id) {
        $this->db->trans_rollback();
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }
    if ((int)$bid['accept_status'] === 1 || ($bid['workflow_stage'] ?? '') === 'withdrawn') {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'This bid cannot be withdrawn.']));
        return;
    }

    $prev_status = (string)($bid['workflow_stage'] ?: 'pending_review');
    $new_ver = (int)($bid['version'] ?? 1) + 1;
    $this->db->where('id', $bid_id)->where('user_id', $buyer_id)->update('deals_interest', array(
        'status'         => 2,
        'accept_status'  => 2,
        'workflow_stage' => 'withdrawn',
        'last_offer_by'  => 'buyer',
        'version'        => $new_ver,
        'updated_at'     => gmdate('Y-m-d H:i:s'),
    ));

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Failed to withdraw bid.']));
        return;
    }

    $this->db->trans_commit();
    $this->_log_bid_history($bid_id, (int)$bid['deal_id'], 'buyer', $buyer_id, 'bid_withdrawn', $bid['comment'] ?? null, $note, $prev_status, 'withdrawn', $bid['comment'] ?? null);
    $this->output->set_content_type('application/json')->set_output(json_encode([
        'status' => 'success', 'workflow_stage' => 'withdrawn', 'version' => $new_ver, 'message' => 'Bid withdrawn successfully.',
    ]));
}

public function bid_history($bid_id = 0) {
    $userdata = $this->_require_customer_role(array('buyer', 'seller'), true);
    $uid = (int)$userdata['id'];
    $bid_id = (int)$bid_id;
    if ($bid_id <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID.']));
        return;
    }
    $bid = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
    if (empty($bid)) {
        $this->output->set_status_header(404)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Bid not found.']));
        return;
    }
    $opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => (int)$bid['deal_id']));
    $is_buyer = ((int)$bid['user_id'] === $uid);
    $is_seller = ((int)$bid['seller_id'] === $uid) || (!empty($opp) && (int)$opp['user_id'] === $uid);
    if (!$is_buyer && !$is_seller) {
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }

    $rows = $this->db->table_exists('bid_history')
        ? $this->db->from('bid_history')->where('bid_id', $bid_id)->order_by('id', 'ASC')->get()->result_array()
        : array();

    foreach ($rows as &$r) {
        $raw = trim((string)($r['created_at'] ?? ''));
        $r['display_time'] = am_format_datetime($raw, 'UTC', true);
        $r['relative_time'] = am_relative_time($raw, 'UTC');
        $r['display_amount'] = ($r['amount'] !== null && $r['amount'] !== '')
            ? am_format_currency($r['amount'], $opp['opportunity_currency'] ?? 'INR')
            : null;
    }
    unset($r);

    $this->output->set_content_type('application/json')->set_output(json_encode(array(
        'status'      => 'success',
        'bid_id'      => $bid_id,
        'proposal_id' => (int)$bid['deal_id'],
        'deal_code'   => $bid['deal_code'] ?? null,
        'currency'    => !empty($opp['opportunity_currency']) ? $opp['opportunity_currency'] : 'INR',
        'history'     => $rows,
    )));
}

private function _set_bid_accept_status($interest_id, $status, $seller_id) {
    $interest_id = (int)$interest_id;
    $status      = (int)$status;
    $seller_id   = (int)$seller_id;

    if ($interest_id <= 0 || !in_array($status, array(1, 2), true)) {
        return array('ok' => false, 'code' => 400, 'message' => 'Invalid bid ID or status');
    }

    $interest = $this->Common_model->getSingleRecordById('deals_interest', ['id' => $interest_id]);
    if (empty($interest)) {
        return array('ok' => false, 'code' => 404, 'message' => 'Bid not found');
    }

    $deal_id = (int)$interest['deal_id'];
    $this->db->trans_begin();

    // Lock parent proposal row to serialize concurrent accept/reject requests on the same deal_id
    $opp = $this->db->query(
        'SELECT id, user_id, payment, status FROM oppounity WHERE id = ? FOR UPDATE',
        array($deal_id)
    )->row_array();

    if (empty($opp) || (int)$opp['user_id'] !== $seller_id) {
        $this->db->trans_rollback();
        return array('ok' => false, 'code' => 403, 'message' => 'Unauthorized');
    }

    if ($status === 1) {
        if ((int)($opp['payment'] ?? 0) !== 1 || !in_array((string)($opp['status'] ?? ''), array('1', '4'), true)) {
            $this->db->trans_rollback();
            return array('ok' => false, 'code' => 400, 'message' => 'Cannot accept a bid on an unpublished proposal.');
        }

        $self_bid = $this->db->query('SELECT workflow_stage FROM deals_interest WHERE id = ? FOR UPDATE', array($interest_id))->row_array();
        if (($self_bid['workflow_stage'] ?? '') === 'withdrawn') {
            $this->db->trans_rollback();
            return array('ok' => false, 'code' => 409, 'message' => 'Withdrawn bids cannot be accepted.');
        }

        // Single-winner guard under parent oppounity row lock
        $other_accepted = $this->db->query(
            'SELECT id FROM deals_interest WHERE deal_id = ? AND accept_status = 1 AND id != ? LIMIT 1 FOR UPDATE',
            array($deal_id, $interest_id)
        )->row_array();
        if (!empty($other_accepted)) {
            $this->db->trans_rollback();
            return array('ok' => false, 'code' => 409, 'message' => 'Another bid has already been accepted for this proposal.');
        }
    }

    $synced_status = ($status === 1) ? 1 : 2;
    $stage = ($status === 1) ? 'pending_documents' : 'rejected';
    $this->db->where('id', $interest_id)->where('deal_id', $deal_id)->update(
        'deals_interest',
        array(
            'accept_status'  => $status,
            'status'         => $synced_status,
            'workflow_stage' => $stage,
        )
    );

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        return array('ok' => false, 'code' => 500, 'message' => 'Failed to update');
    }

    $this->db->trans_commit();
    $this->_log_bid_history(
        $interest_id,
        $deal_id,
        'seller',
        $seller_id,
        ($status === 1) ? 'bid_accepted' : 'bid_rejected',
        $interest['comment'] ?? null,
        null,
        $interest['workflow_stage'] ?? null,
        $stage,
        $interest['comment'] ?? null
    );
    return array('ok' => true, 'code' => 200, 'message' => 'Status updated');
}

public function acceptstatus() {
    $userdata = $this->_require_customer_role(array('seller'), true);
    $seller_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $res = $this->_set_bid_accept_status(
            $this->input->post("id"),
            $this->input->post("accept_status"),
            $seller_id
        );
        if (!$res['ok']) {
            $this->output->set_status_header($res['code']);
            echo json_encode(["status" => "error", "message" => $res['message']]);
            return;
        }
        echo json_encode(["status" => "success", "message" => $res['message']]);
        return;
    }
    $this->output->set_status_header(400);
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
}

public function counterbid() {
    $userdata = $this->_require_customer_role(array('seller'), true);
    $seller_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    $amount_raw = trim((string)$this->input->post('counter_amount', TRUE));
    $note = mb_substr(trim((string)$this->input->post('counter_note', TRUE)), 0, 500);

    if ($bid_id <= 0) {
        $this->output->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID']));
        return;
    }
    if ($amount_raw === '' || !is_numeric($amount_raw) || (float)$amount_raw <= 0) {
        $this->output->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Please enter a valid positive counter bid amount.']));
        return;
    }

    $interest = $this->Common_model->getSingleRecordById('deals_interest', ['id' => $bid_id]);
    if (empty($interest)) {
        $this->output->set_status_header(404)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Bid not found']));
        return;
    }

    $deal_id = (int)$interest['deal_id'];
    $this->db->trans_begin();
    $opp = $this->db->query(
        'SELECT id, user_id FROM oppounity WHERE id = ? FOR UPDATE',
        array($deal_id)
    )->row_array();

    if (empty($opp) || (int)$opp['user_id'] !== $seller_id) {
        $this->db->trans_rollback();
        $this->output->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }

    $locked_bid = $this->db->query(
        'SELECT id, accept_status FROM deals_interest WHERE id = ? AND deal_id = ? FOR UPDATE',
        array($bid_id, $deal_id)
    )->row_array();
    if (empty($locked_bid) || (int)$locked_bid['accept_status'] === 1) {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Cannot send a counter bid on an already accepted bid.']));
        return;
    }

    $counter_amt_str = (string)(float)$amount_raw;
    $this->db->where('id', $bid_id)->where('deal_id', $deal_id)->update('deals_interest', array(
        'status'             => 2,
        'accept_status'      => 2,
        'counter_amount'     => $counter_amt_str,
        'counter_note'       => $note !== '' ? $note : NULL,
        'counter_updated_at' => gmdate('Y-m-d H:i:s'),
        'workflow_stage'     => 'counter_offered',
    ));

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->output->set_status_header(500)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Failed to save counter bid.']));
        return;
    }

    $this->db->trans_commit();
    $this->_log_bid_history($bid_id, $deal_id, 'seller', $seller_id, 'counter_offered', $counter_amt_str, $note);
    $this->output->set_content_type('application/json')
        ->set_output(json_encode([
            'status'         => 'success',
            'message'        => 'Counter bid sent successfully.',
            'counter_amount' => $counter_amt_str,
        ]));
}

public function respond_counter() {
    $userdata = $this->_require_customer_role(array('buyer'), true);
    $buyer_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    $action = strtolower(trim((string)$this->input->post('action', TRUE)));
    if ($bid_id <= 0 || !in_array($action, array('accept', 'reject'), true)) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID or action.']));
        return;
    }

    $bid = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
    if (empty($bid) || (int)$bid['user_id'] !== $buyer_id) {
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }
    if (empty($bid['counter_amount']) || !is_numeric($bid['counter_amount']) || (float)$bid['counter_amount'] <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'No active counter offer found for this bid.']));
        return;
    }

    $deal_id = (int)$bid['deal_id'];
    $this->db->trans_begin();
    $opp = $this->db->query('SELECT id, payment, status FROM oppounity WHERE id = ? FOR UPDATE', array($deal_id))->row_array();
    if (empty($opp)) {
        $this->db->trans_rollback();
        $this->output->set_status_header(404)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Proposal not found.']));
        return;
    }

    if ($action === 'accept') {
        $other = $this->db->query(
            'SELECT id FROM deals_interest WHERE deal_id = ? AND accept_status = 1 AND id != ? LIMIT 1 FOR UPDATE',
            array($deal_id, $bid_id)
        )->row_array();
        if (!empty($other)) {
            $this->db->trans_rollback();
            $this->output->set_status_header(409)->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Another bid has already been accepted for this proposal.']));
            return;
        }
        $this->db->where('id', $bid_id)->where('user_id', $buyer_id)->update('deals_interest', array(
            'comment'        => (string)(float)$bid['counter_amount'],
            'status'         => 1,
            'accept_status'  => 1,
            'workflow_stage' => 'pending_documents',
        ));
        $msg = 'Counter offer accepted! Please complete document submission.';
    } else {
        $this->db->where('id', $bid_id)->where('user_id', $buyer_id)->update('deals_interest', array(
            'status'         => 2,
            'accept_status'  => 2,
            'workflow_stage' => 'counter_rejected',
        ));
        $msg = 'Counter offer rejected.';
    }

    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Failed to update counter offer.']));
        return;
    }
    $this->db->trans_commit();
    $this->_log_bid_history(
        $bid_id,
        $deal_id,
        'buyer',
        $buyer_id,
        ($action === 'accept') ? 'counter_accepted' : 'counter_rejected',
        $bid['counter_amount'] ?? null,
        null
    );
    $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success', 'message' => $msg]));
}

public function mark_docs_submitted() {
    $userdata = $this->_require_customer_role(array('buyer', 'seller'), true);
    $uid = (int)$userdata['id'];
    $role = strtolower(trim((string)($userdata['type'] ?? '')));

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    if ($bid_id <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID.']));
        return;
    }

    $bid = $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id));
    if (empty($bid) || (int)$bid['accept_status'] !== 1) {
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Documents can only be submitted after bid acceptance.']));
        return;
    }

    $is_owner = ($role === 'buyer' && (int)$bid['user_id'] === $uid) || ($role === 'seller' && (int)$bid['seller_id'] === $uid);
    if (!$is_owner) {
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }

    $s_docs = (int)($bid['seller_docs_status'] ?? 0);
    $b_docs = (int)($bid['buyer_docs_status'] ?? 0);
    if ($role === 'seller' && $s_docs < 1) { $s_docs = 1; }
    if ($role === 'buyer' && $b_docs < 1) { $b_docs = 1; }
    $next_stage = ($s_docs >= 1 && $b_docs >= 1) ? 'under_verification' : 'pending_documents';

    $this->db->where('id', $bid_id)->update('deals_interest', array(
        'seller_docs_status' => $s_docs,
        'buyer_docs_status'  => $b_docs,
        'workflow_stage'     => $next_stage,
    ));

    $this->output->set_content_type('application/json')->set_output(json_encode([
        'status' => 'success',
        'workflow_stage' => $next_stage,
        'message' => ($next_stage === 'under_verification')
            ? 'Both parties have submitted documents. Now under verification.'
            : 'Your documents are marked submitted. Waiting for the other party.',
    ]));
}

public function verify_deal_docs() {
    $userdata = $this->_require_customer_role(array('seller'), true);
    $seller_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    $bid = $bid_id > 0 ? $this->Common_model->getSingleRecordById('deals_interest', array('id' => $bid_id)) : array();
    if (empty($bid) || (int)$bid['seller_id'] !== $seller_id) {
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }
    if ((int)$bid['accept_status'] !== 1 || (int)($bid['seller_docs_status'] ?? 0) < 1 || (int)($bid['buyer_docs_status'] ?? 0) < 1) {
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Both parties must submit required documents before verification.']));
        return;
    }

    $this->db->where('id', $bid_id)->where('seller_id', $seller_id)->update('deals_interest', array(
        'seller_docs_status' => 2,
        'buyer_docs_status'  => 2,
        'workflow_stage'     => 'ready_to_create_deal',
    ));

    $this->output->set_content_type('application/json')->set_output(json_encode([
        'status' => 'success',
        'workflow_stage' => 'ready_to_create_deal',
        'message' => 'Documents approved. Ready to create Deal.',
    ]));
}

public function create_deal_from_bid() {
    $userdata = $this->_require_customer_role(array('seller'), true);
    $seller_id = (int)$userdata['id'];

    if ($this->input->method() !== 'post') {
        $this->output->set_status_header(405)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Method not allowed']));
        return;
    }

    $bid_id = (int)$this->input->post('id');
    if ($bid_id <= 0) {
        $this->output->set_status_header(400)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid bid ID.']));
        return;
    }

    $this->db->trans_begin();
    $bid = $this->db->query('SELECT * FROM deals_interest WHERE id = ? FOR UPDATE', array($bid_id))->row_array();
    if (empty($bid) || (int)$bid['seller_id'] !== $seller_id) {
        $this->db->trans_rollback();
        $this->output->set_status_header(403)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
        return;
    }
    if ((int)$bid['accept_status'] !== 1) {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Deal cannot be created before bid acceptance.']));
        return;
    }
    if ((int)($bid['seller_docs_status'] ?? 0) !== 2 || (int)($bid['buyer_docs_status'] ?? 0) !== 2) {
        $this->db->trans_rollback();
        $this->output->set_status_header(409)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Deal cannot be created until documents are verified and approved.']));
        return;
    }
    if (!empty($bid['deal_code'])) {
        $this->db->trans_commit();
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status' => 'success', 'deal_code' => $bid['deal_code'], 'message' => 'Deal already created.',
        ]));
        return;
    }

    $deal_code = 'DL-' . str_pad((string)$bid_id, 6, '0', STR_PAD_LEFT);
    $this->db->where('id', $bid_id)->where('seller_id', $seller_id)->update('deals_interest', array(
        'deal_code'       => $deal_code,
        'deal_created_at' => gmdate('Y-m-d H:i:s'),
        'workflow_stage'  => 'deal_created',
    ));
    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Failed to create deal.']));
        return;
    }
    $this->db->trans_commit();
    $this->output->set_content_type('application/json')->set_output(json_encode([
        'status' => 'success', 'deal_code' => $deal_code, 'workflow_stage' => 'deal_created',
        'message' => 'Deal ' . $deal_code . ' created successfully!',
    ]));
}

public function update_status() {
    $userdata = $this->_require_customer_role(array('seller'), true);
    $seller_id = (int)$userdata['id'];

    if ($this->input->server('REQUEST_METHOD') !== 'POST') {
        $this->output->set_status_header(405);
        echo json_encode(["status" => "error", "message" => "Method not allowed"]);
        return;
    }

    $bidId  = (int)$this->input->post('id');
    $action = trim((string)$this->input->post('action'));

    if ($bidId <= 0) {
        $this->output->set_status_header(400);
        echo json_encode(["status" => "error", "message" => "Invalid bid ID"]);
        return;
    }

    if ($action === "accept") {
        $status = 1;
    } elseif ($action === "reject") {
        $status = 2;
    } else {
        $this->output->set_status_header(400);
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
        return;
    }

    $res = $this->_set_bid_accept_status($bidId, $status, $seller_id);
    if (!$res['ok']) {
        $this->output->set_status_header($res['code']);
        echo json_encode(["status" => "error", "message" => $res['message']]);
        return;
    }
    echo json_encode(["status" => "success", "message" => "Bid updated"]);
}

public function sellerpanel() {
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];
    
    
    
    $data = [];

    if ($this->input->method() === 'post') {
        $filearray = [];

        // Upload all files
        foreach ($_FILES as $key => $value) {
            if ($value['size'] > 0) {
                $filearray[$key] = $this->uploadchannelfile($key);
            } else {
                $this->session->set_flashdata('error_fileupload', 'File size is empty: ' . $key);
            }
        }

        // Validate category and optional subcategory pair
        $pair = $this->_validate_category_pair(
            $this->input->post('category'),
            $this->input->post('subcategory_id'),
            false
        );
        if (!$pair['ok']) {
            $this->session->set_flashdata('error', $pair['error']);
            redirect(base_url('sellerpanel?tab=postdeal'));
            return;
        }

        // Create insert array
        $insert_data = [
            'user_id'               => $subscriber_id,
            'category'              => $pair['category_id'],
            'subcategory_id'        => $pair['subcategory_id'],
            'company_name'          => $this->input->post('company_name'),
            'type'                  => $this->input->post('type'),
            'industry'              => $this->input->post('industry'),
            'country'               => $this->input->post('country'),
            'headquater'            => $this->input->post('headquater'),
            'leger_structure'       => $this->input->post('leger_structure'),
            'cin'                   => $this->input->post('cin'),
            'no_of_employee'        => $this->input->post('no_of_employee'),
            'additional_info'       => $this->input->post('additional_info'),
            'new_status'            => $this->input->post('new_status') !== null ? (int)$this->input->post('new_status') : 0
        ];

        // File field names
        $file_fields = [
            'article_of_incorporation', 'shareholder_agree', 'ip_registration', 'litigation_history',
            'regularity_filings','audited_finance', 'p&l_document', 'balance_sheet',
            'tax_return', 'bank_statement', 'financial_projection', 'auditor_report', 'market_analysis',
            'customer_contract', 'sales_data_crm', 'compititive_podition', 'org_chart', 'facility_info',
            'it_intrastructure', 'vendor_constract', 'industry_data'
        ];

        foreach ($file_fields as $field) {
            if (isset($filearray[$field])) {
                $insert_data[$field] = $filearray[$field];
            }
        }

        // Insert into DB
        $added = $this->Common_model->addRecords('business', $insert_data);
        if ($added) {
            $this->session->set_flashdata('success', 'Business added successfully!');
        } else {
            $this->session->set_flashdata('error', 'Unable to add business. Please try again.');
        }
        redirect(base_url('sellerpanel?tab=postdeal'));
        return;
    }

  
    $whr1 = array('1'=>1);
	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	
$whr10 = array('user_id' => $subscriber_id);
	$data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('business', 'id', 'ASC',$whr10);
  
   
  // Controller
$whr2 = array('user_id' => $subscriber_id);

// If your Common_model has a limit parameter
$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr2);



  
  
  $whr3 = array('seller_id'=>$subscriber_id,'status'=>1);
	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr3);
  
  $whr4 = array('seller_id'=>$subscriber_id,'status'=>2);
	$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr4);
  
  $whr5 = array('seller_id'=>$subscriber_id,'status'=>0);
	$data['taxlist4'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr5);
  
    $whr6 = array('seller_id'=>$subscriber_id);
	$data['taxlist5'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr6);
    
     $whr7 = array('seller_id'=>$subscriber_id,'accept_status'=>'1');
	$data['taxlist6'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr7);
	
	 $whr8 = array('seller_id'=>$subscriber_id,'buyer_status'=>1);
	$data['taxlist7'] = $this->Common_model->getAllRecordsOrderById('assign_ageeement', 'id', 'ASC',$whr8);
    
     $whr77 = array('seller_id'=>$subscriber_id);
	$data['taxlist77'] = $this->Common_model->getAllRecordsOrderById('deal_payment', 'id', 'ASC',$whr77);
    
     $whr10 = array('seller_id'=>$subscriber_id);
	$data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('financial_closer', 'id', 'ASC',$whr10);
    
    $whr11 = array('user_id'=>$subscriber_id);
	$data['taxlist11'] = $this->Common_model->getAllRecordsOrderById('business', 'id', 'ASC',$whr11);
	
	
	 $whr12 = array('1'=>1);
	$data['taxlist12'] = $this->Common_model->getAllRecordsOrderById('plan', 'id', 'ASC',$whr12);
	
	 $whr12 = array('user_id' => $subscriber_id);
    $data['doc_data'] = $this->Common_model->getSingleRecord('doc_upload', $whr12);


$whr21 = array('user_id'=>$subscriber_id);
	$data['taxlist21'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC',$whr21);
  


$whr22 = array('user_id'=>$subscriber_id);
	$data['taxlist22'] = $this->Common_model->getAllRecordsOrderById('business', 'id', 'DESC',$whr22);
	
	//nav bar tab
	
	
	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
    
    $this->load->view('sellerpanel', $data);
}

public function view_document()
{
    $userdata = $this->_require_customer_role(array('seller', 'buyer'));
    $user_id = (int)$userdata['id'];

    $whr1 = array('1'=>'1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC', $whr1);
    $data['taxlist1'] = array();

    $whr = array('user_id' => $user_id);
    $data['documents'] = $this->Common_model->getRecordss('doc_upload', $whr);

    $this->load->view('view_document', $data);
}


public function editoppounity($id="")
{
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];
    
    // Get record by ID
    $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', ['id' => $id]);
    if (empty($data['tax_data'])) {
        $this->session->set_flashdata('error', 'Proposal not found.');
        redirect(base_url('sellerpanel?tab=postoppo'));
        return;
    }
    if ((int)$data['tax_data']['user_id'] !== (int)$subscriber_id) {
        $this->session->set_flashdata('error', 'You do not have permission to edit this proposal.');
        redirect(base_url('sellerpanel?tab=postoppo'));
        return;
    }

    $data['available_tags'] = $this->Tag_model->get_selectable_tags_for_proposal((int)$id);
    $data['selected_tag_ids'] = $this->Tag_model->get_proposal_tag_ids((int)$id);

    $data['taxlist']  = $this->Common_model->getAllRecords('category');
    $data['subcategories'] = !empty($data['tax_data']['category'])
        ? $this->_get_subcategories_for_category($data['tax_data']['category'])
        : array();
    
    
     $whr1 = array('user_id'=>$subscriber_id);
	$data['taxlist11'] = $this->Common_model->getAllRecordsOrderById('business', 'id', 'ASC',$whr1);
	

    // View load करो (जहाँ आपका form है)
    $this->load->view('editoppounity', $data);
}

public function editbusiness($id = "")
{
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];

    // Step 2: Load models & lists for dropdowns (enforce ownership)
    $data['tax_data'] = $this->Common_model->getSingleRecordById('business', ['id' => (int)$id, 'user_id' => $subscriber_id]);
    if (empty($data['tax_data'])) {
        $this->session->set_flashdata('error', 'Business not found or access denied.');
        redirect(base_url('sellerpanel?tab=postdeal'));
        return;
    }
    $data['taxlist']  = $this->Common_model->getAllRecords('category');
    $data['taxlist11'] = $this->Common_model->getAllRecords('business');
    $data['subcategories'] = !empty($data['tax_data']['category'])
        ? $this->_get_subcategories_for_category($data['tax_data']['category'])
        : array();

    // Step 3: If form is submitted (POST)
    if ($this->input->method() === 'post') {
        $pair = $this->_validate_category_pair(
            $this->input->post('category'),
            $this->input->post('subcategory_id'),
            false
        );
        if (!$pair['ok']) {
            $this->session->set_flashdata('error', $pair['error']);
            redirect(base_url('Welcome/editbusiness/' . (int)$id));
            return;
        }

        $updateData = [
            'company_name'   => $this->input->post('company_name'),
            'type'           => $this->input->post('type'),
            'industry'       => $this->input->post('industry'),
            'country'        => $this->input->post('country'),
            'headquater'     => $this->input->post('headquater'),
            'legal_structure'=> $this->input->post('legal_structure'),
            'cin'            => $this->input->post('cin'),
            'no_of_employees' => $this->input->post('no_of_employees'),
            'category'       => $pair['category_id'],
            'subcategory_id' => $pair['subcategory_id'],
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        // Step 4: Update in DB scoped strictly to owner
        $this->Common_model->updateRecords('business', $updateData, ['id' => (int)$id, 'user_id' => $subscriber_id]);

        // Step 5: Flash message and redirect
        $this->session->set_flashdata('success', 'Business details updated successfully!');
        redirect(base_url('sellerpanel')); 
    }

    // Step 6: Load edit form view
    $this->load->view('editbusiness', $data);
}






public function buyerassetscloser1() {
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $deal_id = $this->input->post('deal_id');
        $buyer_comment = $this->input->post('buyer_comment');
        $closure_status = $this->input->post('closure_status');

        // Only update buyer_comment and closure_status
        $update_data = [
            'buyer_comment' => $buyer_comment,
            'closure_status' => $closure_status,
            'closure_date' => date('Y-m-d'),
        ];

        // Update strictly scoped to deal_id AND buyer_id
        $result_id = $this->Common_model->updateRecords(
            'assets_closer',
            $update_data,
            ['deal_id' => (int)$deal_id, 'buyer_id' => $subscriber_id]
        );

        if ($result_id) {
            $this->session->set_flashdata('success', 'Closure updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Update failed!');
        }

        redirect(base_url('buyerpanel'));
    }
}



public function assetscloser($id = ""){
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];
    $data = array();

    if ($this->input->method() === 'post') {
        $deal_id = (int)$this->input->post("deal_id");
        if ($deal_id <= 0) {
            show_error('Invalid deal ID.', 400);
            return;
        }

        $opp_owner = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        $category1 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id));
        $is_seller_owner = (!empty($opp_owner) && (int)$opp_owner['user_id'] === $subscriber_id)
            || (!empty($category1) && (int)$category1['seller_id'] === $subscriber_id);
        if (!$is_seller_owner) {
            show_error('You are not authorized to submit asset closure for this deal.', 403);
            return;
        }

        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal_id, 'accept_status' => 1));
        $buyer_id = !empty($category1['buyer_id'])
            ? (int)$category1['buyer_id']
            : (!empty($accepted_bid['user_id']) ? (int)$accepted_bid['user_id'] : 0);
        if ($buyer_id <= 0) {
            show_error('No accepted buyer associated with this deal.', 400);
            return;
        }

        $insert_data = array();
        if (isset($_FILES['closer_file']['name']) && !empty($_FILES['closer_file']['name'][0])) {
            $filesCount = count($_FILES['closer_file']['name']);
            $uploadedFiles = [];
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['closer_file']['name'][$i];
                $_FILES['file']['type']     = $_FILES['closer_file']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['closer_file']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['closer_file']['error'][$i];
                $_FILES['file']['size']     = $_FILES['closer_file']['size'][$i];

                $upload_data = $this->uploadchannelfile('file');
                if (is_string($upload_data) && $upload_data !== '') {
                    $uploadedFiles[] = $upload_data;
                } elseif (is_array($upload_data) && isset($upload_data['error'])) {
                    $this->session->set_flashdata('error', $upload_data['error']);
                    redirect(base_url('sellerpanel'));
                    return;
                }
            }
            if (!empty($uploadedFiles)) {
                $insert_data['closer_file'] = json_encode($uploadedFiles);
            }
        }

        $insert_data['deal_id']      = $deal_id;
        $insert_data['seller_id']    = $subscriber_id;
        $insert_data['buyer_id']     = $buyer_id;
        $insert_data['comment']      = trim((string)$this->input->post("comment", TRUE));
        $insert_data['closure_date'] = date('Y-m-d');

        $edit_id = (int)$this->input->post('id');
        $this->db->trans_begin();
        $locked_opp = $this->db->query('SELECT id FROM oppounity WHERE id = ? FOR UPDATE', array($deal_id))->row_array();
        if (empty($locked_opp)) {
            $this->db->trans_rollback();
            show_error('Deal not found.', 404);
            return;
        }
        if ($edit_id > 0) {
            $existing_ac = $this->Common_model->getSingleRecordById('assets_closer', array('id' => $edit_id, 'seller_id' => $subscriber_id));
            if (empty($existing_ac)) {
                $this->db->trans_rollback();
                show_error('Asset closure record not found or access denied.', 403);
                return;
            }
            $result_id = $this->Common_model->updateRecords('assets_closer', $insert_data, array('id' => $edit_id, 'seller_id' => $subscriber_id));
        } else {
            $dup_ac = $this->Common_model->getSingleRecordById('assets_closer', array('deal_id' => $deal_id, 'buyer_id' => $buyer_id));
            if (!empty($dup_ac)) {
                $this->db->trans_rollback();
                show_error('Asset closure already exists for this deal and buyer.', 409);
                return;
            }
            $result_id = $this->Common_model->addRecords('assets_closer', $insert_data);
        }

        if ($result_id && $this->db->trans_status() !== FALSE) {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Asset closure saved successfully.');
            redirect(base_url('sellerpanel'));
            return;
        }
        $this->db->trans_rollback();
    }

    if (!empty($id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('assets_closer', array('id' => (int)$id, 'seller_id' => $subscriber_id));
        if (empty($data['tax_data'])) {
            show_error('Asset closure record not found or access denied.', 403);
            return;
        }
    }

    show_error('Method Not Allowed. Asset closure must be submitted via POST.', 405);
}


public function assignagreement($id = ""){
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];
    $data = array();

    if ($this->input->method() === 'post') {
        $deal_id = (int)$this->input->post("deal_id");
        if ($deal_id <= 0) {
            show_error('Invalid deal ID.', 400);
            return;
        }

        $opp_owner = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        if (empty($opp_owner) || (int)$opp_owner['user_id'] !== $subscriber_id) {
            show_error('You are not authorized to assign an agreement for this deal.', 403);
            return;
        }

        $req_buyer_id = (int)$this->input->post("buyer_id");
        $accepted_whr = array('deal_id' => $deal_id, 'accept_status' => 1);
        if ($req_buyer_id > 0) {
            $accepted_whr['user_id'] = $req_buyer_id;
        }
        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', $accepted_whr);
        if (empty($accepted_bid)) {
            show_error('No accepted bid found for this buyer and deal.', 403);
            return;
        }
        $verified_buyer_id = (int)$accepted_bid['user_id'];

        $insert_data = array();
        if (isset($_FILES['document']) && (int)($_FILES['document']['size'] ?? 0) > 0) {
            $upload_data = $this->uploadchannelfile('document');
            if (is_string($upload_data) && $upload_data !== '') {
                $insert_data['document'] = $upload_data;
            } else {
                $err = (is_array($upload_data) && isset($upload_data['error'])) ? $upload_data['error'] : 'Error uploading file!';
                $this->session->set_flashdata('error_fileupload', $err);
                redirect(base_url('sellerpanel'));
                return;
            }
        }

        $insert_data['deal_id']   = $deal_id;
        $insert_data['seller_id'] = $subscriber_id;
        $insert_data['buyer_id']  = $verified_buyer_id;

        $edit_id = (int)$this->input->post('id');
        $this->db->trans_begin();
        $locked_opp = $this->db->query('SELECT id FROM oppounity WHERE id = ? FOR UPDATE', array($deal_id))->row_array();
        if (empty($locked_opp)) {
            $this->db->trans_rollback();
            show_error('Deal not found.', 404);
            return;
        }
        if ($edit_id > 0) {
            $existing_ag = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => $edit_id, 'seller_id' => $subscriber_id));
            if (empty($existing_ag)) {
                $this->db->trans_rollback();
                show_error('Agreement record not found or access denied.', 403);
                return;
            }
            $result_id = $this->Common_model->updateRecords('assign_ageeement', $insert_data, array('id' => $edit_id, 'seller_id' => $subscriber_id));
        } else {
            $dup_ag = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id, 'buyer_id' => $verified_buyer_id));
            if (!empty($dup_ag)) {
                $this->db->trans_rollback();
                show_error('An agreement already exists for this deal and buyer.', 409);
                return;
            }
            $result_id = $this->Common_model->addRecords('assign_ageeement', $insert_data);
        }

        if ($result_id && $this->db->trans_status() !== FALSE) {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Agreement assigned successfully.');
            redirect(base_url('sellerpanel'));
            return;
        }
        $this->db->trans_rollback();
    }

    if (!empty($id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => (int)$id, 'seller_id' => $subscriber_id));
        if (empty($data['tax_data'])) {
            show_error('Agreement record not found or access denied.', 403);
            return;
        }
    }

    show_error('Method Not Allowed. Agreement assignment must be submitted via POST.', 405);
}


public function assignbuyeragreement($id = null) {
    $data = [];
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $insert_data = [];

        // File upload
        if (!empty($_FILES['buyer_assign']['name'])) {
            $upload_data = $this->uploadchannelfile('buyer_assign'); 
            if ($upload_data) {
                $insert_data['buyer_assign'] = $upload_data; 
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }

        // Verify buyer is an authorized participant on this deal (must have accepted bid or existing agreement)
        $deal_id = (int)$this->input->post("deal_id");
        $interest_row = $this->Common_model->getSingleRecordById('deals_interest', ['deal_id' => $deal_id, 'user_id' => $subscriber_id, 'accept_status' => 1]);
        $existing = $this->Common_model->getSingleRecordById('assign_ageeement', ['deal_id' => $deal_id, 'buyer_id' => $subscriber_id]);
        $is_buyer_party = !empty($interest_row) || !empty($existing);
        if ($deal_id <= 0 || !$is_buyer_party) {
            show_error('You are not authorized to submit an agreement for this deal.', 403);
            return;
        }

        $opp_row = $this->Common_model->getSingleRecordById('oppounity', ['id' => $deal_id]);
        $insert_data['deal_id']   = $deal_id;
        $insert_data['seller_id'] = !empty($opp_row['user_id']) ? (int)$opp_row['user_id'] : (int)$this->input->post("seller_id");
        $insert_data['buyer_id']  = $subscriber_id;
        $insert_data['buyer_status']  = 1;

        if (!empty($existing)) {
            // Update strictly scoped to deal_id AND buyer_id
            $this->Common_model->updateRecords(
                'assign_ageeement',
                $insert_data,
                ['deal_id' => $deal_id, 'buyer_id' => $subscriber_id]
            );
        } else {
            // Insert new
            $this->Common_model->addRecords('assign_ageeement', $insert_data);
        }

        redirect(base_url('buyerpanel'));
    }

    // For edit mode (if id is passed in URL)
    if (!empty($id)) {
        $whr = ['deal_id' => $id]; // yahan bhi deal_id se record fetch hoga
        $data['tax_data'] = $this->Common_model->getSingleRecordById('assign_ageeement', $whr);
    } else {
        $data['tax_data'] = [];
    }

    // For dropdown/list — scoped strictly to logged-in buyer's accepted bids
    $whr1 = ['user_id' => $subscriber_id, 'accept_status' => 1];
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr1);

    show_error('Method Not Allowed. Agreement submission must be submitted via POST.', 405);
}


public function assignselleragreement($id = null) {
    $data = [];
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $insert_data = [];

        // File upload
        if (!empty($_FILES['seller_assign']['name'])) {
            $upload_data = $this->uploadchannelfile('seller_assign'); 
            if ($upload_data) {
                $insert_data['seller_assign'] = $upload_data; 
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }

        // Verify seller owns this proposal/deal
        $deal_id = (int)$this->input->post("deal_id");
        $opp_row = $this->Common_model->getSingleRecordById('oppounity', ['id' => $deal_id, 'user_id' => $subscriber_id]);
        $existing = $this->Common_model->getSingleRecordById('assign_ageeement', ['deal_id' => $deal_id]);
        $is_seller_party = !empty($opp_row) || (!empty($existing) && (int)$existing['seller_id'] === $subscriber_id);
        if ($deal_id <= 0 || !$is_seller_party) {
            show_error('You are not authorized to submit an agreement for this deal.', 403);
            return;
        }

        $insert_data['deal_id']   = $deal_id;
        $insert_data['seller_id'] = $subscriber_id;
        $insert_data['buyer_id']  = !empty($existing['buyer_id']) ? (int)$existing['buyer_id'] : (int)$this->input->post("buyer_id");
        $insert_data['seller_status']  = 1;

        if (!empty($existing)) {
            // Update strictly scoped to deal_id AND seller_id
            $this->Common_model->updateRecords(
                'assign_ageeement',
                $insert_data,
                ['deal_id' => $deal_id, 'seller_id' => $subscriber_id]
            );
        } else {
            // Insert new
            $this->Common_model->addRecords('assign_ageeement', $insert_data);
        }

        redirect(base_url('sellerpanel'));
    }

    
    if (!empty($id)) {
        $whr = ['deal_id' => $id]; // yahan bhi deal_id se record fetch hoga
        $data['tax_data'] = $this->Common_model->getSingleRecordById('assign_ageeement', $whr);
    } else {
        $data['tax_data'] = [];
    }

    // For dropdown/list — scoped strictly to logged-in buyer's accepted bids
    $whr1 = ['user_id' => $subscriber_id, 'accept_status' => 1];
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr1);

    $this->load->view('assignagreement', $data);
}




public function buyerpanel(){
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];

    
    $whr1 = array('1'=>1);
	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	
	
	$whr2 = array('user_id'=>$subscriber_id);
	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr2);
  
  $whr3 = array('user_id'=>$subscriber_id,'status'=>'1','accept_status'=>'1');
	
	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr3);
	
	  $whr4 = array('user_id'=>$subscriber_id,'accept_status'=>1);
    
    $data['taxlist4'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'DESC', $whr4);
    
    $whr5 = array('buyer_id'=>$subscriber_id,'status'=>1);  
    
    $data['taxlist5'] = $this->Common_model->getAllRecordsOrderById('assign_ageeement', 'id', 'DESC', $whr5);
    
    $whr6 = array('buyer_id'=>$subscriber_id,'seller_status'=>1);
	
	$data['taxlist6'] = $this->Common_model->getAllRecordsOrderById('assign_ageeement', 'id', 'ASC',$whr6);
	
	 $whr10 = array('buyer_id'=>$subscriber_id);
	$data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('assets_closer', 'id', 'ASC',$whr10);
    
//nav bar tab


	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
            $this->load->view('buyerpanel',$data);
}


public function privacypolicy(){
    
    
     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', $whr2);

    
     $whr10 = array('1'=>'1');  
            $data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('privacy', 'id', 'DESC', $whr10);

     

            $this->load->view('privacypolicy',$data);
}

public function frauddisclaimer(){
    
    
     $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', $whr2);

    
     $whr10 = array('1'=>'1');  
            $data['taxlist10'] = $this->Common_model->getAllRecordsOrderById('frard_desclaimer', 'id', 'DESC', $whr10);

     

            $this->load->view('frauddisclaimer',$data);
}




public function document()
{
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];

    $data = [];

   
    if ($this->input->method() === 'post') {
        $filearray = [];

        // Upload all files
        foreach ($_FILES as $key => $value) {
            if ($value['size'] > 0) {
                $filearray[$key] = $this->uploadchannelfile($key);
            }
        }

        // Create insert array
        $insert_data = [
            'user_id' => $subscriber_id,
            'document_type' => $this->input->post('document_type') !== null ? $this->input->post('document_type') : 0,
        ];

        // Handle uploaded files dynamically
        $file_fields = ['pan_card']; 

        foreach ($file_fields as $field) {
            if (isset($filearray[$field])) {
                $insert_data[$field] = $filearray[$field];
            }
        }

        // Insert or Update
        if ($this->input->post('id')) {
            $result_id = $this->Common_model->updateRecords('doc_upload', $insert_data, ['id' => $this->input->post('id')]);
        } else {
            $result_id = $this->Common_model->addRecords('doc_upload', $insert_data);
        }

        if ($result_id) {
            redirect(base_url(''));
        }
    }

    // Edit Mode (fetch record by id if exists)
    $id = $this->input->get('id');
    if (!empty($id)) {
        $whr = ['id' => $id];
        $data['tax_data'] = $this->Common_model->getSingleRecordById('doc_upload', $whr);
    }

    // Load the view with dynamic document types
    $this->load->view('sellerpanel', $data);
}




public function buyerassetscloser($id = "")
{
    $data = array();
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $buyer_comment = $this->input->post('buyer_comment');
        $closure_status = $this->input->post('closure_status');

        // Only update buyer_comment and closure_status
        $update_data = [
            'buyer_comment' => $buyer_comment,
            'closure_status' => $closure_status,
            'closure_date' => date('Y-m-d'),
        ];

        // Update strictly scoped to deal_id AND buyer_id
        $result_id = $this->Common_model->updateRecords(
            'assets_closer',
            $update_data,
            ['deal_id' => (int)$id, 'buyer_id' => $subscriber_id]
        );

        if ($result_id) {
            $this->session->set_flashdata('success', 'Closure updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Update failed!');
        }

        redirect(base_url('buyerpanel'));
    }


    if (!empty($id)) {
        $whr = array('deal_id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('assets_closer', $whr);
    }


    $this->load->view('buyerassetscloser', $data);
}







public function payment($id = "")
{
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];
    $data = array();

    if ($this->input->method() === 'post') {
        $deal_id = (int)$this->input->post("deal_id");
        if ($deal_id <= 0) {
            show_error('Invalid deal ID.', 400);
            return;
        }

        $agreement = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id, 'buyer_id' => $subscriber_id));
        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal_id, 'user_id' => $subscriber_id, 'accept_status' => 1));
        if (empty($agreement) && empty($accepted_bid)) {
            show_error('You are not authorized to submit payment for this deal.', 403);
            return;
        }

        $opp_row = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        $seller_id = !empty($agreement['seller_id'])
            ? (int)$agreement['seller_id']
            : (!empty($opp_row['user_id']) ? (int)$opp_row['user_id'] : 0);

        $payment_amount = $this->input->post("payment_amount");
        $payment_status = (int)$this->input->post("payment_status");
        if (!is_numeric($payment_amount) || (float)$payment_amount <= 0) {
            $this->session->set_flashdata('error', 'Please enter a valid positive payment amount.');
            redirect(base_url('welcome/payment/' . $deal_id));
            return;
        }
        $payment_amount_int = (int)round((float)$payment_amount);
        // payment_status: 1 = Partial, 2 = Full (approval status is strictly Admin-controlled via status column)
        if (!in_array($payment_status, array(1, 2), true)) {
            $payment_status = 1;
        }

        $this->db->trans_begin();
        $locked_opp = $this->db->query('SELECT id, user_id FROM oppounity WHERE id = ? FOR UPDATE', array($deal_id))->row_array();
        if (empty($locked_opp)) {
            $this->db->trans_rollback();
            show_error('Deal not found.', 404);
            return;
        }

        $accepted_bid_amt = (!empty($accepted_bid['comment']) && is_numeric($accepted_bid['comment']))
            ? (float)$accepted_bid['comment']
            : 0.0;
        if ($accepted_bid_amt > 0) {
            $paid_row = $this->db->query(
                'SELECT COALESCE(SUM(payment_amount), 0) AS total_submitted FROM deal_payment WHERE deal_id = ? AND buyer_id = ? AND status != 2',
                array((string)$deal_id, $subscriber_id)
            )->row_array();
            $already_submitted = (float)($paid_row['total_submitted'] ?? 0);
            if ($already_submitted + $payment_amount_int > $accepted_bid_amt) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Payment amount exceeds the remaining balance for this deal.');
                show_error('Payment amount exceeds the remaining balance for this deal.', 409);
                return;
            }
        }

        $insert_data = array();
        if (isset($_FILES['payment_proof']['name']) && !empty($_FILES['payment_proof']['name'][0])) {
            $filesCount = count($_FILES['payment_proof']['name']);
            $uploadedFiles = [];
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['payment_proof']['name'][$i];
                $_FILES['file']['type']     = $_FILES['payment_proof']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['payment_proof']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['payment_proof']['error'][$i];
                $_FILES['file']['size']     = $_FILES['payment_proof']['size'][$i];

                $upload_data = $this->uploadchannelfile('file');
                if (is_string($upload_data) && $upload_data !== '') {
                    $uploadedFiles[] = $upload_data;
                } elseif (is_array($upload_data) && isset($upload_data['error'])) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('error', $upload_data['error']);
                    redirect(base_url('welcome/payment/' . $deal_id));
                    return;
                }
            }
            if (!empty($uploadedFiles)) {
                $insert_data['payment_proof'] = json_encode($uploadedFiles);
            }
        }

        $insert_data['buyer_id']       = $subscriber_id;
        $insert_data['deal_id']        = (string)$deal_id;
        $insert_data['seller_id']      = (int)$locked_opp['user_id'];
        $insert_data['payment_amount'] = $payment_amount_int;
        $insert_data['payment_status'] = $payment_status;
        $insert_data['status']         = 0; // Always Pending Admin Approval — Buyers cannot self-approve
        $insert_data['payment_date']   = trim((string)$this->input->post("payment_date", TRUE)) ?: date('Y-m-d');

        $result_id = $this->Common_model->addRecords('deal_payment', $insert_data);
        if ($result_id && $this->db->trans_status() !== FALSE) {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Payment submitted successfully.');
            redirect(base_url('buyerpanel?tab=dealpayment'));
            return;
        }
        $this->db->trans_rollback();
    }

    if (!empty($id)) {
        $deal_id = (int)$id;
        $agreement = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id, 'buyer_id' => $subscriber_id));
        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal_id, 'user_id' => $subscriber_id, 'accept_status' => 1));
        if (empty($agreement) && empty($accepted_bid)) {
            show_error('You are not authorized to view payment details for this deal.', 403);
            return;
        }
        $data['tax_data'] = !empty($agreement) ? $agreement : array('deal_id' => $deal_id, 'buyer_id' => $subscriber_id);
    }

    $this->load->view('payment', $data);
}

public function finanicalcloser($id = null) {
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];
    $data = array();

    if ($this->input->method() === 'post') {
        $deal_id = (int)$this->input->post('deal_id');
        if ($deal_id <= 0) {
            show_error('Invalid deal ID.', 400);
            return;
        }

        $opp_owner = $this->Common_model->getSingleRecordById('oppounity', array('id' => $deal_id));
        $category1 = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $deal_id));
        $is_seller_owner = (!empty($opp_owner) && (int)$opp_owner['user_id'] === $subscriber_id)
            || (!empty($category1) && (int)$category1['seller_id'] === $subscriber_id);
        if (!$is_seller_owner) {
            show_error('You are not authorized to submit financial closure for this deal.', 403);
            return;
        }

        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $deal_id, 'accept_status' => 1));
        $buyer_id = !empty($category1['buyer_id'])
            ? (int)$category1['buyer_id']
            : (!empty($accepted_bid['user_id']) ? (int)$accepted_bid['user_id'] : 0);
        if ($buyer_id <= 0) {
            show_error('No accepted buyer associated with this deal.', 400);
            return;
        }

        $filearray = [];
        foreach ($_FILES as $key => $value) {
            if ((int)($value['size'] ?? 0) > 0) {
                $filearraydata = $this->uploadchannelfile($key);
                if (is_string($filearraydata) && $filearraydata !== '') {
                    $filearray[$key] = $filearraydata;
                } elseif (is_array($filearraydata) && isset($filearraydata['error'])) {
                    $this->session->set_flashdata('error_fileupload', $filearraydata['error']);
                    redirect(base_url('sellerpanel'));
                    return;
                }
            }
        }

        $insert_data = array(
            'seller_id'        => $subscriber_id,
            'deal_id'          => $deal_id,
            'buyer_id'         => $buyer_id,
            'transation_value' => trim((string)$this->input->post('transation_value', TRUE)),
            'payment_status'   => (int)$this->input->post('payment_status'),
            'comment'          => trim((string)$this->input->post('comment', TRUE)),
            'closer_date'      => trim((string)$this->input->post('closer_date', TRUE)) ?: date('Y-m-d'),
        );

        if (isset($filearray['agreement_file'])) {
            $insert_data['agreement_file'] = $filearray['agreement_file'];
        }

        $edit_id = (int)$this->input->post('id');
        $this->db->trans_begin();
        $locked_opp = $this->db->query('SELECT id FROM oppounity WHERE id = ? FOR UPDATE', array($deal_id))->row_array();
        if (empty($locked_opp)) {
            $this->db->trans_rollback();
            show_error('Deal not found.', 404);
            return;
        }
        if ($edit_id > 0) {
            $existing_fc = $this->Common_model->getSingleRecordById('financial_closer', array('id' => $edit_id, 'seller_id' => $subscriber_id));
            if (empty($existing_fc)) {
                $this->db->trans_rollback();
                show_error('Financial closure record not found or access denied.', 403);
                return;
            }
            $result_id = $this->Common_model->updateRecords(
                'financial_closer',
                $insert_data,
                array('id' => $edit_id, 'seller_id' => $subscriber_id)
            );
        } else {
            $dup_fc = $this->Common_model->getSingleRecordById('financial_closer', array('deal_id' => $deal_id, 'buyer_id' => $buyer_id));
            if (!empty($dup_fc)) {
                $this->db->trans_rollback();
                show_error('Financial closure already exists for this deal and buyer.', 409);
                return;
            }
            $result_id = $this->Common_model->addRecords('financial_closer', $insert_data);
        }

        if ($result_id && $this->db->trans_status() !== FALSE) {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Financial closure saved successfully.');
            redirect(base_url('sellerpanel'));
            return;
        }
        $this->db->trans_rollback();
    }

    if (!empty($id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('financial_closer', array('id' => (int)$id, 'seller_id' => $subscriber_id));
        if (empty($data['tax_data'])) {
            show_error('Financial closure record not found or access denied.', 403);
            return;
        }
    }

    show_error('Method Not Allowed. Financial closure must be submitted via POST.', 405);
}








public function enquirydetail($id=""){
     
       $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
      $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    $insert_data['cat_id'] = $_POST["cat_id"];
    $insert_data['subcat_id'] = $_POST["subcat_id"];
     
			$insert_data['user_id'] = $subscriber_id;
       
       $insert_data['comment'] = $_POST["comment"];
						
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('enquiry_details',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('enquiry_details',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('enquiry_details', $whr);
	    
		}

            $this->load->view('businessdetail',$data);
}


public function appliedjob($id=""){
     
       $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
      $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    $insert_data['job_id'] = $_POST["job_id"];
   
			$insert_data['user_id'] = $subscriber_id;
						$insert_data['vendor_id'] = $_POST["vendor_id"];

			        $insert_data['created_date'] = date('Y-m-d');

			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('applied_job',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('applied_job',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			if ($result_id) {
    redirect('https://clikkonn.com/clikkonn_web/Welcome/jobdetails/' . $_POST['job_id']);
}


		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('applied_job', $whr);
	    
		}
            $this->load->view('jobdetails',$data);
}





 public function jobpostform(){
     
     
      $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
     if (isset($_FILES['']) && $_FILES['images']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('images'); 
            if ($upload_data) {
                $insert_data['images'] = $upload_data; 
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }    
        $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
     
     $insert_data['user_id'] = $subscriber_id;
            $insert_data['type'] = 'Post_Job';
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];

        $insert_data['title'] = $_POST["title"];
						$insert_data['position'] = $_POST["position"];
												$insert_data['industry_type'] = $_POST["industry_type"];

						$insert_data['jd'] = $_POST["jd"];
						$insert_data['key_responsbility'] = $_POST["key_responsbility"];
						$insert_data['summery'] = $_POST["summery"];
						$insert_data['salary_range'] = $_POST["salary_range"];
						
												$insert_data['other_benefits'] = $_POST["other_benefits"];

						$insert_data['employment_type'] = $_POST["employment_type"];

						$insert_data['education_level'] = $_POST["education_level"];
						$insert_data['experiance'] = $_POST["experiance"];
						$insert_data['gender'] = $_POST["gender"];
						$insert_data['location'] = $_POST["location"];
												$insert_data['state'] = $_POST["state"];
												
													$insert_data['special_remark'] = $_POST["special_remark"];

					
					$insert_data['company_name'] = $_POST["company_name"];
						$insert_data['company_address'] = $_POST["company_address"];
						
					$insert_data['company_type'] = $_POST["company_type"];
						$insert_data['company_size'] = $_POST["company_size"];
						
					
						$insert_data['email'] = $_POST["email"];
						$insert_data['contact_no'] = $_POST["contact_no"];
						
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('jobpost',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('jobpost',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('jobpost', $whr);
	    
		}


  $whr2 = array('category_name'=>2,'id'=>24);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC',$whr2);

 $whr3 = array('1'=>1);

$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'DESC',$whr3);


            $this->load->view('jobpostform',$data);
}

public function postcvform(){
     
     
      $data = array();
      
      $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
   if (isset($_POST) && !empty($_POST)) {


    if (isset($_FILES['images']) && $_FILES['images']['size'] > 0) {
        $upload_data = $this->uploadchannelfile('images'); 
        if ($upload_data) {
            $insert_data['images'] = $upload_data; // Store file name/path
        } else {
            $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
        }
    }
    
     if (isset($_FILES['images1']) && $_FILES['images1']['size'] > 0) {
        $upload_data = $this->uploadchannelfile('images1'); 
        if ($upload_data) {
            $insert_data['images1'] = $upload_data; // Store file name/path
        } else {
            $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
        }
    }
    
    
    
    
$insert_data['user_id'] = $subscriber_id;
    $insert_data['type'] = 'Post_CV';
    $insert_data['cat_id'] = $_POST["cat_id"];
    $insert_data['subcat_id'] = $_POST["subcat_id"];
  $insert_data['title'] = $_POST["title"];
						$insert_data['position'] = $_POST["position"];
												$insert_data['industry_type'] = $_POST["industry_type"];

						$insert_data['jd'] = $_POST["jd"];
						$insert_data['key_responsbility'] = $_POST["key_responsbility"];
						$insert_data['summery'] = $_POST["summery"];
						$insert_data['salary_range'] = $_POST["salary_range"];
												$insert_data['other_benefits'] = $_POST["other_benefits"];
						$insert_data['employment_type'] = $_POST["employment_type"];
						$insert_data['education_level'] = $_POST["education_level"];
						$insert_data['experiance'] = $_POST["experiance"];
						$insert_data['gender'] = $_POST["gender"];
						$insert_data['location'] = $_POST["location"];
												$insert_data['state'] = $_POST["state"];
													$insert_data['special_remark'] = $_POST["special_remark"];


    $insert_data['email'] = $_POST["email"];
    $insert_data['contact_no'] = $_POST["contact_no"];
    
        $insert_data['contact_person'] = $_POST["contact_person"];


    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $result_id = $this->Common_model->updateRecords('jobpost', $insert_data, array('id' => $_POST['id']));
    } else {
        $result_id = $this->Common_model->addRecords('jobpost', $insert_data);
    }

    if ($result_id) {
        redirect('https://clikkonn.com/clikkonn_web/');
    }
}

		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('jobpost', $whr);
	    
		}


  $whr2 = array('category_name'=>2,'id'=>25);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC',$whr2);

 $whr3 = array('1'=>1);

$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'DESC',$whr3);


            $this->load->view('postcvform',$data);
}

public function changepassword()
{
    $data = [];
    $reset_auth = $this->session->userdata('pwd_reset_auth');

    if (empty($reset_auth) || empty($reset_auth['email']) || empty($reset_auth['user_id']) || empty($reset_auth['expires']) || time() > (int)$reset_auth['expires']) {
        $this->session->unset_userdata(array('pwd_reset_auth', 'reset_email'));
        $this->session->set_flashdata('error_message', 'Password reset session expired. Please request a new OTP.');
        redirect(base_url('forgotpassword'));
        return;
    }

    if ($this->input->method() === 'post') {
        $password = (string)$this->input->post('password');
        $confirm  = (string)$this->input->post('c_password');

        if (strlen($password) < 8) {
            $this->session->set_flashdata('error_message', 'Password must be at least 8 characters long.');
            redirect(base_url('changepassword'));
            return;
        }

        if ($password !== $confirm) {
            $this->session->set_flashdata('error_message', 'Passwords do not match!');
            redirect(base_url('changepassword'));
            return;
        }

        $new_hash = password_hash($password, PASSWORD_DEFAULT);

        $this->db->trans_start();
        $this->Common_model->updateRecords(
            'customerlist',
            array('password' => $new_hash, 'c_password' => '', 'updated_at' => date('Y-m-d H:i:s')),
            array('id' => (int)$reset_auth['user_id'], 'email' => $reset_auth['email'])
        );
        if (!empty($reset_auth['otp_id'])) {
            $this->Common_model->updateRecords(
                'forgot_otp',
                array('status' => 1),
                array('id' => (int)$reset_auth['otp_id'])
            );
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() !== FALSE) {
            $this->session->unset_userdata(array('pwd_reset_auth', 'reset_email'));
            $this->session->set_flashdata('success', 'Password updated successfully! You can now log in.');
            $this->session->set_flashdata('success_message', 'Password updated successfully!');
            redirect(base_url('login'));
            return;
        } else {
            $this->session->set_flashdata('error_message', 'Failed to update password. Please try again.');
            redirect(base_url('changepassword'));
            return;
        }
    }

    $this->load->view('changepassword', $data);
}

private function _send_auth_email($to, $subject, $html_message)
{
    $helper = rtrim(FCPATH, '/\\') . '/site_email_helper.php';
    if (is_file($helper)) {
        require_once $helper;
        if (function_exists('acquimer_send_email')) {
            $res = acquimer_send_email($this, $to, $subject, $html_message);
            return !empty($res['ok']);
        }
    }

    $this->config->load('email', TRUE);
    $email_cfg = $this->config->item('email');
    if (!is_array($email_cfg)) {
        $email_cfg = array();
    }

    $from_email = !empty($email_cfg['from_email']) ? $email_cfg['from_email'] : 'vamsi@acquimer.com';
    $from_name  = !empty($email_cfg['from_name']) ? $email_cfg['from_name'] : 'AcquiMerge';

    $this->load->library('email');
    $this->email->clear(TRUE);
    $this->email->initialize($email_cfg);
    $this->email->from($from_email, $from_name);
    $this->email->to($to);
    $this->email->subject($subject);
    $this->email->message($html_message);

    $sent = @$this->email->send();
    if (!$sent) {
        log_message('error', 'AcquiMerge auth email failed for subject "' . $subject . '".');
        return FALSE;
    }
    return TRUE;
}

private function _build_signup_otp_email($full_name, $otp)
{
    $safe_name = htmlspecialchars((string)$full_name, ENT_QUOTES, 'UTF-8');
    $safe_otp  = htmlspecialchars((string)$otp, ENT_QUOTES, 'UTF-8');
    return '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#F4F6F9;font-family:Inter,Arial,sans-serif;">'
        . '<div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden;">'
        . '<div style="background:#071B30;padding:22px 28px;color:#FFFFFF;">'
        . '<h2 style="margin:0;font-size:20px;color:#D9A441;">AcquiMerge&reg;</h2>'
        . '<p style="margin:4px 0 0;font-size:13px;color:rgba(255,255,255,0.78);">Email Verification Code</p>'
        . '</div>'
        . '<div style="padding:28px;">'
        . '<p style="margin:0 0 14px;color:#1E293B;font-size:15px;">Dear ' . $safe_name . ',</p>'
        . '<p style="margin:0 0 18px;color:#475569;font-size:14px;line-height:1.6;">Use the 6-digit verification code below to confirm your email address and complete your AcquiMerge registration:</p>'
        . '<div style="text-align:center;margin:22px 0;padding:16px;background:#F8FAFC;border:1px dashed #CBD5E1;border-radius:10px;">'
        . '<span style="font-size:30px;font-weight:700;letter-spacing:8px;color:#071B30;">' . $safe_otp . '</span>'
        . '</div>'
        . '<p style="margin:0 0 10px;color:#475569;font-size:13.5px;">This code is valid for <strong>5 minutes</strong>. For your security, do not share it with anyone.</p>'
        . '<p style="margin:0;color:#64748B;font-size:12.5px;">After verifying your email, your account will be reviewed by our administration team before activation.</p>'
        . '</div>'
        . '<div style="background:#F8FAFC;padding:14px 28px;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;">&copy; ' . date('Y') . ' AcquiMerge&reg;. All rights reserved.</div>'
        . '</div></body></html>';
}

private function _verify_and_migrate_password($user, $plain_password)
{
    $stored = isset($user['password']) ? (string)$user['password'] : '';
    if ($stored === '' || $plain_password === '') {
        return FALSE;
    }

    // 1. Modern password_hash() verification
    if (password_verify($plain_password, $stored)) {
        if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            $this->Common_model->updateRecords(
                'customerlist',
                array('password' => password_hash($plain_password, PASSWORD_DEFAULT)),
                array('id' => (int)$user['id'])
            );
        }
        return TRUE;
    }

    // 2. Backward-compatible legacy MD5 verification & transparent migration
    if (preg_match('/^[a-f0-9]{32}$/i', $stored) && hash_equals(strtolower($stored), md5($plain_password))) {
        $new_hash = password_hash($plain_password, PASSWORD_DEFAULT);
        $this->Common_model->updateRecords(
            'customerlist',
            array('password' => $new_hash),
            array('id' => (int)$user['id'])
        );
        return TRUE;
    }

    return FALSE;
}

public function verifyotp()
{
    $email = (string)$this->session->userdata('verify_email');
    if ($email === '') {
        $this->session->set_flashdata('error', 'Session expired. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    $temp_user = $this->db->where('email', $email)
                          ->order_by('id', 'DESC')
                          ->limit(1)
                          ->get('temp_customer_signup')
                          ->row_array();

    if (empty($temp_user)) {
        $this->session->set_flashdata('error', 'No pending registration found for this email. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    $now = time();
    $expires_ts = !empty($temp_user['expires_at'])
        ? strtotime($temp_user['expires_at'])
        : (strtotime($temp_user['created_at']) + 300);
    $last_sent_ts = !empty($temp_user['last_sent_at'])
        ? strtotime($temp_user['last_sent_at'])
        : strtotime($temp_user['created_at']);

    $remaining_seconds = max(0, (int)($expires_ts - $now));
    $cooldown_seconds  = max(0, (int)(60 - ($now - $last_sent_ts)));
    $attempts          = (int)($temp_user['attempts'] ?? 0);

    $oauth_pending = $this->session->userdata('oauth_signup_pending');
    $data = array(
        'verify_email'      => $email,
        'remaining_seconds' => $remaining_seconds,
        'cooldown_seconds'  => $cooldown_seconds,
        'attempts_left'     => max(0, 5 - $attempts),
        'can_change_email'  => empty($oauth_pending),
    );

    if ($this->input->method() === 'post') {
        $otp = trim((string)$this->input->post('otp', TRUE));

        if ($attempts >= 5) {
            $this->session->set_flashdata('error', 'Maximum OTP verification attempts (5) exceeded. Please request a new OTP.');
            redirect(base_url('verifyotp'));
            return;
        }

        if ($remaining_seconds <= 0) {
            $this->session->set_flashdata('error', 'Your OTP has expired (5 minutes). Please click Resend OTP to get a new code.');
            redirect(base_url('verifyotp'));
            return;
        }

        if (!preg_match('/^[0-9]{6}$/', $otp)) {
            $this->db->where('id', (int)$temp_user['id'])->update('temp_customer_signup', array('attempts' => $attempts + 1));
            $this->session->set_flashdata('error', 'Please enter a valid 6-digit OTP.');
            redirect(base_url('verifyotp'));
            return;
        }

        $otp_valid = false;
        if (!empty($temp_user['otp_hash'])) {
            $otp_valid = password_verify($otp, (string)$temp_user['otp_hash']);
        } elseif (!empty($temp_user['otp'])) {
            $otp_valid = hash_equals((string)$temp_user['otp'], $otp);
        }

        if (!$otp_valid) {
            $new_attempts = $attempts + 1;
            $this->db->where('id', (int)$temp_user['id'])->update('temp_customer_signup', array('attempts' => $new_attempts));
            $left = max(0, 5 - $new_attempts);
            $this->session->set_flashdata('error', 'Invalid OTP. ' . ($left > 0 ? "{$left} attempt(s) remaining." : 'Maximum attempts reached — please request a new OTP.'));
            redirect(base_url('verifyotp'));
            return;
        }

        // Check for existing account in customerlist inside transaction
        $this->db->trans_start();
        $dup_email = $this->db->where('LOWER(TRIM(email)) =', strtolower(trim((string)$temp_user['email'])))
                              ->order_by('status', 'DESC')
                              ->order_by('verify_otp', 'DESC')
                              ->order_by('id', 'DESC')
                              ->limit(1)
                              ->get('customerlist')
                              ->row_array();
        if (!empty($dup_email)) {
            if ((int)$dup_email['verify_otp'] === 0) {
                // Existing account had unverified OTP: persist verify_otp = 1 without altering role or admin approval status
                $this->db->where('id', (int)$dup_email['id'])->update('customerlist', array(
                    'verify_otp' => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ));
                $this->Common_model->deleteRecords('temp_customer_signup', array('email' => $email));
                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->session->set_flashdata('error', 'Unable to update verification status right now. Please try again.');
                    redirect(base_url('verifyotp'));
                    return;
                }

                $this->session->unset_userdata(array('verify_email', 'signup_otp_attempts', 'oauth_signup_pending', 'oauth_signup_profile'));
                if ((int)$dup_email['status'] === 1 && in_array(strtolower(trim((string)$dup_email['type'])), array('buyer', 'seller'), true)) {
                    $this->session->sess_regenerate(TRUE);
                    $dup_email['verify_otp'] = 1;
                    unset($dup_email['password'], $dup_email['c_password']);
                    $this->session->set_userdata(USER_SESSION, $dup_email);
                    $target = (strtolower(trim((string)$dup_email['type'])) === 'buyer') ? 'buyerpanel' : 'sellerpanel';
                    redirect(base_url($target));
                    return;
                }

                $this->session->set_flashdata('success_notice', "Your email has been verified successfully!\nYour account is now pending admin approval for activation.");
                redirect(base_url('login'));
                return;
            }

            $this->db->trans_complete();
            $this->session->unset_userdata(array('verify_email', 'signup_otp_attempts'));
            $this->session->set_flashdata('error', 'This account is already registered. Please log in.');
            redirect(base_url('login'));
            return;
        }

        $dup_uid = $this->db->where('user_id', $temp_user['user_id'])
                            ->limit(1)
                            ->get('customerlist')
                            ->row_array();
        if (!empty($dup_uid)) {
            $this->db->trans_complete();
            $this->session->unset_userdata(array('verify_email', 'signup_otp_attempts'));
            $this->session->set_flashdata('error', 'This User ID is already registered. Please log in or choose another User ID.');
            redirect(base_url('login'));
            return;
        }

        $safe_type = strtolower(trim((string)$temp_user['type']));
        if (!in_array($safe_type, array('seller', 'buyer'), true)) {
            $this->db->trans_complete();
            $this->session->set_flashdata('error', 'Invalid account type on registration. Please sign up again.');
            redirect(base_url('signup'));
            return;
        }

        $insert_data = [
            'full_name'  => $temp_user['full_name'],
            'email'      => $temp_user['email'],
            'user_id'    => $temp_user['user_id'],
            'mobile_no'  => $temp_user['mobile_no'],
            'password'   => $temp_user['password'],
            'type'       => $safe_type,
            'verify_otp' => 1,
            'status'     => 0, // Requires admin approval (OTP verification != Admin approval)
            'created_at' => $temp_user['created_at'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $new_customer_id = $this->Common_model->addRecords('customerlist', $insert_data);
        $oauth_pending = $this->session->userdata('oauth_signup_pending');
        if ($new_customer_id && !empty($oauth_pending) && isset($oauth_pending['email']) && $oauth_pending['email'] === $temp_user['email']) {
            $this->load->model('Customer_oauth_model');
            $this->Customer_oauth_model->link_provider(
                (int)$new_customer_id,
                $oauth_pending['provider'],
                $oauth_pending['provider_user_id'],
                $oauth_pending['email'],
                !empty($oauth_pending['email_verified']) ? 1 : 0
            );
        }
        $this->Common_model->deleteRecords('temp_customer_signup', array('email' => $email));
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE || empty($new_customer_id)) {
            $this->session->set_flashdata('error', 'Unable to complete verification right now. Please try again.');
            redirect(base_url('verifyotp'));
            return;
        }

        // Send Admin approval notification ONLY after DB transaction commits cleanly.
        // Email delivery failures are logged and never roll back user registration.
        try {
            $helper = rtrim(FCPATH, '/\\') . '/site_email_helper.php';
            if (is_file($helper)) {
                require_once $helper;
                if (function_exists('acquimer_send_admin_approval_notification')) {
                    $notify_user = array(
                        'id'         => (int)$new_customer_id,
                        'full_name'  => $insert_data['full_name'],
                        'email'      => $insert_data['email'],
                        'mobile_no'  => $insert_data['mobile_no'],
                        'type'       => $insert_data['type'],
                        'created_at' => $insert_data['created_at'],
                    );
                    $review_url = rtrim(base_url(), '/') . '/acquimer_admin/alluserlist';
                    acquimer_send_admin_approval_notification($this, $notify_user, $review_url);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Admin approval notification exception after OTP verify: ' . $e->getMessage());
        }

        $this->session->unset_userdata(array('verify_email', 'signup_otp_attempts', 'oauth_signup_pending', 'oauth_signup_profile'));
        $this->session->set_flashdata('success_notice', "Your email has been verified successfully!\nYour account is now pending admin approval for activation.");
        redirect(base_url('login'));
        return;
    }

    $this->load->view('verifyotp', $data);
}

public function resend_signup_otp()
{
    if ($this->input->method() !== 'post') {
        redirect(base_url('verifyotp'));
        return;
    }

    $email = (string)$this->session->userdata('verify_email');
    if ($email === '') {
        $this->session->set_flashdata('error', 'Session expired. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    $temp_user = $this->db->where('email', $email)
                          ->order_by('id', 'DESC')
                          ->limit(1)
                          ->get('temp_customer_signup')
                          ->row_array();

    if (empty($temp_user)) {
        $this->session->set_flashdata('error', 'No pending registration found. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    $now = time();
    $last_sent_ts = !empty($temp_user['last_sent_at'])
        ? strtotime($temp_user['last_sent_at'])
        : strtotime($temp_user['created_at']);
    $elapsed = $now - $last_sent_ts;
    if ($elapsed < 60) {
        $wait = 60 - $elapsed;
        $this->session->set_flashdata('error', "Please wait {$wait} second(s) before requesting a new OTP.");
        redirect(base_url('verifyotp'));
        return;
    }

    $otp = (string)random_int(100000, 999999);
    $now_dt = date('Y-m-d H:i:s', $now);
    $exp_dt = date('Y-m-d H:i:s', $now + 300);

    $this->db->where('id', (int)$temp_user['id'])->update('temp_customer_signup', array(
        'otp'          => '',
        'otp_hash'     => password_hash($otp, PASSWORD_DEFAULT),
        'expires_at'   => $exp_dt,
        'attempts'     => 0,
        'last_sent_at' => $now_dt,
    ));

    $sent = $this->_send_auth_email(
        $email,
        'AcquiMerge — New Verification OTP',
        $this->_build_signup_otp_email($temp_user['full_name'], $otp)
    );

    if ($sent) {
        $this->session->set_flashdata('otp_info', 'A new 6-digit verification code has been sent to ' . $email . '.');
    } else {
        $this->session->set_flashdata('error', 'We could not send the OTP email right now. Please verify SMTP settings or try again.');
    }

    redirect(base_url('verifyotp'));
}

public function change_signup_email()
{
    if ($this->input->method() !== 'post') {
        redirect(base_url('verifyotp'));
        return;
    }

    $old_email = (string)$this->session->userdata('verify_email');
    if ($old_email === '') {
        $this->session->set_flashdata('error', 'Session expired. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    if (!empty($this->session->userdata('oauth_signup_pending'))) {
        $this->session->set_flashdata('error', 'Email cannot be changed for social sign-up.');
        redirect(base_url('verifyotp'));
        return;
    }

    $new_email = strtolower(trim((string)$this->input->post('new_email', TRUE)));
    if ($new_email === '' || !filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $this->session->set_flashdata('error', 'Please enter a valid email address.');
        redirect(base_url('verifyotp'));
        return;
    }

    if ($this->Common_model->getSingleRecordById('customerlist', array('email' => $new_email))) {
        $this->session->set_flashdata('error', 'An account with this email address already exists.');
        redirect(base_url('verifyotp'));
        return;
    }

    $temp_user = $this->db->where('email', $old_email)
                          ->order_by('id', 'DESC')
                          ->limit(1)
                          ->get('temp_customer_signup')
                          ->row_array();

    if (empty($temp_user)) {
        $this->session->set_flashdata('error', 'No pending registration found. Please sign up again.');
        redirect(base_url('signup'));
        return;
    }

    $otp = (string)random_int(100000, 999999);
    $now = time();
    $now_dt = date('Y-m-d H:i:s', $now);
    $exp_dt = date('Y-m-d H:i:s', $now + 300);

    $this->db->where('id', (int)$temp_user['id'])->update('temp_customer_signup', array(
        'email'        => $new_email,
        'otp'          => '',
        'otp_hash'     => password_hash($otp, PASSWORD_DEFAULT),
        'expires_at'   => $exp_dt,
        'attempts'     => 0,
        'last_sent_at' => $now_dt,
    ));

    $this->session->set_userdata('verify_email', $new_email);

    $sent = $this->_send_auth_email(
        $new_email,
        'AcquiMerge — Email Verification OTP',
        $this->_build_signup_otp_email($temp_user['full_name'], $otp)
    );

    if ($sent) {
        $this->session->set_flashdata('otp_info', 'Email updated and a new verification code was sent to ' . $new_email . '.');
    } else {
        $this->session->set_flashdata('error', 'Email updated, but we could not send the OTP email right now.');
    }

    redirect(base_url('verifyotp'));
}


private function _is_rate_limited($bucket, $key, $max_attempts = 5, $window_seconds = 900)
{
    $safe_key = md5($bucket . '|' . (string)$key);
    $file = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'am_rl_' . $safe_key . '.json';
    $now = time();
    $hits = array();
    if (@is_file($file)) {
        $raw = @file_get_contents($file);
        $dec = json_decode((string)$raw, true);
        if (is_array($dec)) {
            foreach ($dec as $ts) {
                if ((int)$ts > ($now - $window_seconds)) {
                    $hits[] = (int)$ts;
                }
            }
        }
    }
    if (count($hits) >= $max_attempts) {
        return true;
    }
    $hits[] = $now;
    @file_put_contents($file, json_encode($hits));
    return false;
}

public function signup()
{
    $data = [];
    $oauth_profile = $this->session->userdata('oauth_signup_profile');
    if (!empty($oauth_profile)) {
        $data['oauth_profile'] = $oauth_profile;
    }

    if ($this->input->method() === 'post') {
        // Honeypot check: bots fill hidden fields
        if (trim((string)$this->input->post('website_url', FALSE)) !== '') {
            log_message('warning', 'Blocked signup bot via honeypot from IP ' . $this->input->ip_address());
            $this->output->set_status_header(400);
            $data['error'] = 'Invalid registration request.';
            $this->load->view('signup', $data);
            return;
        }

        // Per-IP rate limit (max 5 signup attempts per 15 minutes)
        if ($this->_is_rate_limited('signup_ip', $this->input->ip_address(), 5, 900)) {
            log_message('warning', 'Rate-limited signup from IP ' . $this->input->ip_address());
            $this->output->set_status_header(429);
            $data['error'] = 'Too many registration attempts. Please wait 15 minutes and try again.';
            $this->load->view('signup', $data);
            return;
        }

        $raw_full_name = (string)$this->input->post('full_name', FALSE);
        $full_name     = trim((string)$this->input->post('full_name', TRUE));
        $email         = strtolower(trim((string)$this->input->post('email', TRUE)));
        // Never trust browser-submitted email when OAuth profile is in server-side session
        if (!empty($oauth_profile) && !empty($oauth_profile['email'])) {
            $email = strtolower(trim((string)$oauth_profile['email']));
            if ($full_name === '' && !empty($oauth_profile['full_name'])) {
                $full_name = trim((string)$oauth_profile['full_name']);
                $raw_full_name = $full_name;
            }
        }
        $password   = (string)$this->input->post('password');
        $c_password = (string)$this->input->post('c_password');
        $user_id    = trim((string)$this->input->post('user_id', TRUE));
        $mobile_no  = trim((string)$this->input->post('mobile_no', TRUE));
        $type       = strtolower(trim((string)$this->input->post('type', TRUE)));

        if ($full_name === '' || $email === '' || $user_id === '' || $password === '' || $type === '') {
            $data['error'] = 'All required fields must be filled out.';
        } elseif (preg_match('/[<>]|xss=removed|https?:\/\//i', $raw_full_name) || strip_tags($raw_full_name) !== $raw_full_name || !preg_match("/^[a-zA-Z\s.\-']{2,80}$/", $full_name)) {
            log_message('warning', 'Blocked invalid/spam full_name on signup from IP ' . $this->input->ip_address());
            $data['error'] = 'Full Name must contain only letters and spaces (2–80 characters).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $data['error'] = 'Please enter a valid email address.';
        } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,40}$/', $user_id)) {
            $data['error'] = 'User ID must be 3–40 characters (letters, numbers, dot, underscore, hyphen).';
        } elseif (!in_array($type, array('seller', 'buyer'), true)) {
            $data['error'] = 'Please select a valid account type (Seller or Buyer).';
        } elseif (strlen($password) < 8) {
            $data['error'] = 'Password must be at least 8 characters long.';
        } elseif ($password !== $c_password) {
            $data['error'] = 'Passwords do not match!';
        } elseif ($this->Common_model->getSingleRecordById('customerlist', array('email' => $email))) {
            $data['error'] = 'An account with this email address already exists!';
        } elseif ($this->Common_model->getSingleRecordById('customerlist', array('user_id' => $user_id))) {
            $data['error'] = 'User ID already exists!';
        } else {
            $otp = (string)random_int(100000, 999999);
            $otp_hash = password_hash($otp, PASSWORD_DEFAULT);
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $now_dt = date('Y-m-d H:i:s');
            $exp_dt = date('Y-m-d H:i:s', time() + 300);

            $insert_data = [
                'full_name'    => $full_name,
                'email'        => $email,
                'user_id'      => $user_id,
                'mobile_no'    => $mobile_no,
                'password'     => $hashed_pw,
                'type'         => $type,
                'otp'          => '',
                'otp_hash'     => $otp_hash,
                'expires_at'   => $exp_dt,
                'attempts'     => 0,
                'last_sent_at' => $now_dt,
                'created_at'   => $now_dt,
            ];

            // Invalidate any prior unverified temp record for this email
            $this->Common_model->deleteRecords('temp_customer_signup', array('email' => $email));
            $result_id = $this->Common_model->addRecords('temp_customer_signup', $insert_data);

            if ($result_id) {
                $subject = 'AcquiMerge — Email Verification OTP';
                $message = $this->_build_signup_otp_email($full_name, $otp);

                $sent = $this->_send_auth_email($email, $subject, $message);

                $this->session->set_userdata('verify_email', $email);
                $this->session->set_userdata('signup_otp_attempts', 0);
                if (!empty($oauth_profile) && !empty($oauth_profile['provider']) && !empty($oauth_profile['provider_user_id'])) {
                    $this->session->set_userdata('oauth_signup_pending', array(
                        'provider'         => $oauth_profile['provider'],
                        'provider_user_id' => $oauth_profile['provider_user_id'],
                        'email'            => $email,
                        'email_verified'   => !empty($oauth_profile['email_verified']),
                    ));
                }

                if (!$sent) {
                    $this->session->set_flashdata('error', 'Your registration was saved, but we could not send the OTP email right now. Please contact support or verify SMTP settings.');
                }

                redirect(base_url('verifyotp'));
                return;
            } else {
                $data['error'] = 'Failed to create registration request. Please try again.';
            }
        }
    }

    $this->load->view('signup', $data);
}


public function login() {
    $data = [];

    if (!empty($_POST)) {
        $identifier = trim((string)$this->input->post('user_id', TRUE));
        $plain_pw   = trim((string)$this->input->post('password'));

        if ($identifier === '' || $plain_pw === '') {
            $this->session->set_flashdata('error', 'Please enter your email or User ID and password.');
            redirect(base_url('login'));
            return;
        }

        // Support login with either email OR existing user_id.
        // Prefer verified & active accounts deterministically if legacy duplicate emails exist.
        $ident_lower = strtolower($identifier);
        $user = $this->db->group_start()
                         ->where('LOWER(TRIM(email)) =', $ident_lower)
                         ->or_where('user_id', $identifier)
                         ->group_end()
                         ->order_by('status', 'DESC')
                         ->order_by('verify_otp', 'DESC')
                         ->order_by('id', 'DESC')
                         ->limit(1)
                         ->get('customerlist')
                         ->row_array();

        if (empty($user)) {
            $this->session->set_flashdata('error', 'Invalid credentials. Account not found.');
            redirect(base_url('login'));
            return;
        }

        if ((int)$user['verify_otp'] !== 1) {
            $this->session->set_flashdata('error', 'Your email/OTP is not verified. Please complete verification.');
            redirect(base_url('login'));
            return;
        }

        if ((int)$user['status'] !== 1) {
            $this->session->set_flashdata('error', 'Your account is inactive and awaiting administrator approval.');
            redirect(base_url('login'));
            return;
        }

        $user_type = strtolower(trim((string)($user['type'] ?? '')));
        if (!in_array($user_type, array('seller', 'buyer'), true)) {
            $this->session->set_flashdata('error', 'Your account role is incomplete and requires administrator review before login.');
            redirect(base_url('login'));
            return;
        }

        if (!$this->_verify_and_migrate_password($user, $plain_pw)) {
            $this->session->set_flashdata('error', 'Incorrect password.');
            redirect(base_url('login'));
            return;
        }

        // Regenerate session ID to prevent session fixation
        $this->session->sess_regenerate(TRUE);
        unset($user['password'], $user['c_password']);
        $this->session->set_userdata(USER_SESSION, $user);
        $this->session->set_flashdata('success', 'Login successful! Redirecting...');
        $dashboard = ($user_type === 'buyer') ? 'buyerpanel' : 'sellerpanel';
        redirect(base_url($dashboard));
        return;
    }

    $this->load->view('login', $data);
}

public function createdocument()
{
    $userdata = $this->_require_customer_role(array('buyer', 'seller'));
    $subscriber_id = (int)$userdata['id'];

    $data = [];
    $exists = $this->Common_model->getSingleRecordById('customerlist', ['id' => $subscriber_id]);
    if (empty($exists)) {
        show_error('Account not found.', 403);
        return;
    }

    if ($this->input->method() === 'post') {
        $insert_data = [];
        $filearray = [];
        $upload_error = '';

        $allowed_fields = array('cim', 'financial_doc', 'nda_doc');
        foreach ($allowed_fields as $key) {
            if (!isset($_FILES[$key]) || (int)($_FILES[$key]['size'] ?? 0) <= 0) {
                continue;
            }
            $filearraydata = $this->uploadchannelfile($key);
            if (is_string($filearraydata) && $filearraydata !== '') {
                $filearray[$key] = $filearraydata;
            } elseif (is_array($filearraydata) && isset($filearraydata['error'])) {
                $upload_error = $filearraydata['error'];
                break;
            } else {
                $upload_error = 'Document upload failed. Please check file type and size.';
                break;
            }
        }

        if ($upload_error !== '') {
            $this->session->set_flashdata('error_fileupload', $upload_error);
            $target = (strtolower(trim((string)($userdata['type'] ?? ''))) === 'buyer') ? 'buyerpanel' : 'sellerpanel';
            redirect(base_url($target));
            return;
        }

        foreach ($allowed_fields as $key) {
            if (isset($filearray[$key])) {
                $insert_data[$key] = $filearray[$key];
            }
        }

        if ($this->input->post('cloud_integrade') !== NULL && $this->input->post('cloud_integrade') !== '') {
            $insert_data['cloud_integrade'] = trim((string)$this->input->post('cloud_integrade', TRUE));
        }

        if (!empty($insert_data)) {
            $this->Common_model->updateRecords('customerlist', $insert_data, ['id' => $subscriber_id]);
            $this->session->set_flashdata('success', 'Documents uploaded successfully.');
        } else {
            $this->session->set_flashdata('error_fileupload', 'No valid documents were uploaded.');
        }

        $target = (strtolower(trim((string)($userdata['type'] ?? ''))) === 'buyer') ? 'buyerpanel' : 'sellerpanel';
        redirect(base_url($target));
        return;
    }

    show_error('Method Not Allowed. Documents must be submitted via POST.', 405);
}




public function aboutus($id=""){
    
    $whr1 = array('1'=>'1');
$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);



	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);

       $whr1 = array('id'=>$id);

	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr1);  

            $this->load->view('aboutus',$data);
}

public function faq(){
    
    $whr1 = array('1'=>'1');
$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);

       $whr1 = array('1'=>'1');

	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('frard_desclaimer', 'id', 'ASC',$whr1);  

            $this->load->view('faq',$data);
}



public function file($doc_type = '', $record_id = 0, $field_or_idx = '')
{
    $userdata = $this->_require_customer_role(array('buyer', 'seller'));
    $uid = (int)$userdata['id'];
    $doc_type = strtolower(trim((string)$doc_type));
    $id = (int)$record_id;
    $arg = trim((string)$field_or_idx);

    if ($id <= 0 || $doc_type === '') {
        show_404();
        return;
    }

    $filename = '';
    $is_owner = false;

    if ($doc_type === 'agreement') {
        $allowed = array('document', 'buyer_assign', 'seller_assign');
        $field = in_array($arg, $allowed, true) ? $arg : 'document';
        $row = $this->Common_model->getSingleRecordById('assign_ageeement', array('id' => $id));
        if (empty($row)) { show_404(); return; }
        $is_owner = ((int)$row['buyer_id'] === $uid || (int)$row['seller_id'] === $uid);
        $filename = (string)($row[$field] ?? '');
    } elseif ($doc_type === 'financial') {
        $row = $this->Common_model->getSingleRecordById('financial_closer', array('id' => $id));
        if (empty($row)) { show_404(); return; }
        $is_owner = ((int)$row['buyer_id'] === $uid || (int)$row['seller_id'] === $uid);
        $filename = (string)($row['agreement_file'] ?? '');
    } elseif ($doc_type === 'asset') {
        $row = $this->Common_model->getSingleRecordById('assets_closer', array('id' => $id));
        if (empty($row)) { show_404(); return; }
        $is_owner = ((int)$row['buyer_id'] === $uid || (int)$row['seller_id'] === $uid);
        $files = !empty($row['closer_file']) ? json_decode($row['closer_file'], true) : array();
        $idx = is_numeric($arg) ? (int)$arg : 0;
        $filename = (is_array($files) && isset($files[$idx]) && is_string($files[$idx])) ? $files[$idx] : '';
    } elseif ($doc_type === 'payment') {
        $row = $this->Common_model->getSingleRecordById('deal_payment', array('id' => $id));
        if (empty($row)) { show_404(); return; }
        $is_owner = ((int)$row['buyer_id'] === $uid || (int)$row['seller_id'] === $uid);
        $files = !empty($row['payment_proof']) ? json_decode($row['payment_proof'], true) : array();
        $idx = is_numeric($arg) ? (int)$arg : 0;
        $filename = (is_array($files) && isset($files[$idx]) && is_string($files[$idx])) ? $files[$idx] : '';
    } elseif ($doc_type === 'proposal') {
        $row = $this->Common_model->getSingleRecordById('oppounity', array('id' => $id));
        if (empty($row)) { show_404(); return; }
        $is_owner = ((int)$row['user_id'] === $uid);
        if (!$is_owner) {
            $acc = $this->Common_model->getSingleRecordById('deals_interest', array('deal_id' => $id, 'user_id' => $uid, 'accept_status' => 1));
            $ag  = $this->Common_model->getSingleRecordById('assign_ageeement', array('deal_id' => $id, 'buyer_id' => $uid));
            $is_owner = !empty($acc) || !empty($ag);
        }
        $files = !empty($row['perposal_doc']) ? json_decode($row['perposal_doc'], true) : array();
        $idx = is_numeric($arg) ? (int)$arg : 0;
        $filename = (is_array($files) && isset($files[$idx]) && is_string($files[$idx])) ? $files[$idx] : '';
    } else {
        show_404();
        return;
    }

    if (!$is_owner) {
        show_error('You are not authorized to access this document.', 403);
        return;
    }

    $safe = basename(trim($filename));
    if ($safe === '' || $safe === '.' || $safe === '..' || preg_match('/\.(php[0-9]?|phtml|phar|sh|exe|pl|py|cgi)$/i', $safe)) {
        show_404();
        return;
    }

    $baseDir = realpath(FCPATH . 'upload' . DIRECTORY_SEPARATOR . 'channels');
    if ($baseDir === FALSE) {
        show_404();
        return;
    }
    $path = realpath($baseDir . DIRECTORY_SEPARATOR . $safe);
    if ($path === FALSE || strpos($path, $baseDir . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
        show_404();
        return;
    }

    $ext = strtolower(pathinfo($safe, PATHINFO_EXTENSION));
    $mime = ($ext === 'pdf') ? 'application/pdf' : (function_exists('mime_content_type') ? (string)@mime_content_type($path) : 'application/octet-stream');
    $disp = ($this->input->get('download') === '1') ? 'attachment' : 'inline';

    header('Content-Type: ' . ($mime ?: 'application/octet-stream'));
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: ' . $disp . '; filename="' . str_replace('"', '', $safe) . '"');
    header('Content-Length: ' . filesize($path));
    readfile($path);
    exit;
}

public function download_docs($id)
{
    $userdata = $this->_require_customer_role(array('buyer', 'seller'));
    $viewer_id = (int)$userdata['id'];
    $viewer_type = strtolower(trim((string)($userdata['type'] ?? '')));

    $opp_id = (int)$id;
    if ($opp_id <= 0) {
        show_404();
        return;
    }

    $opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id));
    if (empty($opp)) {
        show_404();
        return;
    }

    // Authorization: owning seller OR buyer with accepted bid / agreement on this proposal
    $is_authorized = ($viewer_type === 'seller' && (int)$opp['user_id'] === $viewer_id);
    if (!$is_authorized && $viewer_type === 'buyer') {
        $accepted_bid = $this->Common_model->getSingleRecordById('deals_interest', array(
            'deal_id'       => $opp_id,
            'user_id'       => $viewer_id,
            'accept_status' => 1,
        ));
        $agreement = $this->Common_model->getSingleRecordById('assign_ageeement', array(
            'deal_id'  => $opp_id,
            'buyer_id' => $viewer_id,
        ));
        $is_authorized = !empty($accepted_bid) || !empty($agreement);
    }
    if (!$is_authorized) {
        show_error('You are not authorized to download documents for this proposal.', 403);
        return;
    }

    if (empty($opp['perposal_doc'])) {
        show_404();
        return;
    }

    $files = json_decode($opp['perposal_doc'], true);
    if (!is_array($files) || empty($files)) {
        show_404();
        return;
    }

    $baseDir = realpath(FCPATH . 'upload' . DIRECTORY_SEPARATOR . 'channels');
    if ($baseDir === FALSE) {
        show_404();
        return;
    }

    $this->load->library('zip');
    $added = 0;
    foreach ($files as $file) {
        if (!is_string($file)) {
            continue;
        }
        $safe = basename(trim($file));
        if ($safe === '' || $safe === '.' || $safe === '..' || preg_match('/\.(php[0-9]?|phtml|phar|sh|exe)$/i', $safe)) {
            continue;
        }
        $path = realpath($baseDir . DIRECTORY_SEPARATOR . $safe);
        if ($path !== FALSE && strpos($path, $baseDir . DIRECTORY_SEPARATOR) === 0 && is_file($path)) {
            $this->zip->read_file($path, FALSE);
            $added++;
        }
    }

    if ($added === 0) {
        show_404();
        return;
    }

    $this->zip->download('proposal-documents-' . $opp_id . '.zip');
}





public function viewlisting($id=""){
    $whr1 = array('1'=>'1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);

    $opp_id = (int)$id;
    $opp = $opp_id > 0 ? $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id)) : array();
    if (empty($opp)) {
        show_404();
        return;
    }

    $userdata = $this->session->userdata(USER_SESSION);
    $viewer_id = !empty($userdata['id']) ? (int)$userdata['id'] : 0;
    $is_owner = ($viewer_id > 0 && (int)$opp['user_id'] === $viewer_id);
    $is_published = ((int)($opp['payment'] ?? 0) === 1 && in_array((string)($opp['status'] ?? ''), array('1', '4'), true));

    if (!$is_published && !$is_owner) {
        show_404();
        return;
    }

    $data['taxlist12'] = array($opp);
    $category_id = $opp['oppounity_category'];

    $this->db->where('oppounity_category', $category_id);
    $this->db->where('id !=', $opp_id);
    $this->db->where('payment', 1);
    $this->db->where_in('status', [1, 4]);
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('oppounity');
    $data['related_deals'] = $query->result_array();

    $this->load->view('viewlisting',$data);
}

public function listingpage($id=""){
    
	
$whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	

	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
	
	
	$cat_id = (int)$id;
	$data['active_category'] = $cat_id > 0 ? $this->Common_model->getSingleRecordById('category', array('id' => $cat_id)) : array();
	$data['selected_category_ids'] = $cat_id > 0 ? array($cat_id) : array();
	$data['available_subcategories'] = $this->_get_subcategories_with_counts($data['selected_category_ids']);
	$data['all_subcategories'] = $this->_get_subcategories_with_counts(array());
	$data['subcategories'] = $data['available_subcategories'];

	// Support both single ?subcategory=59 and multiple ?subcategories[]=59&subcategories[]=60
	$raw_sub_list = array();
	$raw_sub_arr = $this->input->get('subcategories');
	$single_sub = $this->input->get('subcategory');
	if (!empty($raw_sub_arr)) {
		$raw_sub_list = is_array($raw_sub_arr) ? $raw_sub_arr : explode(',', (string)$raw_sub_arr);
	} elseif ($single_sub !== null && trim((string)$single_sub) !== '') {
		$raw_sub_list = explode(',', (string)$single_sub);
	}

	$valid_sub_ids = array_map(function ($s) { return (int)$s['id']; }, $data['available_subcategories']);
	$selected_sub_ids = array();
	foreach ($raw_sub_list as $rs) {
		$rs = trim((string)$rs);
		if ($rs === '' || !ctype_digit($rs)) continue;
		$sid = (int)$rs;
		if ($sid > 0 && in_array($sid, $valid_sub_ids, true)) {
			$selected_sub_ids[$sid] = $sid;
		}
	}
	$selected_sub_ids = array_values($selected_sub_ids);
	$data['selected_subcategory_ids'] = $selected_sub_ids;
	$data['selected_subcategory_id'] = count($selected_sub_ids) === 1 ? $selected_sub_ids[0] : 0;

	$sort = trim((string)$this->input->get('sort'));
	if (!in_array($sort, array('newest', 'oldest', 'price_asc', 'price_desc'), true)) {
		$sort = 'newest';
	}
	$data['sort_by'] = $sort;

	$raw_tags_param = $this->input->get('tags');
	if (empty($raw_tags_param)) {
		$raw_tags_param = $this->input->get('tag');
	}
	$resolved_tags = $this->Tag_model->resolve_filter_tags($raw_tags_param);
	$data['available_filter_tags'] = $this->Tag_model->get_active_tags_with_counts();
	$data['selected_tag_ids'] = $resolved_tags['ids'];
	$data['selected_tag_slugs'] = $resolved_tags['slugs'];

	$search_term = trim((string)$this->input->get('search'));
	$data['search'] = $search_term;

	if ($cat_id > 0) {
		$this->db->where('category', $cat_id);
	}
	if (!empty($selected_sub_ids)) {
		$this->db->where_in('subcategory_id', $selected_sub_ids);
	}
	if (!empty($resolved_tags['ids'])) {
		$tag_id_list = implode(',', array_map('intval', $resolved_tags['ids']));
		$this->db->where("EXISTS (SELECT 1 FROM `proposal_tags` pt WHERE pt.proposal_id = `oppounity`.`id` AND pt.tag_id IN ({$tag_id_list}))", NULL, FALSE);
	}
	if ($search_term !== '') {
		$like_esc = $this->db->escape_like_str($search_term);
		$this->db->group_start();
		$this->db->like('opportunity_title', $search_term);
		$this->db->or_like('opportunity_description', $search_term);
		$this->db->or_like('industry', $search_term);
		$this->db->or_like('location', $search_term);
		$this->db->or_where("EXISTS (SELECT 1 FROM `proposal_tags` pts INNER JOIN `tags` tgs ON tgs.id = pts.tag_id WHERE pts.proposal_id = `oppounity`.`id` AND tgs.status = 1 AND (tgs.name LIKE '%{$like_esc}%' ESCAPE '!' OR tgs.slug LIKE '%{$like_esc}%' ESCAPE '!'))", NULL, FALSE);
		$this->db->group_end();
	}
	$this->db->where('payment', 1);
	$this->db->where_in('status', [1, 4]);  // OR condition for status
	if ($sort === 'oldest') {
		$this->db->order_by('id', 'ASC');
	} elseif ($sort === 'price_asc') {
		$this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'ASC', FALSE);
	} elseif ($sort === 'price_desc') {
		$this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'DESC', FALSE);
	} else {
		$this->db->order_by('id', 'DESC');
	}
	$query = $this->db->get('oppounity');
	$data['taxlist1'] = $query->result_array();
	$data['proposal_tags_map'] = $this->Tag_model->get_tags_for_proposals(array_column($data['taxlist1'], 'id'));

	
            $this->load->view('listingpage',$data);
}

private function _run_opportunity_filter() {
    $whr1 = array('1' => '1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC', $whr1);
    $data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC', $whr1);
    $data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC', array('1' => '1', 'tab_id' => '1'));
    $data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC', array('1' => '1', 'tab_id' => '3'));
    $data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC', array('1' => '1', 'tab_id' => '2'));

    // Raw inputs
    $data['search']        = trim((string)$this->input->get('search'));
    $raw_categories        = $this->input->get('categories');
    $raw_subcategories     = $this->input->get('subcategories');
    $single_sub            = $this->input->get('subcategory');
    $data['deal_type']     = trim((string)$this->input->get('deal_type'));
    $data['location']      = trim((string)$this->input->get('location'));
    $data['min_price']     = trim((string)$this->input->get('min_price'));
    $data['max_price']     = trim((string)$this->input->get('max_price'));
    $data['companyStatus'] = trim((string)$this->input->get('company_status'));
    $data['adsPosted']     = trim((string)$this->input->get('ads_posted'));

    $data['categories']         = $raw_categories;
    $data['taxlist1']           = array();
    $data['no_data_categories'] = array();
    $data['no_search_result']   = false;

    // Resolve category IDs (accepts BOTH numeric category.id and trimmed category_name)
    $selected_cat_ids = array();
    if (!empty($raw_categories)) {
        $cat_list = is_array($raw_categories) ? $raw_categories : array($raw_categories);
        foreach ($cat_list as $raw_cat) {
            if (trim((string)$raw_cat) === '') continue;
            $cid = $this->_resolve_category_id($raw_cat);
            if ($cid > 0) {
                $selected_cat_ids[$cid] = $cid;
            } else {
                $data['no_data_categories'][] = (string)$raw_cat;
            }
        }
    }
    $selected_cat_ids = array_values($selected_cat_ids);

    // Resolve subcategory IDs and verify they belong to selected categories (when categories are selected)
    $raw_sub_list = array();
    if (!empty($raw_subcategories)) {
        $raw_sub_list = is_array($raw_subcategories) ? $raw_subcategories : explode(',', (string)$raw_subcategories);
    } elseif ($single_sub !== null && trim((string)$single_sub) !== '') {
        $raw_sub_list = explode(',', (string)$single_sub);
    }

    $available_subcategories = $this->_get_subcategories_with_counts($selected_cat_ids);
    $all_subcategories = empty($selected_cat_ids) ? $available_subcategories : $this->_get_subcategories_with_counts(array());
    $allowed_sub_ids = array_map(function ($s) { return (int)$s['id']; }, $available_subcategories);

    $selected_sub_ids = array();
    foreach ($raw_sub_list as $raw_sub) {
        $raw_sub = trim((string)$raw_sub);
        if ($raw_sub === '' || !ctype_digit($raw_sub)) continue;
        $sid = (int)$raw_sub;
        if ($sid <= 0) continue;

        if (in_array($sid, $allowed_sub_ids, true)) {
            $selected_sub_ids[$sid] = $sid;
        }
    }
    $selected_sub_ids = array_values($selected_sub_ids);

    $sort = trim((string)$this->input->get('sort'));
    if (!in_array($sort, array('newest', 'oldest', 'price_asc', 'price_desc'), true)) {
        $sort = 'newest';
    }
    $data['sort_by']                  = $sort;
    $data['selected_category_ids']    = $selected_cat_ids;
    $data['selected_subcategory_ids'] = $selected_sub_ids;
    $data['selected_subcategory_id']  = count($selected_sub_ids) === 1 ? $selected_sub_ids[0] : 0;
    $data['available_subcategories']  = $available_subcategories;
    $data['all_subcategories']        = $all_subcategories;
    $data['subcategories']            = $available_subcategories;

    if ($data['adsPosted'] === '#') {
        $this->load->view('filterpage', $data);
        return;
    }

    $raw_tags_param = $this->input->get('tags');
    if (empty($raw_tags_param)) {
        $raw_tags_param = $this->input->get('tag');
    }
    $resolved_tags = $this->Tag_model->resolve_filter_tags($raw_tags_param);
    $data['available_filter_tags'] = $this->Tag_model->get_active_tags_with_counts();
    $data['selected_tag_ids'] = $resolved_tags['ids'];
    $data['selected_tag_slugs'] = $resolved_tags['slugs'];

    // Build unified query
    $this->db->select('*');
    $this->db->from('oppounity');
    $this->db->where('payment', '1');
    $this->db->where_in('status', array(1, 4));

    if (!empty($selected_cat_ids)) {
        $this->db->where_in('category', $selected_cat_ids);
    }

    if (!empty($selected_sub_ids)) {
        $this->db->where_in('subcategory_id', $selected_sub_ids);
    }

    if (!empty($resolved_tags['ids'])) {
        $tag_id_list = implode(',', array_map('intval', $resolved_tags['ids']));
        $this->db->where("EXISTS (SELECT 1 FROM `proposal_tags` pt WHERE pt.proposal_id = `oppounity`.`id` AND pt.tag_id IN ({$tag_id_list}))", NULL, FALSE);
    }

    if ($data['search'] !== '') {
        $like_esc = $this->db->escape_like_str($data['search']);
        $this->db->group_start();
        $this->db->like('opportunity_title', $data['search']);
        $this->db->or_like('opportunity_description', $data['search']);
        $this->db->or_like('industry', $data['search']);
        $this->db->or_like('location', $data['search']);
        $this->db->or_where("EXISTS (SELECT 1 FROM `proposal_tags` pts INNER JOIN `tags` tgs ON tgs.id = pts.tag_id WHERE pts.proposal_id = `oppounity`.`id` AND tgs.status = 1 AND (tgs.name LIKE '%{$like_esc}%' ESCAPE '!' OR tgs.slug LIKE '%{$like_esc}%' ESCAPE '!'))", NULL, FALSE);
        $this->db->group_end();
    }

    if ($data['deal_type'] !== '') {
        $this->db->where('oppounity_category', $data['deal_type']);
    }

    if ($data['location'] !== '') {
        $this->db->like('location', $data['location']);
    }

    if ($data['min_price'] !== '' && is_numeric($data['min_price'])) {
        $this->db->where('opportunity_offer_price >=', (float)$data['min_price']);
    }

    if ($data['max_price'] !== '' && is_numeric($data['max_price'])) {
        $this->db->where('opportunity_offer_price <=', (float)$data['max_price']);
    }

    if ($data['companyStatus'] !== '') {
        $this->db->where('company_status', $data['companyStatus']);
    }

    if ($data['adsPosted'] !== '') {
        switch ($data['adsPosted']) {
            case 'today':
                $this->db->where('DATE(created_date)', date('Y-m-d'));
                break;
            case '24h':
                $this->db->where('created_date >=', date('Y-m-d H:i:s', strtotime('-24 hours')));
                break;
            case '7d':
                $this->db->where('created_date >=', date('Y-m-d', strtotime('-7 days')));
                break;
            case '15d':
                $this->db->where('created_date >=', date('Y-m-d', strtotime('-15 days')));
                break;
            case '30d':
                $this->db->where('created_date >=', date('Y-m-d', strtotime('-30 days')));
                break;
        }
    }

    if ($sort === 'oldest') {
        $this->db->order_by('id', 'ASC');
    } elseif ($sort === 'price_asc') {
        $this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'ASC', FALSE);
    } elseif ($sort === 'price_desc') {
        $this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'DESC', FALSE);
    } else {
        $this->db->order_by('id', 'DESC');
    }
    $results = $this->db->get()->result_array();

    $data['taxlist1'] = !empty($results) ? $results : array();
    $data['proposal_tags_map'] = $this->Tag_model->get_tags_for_proposals(array_column($data['taxlist1'], 'id'));
    if (($data['search'] !== '' || !empty($selected_cat_ids) || !empty($selected_sub_ids) || !empty($resolved_tags['ids'])) && empty($data['taxlist1'])) {
        $data['no_search_result'] = true;
    }

    $this->load->view('filterpage', $data);
}

public function filterpage() {
    $this->_run_opportunity_filter();
}

public function filterpage1() {
    $this->_run_opportunity_filter();
}


public function pagelisting($id = "")
{
    $whr1 = array('1' => 1);
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC', $whr1);
    
    	
	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);		

    // Category Name Mapping
    $category_map = [
        1 => 'Acquisition',
        2 => 'Merger',
        3 => 'Equity'
    ];

    // अगर id exist करती है map में तो नाम set कर दो
    $data['category_name'] = isset($category_map[$id]) ? $category_map[$id] : 'Category';

    $data['selected_category_ids'] = array();
    $data['available_subcategories'] = $this->_get_subcategories_with_counts(array());
    $data['all_subcategories'] = $data['available_subcategories'];
    $data['subcategories'] = $data['available_subcategories'];
    $data['selected_subcategory_ids'] = array();
    $data['selected_subcategory_id'] = 0;

    $sort = trim((string)$this->input->get('sort'));
    if (!in_array($sort, array('newest', 'oldest', 'price_asc', 'price_desc'), true)) {
        $sort = 'newest';
    }
    $data['sort_by'] = $sort;

    $raw_tags_param = $this->input->get('tags');
    if (empty($raw_tags_param)) {
        $raw_tags_param = $this->input->get('tag');
    }
    $resolved_tags = $this->Tag_model->resolve_filter_tags($raw_tags_param);
    $data['available_filter_tags'] = $this->Tag_model->get_active_tags_with_counts();
    $data['selected_tag_ids'] = $resolved_tags['ids'];
    $data['selected_tag_slugs'] = $resolved_tags['slugs'];

    // Oppounity records
    $this->db->where('oppounity_category', $id);
    if (!empty($resolved_tags['ids'])) {
        $tag_id_list = implode(',', array_map('intval', $resolved_tags['ids']));
        $this->db->where("EXISTS (SELECT 1 FROM `proposal_tags` pt WHERE pt.proposal_id = `oppounity`.`id` AND pt.tag_id IN ({$tag_id_list}))", NULL, FALSE);
    }
    $this->db->where('payment', 1);
    $this->db->where_in('status', [1, 4]);
    if ($sort === 'oldest') {
        $this->db->order_by('id', 'ASC');
    } elseif ($sort === 'price_asc') {
        $this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'ASC', FALSE);
    } elseif ($sort === 'price_desc') {
        $this->db->order_by('CAST(opportunity_offer_price AS DECIMAL(18,2))', 'DESC', FALSE);
    } else {
        $this->db->order_by('id', 'DESC');
    }
    $query = $this->db->get('oppounity');
    $data['taxlist1'] = $query->result_array();
    $data['proposal_tags_map'] = $this->Tag_model->get_tags_for_proposals(array_column($data['taxlist1'], 'id'));

    $this->load->view('pagelisting', $data);
}



public function privacy($id=""){
    
	
	$whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	

	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
       $whr10 = array('id'=>$id);

	$data['taxlist1'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr10);  

            $this->load->view('privacy',$data);
}

public function brokerage(){
  $data = [];
    $userdata = $this->session->userdata(USER_SESSION);
    $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

    if ($this->input->method() === 'post') {
       
        $insert_data['user_id'] = $subscriber_id;
        
        $insert_data['full_name'] = $this->input->post("full_name");
        $insert_data['email'] = $this->input->post("email");
      
      $insert_data['phone_no'] = $this->input->post("phone_no");
        $insert_data['experiance'] = $this->input->post("experiance");
    
      $insert_data['prefer_area'] = $this->input->post("prefer_area");
        
        
        $insert_data['prefer_location'] = $this->input->post("prefer_location");
        $insert_data['zipcode'] = $this->input->post("zipcode");
    
      $insert_data['geographical'] = $this->input->post("geographical");
        
    $this->Common_model->addRecords('apply_broker', $insert_data);
      
        redirect(base_url(''));
    }
 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	
            $this->load->view('brokerage',$data);
}

public function investor(){
      
      $data = [];
    $userdata = $this->session->userdata(USER_SESSION);
    $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

    if ($this->input->method() === 'post') {
       
        $insert_data['user_id'] = $subscriber_id;
        
        $insert_data['full_name'] = $this->input->post("full_name");
        $insert_data['email'] = $this->input->post("email");
      
      $insert_data['phone_no'] = $this->input->post("phone_no");
        $insert_data['sector'] = $this->input->post("sector");
    
      $insert_data['budget'] = $this->input->post("budget");
        
        
        $insert_data['message'] = $this->input->post("message");
        
        
    $this->Common_model->addRecords('investor', $insert_data);
      
        redirect(base_url(''));
    }
      
      
       $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);

            $this->load->view('investor',$data);
}

public function forgotpassword()
{
    $data = array();

    if ($this->input->method() === 'post') {
        $email = strtolower(trim((string)$this->input->post('email', TRUE)));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error_message', 'Please enter a valid email address.');
            redirect(base_url('forgotpassword'));
            return;
        }

        $check_user = $this->Common_model->getSingleRecordById('customerlist', array('email' => $email));

        // Always keep public response generic to avoid user enumeration
        $generic_msg = 'If this email is registered, a password reset OTP has been sent.';

        if ($check_user) {
            $check_forgot = $this->Common_model->getSingleRecordById('forgot_otp', array('email' => $email));

            // Resend cooldown (60 seconds)
            if (!empty($check_forgot['last_sent_at']) && (time() - strtotime($check_forgot['last_sent_at'])) < 60) {
                $this->session->set_flashdata('error_message', 'Please wait 60 seconds before requesting another OTP.');
                redirect(base_url('forgotpassword'));
                return;
            }

            $otp = (string)random_int(100000, 999999);
            $now = date('Y-m-d H:i:s');
            $expires_at = date('Y-m-d H:i:s', time() + 900); // 15 minutes

            $otp_data = array(
                'email'        => $email,
                'otp'          => (int)$otp,
                'create_date'  => date('Y-m-d'),
                'expires_at'   => $expires_at,
                'attempts'     => 0,
                'last_sent_at' => $now,
                'status'       => 0
            );

            if ($check_forgot) {
                $this->Common_model->updateRecords('forgot_otp', $otp_data, array('email' => $email));
            } else {
                $this->Common_model->addRecords('forgot_otp', $otp_data);
            }

            $subject = 'Password Reset OTP - AcquiMerge';
            $safe_name = htmlspecialchars(!empty($check_user['full_name']) ? $check_user['full_name'] : 'User', ENT_QUOTES, 'UTF-8');
            $message = "<html><body>"
                . "<h3>Password Reset Request</h3>"
                . "<p>Dear {$safe_name},</p>"
                . "<p>Your 6-digit password reset OTP is: <strong>{$otp}</strong></p>"
                . "<p>This OTP will expire in <strong>15 minutes</strong>. If you did not request a password reset, please ignore this email.</p>"
                . "<p>Regards,<br><strong>AcquiMerge Team</strong></p>"
                . "</body></html>";

            $sent = $this->_send_auth_email($email, $subject, $message);
            if (!$sent) {
                $this->session->set_flashdata('error_message', 'Could not send reset email right now. Please try again later or verify SMTP settings.');
                redirect(base_url('forgotpassword'));
                return;
            }
        }

        $this->session->set_userdata('reset_email', $email);
        $this->session->set_flashdata('success_message', $generic_msg);
        redirect(base_url('enterotp'));
        return;
    }

    $this->load->view('forgotpassword', $data);
}

public function enterotp()
{
    $data = array();

    if ($this->input->method() === 'post') {
        $email = $this->session->userdata('reset_email');
        $otp   = trim((string)$this->input->post('otp', TRUE));

        if (empty($email)) {
            $data['error'] = 'Session expired! Please request a new OTP.';
            $this->load->view('enterotp', $data);
            return;
        }

        $otp_row = $this->Common_model->getSingleRecordById('forgot_otp', array('email' => $email));
        if (empty($otp_row) || (int)$otp_row['status'] !== 0) {
            $data['error'] = 'No active OTP found. Please request a new one.';
            $this->load->view('enterotp', $data);
            return;
        }

        // Max 5 verification attempts
        if ((int)$otp_row['attempts'] >= 5) {
            $data['error'] = 'Too many invalid attempts. Please request a new OTP.';
            $this->load->view('enterotp', $data);
            return;
        }

        // Check expiry
        if (!empty($otp_row['expires_at']) && time() > strtotime($otp_row['expires_at'])) {
            $data['error'] = 'This OTP has expired. Please request a new one.';
            $this->load->view('enterotp', $data);
            return;
        }

        if (!preg_match('/^[0-9]{6}$/', $otp) || !hash_equals((string)$otp_row['otp'], $otp)) {
            $this->Common_model->updateRecords(
                'forgot_otp',
                array('attempts' => (int)$otp_row['attempts'] + 1),
                array('id' => (int)$otp_row['id'])
            );
            $data['error'] = 'Invalid OTP, please try again.';
            $this->load->view('enterotp', $data);
            return;
        }

        $customer = $this->Common_model->getSingleRecordById('customerlist', array('email' => $email));
        if (empty($customer)) {
            $data['error'] = 'Unable to verify account. Please try again.';
            $this->load->view('enterotp', $data);
            return;
        }

        // Dedicated short-lived password-reset session state (NOT USER_SESSION!)
        $this->session->set_userdata('pwd_reset_auth', array(
            'email'   => $email,
            'user_id' => (int)$customer['id'],
            'otp_id'  => (int)$otp_row['id'],
            'expires' => time() + 600 // 10 minutes
        ));
        redirect(base_url('changepassword'));
        return;
    }

    $this->load->view('enterotp', $data);
}

private function _validate_and_store_contact_attachment($field_name) {
    if (empty($_FILES[$field_name]['name']) || !isset($_FILES[$field_name]['tmp_name'])) {
        return ['file_name' => ''];
    }

    if ((int)($_FILES[$field_name]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['error' => 'Attachment upload failed. Please try a smaller file (max 5 MB).'];
    }

    $tmp_path = $_FILES[$field_name]['tmp_name'];
    $allowed_mimes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/octet-stream', // fallback only checked alongside CI3 extension allowlist below
    ];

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

    if ($detected_mime !== '' && !in_array($detected_mime, $allowed_mimes, true)) {
        return ['error' => 'Unsupported attachment type. Allowed: PDF, DOC, DOCX, JPG, PNG, GIF, or WEBP.'];
    }

    $upload_dir = './upload/channels/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, TRUE);
    }

    $config = array(
        'upload_path'   => $upload_dir,
        'allowed_types' => 'pdf|jpg|jpeg|png|gif|webp|doc|docx',
        'max_size'      => 5120, // 5 MB
        'encrypt_name'  => TRUE,
    );
    $this->load->library('upload', $config);
    $this->upload->initialize($config);

    if (!$this->upload->do_upload($field_name)) {
        return ['error' => strip_tags($this->upload->display_errors())];
    }

    $upload_data = $this->upload->data();
    return ['file_name' => $upload_data['file_name']];
}

public function contactus(){
    $data = array();
    $sc_def = rtrim(FCPATH, '/\\') . '/site_content_defaults.php';
    if (is_file($sc_def)) {
        require_once $sc_def;
    }
    $cc = function_exists('am_sc_load_contact') ? am_sc_load_contact($this) : array();
    $data['cc'] = $cc;

    if ($this->input->method() === 'post') {
        $is_ajax = $this->input->is_ajax_request();
        if (isset($cc['form']['enabled']) && empty($cc['form']['enabled'])) {
            $dis_msg = !empty($cc['form']['disabled_message'])
                ? $cc['form']['disabled_message']
                : 'Online enquiries are temporarily unavailable. Please contact us directly by email or phone.';
            if ($is_ajax) {
                $this->output->set_content_type('application/json')
                    ->set_status_header(503)
                    ->set_output(json_encode(['success' => false, 'message' => $dis_msg]));
                return;
            }
            $this->session->set_flashdata('contactus_error', $dis_msg);
            redirect(base_url('contactus'));
            return;
        }

        $name      = trim((string)$this->input->post('name', TRUE));
        $email     = trim((string)$this->input->post('email', TRUE));
        $phone_no  = trim((string)$this->input->post('phone_no', TRUE));
        $best_time = trim((string)$this->input->post('best_time', TRUE));
        $message   = trim((string)$this->input->post('message', TRUE));

        $old_input = [
            'name'      => $name,
            'email'     => $email,
            'phone_no'  => $phone_no,
            'best_time' => $best_time,
            'message'   => $message,
        ];

        $field_errors = array();
        if ($name === '' || mb_strlen($name) < 2) {
            $field_errors['name'] = 'Please enter your full name (at least 2 characters).';
        } elseif (mb_strlen($name) > 120) {
            $field_errors['name'] = 'Full name must be 120 characters or fewer.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            $field_errors['email'] = 'Please enter a valid business email address.';
        }

        if ($phone_no !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone_no)) {
            $field_errors['phone_no'] = 'Please enter a valid phone number (7–20 digits, optional + or -).';
        }

        if (mb_strlen($best_time) > 120) {
            $field_errors['best_time'] = 'Best time must be 120 characters or fewer.';
        }

        if ($message === '' || mb_strlen($message) < 10) {
            $field_errors['message'] = 'Please include a brief message (at least 10 characters).';
        } elseif (mb_strlen($message) > 5000) {
            $field_errors['message'] = 'Message must be 5,000 characters or fewer.';
        }

        $attachment_file = '';
        if (empty($field_errors) && !empty($_FILES['attachment']['name'])) {
            $up_res = $this->_validate_and_store_contact_attachment('attachment');
            if (isset($up_res['error'])) {
                $field_errors['attachment'] = $up_res['error'];
            } else {
                $attachment_file = $up_res['file_name'];
            }
        }

        if (!empty($field_errors)) {
            if ($is_ajax) {
                $this->output->set_content_type('application/json')
                    ->set_status_header(422)
                    ->set_output(json_encode([
                        'success' => false,
                        'message' => 'Please review the highlighted fields and try again.',
                        'errors'  => $field_errors,
                    ]));
                return;
            }
            $this->session->set_flashdata('contactus_errors', $field_errors);
            $this->session->set_flashdata('contactus_old', $old_input);
            $this->session->set_flashdata('contactus_error', 'Please review the highlighted fields and try again.');
            redirect(base_url('contactus'));
            return;
        }

        // Public contact form is strictly insert-only (removed anonymous $_POST['id'] update path)
        $insert_data = [
            'name'       => $name,
            'email'      => $email,
            'phone_no'   => $phone_no,
            'message'    => $message,
            'best_time'  => $best_time,
            'attachment' => $attachment_file,
        ];

        $result_id = $this->Common_model->addRecords('contactus', $insert_data);

        if ($result_id) {
            // Non-blocking admin email notification via existing email helper
            $safe_name  = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
            $safe_phone = htmlspecialchars($phone_no !== '' ? $phone_no : 'Not provided', ENT_QUOTES, 'UTF-8');
            $safe_time  = htmlspecialchars($best_time !== '' ? $best_time : 'Anytime', ENT_QUOTES, 'UTF-8');
            $safe_msg   = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));
            $safe_att   = $attachment_file !== '' ? htmlspecialchars($attachment_file, ENT_QUOTES, 'UTF-8') : 'None';

            $notify_html = '<h3 style="color:#0A2035;">New AcquiMerge Contact Enquiry</h3>'
                . '<p><strong>Name:</strong> ' . $safe_name . '<br>'
                . '<strong>Email:</strong> ' . $safe_email . '<br>'
                . '<strong>Phone:</strong> ' . $safe_phone . '<br>'
                . '<strong>Best Time:</strong> ' . $safe_time . '<br>'
                . '<strong>Attachment:</strong> ' . $safe_att . '</p>'
                . '<p><strong>Message:</strong><br>' . $safe_msg . '</p>';

            $recipient = (!empty($cc['form']['recipient_email']) && filter_var($cc['form']['recipient_email'], FILTER_VALIDATE_EMAIL))
                ? $cc['form']['recipient_email']
                : 'info@acquimer.com';
            $email_sent = $this->_send_auth_email($recipient, 'New Contact Enquiry from ' . $name, $notify_html);
            $ok_msg = !empty($cc['form']['success_message'])
                ? $cc['form']['success_message']
                : 'Thank you for reaching out. Your enquiry has been submitted and our team will respond shortly.';

            if ($is_ajax) {
                $this->output->set_content_type('application/json')
                    ->set_output(json_encode([
                        'success'        => true,
                        'message'        => $ok_msg,
                        'email_notified' => (bool)$email_sent,
                    ]));
                return;
            }

            $this->session->set_flashdata('contactus_success', $ok_msg);
            redirect(base_url('contactus'));
            return;
        }

        $fail_msg = 'We could not save your enquiry right now. Please try again or email us directly.';
        if ($is_ajax) {
            $this->output->set_content_type('application/json')
                ->set_status_header(500)
                ->set_output(json_encode([
                    'success' => false,
                    'message' => $fail_msg,
                ]));
            return;
        }

        $this->session->set_flashdata('contactus_old', $old_input);
        $this->session->set_flashdata('contactus_error', $fail_msg);
        redirect(base_url('contactus'));
        return;
    }

    $whr1 = array('1'=>'1');
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);

    $whr51 = array('1'=>'1');
    $data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);

    $whr53 = array('1'=>'1', 'tab_id'=>'3');
    $data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);

    $whr54 = array('1'=>'1', 'tab_id'=>'2');
    $data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);

    $whr52 = array('1'=>'1', 'tab_id'=>'1');
    $data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);

    $this->load->view('contactus',$data);
}

public function interested(){
    $userdata = $this->_require_customer_role(array('buyer'));
    $subscriber_id = (int)$userdata['id'];
    
$whr1 = array('user_id'=>$subscriber_id);

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('deals_interest', 'id', 'ASC',$whr1);
      

            $this->load->view('interested',$data);
}

public function accountsetting($id = ""){
    $userdata = $this->_require_customer_role(array('buyer', 'seller'));
    $auth_id = (int)$userdata['id'];
    if ($id !== '' && (int)$id !== $auth_id) {
        show_error('You do not have permission to access another user\'s account settings.', 403);
        return;
    }
    $data = [];

    if ($this->input->method() === 'post') {
        $full_name = trim((string)$this->input->post("full_name", TRUE));
        $mobile_no = trim((string)$this->input->post("mobile_no", TRUE));
        $address   = trim((string)$this->input->post("address", TRUE));

        if ($full_name === '' || mb_strlen($full_name) < 2) {
            $this->session->set_flashdata('error', 'Please enter your full name (at least 2 characters).');
            redirect(base_url('Welcome/accountsetting'));
            return;
        }
        if ($mobile_no !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile_no)) {
            $this->session->set_flashdata('error', 'Please enter a valid mobile number.');
            redirect(base_url('Welcome/accountsetting'));
            return;
        }

        $insert_data = [
            'full_name' => $full_name,
            'mobile_no' => $mobile_no,
            'address'   => mb_substr($address, 0, 255),
            'updated_at'=> date('Y-m-d H:i:s'),
        ];

        $this->Common_model->updateRecords('customerlist', $insert_data, array('id' => $auth_id));
        $target = (strtolower(trim((string)$userdata['type'])) === 'buyer') ? 'buyerpanel?tab=editprofile' : 'sellerpanel?tab=editprofile';
        redirect(base_url($target));
        return;
    }

    $data['user'] = $this->Common_model->getSingleRecordById('customerlist', array('id' => $auth_id));
    if (!empty($data['user'])) {
        unset($data['user']['password'], $data['user']['c_password']);
    }
    $this->load->view('accountsetting', $data);
}



public function planpost() {
    $data = [];
    $userdata = $this->_require_customer_role(array('seller'));
    $subscriber_id = (int)$userdata['id'];

    if ($this->input->method() === 'post') {
        $insert_data['seller_id'] = $subscriber_id;
        $insert_data['plan_id'] = $this->input->post("plan_id");
       // $insert_data['oppounity_id'] = $this->input->post("oppounity_id");
        $insert_data['created_date'] = date('Y-m-d');
        $insert_data['status'] = 1;

$plan = $insert_data['plan_id'];
        // Insert active_seller_plan
        $this->Common_model->addRecords('active_seller_plan', $insert_data);

        // Update oppounity
        $insert['payment'] = 1;
        $result_id = $this->Common_model->updateRecords('oppounity', $insert, ['user_id' => $subscriber_id]);
     
        $insert1['plan_id'] = $plan;
        $result_id = $this->Common_model->updateRecords('customerlist', $insert1, ['id' => $subscriber_id]);

        
        $this->session->set_flashdata('plan_success', 'Your plan is assigned successfully.');
        redirect(base_url('sellerpanel'));
    }

    $this->load->view('sellerpanel', $data);
}


public function buyerdealpost()
{
    $is_ajax = $this->input->is_ajax_request();
    $userdata = $this->_require_customer_role(array('buyer'), $is_ajax);
    $subscriber_id = (int)$userdata['id'];

    if (!$this->input->post()) {
        show_error('Method Not Allowed. Bid must be submitted via POST.', 405);
        return;
    }

    $deal_id = (int)$this->input->post("deal_id");
    $bid_raw = trim((string)$this->input->post("comment", TRUE));

    $fail = function ($code, $msg) use ($is_ajax, $deal_id) {
        $this->output->set_status_header($code);
        if ($is_ajax) {
            $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => $msg]));
            return;
        }
        $this->session->set_flashdata('error', $msg);
        redirect(base_url($deal_id > 0 ? 'Welcome/viewlisting/' . $deal_id : 'buyerpanel'));
    };

    if ($deal_id <= 0) {
        $fail(400, 'Invalid proposal ID.');
        return;
    }

    if ($bid_raw === '' || !is_numeric($bid_raw) || (float)$bid_raw <= 0) {
        $fail(400, 'Please enter a valid positive bid amount.');
        return;
    }

    $opp = $this->Common_model->getSingleRecordById('oppounity', ['id' => $deal_id]);
    if (empty($opp)) {
        $fail(404, 'Proposal not found.');
        return;
    }

    if ((int)($opp['payment'] ?? 0) !== 1 || !in_array((string)($opp['status'] ?? ''), ['1', '4'], true)) {
        $fail(400, 'This proposal is not open for bidding.');
        return;
    }

    if ((int)$opp['user_id'] === $subscriber_id) {
        $fail(403, 'You cannot submit a bid on your own proposal.');
        return;
    }

    $end_date = trim((string)($opp['offer_end_date'] ?? ''));
    if ($end_date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date) && $end_date < date('Y-m-d')) {
        $fail(400, 'This proposal has expired and is no longer accepting bids.');
        return;
    }

    $existing_bid = $this->Common_model->getSingleRecordById('deals_interest', [
        'user_id' => $subscriber_id,
        'deal_id' => $deal_id,
    ]);
    if (!empty($existing_bid)) {
        $fail(409, 'You have already submitted a bid for this proposal.');
        return;
    }

    $insert_data = [
        'user_id'       => $subscriber_id,
        'deal_id'       => $deal_id,
        'comment'       => (string)(float)$bid_raw,
        'seller_id'     => (int)$opp['user_id'],
        'employee_id'   => (int)($opp['employee_id'] ?? 0),
        'broker_id'     => (int)($opp['broker_id'] ?? 0),
        'created_date'  => date('Y-m-d'),
        'status'        => 0,
        'accept_status' => 0,
    ];

    $new_bid_id = (int)$this->Common_model->addRecords('deals_interest', $insert_data);
    if ($new_bid_id > 0) {
        $this->_log_bid_history($new_bid_id, $deal_id, 'buyer', $subscriber_id, 'bid_submitted', $insert_data['comment'], null);
    }

    if ($is_ajax) {
        $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'message' => 'Bid submitted successfully.']));
        return;
    }

    $this->session->set_flashdata('plan_success', 'Bid submitted successfully.');
    $this->session->set_flashdata('show_tab', 'interestedpost');
    redirect(base_url('buyerpanel'));
}


public function brokerdealpost()
{
    $userdata = $this->_require_customer_role(array('buyer', 'seller'), true);
    $subscriber_id = (int)$userdata['id'];
    $user_email = strtolower(trim((string)($userdata['email'] ?? '')));

    if (!$this->input->post()) {
        $this->output->set_status_header(405)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'Method not allowed.']));
        return;
    }

    $this->db->from('apply_broker')
        ->where('status', 1)
        ->group_start()
        ->where('user_id', $subscriber_id);
    if ($user_email !== '') {
        $this->db->or_where('LOWER(email)', $user_email);
    }
    $this->db->group_end()->order_by('id', 'ASC')->limit(1);
    $broker_row = $this->db->get()->row_array();

    if (empty($broker_row)) {
        $this->output->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'Only approved brokers can submit broker interest.']));
        return;
    }

    $broker_id = (int)$broker_row['id'];
    $deal_id   = (int)$this->input->post("deal_id");
    if ($deal_id <= 0) {
        $this->output->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'Invalid proposal ID.']));
        return;
    }

    $opp = $this->Common_model->getSingleRecordById('oppounity', ['id' => $deal_id]);
    if (empty($opp)) {
        $this->output->set_status_header(404)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'Proposal not found.']));
        return;
    }

    $opp_status = (string)($opp['status'] ?? '');
    if ((int)($opp['payment'] ?? 0) !== 1 || !in_array($opp_status, ['1', '4'], true)) {
        $this->output->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'This proposal is not open for broker interest.']));
        return;
    }

    $existing = $this->Common_model->getSingleRecordById('broker_interest', ['broker_id' => $broker_id, 'deal_id' => $deal_id]);
    if (!empty($existing)) {
        $this->output->set_status_header(409)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => 'You have already submitted interest for this proposal.']));
        return;
    }

    $insert_data = [
        'broker_id'    => $broker_id,
        'deal_id'      => $deal_id,
        'seller_id'    => (int)$opp['user_id'],
        'employee_id'  => (int)$opp['employee_id'],
        'created_date' => date('Y-m-d'),
        'status'       => 0,
    ];

    $this->Common_model->addRecords('broker_interest', $insert_data);

    $this->output->set_content_type('application/json')
        ->set_output(json_encode(['success' => true, 'message' => 'Successfully submitted.']));
    return;
}



public function mybooking(){
     
            $this->load->view('mybooking');
}



public function editprofile() {
    $this->load->helper(['form', 'url']);
    $userdata = $this->_require_customer_role(array('seller'));
    $auth_user_id = (int)$userdata['id'];
    $current_user = $this->Common_model->getSingleRecordById('customerlist', ['id' => $auth_user_id]);
    if (empty($current_user)) {
        $this->session->set_flashdata('error', 'Account not found. Please log in again.');
        redirect(base_url('login'));
        return;
    }

    if ($this->input->method() === 'post') {
        // Strict allowlisted fields: never accept email, type, status, plan_id, verify_otp, or user_id
        $update_data = [
            'full_name'           => trim((string)$this->input->post("first_name", TRUE)),
            'company_category'    => trim((string)$this->input->post("company_category", TRUE)),
            'company_address'     => trim((string)$this->input->post("company_address", TRUE)),
            'founded_date'        => trim((string)$this->input->post("founded_date", TRUE)),
            'no_employees'        => trim((string)$this->input->post("no_employees", TRUE)),
            'company_email'       => trim((string)$this->input->post("company_email", TRUE)),
            'company_register_no' => trim((string)$this->input->post("company_register_no", TRUE)),
            'state'               => trim((string)$this->input->post("state", TRUE)),
            'city'                => trim((string)$this->input->post("city", TRUE)),
            'company_website'     => trim((string)$this->input->post("company_website", TRUE)),
            'company_name'        => trim((string)$this->input->post("company_name", TRUE)),
            'company_type'        => trim((string)$this->input->post("company_type", TRUE)),
            'industary'           => trim((string)$this->input->post("industary", TRUE)),
            'leger_structure'     => trim((string)$this->input->post("leger_structure", TRUE)),
            'country'             => trim((string)$this->input->post("country", TRUE)),
            'address'             => trim((string)$this->input->post("address", TRUE)),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];
        // Only update optional fields when explicitly present in POST so partial forms never blank them
        foreach (array('person_podition', 'mobile_no', 'zipcode') as $opt_field) {
            $val = $this->input->post($opt_field, TRUE);
            if ($val !== null) {
                $update_data[$opt_field] = trim((string)$val);
            }
        }

        // Only update password if non-empty, and always hash securely
        $new_password = (string)$this->input->post("password");
        if ($new_password !== '') {
            if (strlen($new_password) < 8) {
                $this->session->set_flashdata('error', 'New password must be at least 8 characters long.');
                redirect(base_url('sellerpanel?tab=editprofile'));
                return;
            }
            $update_data['password'] = password_hash($new_password, PASSWORD_DEFAULT);
            $update_data['c_password'] = '';
        }

        // Upload profile picture with strict MIME/size check & unique encrypted filename
        $old_avatar = !empty($current_user['profile_image']) ? (string)$current_user['profile_image'] : '';
        $new_avatar = '';
        if (!empty($_FILES['profile_image']['name'])) {
            $avatar_res = $this->_validate_and_store_buyer_avatar('profile_image');
            if (isset($avatar_res['error'])) {
                $this->session->set_flashdata('error', $avatar_res['error']);
                redirect(base_url('sellerpanel?tab=editprofile'));
                return;
            }
            $new_avatar = $avatar_res['file_name'];
            $update_data['profile_image'] = $new_avatar;
        }

        // Upload company logo with strict MIME/size check & unique encrypted filename
        $old_logo = !empty($current_user['company_logo']) ? (string)$current_user['company_logo'] : '';
        $new_logo = '';
        if (!empty($_FILES['company_logo']['name'])) {
            $logo_res = $this->_validate_and_store_buyer_avatar('company_logo');
            if (isset($logo_res['error'])) {
                if ($new_avatar !== '') {
                    $this->_cleanup_old_avatar($new_avatar, '');
                }
                $this->session->set_flashdata('error', $logo_res['error']);
                redirect(base_url('sellerpanel?tab=editprofile'));
                return;
            }
            $new_logo = $logo_res['file_name'];
            $update_data['company_logo'] = $new_logo;
        }

        // Strictly target ONLY the authenticated user's record by primary key ID
        $this->db->where('id', $auth_user_id);
        $updated = $this->db->update('customerlist', $update_data);

        if (!$updated) {
            if ($new_avatar !== '') $this->_cleanup_old_avatar($new_avatar, '');
            if ($new_logo !== '') $this->_cleanup_old_avatar($new_logo, '');
            $this->session->set_flashdata('error', 'Failed to update profile. Please try again.');
            redirect(base_url('sellerpanel?tab=editprofile'));
            return;
        }

        // Clean up replaced files only if no other user shares the filename
        if ($new_avatar !== '') {
            $this->_cleanup_old_avatar($old_avatar, $new_avatar);
        }
        if ($new_logo !== '') {
            $this->_cleanup_old_avatar($old_logo, $new_logo);
        }

        // Refresh session strictly for authenticated user without password hashes
        $new_data = $this->Common_model->getSingleRecordById('customerlist', ['id' => $auth_user_id]);
        if (!empty($new_data)) {
            unset($new_data['password'], $new_data['c_password']);
            $this->session->set_userdata(USER_SESSION, $new_data);
        }

        $this->session->set_flashdata('success', 'Your profile has been successfully updated!');
        redirect(base_url('sellerpanel'));
        return;

    } else {
        unset($current_user['password'], $current_user['c_password']);
        $data['userdata'] = $current_user;
        $whr1 = array('1'=>1);
        $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC', $whr1);
        $this->load->view('editprofile', $data);
    }
}

private function _validate_and_store_buyer_avatar($field_name) {
    if (empty($_FILES[$field_name]['name']) || !isset($_FILES[$field_name]['tmp_name'])) {
        return ['error' => 'Please choose an image file to upload.'];
    }

    if ((int)($_FILES[$field_name]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['error' => 'Upload failed. Please try a smaller image file (max 2 MB).'];
    }

    $tmp_path = $_FILES[$field_name]['tmp_name'];
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    // Strict server-side MIME inspection (never trust client extension or type alone)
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

    if ($detected_mime === '' || !in_array($detected_mime, $allowed_mimes, true)) {
        return ['error' => 'Invalid file type. Only JPG, PNG, GIF, or WEBP images are allowed.'];
    }

    // Verify image structure integrity
    $img_info = @getimagesize($tmp_path);
    if ($img_info === FALSE) {
        return ['error' => 'The uploaded file is not a valid image.'];
    }

    $upload_dir = './upload/channels/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, TRUE);
    }

    $config = array(
        'upload_path'   => $upload_dir,
        'allowed_types' => 'gif|jpg|jpeg|png|webp',
        'max_size'      => 2048,
        'encrypt_name'  => TRUE,
    );
    $this->load->library('upload', $config);
    $this->upload->initialize($config);

    if (!$this->upload->do_upload($field_name)) {
        return ['error' => strip_tags($this->upload->display_errors())];
    }

    $upload_data = $this->upload->data();
    return ['file_name' => $upload_data['file_name']];
}

private function _cleanup_old_avatar($old_filename, $new_filename) {
    $protected = array('pdummyicon.jpg', 'download.png', 'acnewicon.png', 'default.png');
    $safe_old = basename(trim((string)$old_filename));
    if ($safe_old === '' || $safe_old === $new_filename || in_array(strtolower($safe_old), $protected, true)) {
        return;
    }
    // Never unlink if any other user record still references this filename
    $shared = (int)$this->db
        ->group_start()
        ->where('profile_image', $safe_old)
        ->or_where('company_logo', $safe_old)
        ->group_end()
        ->count_all_results('customerlist');
    if ($shared > 0) {
        return;
    }
    $full_path = FCPATH . 'upload/channels/' . $safe_old;
    if (is_file($full_path)) {
        @unlink($full_path);
    }
}

public function buyer_upload_avatar() {
    $this->output->set_content_type('application/json');
    $userdata = $this->_require_customer_role(array('buyer'), true);

    if (!$this->input->post() && empty($_FILES['profile_image'])) {
        $this->output->set_status_header(400)
            ->set_output(json_encode(['success' => false, 'message' => 'Invalid upload request.']));
        return;
    }

    $user_id = (int)$userdata['id'];
    $current = $this->Common_model->getSingleRecordById('customerlist', ['id' => $user_id]);
    if (empty($current)) {
        $this->output->set_status_header(404)
            ->set_output(json_encode(['success' => false, 'message' => 'Account not found.']));
        return;
    }

    $old_file = !empty($current['profile_image']) ? (string)$current['profile_image'] : '';
    $res = $this->_validate_and_store_buyer_avatar('profile_image');

    if (isset($res['error'])) {
        $this->output->set_status_header(422)
            ->set_output(json_encode(['success' => false, 'message' => $res['error']]));
        return;
    }

    $new_file = $res['file_name'];
    $updated = $this->Common_model->updateRecords(
        'customerlist',
        ['profile_image' => $new_file, 'updated_at' => date('Y-m-d H:i:s')],
        ['id' => $user_id]
    );

    if (!$updated) {
        $this->_cleanup_old_avatar($new_file, '');
        $this->output->set_status_header(500)
            ->set_output(json_encode(['success' => false, 'message' => 'Could not save your profile picture. Please try again.']));
        return;
    }

    // Remove previous orphaned avatar only after DB commit succeeds
    $this->_cleanup_old_avatar($old_file, $new_file);

    // Refresh session safely without password hashes
    $new_data = $this->Common_model->getSingleRecordById('customerlist', ['id' => $user_id]);
    if (!empty($new_data)) {
        unset($new_data['password'], $new_data['c_password']);
        $this->session->set_userdata(USER_SESSION, $new_data);
    }

    $this->output->set_output(json_encode([
        'success'   => true,
        'message'   => 'Profile picture updated successfully.',
        'filename'  => $new_file,
        'image_url' => base_url('upload/channels/' . $new_file),
    ]));
}

public function buyerprofile() {
    $this->load->helper(['form', 'url']);
    $userdata = $this->_require_customer_role(array('buyer'));
    $user_id = (int)$userdata['id'];
    $current = $this->Common_model->getSingleRecordById('customerlist', ['id' => $user_id]);
    if (empty($current)) {
        redirect(base_url('login'));
        return;
    }

    if ($this->input->method() === 'post') {
        $full_name = trim((string)$this->input->post('first_name', TRUE));
        $mobile_no = trim((string)$this->input->post('mobile_no', TRUE));
        $address   = trim((string)$this->input->post('address', TRUE));
        $state     = trim((string)$this->input->post('state', TRUE));
        $city      = trim((string)$this->input->post('city', TRUE));
        $zipcode   = trim((string)$this->input->post('zipcode', TRUE));
        $country   = trim((string)$this->input->post('country', TRUE));

        $field_errors = array();

        if ($full_name === '' || mb_strlen($full_name) < 2) {
            $field_errors['first_name'] = 'Please enter your full name (at least 2 characters).';
        } elseif (mb_strlen($full_name) > 120) {
            $field_errors['first_name'] = 'Full name must be 120 characters or fewer.';
        }

        if ($mobile_no !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile_no)) {
            $field_errors['mobile_no'] = 'Please enter a valid phone number (7–20 digits, optional + or -).';
        }

        if (mb_strlen($address) > 255) {
            $field_errors['address'] = 'Street address must be 255 characters or fewer.';
        }
        if (mb_strlen($city) > 100) {
            $field_errors['city'] = 'City must be 100 characters or fewer.';
        }
        if (mb_strlen($state) > 100) {
            $field_errors['state'] = 'State must be 100 characters or fewer.';
        }
        if ($zipcode !== '' && !preg_match('/^[A-Za-z0-9\s\-]{3,12}$/', $zipcode)) {
            $field_errors['zipcode'] = 'Please enter a valid ZIP / postal code (3–12 characters).';
        }
        if (mb_strlen($country) > 100) {
            $field_errors['country'] = 'Country must be 100 characters or fewer.';
        }

        if (!empty($field_errors)) {
            $this->session->set_flashdata('profile_errors', $field_errors);
            $this->session->set_flashdata('profile_old', [
                'full_name' => $full_name,
                'mobile_no' => $mobile_no,
                'address'   => $address,
                'state'     => $state,
                'city'      => $city,
                'zipcode'   => $zipcode,
                'country'   => $country,
            ]);
            $this->session->set_flashdata('profile_error', 'Please review the highlighted fields and try again.');
            redirect(base_url('buyerpanel?tab=editprofile'));
            return;
        }

        // Strict allowlisted update (mass-assignment protection: never accepts email, type, status, plan_id, password)
        $update_data = [
            'full_name'  => $full_name,
            'mobile_no'  => $mobile_no,
            'address'    => $address,
            'state'      => $state,
            'city'       => $city,
            'zipcode'    => $zipcode,
            'country'    => $country,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $old_avatar = !empty($current['profile_image']) ? (string)$current['profile_image'] : '';
        $new_avatar = '';
        // Optional profile picture upload (strict MIME check + orphan cleanup)
        if (!empty($_FILES['profile_image']['name'])) {
            $res = $this->_validate_and_store_buyer_avatar('profile_image');
            if (isset($res['error'])) {
                $this->session->set_flashdata('profile_old', [
                    'full_name' => $full_name,
                    'mobile_no' => $mobile_no,
                    'address'   => $address,
                    'state'     => $state,
                    'city'      => $city,
                    'zipcode'   => $zipcode,
                    'country'   => $country,
                ]);
                $this->session->set_flashdata('profile_error', $res['error']);
                redirect(base_url('buyerpanel?tab=editprofile'));
                return;
            }
            $new_avatar = $res['file_name'];
            $update_data['profile_image'] = $new_avatar;
        }

        $this->Common_model->updateRecords('customerlist', $update_data, ['id' => $user_id]);

        if ($new_avatar !== '') {
            $this->_cleanup_old_avatar($old_avatar, $new_avatar);
        }

        // Refresh session strictly without storing password hashes
        $new_data = $this->Common_model->getSingleRecordById('customerlist', ['id' => $user_id]);
        if (!empty($new_data)) {
            unset($new_data['password'], $new_data['c_password']);
            $this->session->set_userdata(USER_SESSION, $new_data);
        }

        $this->session->set_flashdata('success', 'Your profile has been updated successfully.');
        redirect(base_url('buyerpanel?tab=editprofile'));
        return;
    }

    redirect(base_url('buyerpanel?tab=editprofile'));
}

public function buyer_change_password() {
    $userdata = $this->_require_customer_role(array('buyer'));
    $user_id = (int)$userdata['id'];

    if (!$this->input->post()) {
        redirect(base_url('buyerpanel?tab=editprofile'));
        return;
    }

    $current_password = (string)$this->input->post('current_password');
    $new_password     = (string)$this->input->post('new_password');
    $confirm_password = (string)$this->input->post('confirm_password');

    $pwd_errors = array();
    if ($current_password === '') {
        $pwd_errors['current_password'] = 'Please enter your current password.';
    }
    if ($new_password === '') {
        $pwd_errors['new_password'] = 'Please enter a new password.';
    } elseif (strlen($new_password) < 8) {
        $pwd_errors['new_password'] = 'New password must be at least 8 characters long.';
    } elseif ($current_password !== '' && $new_password === $current_password) {
        $pwd_errors['new_password'] = 'New password must be different from your current password.';
    }
    if ($confirm_password === '') {
        $pwd_errors['confirm_password'] = 'Please confirm your new password.';
    } elseif ($new_password !== '' && $new_password !== $confirm_password) {
        $pwd_errors['confirm_password'] = 'New password and confirmation do not match.';
    }

    if (!empty($pwd_errors)) {
        $this->session->set_flashdata('pwd_errors', $pwd_errors);
        $this->session->set_flashdata('pwd_error', 'Please review the password fields and try again.');
        redirect(base_url('buyerpanel?tab=editprofile#accountSecurity'));
        return;
    }

    $fresh_user = $this->Common_model->getSingleRecordById('customerlist', ['id' => $user_id]);
    if (empty($fresh_user) || !$this->_verify_and_migrate_password($fresh_user, $current_password)) {
        $this->session->set_flashdata('pwd_errors', ['current_password' => 'Current password is incorrect.']);
        $this->session->set_flashdata('pwd_error', 'Current password is incorrect. If you signed up with Google or LinkedIn and never set a password, use Forgot Password to create one.');
        redirect(base_url('buyerpanel?tab=editprofile#accountSecurity'));
        return;
    }

    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $this->Common_model->updateRecords(
        'customerlist',
        ['password' => $new_hash, 'updated_at' => date('Y-m-d H:i:s')],
        ['id' => $user_id]
    );

    // Regenerate session ID after credential change to prevent fixation
    $this->session->sess_regenerate(TRUE);

    $this->session->set_flashdata('pwd_success', 'Your password has been updated successfully.');
    redirect(base_url('buyerpanel?tab=editprofile#accountSecurity'));
}






private function upload_file($field_name) {
    $config['upload_path'] = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size'] = 2048;
    $config['encrypt_name'] = TRUE;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload($field_name)) {
        return false;
    } else {
        return 'uploads/' . $this->upload->data('file_name');
    }
}




public function categorymatrimonial(){
     
            $this->load->view('categorymatrimonial');
}


public function categorycommunity(){
     
            $this->load->view('categorycommunity');
}


public function categoryclassifieds(){
     
            $this->load->view('categoryclassifieds');
}

 public function categoryrealestate(){
     
            $this->load->view('categoryrealestate');
}

 public function categorymotors(){
     
            $this->load->view('categorymotors');
}

 public function categoryjobs(){
     
            $this->load->view('categoryjobs');
}

 public function categorybusiness(){
     
     
      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', $whr2);

     
            $this->load->view('categorybusiness',$data);
}

 public function adsreport(){
     
            $this->load->view('adsreport');
}


 public function transactionhistory(){
     
            $this->load->view('transactionhistory');
}

   public function enquirylist(){
     
      $whr1 = array('1'=>'1'); 
      
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('enquiry_details', 'id', 'DESC', $whr1);

            $this->load->view('enquirylist',$data);
}



 public function jobenquirylist(){
     
      $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
     
      $whr1 = array('vendor_id'=>$subscriber_id); 
      
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('applied_job', 'id', 'DESC', $whr1);

            $this->load->view('jobenquirylist',$data);
}
 
  public function jobenquiry(){
     
            $this->load->view('jobenquiry');
}
 
 public function postjob(){
     
            $this->load->view('postjob');
}

 


public function leads(){
     
            $this->load->view('leads');
}


public function allistingds(){
     
            $this->load->view('allistingds');
}


public function advertisementmanagement(){
     
            $this->load->view('advertisementmanagement');
}

public function demojob(){
     
            $this->load->view('demojob');
}

public function classifiedcate(){
     
            $this->load->view('classifiedcate');
}

public function communitycate(){
     
            $this->load->view('communitycate');
}


public function motorpost(){
    $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
     if (isset($_FILES['']) && $_FILES['images']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('images'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['images'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }                    	$insert_data['ads_name'] = $_POST["ads_name"];
						$insert_data['description'] = $_POST["description"];
					
					$insert_data['perpose'] = $_POST["perpose"];
					
					
						$insert_data['type'] = $_POST["type"];
							$insert_data['listed_by'] = $_POST["listed_by"];
						$insert_data['fuel_type'] = $_POST["fuel_type"];
						$insert_data['body_type'] = $_POST["body_type"];
	$insert_data['transmision_type'] = $_POST["transmision_type"];
				$insert_data['price'] = $_POST["price"];
							$insert_data['car_location'] = $_POST["car_location"];

						
						$insert_data['state'] = $_POST["state"];
						$insert_data['make'] = $_POST["make"];
						$insert_data['model'] = $_POST["model"];
						$insert_data['year'] = $_POST["year"];
						
						
					
						$insert_data['kmdriven'] = $_POST["kmdriven"];
					
						$insert_data['engine_capicity'] = $_POST["engine_capicity"];

						$insert_data['interior_features'] = $_POST["interior_features"];
						$insert_data['service_history'] = $_POST["service_history"];
						$insert_data['registration_no'] = $_POST["registration_no"];
						$insert_data['previous_owners'] = $_POST["previous_owners"];
						
												$insert_data['reason_selling'] = $_POST["reason_selling"];

						$insert_data['insurance'] = $_POST["insurance"];
												$insert_data['test_drive_avaliablity'] = $_POST["test_drive_avaliablity"];

						$insert_data['contact_person'] = $_POST["contact_person"];
						
							$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_number'] = $_POST["contact_number"];
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('motorpost',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('motorpost',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('motorpost', $whr);
	    
		}

    

            $this->load->view('motorspost',$data);
}


public function motorpostform(){
    
    $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
      $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
     foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			   
			
             foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			     foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			     foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			     foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
			        if($value['size'] > 0) {
						$filearraydata = $this->uploadchannelfile($key);
			            $filearray[$key] = $filearraydata;
			        }else{
			            $this->session->set_flashdata('error_fileupload', 'File size is empty!');
			        }
			    }
			    
			    	if(isset($filearray['video'])) {
				$insert_data['video'] = $filearray['video'];
			}
			    
             	
				if(isset($filearray['images'])) {
				$insert_data['images'] = $filearray['images'];
			}
				if(isset($filearray['images1'])) {
				$insert_data['images1'] = $filearray['images1'];
			}
				if(isset($filearray['images2'])) {
				$insert_data['images2'] = $filearray['images2'];
			}
				if(isset($filearray['images3'])) {
				$insert_data['images3'] = $filearray['images3'];
			}
				if(isset($filearray['images4'])) {
				$insert_data['images4'] = $filearray['images4'];
			}
			
			
			
			
			$insert_data['user_id'] = $subscriber_id;
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];

        $insert_data['ads_name'] = $_POST["ads_name"];
						$insert_data['description'] = $_POST["description"];
						$insert_data['purpose'] = $_POST["purpose"];
						$insert_data['type'] = $_POST["type"];
						$insert_data['fuel_type'] = $_POST["fuel_type"];
						$insert_data['transmision_type'] = $_POST["transmision_type"];
						$insert_data['price'] = $_POST["price"];

						$insert_data['city'] = $_POST["city"];
						$insert_data['state'] = $_POST["state"];
						$insert_data['make'] = $_POST["make"];
						$insert_data['model'] = $_POST["model"];
						$insert_data['year'] = $_POST["year"];
						$insert_data['kmdriven'] = $_POST["kmdriven"];
						$insert_data['engine_capicity'] = $_POST["engine_capicity"];
						
							$insert_data['interior_features'] = $_POST["interior_features"];
						$insert_data['service_history'] = $_POST["service_history"];
											
						$insert_data['car_registration_expiry'] = $_POST["car_registration_expiry"];

						$insert_data['previous_owners'] = $_POST["previous_owners"];
						$insert_data['reason_selling'] = $_POST["reason_selling"];
												$insert_data['test_drive_avaliablity'] = $_POST["test_drive_avaliablity"];
							$insert_data['contact_person'] = $_POST["contact_person"];
						$insert_data['contact_email'] = $_POST["contact_email"];
					$insert_data['contact_number'] = $_POST["contact_number"];

						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('motorpost',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('motorpost',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('motorpost', $whr);
	    
		}


  $whr2 = array('category_name'=>3);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC',$whr2);

 $whr3 = array('1'=>1);

$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'DESC',$whr3);



  
            $this->load->view('motorpostform',$data);
}











public function classifiedpostform(){
    
    $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

  $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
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
			        $insert_data['t_type'] = 'Individual';
	$insert_data['user_id'] = $subscriber_id;
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];
                $insert_data['type'] = $_POST["type"];

        $insert_data['title'] = $_POST["title"];
						$insert_data['description'] = $_POST["description"];
					        $insert_data['conditions'] = $_POST["conditions"];


						$insert_data['contact_person'] = $_POST["contact_person"];
						
							$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_number'] = $_POST["contact_number"];
						
							$insert_data['conditions'] = $_POST["conditions"];
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('classified',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('classified',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('classified', $whr);
	    
		}


 // Instead of sorting by ID, sort by subcategory name
$whr2 = array('category_name'=>5);
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'subcategory_name', 'ASC', $whr2);

// subsubcategory already sorted by name
$whr3 = array('1'=>1);
$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'name', 'ASC', $whr3);


  
            $this->load->view('classifiedpostform',$data);
}



public function addbybusiness(){
    
    $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

    
  $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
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
			        $insert_data['t_type'] = 'Business';
	$insert_data['user_id'] = $subscriber_id;
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];
                $insert_data['type'] = $_POST["type"];

        $insert_data['title'] = $_POST["title"];
						$insert_data['description'] = $_POST["description"];


						$insert_data['contact_person'] = $_POST["contact_person"];
						
							$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_number'] = $_POST["contact_number"];
						
							$insert_data['conditions'] = $_POST["conditions"];
						
						
						$insert_data['company_name'] = $_POST["company_name"];
						
							$insert_data['address'] = $_POST["address"];
						$insert_data['company_type'] = $_POST["company_type"];
						
							$insert_data['company_size'] = $_POST["company_size"];
						
						$insert_data['listed_by'] = $_POST["listed_by"];
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('classified',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('classified',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('classified', $whr);
	    
		}


 // Instead of sorting by ID, sort by subcategory name
$whr2 = array('category_name'=>5);
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'subcategory_name', 'ASC', $whr2);

// subsubcategory already sorted by name
$whr3 = array('1'=>1);
$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'name', 'ASC', $whr3);


  
            $this->load->view('addbybusiness',$data);
}







public function sellproperty(){
    
    $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

  $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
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
		$insert_data['user_id'] = $subscriber_id;		
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];

        $insert_data['title'] = $_POST["title"];
						$insert_data['description'] = $_POST["description"];
						$insert_data['p_type'] = $_POST["p_type"];
						
						$insert_data['price'] = $_POST["price"];

						$insert_data['size'] = $_POST["size"];
						$insert_data['bedroom'] = $_POST["bedroom"];
						
						$insert_data['bathroom'] = $_POST["bathroom"];

						$insert_data['living_room'] = $_POST["living_room"];
						$insert_data['balcony'] = $_POST["balcony"];
						
						$insert_data['floor_number'] = $_POST["floor_number"];
						$insert_data['total_floor'] = $_POST["total_floor"];
						
						$insert_data['listed_by'] = $_POST["listed_by"];
						
						$insert_data['year_built'] = $_POST["year_built"];
						
						$insert_data['conditiont'] = $_POST["conditiont"];
						
					
						$insert_data['amenities'] = $_POST["amenities"];
						$insert_data['property_features'] = $_POST["property_features"];
						
						
					
						
						$insert_data['contact_person'] = $_POST["contact_person"];
						$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_number'] = $_POST["contact_number"];
						
												$insert_data['city'] = $_POST["city"];
												$insert_data['locality'] = $_POST["locality"];
												$insert_data['state'] = $_POST["state"];
												$insert_data['payment_cycle	'] = $_POST["payment_cycle"];

							$insert_data['construction	'] = $_POST["construction"];
														$insert_data['perpose'] = $_POST["perpose"];

						$insert_data['p_status'] = $_POST["p_status"];
					   
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('propertypost',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('propertypost',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('propertypost', $whr);
	    
		}


  $whr2 = array('category_name'=>4);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC',$whr2);

 $whr3 = array('1'=>1);

$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'DESC',$whr3);

            $this->load->view('sellproperty',$data);
}








public function postadd(){
    

            $this->load->view('postadd');
}

public function getSubSubCategories(){
    if($this->input->post('sub_id')){
        $sub_id = $this->input->post('sub_id');
        $data = $this->Common_model->getAllRecordsWhere('subsubcategory', array('sub_id' => $sub_id));
        echo '<option value="">--Please Select Sub-subcategory--</option>';
        foreach($data as $row){
            echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
        }
    }
}


public function getSubcategories() {
    $category_id = $this->input->post('category_id');
    $subcategories = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', ['sub_id' => $category_id]);

    echo '<option value="">--Select Subcategory--</option>';
    foreach ($subcategories as $sub) {
        echo '<option value="'.$sub['id'].'">'.$sub['name'].'</option>';
    }
}

public function getRSubcategories() {
    $category_id = $this->input->post('category_id');
    $subcategories = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', ['sub_id' => $category_id]);

    echo '<option value="">--Select Subcategory--</option>';
    foreach ($subcategories as $sub) {
        echo '<option value="'.$sub['id'].'">'.$sub['name'].'</option>';
    }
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
            redirect('https://krystalfashionjewellery.in/clikkonn_admin/subcategorylist');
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
            redirect('https://krystalfashionjewellery.in/clikkonn_admin/managerlist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('manager', $whr);
    }



    $this->load->view('createmanager', $data);
}




  public function vendordemo() {
 
 
   $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
 
 
  $whr1 = array('user_id'=>$subscriber_id);  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'DESC', $whr1);
    
    $whr2 = array('user_id'=>$subscriber_id);  
    $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'DESC', $whr2);


$whr3 = array('user_id'=>$subscriber_id);  
    $data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('motorpost', 'id', 'DESC', $whr3);

$whr4 = array('user_id'=>$subscriber_id);  
    $data['taxlist4'] = $this->Common_model->getAllRecordsOrderById('propertypost', 'id', 'DESC', $whr4);

$whr5 = array('user_id'=>$subscriber_id);  
    $data['taxlist5'] = $this->Common_model->getAllRecordsOrderById('classified', 'id', 'DESC', $whr5);

$whr6 = array('user_id'=>$subscriber_id);  
    $data['taxlist6'] = $this->Common_model->getAllRecordsOrderById('community', 'id', 'DESC', $whr6);

    $this->load->view('vendordemo',$data);
}








  public function customerlist() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('customerlist', $data);
}


private function multiFileUpload($fieldName) {
    $uploadedFiles = [];

    if (isset($_FILES[$fieldName]['name']) && !empty($_FILES[$fieldName]['name'][0])) {
        $filesCount = count($_FILES[$fieldName]['name']);

        for ($i = 0; $i < $filesCount; $i++) {
            $_FILES['file']['name']     = $_FILES[$fieldName]['name'][$i];
            $_FILES['file']['type']     = $_FILES[$fieldName]['type'][$i];
            $_FILES['file']['tmp_name'] = $_FILES[$fieldName]['tmp_name'][$i];
            $_FILES['file']['error']    = $_FILES[$fieldName]['error'][$i];
            $_FILES['file']['size']     = $_FILES[$fieldName]['size'][$i];

            $upload_data = $this->uploadchannelfile('file');
            if ($upload_data) {
                $uploadedFiles[] = $upload_data;
            }
        }
    }

    return $uploadedFiles;
}

public function saveoppounity($id = "")
{
    $userdata = $this->_require_customer_role(array('seller'), true);
    $subscriber_id = (int)$userdata['id'];
    $data = array();

    $edit_id = (int)$this->input->post('id');
    $is_editing_owned = false;
    if ($edit_id > 0) {
        $existing_opp = $this->Common_model->getSingleRecordById('oppounity', ['id' => $edit_id]);
        if (empty($existing_opp) || (int)$existing_opp['user_id'] !== $subscriber_id) {
            $this->output->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Proposal not found or you do not have permission to edit it.'
                ]));
            return;
        }
        $is_editing_owned = true;
    }

    // -------- Step 1: Fetch Customer Plan -----------
    $plan_id = 0;
    $customer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $subscriber_id]);
    if (!empty($customer) && isset($customer['plan_id'])) {
        $plan_id = $customer['plan_id'];
    }

    // 🚫 Stop if no plan purchased
    if (!$is_editing_owned && (empty($plan_id) || $plan_id == 0)) {
        echo json_encode([
            'success' => false,
            'message' => '⚠️ Please purchase a plan first and then upload your proposal.'
        ]);
        return;
    }

    // -------- Step 2: Check Plan Limit (new proposals only) -----------
    if (!$is_editing_owned) {
        $plan = $this->Common_model->getSingleRecordById('plan', ['id' => $plan_id]);
        if (!empty($plan) && isset($plan['oppounity_limit'])) {
            $opp_limit = trim((string)$plan['oppounity_limit']); 
            $posted_count = $this->Common_model->countRecords('oppounity', ['user_id' => $subscriber_id]);

            // Check if limit exceeded
            if (strtolower($opp_limit) != 'unlimited' && is_numeric($opp_limit) && $posted_count >= (int)$opp_limit) {
                echo json_encode([
                    'success' => false,
                    'message' => '⚠️ Your plan limit is exceeded. Please update your plan to add more proposals.'
                ]);
                return;
            }
        }
    }

    // -------- Step 3: Handle POST ----------- (file uploads + insert/update)
    if ($this->input->method() === 'post') {
        $insert_data = array();
        $upload_error = '';

        // ------------ File Upload (Documents) --------------
        if (isset($_FILES['perposal_doc']['name']) && !empty($_FILES['perposal_doc']['name'][0])) {
            $filesCount = count($_FILES['perposal_doc']['name']);
            $uploadedFiles = [];
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['perposal_doc']['name'][$i];
                $_FILES['file']['type']     = $_FILES['perposal_doc']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['perposal_doc']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['perposal_doc']['error'][$i];
                $_FILES['file']['size']     = $_FILES['perposal_doc']['size'][$i];

                $upload_data = $this->uploadchannelfile('file'); 

                if ($upload_data === false) {
                    $upload_error = "File upload failed. Please check file type or size (Max 100MB).";
                    break;
                } elseif (is_array($upload_data) && isset($upload_data['error'])) {
                    $upload_error = $upload_data['error'];
                    break;
                } else {
                    $uploadedFiles[] = $upload_data;
                }
            }
            if (!empty($uploadedFiles)) {
                $insert_data['perposal_doc'] = json_encode($uploadedFiles);
            }
        }

        // ------------ File Upload (Images) --------------
        if (isset($_FILES['image']['name']) && !empty($_FILES['image']['name'][0])) {
            $filesCount = count($_FILES['image']['name']);
            $uploadedFiles = [];
            for ($i = 0; $i < $filesCount; $i++) {
                $_FILES['file']['name']     = $_FILES['image']['name'][$i];
                $_FILES['file']['type']     = $_FILES['image']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['image']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['image']['error'][$i];
                $_FILES['file']['size']     = $_FILES['image']['size'][$i];

                $upload_data = $this->uploadchannelfile('file'); 
                if ($upload_data === false) {
                    $upload_error = "Image upload failed. Please check file type or size (Max 100MB).";
                    break;
                } elseif (is_array($upload_data) && isset($upload_data['error'])) {
                    $upload_error = $upload_data['error'];
                    break;
                } else {
                    $uploadedFiles[] = $upload_data;
                }
            }
            if (!empty($uploadedFiles)) {
                $insert_data['image'] = json_encode($uploadedFiles);
            }
        }

        $is_ajax = $this->input->is_ajax_request();
        $respond = function ($ok, $msg, $httpCode = 200) use ($is_ajax, $edit_id) {
            if ($is_ajax) {
                if ($httpCode !== 200) {
                    $this->output->set_status_header($httpCode);
                }
                $this->output->set_content_type('application/json')
                    ->set_output(json_encode(['success' => (bool)$ok, 'message' => $msg]));
                return;
            }
            $this->session->set_flashdata($ok ? 'success' : 'error', $msg);
            if (!$ok && $edit_id > 0) {
                redirect(base_url('Welcome/editoppounity/' . $edit_id));
                return;
            }
            redirect(base_url('sellerpanel?tab=postoppo'));
        };

        if (!empty($upload_error)) {
            $respond(false, $upload_error, 400);
            return;
        }

        // Validate category and optional subcategory pair
        $pair = $this->_validate_category_pair(
            $this->input->post('category'),
            $this->input->post('subcategory_id'),
            false
        );
        if (!$pair['ok']) {
            $respond(false, $pair['error'], 400);
            return;
        }

        // Validate required fields, price, dates, and optional business_id ownership
        $opp_title = trim((string)$this->input->post("opportunity_title", TRUE));
        $opp_price = trim((string)$this->input->post("opportunity_offer_price", TRUE));
        $opp_desc  = trim((string)$this->input->post("opportunity_description", TRUE));
        $start_dt  = trim((string)$this->input->post("offer_start_date", TRUE));
        $end_dt    = trim((string)$this->input->post("offer_end_date", TRUE));
        $biz_id    = (int)$this->input->post("business_id");

        if ($opp_title === '') {
            $respond(false, 'Proposal title is required.', 400);
            return;
        }
        if ($opp_price === '' || !is_numeric($opp_price) || (float)$opp_price <= 0) {
            $respond(false, 'Please enter a valid positive offer price.', 400);
            return;
        }
        if ($start_dt !== '' && $end_dt !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_dt) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_dt) && $end_dt < $start_dt) {
            $respond(false, 'End date cannot be earlier than start date.', 400);
            return;
        }
        if ($biz_id > 0) {
            $biz_row = $this->Common_model->getSingleRecordById('business', ['id' => $biz_id, 'user_id' => $subscriber_id]);
            if (empty($biz_row)) {
                $respond(false, 'Selected business does not belong to your account.', 403);
                return;
            }
        }

        // ------------ Common Fields --------------
        $insert_data['brokers_allowed']        = $this->input->post("brokers_allowed");
        $insert_data['opportunity_title']      = $opp_title;
        $insert_data['oppounity_category']     = $this->input->post("oppounity_category");
        $insert_data['opportunity_offer_price']= (int)round((float)$opp_price);
        $insert_data['category']               = $pair['category_id'];
        $insert_data['subcategory_id']         = $pair['subcategory_id'];
        $insert_data['business_id']            = $biz_id > 0 ? $biz_id : '';
        $insert_data['user_id']                = $subscriber_id;
        $insert_data['opportunity_description']= $opp_desc;
        
                $insert_data['opportunity_currency']= $this->input->post("opportunity_currency");
//$insert_data['custom_currency']= $this->input->post("custom_currency");

                $insert_data['location']       = $this->input->post("location");

        
        
        $insert_data['offer_start_date']       = $this->input->post("offer_start_date");
        $insert_data['offer_end_date']         = $this->input->post("offer_end_date");
        $insert_data['commission_percentage']  = $this->input->post("commission_percentage");
        $insert_data['no_of_broker']           = $this->input->post("no_of_broker");
        $insert_data['deal_manager_name']      = $this->input->post("deal_manager_name");
        $insert_data['deal_manager_phone']     = $this->input->post("deal_manager_phone");
        $insert_data['deal_manager_email']     = $this->input->post("deal_manager_email");
            $insert_data['country_code']     = $this->input->post("country_code");

        $insert_data['plan_id'] = $plan_id;
        $insert_data['payment'] = 1;

        $edit_id = (int)$this->input->post("id");
        if ($edit_id > 0) {
            $owner_row = $this->db->select('id, user_id')->from('oppounity')->where('id', $edit_id)->get()->row_array();
            if (empty($owner_row) || (int)$owner_row['user_id'] !== (int)$subscriber_id) {
                echo json_encode(['success' => false, 'message' => 'You do not have permission to update this proposal.']);
                return;
            }
        }

        $tag_check = $this->Tag_model->validate_proposal_tag_ids($this->input->post('tag_ids'), $edit_id);
        if (!$tag_check['ok']) {
            echo json_encode(['success' => false, 'message' => $tag_check['error']]);
            return;
        }

        $this->db->trans_start();
        if ($edit_id > 0) {
            $this->db->where('id', $edit_id);
            $this->db->where('user_id', $subscriber_id);
            $this->db->update('oppounity', $insert_data);
            $saved_proposal_id = $edit_id;
            $ok_msg = 'Proposal updated successfully!';
        } else {
            $insert_data['unique_id'] = 'OPP' . time() . rand(100, 999);  
            $insert_data['created_date'] = date('Y-m-d');
            $saved_proposal_id = (int)$this->Common_model->addRecords('oppounity', $insert_data);
            $ok_msg = 'Proposal added successfully!';
        }
        if ($saved_proposal_id > 0) {
            $this->Tag_model->sync_proposal_tags($saved_proposal_id, $tag_check['tag_ids']);
        }
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE || $saved_proposal_id <= 0) {
            $respond(false, 'Failed to save proposal. Please try again.', 500);
            return;
        }
        $respond(true, $ok_msg, 200);
        return;
    }

    redirect(base_url('sellerpanel?tab=postoppo'));
}




public function communitybusiness() {
    
    $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

    $data = array();
    if (isset($_POST) && !empty($_POST)) {
    
    foreach ($_FILES as $key => $value){
			        //print_r($value['size']);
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
			$insert_data['user_id'] = $subscriber_id;
				
        $insert_data['cat_id'] = $_POST["cat_id"];
                $insert_data['subcat_id'] = $_POST["subcat_id"];

        $insert_data['tittle'] = $_POST["tittle"];
						$insert_data['description'] = $_POST["description"];
						$insert_data['conditions'] = $_POST["conditions"];


						$insert_data['contact_person'] = $_POST["contact_person"];
						
							$insert_data['contact_email'] = $_POST["contact_email"];
						$insert_data['contact_number'] = $_POST["contact_number"];
						
							$insert_data['servicing_from'] = $_POST["servicing_from"];
						$insert_data['conditions'] = $_POST["conditions"];
						
							$insert_data['company_name'] = $_POST["company_name"];
						$insert_data['address'] = $_POST["address"];
						
							$insert_data['company_size'] = $_POST["company_size"];
						$insert_data['company_type'] = $_POST["company_type"];
						
						
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('community',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('community',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://clikkonn.com/clikkonn_web/');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('community', $whr);
	    
		}


$whr2 = array('category_name'=>6);
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'subcategory_name', 'ASC', $whr2);


$whr3 = array('1'=>1);
$data['taxlist3'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'name', 'ASC', $whr3);


    
   
    $this->load->view('communitybusiness',$data);
}






public function createvendor($id = "")
{
    $data = array();
    
       $userdata = $this->session->userdata(USER_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
    if (isset($_POST) && !empty($_POST)) {
        $insert_data = array();
        $insert_data['user_id'] = $subscriber_id;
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
            redirect('https://krystalfashionjewellery.in/clikkonn_admin/vendorlist');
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
    show_error('Access denied. Customer management is restricted to the Admin panel.', 403);
}


 

  
 public function index() {
    
   $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr1);
	
	$whr51 = array('1'=>'1');

	$data['taxlist51'] = $this->Common_model->getAllRecordsOrderById('dealdrop', 'id', 'ASC',$whr51);
	
		$whr53 = array('1'=>'1', 'tab_id'=>'3');

	$data['taxlist53'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr53);
	
	
	
		$whr54 = array('1'=>'1', 'tab_id'=>'2');

	$data['taxlist54'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr54);
	
	
	$whr52 = array('1'=>'1', 'tab_id'=>'1');

	$data['taxlist52'] = $this->Common_model->getAllRecordsOrderById('changecontent', 'id', 'ASC',$whr52);
	
	$whr41 = array('1'=>'1');

	$data['taxlist5'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'ASC',$whr41);
	
$this->db->where('oppounity_category', 1);
$this->db->where('payment', 1);
$this->db->where_in('status', [1, 4]);
$this->db->order_by('opportunity_offer_price', 'DESC');
$this->db->limit(10);
$data['taxlist2'] = $this->db->get('oppounity')->result_array();


	
$this->db->where('oppounity_category', 2);
$this->db->where('payment', 1);
$this->db->where_in('status', [1, 4]);
$this->db->order_by('opportunity_offer_price', 'DESC');
$this->db->limit(10);
$data['taxlist3'] = $this->db->get('oppounity')->result_array();

		$whr4 = array(
    '1' => '1',
    'oppounity_category' => '3',
    'payment' => '1'
);

$this->db->where('oppounity_category', 3);
$this->db->where('payment', 1);
$this->db->where_in('status', [1, 4]);
$this->db->order_by('opportunity_offer_price', 'DESC');
$this->db->limit(10);
$data['taxlist4'] = $this->db->get('oppounity')->result_array();

    // Load dynamic Home Page CMS content (falls back cleanly to exact defaults)
    $defaults_file = rtrim(FCPATH, '/\\') . '/site_content_defaults.php';
    if (is_file($defaults_file)) {
        require_once $defaults_file;
    }
    $stored_hc = array();
    if ($this->db->table_exists('site_content')) {
        $sc_rows = $this->db
            ->select('section_key, content_json')
            ->from('site_content')
            ->where('page_key', 'home')
            ->get()
            ->result_array();
        foreach ($sc_rows as $scr) {
            $dec = json_decode((string)$scr['content_json'], true);
            if (is_array($dec)) {
                $stored_hc[$scr['section_key']] = $dec;
            }
        }
    }
    $data['hc'] = function_exists('am_sc_merge_sections') && function_exists('am_sc_home_defaults')
        ? am_sc_merge_sections(am_sc_home_defaults(), $stored_hc)
        : array();

    $this->load->view('index',$data);
}

public function search_suggestions()
{
    $keyword = $this->input->get('keyword');

    $this->db->select('id, opportunity_title, opportunity_description');
    $this->db->from('oppounity');
    $this->db->like('opportunity_title', $keyword);
    $this->db->limit(10);
    $query = $this->db->get();

    $result = $query->result_array();

    echo json_encode($result);
}


public function getSubSubcategory() {
    header("Content-Type: application/json");

    $sub_id = $this->input->post('sub_id');

    if (!$sub_id) {
        echo json_encode(["status" => "error", "message" => "No sub_id received"]);
        return;
    }

    $whr = array('sub_id' => $sub_id);
    $data = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'DESC', $whr);

    if (!empty($data)) {
        echo json_encode($data);
    } else {
        echo json_encode(["status" => "error", "message" => "No sub-subcategories found"]);
    }
}




public function joblisting()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

 	$whr9 = array('type'=>'Post_Job');

	$data['Post_Job'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'ASC',$whr9);

	$whr10 = array('type'=>'Post_CV');

	$data['Post_CV'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'ASC',$whr10);

  
  
  
    $category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
    $this->db->where('type', 'Post_Job');
    if (!empty($subcat_id)) {
        $this->db->where('subcat_id', $subcat_id);
    } elseif (!empty($category_id)) {
        $this->db->where('cat_id', $category_id);
    }
    $data['Post_Job'] = $this->db->get('jobpost')->result_array();

    // Filtered CV Posts (Post_CV)
    $this->db->where('type', 'Post_CV');
    if (!empty($subcat_id)) {
        $this->db->where('subcat_id', $subcat_id);  // If CV also has subcat_id
    } elseif (!empty($category_id)) {
        $this->db->where('cat_id', $category_id);
    }
    $data['Post_CV'] = $this->db->get('jobpost')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 2]);

	    
    		$this->load->view('homejoblist',$data);
	}




public function homemotorlist()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

 	$whr9 = array('1'=>'1');

	$data['motorlist'] = $this->Common_model->getAllRecordsOrderById('motorpost', 'id', 'ASC',$whr9);




$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['motorlist'] = $this->db->get('motorpost')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 3]);

	    
    		$this->load->view('homemotorlist',$data);
	}

public function matrimoniallist()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');
	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');
	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

 
	$whr9 = array('1'=>'1');
	$data['matrimoniallist'] = $this->Common_model->getAllRecordsOrderById('matrimonial', 'id', 'ASC',$whr9);




$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['motorlist'] = $this->db->get('motorpost')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 3]);

	    
    		$this->load->view('matrimoniallist',$data);
	}






public function homebusiness()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

 	$whr9 = array('1'=>'1');

	$data['business_directory'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'ASC',$whr9);




$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['business_directory'] = $this->db->get('business_directory')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 1]);

	    
    		$this->load->view('homebusiness',$data);
	}











public function homepropertylist()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC', $whr2);

 


$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['classifiedlist'] = $this->db->get('propertypost')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 4]);

	    
    		$this->load->view('homepropertylist',$data);
	}


public function homeclassifiedlist()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

 

$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['classifiedlist'] = $this->db->get('classified')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 5]);


	    
    		$this->load->view('homeclassifiedlist',$data);
	}


public function homecommunity()
	{
	    
	      $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
$category_id = $this->input->get('category');
$subcat_id = $this->input->get('subcat_id');

// Filtering
if (!empty($subcat_id)) {
    $this->db->where('subcat_id', $subcat_id);
} elseif (!empty($category_id)) {
    $this->db->where('cat_id', $category_id);
}

$data['communitylist'] = $this->db->get('community')->result_array();

// Load category options
$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC', ['category_name' => 6]);

$this->load->view('homecommunity', $data);
	}





public function jobdetails($id="")
	{
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'ASC',$whr9);

$whr9 = array('1'=>1);

	$data['similar'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'ASC',$whr9);

  


    		$this->load->view('jobdetails',$data);
	}
	
public function motorlist($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('motorpost', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('motorlist',$data);
	}
	
	
	
public function joblist($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('jobpost', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('joblisting',$data);
	}
	
	
	
	
	
	public function classified($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('classified', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('classified',$data);
	}
	
	
	
	
		public function businesslist($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['businessdirectory'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['businessdirectory'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('businesslist',$data);
	}
	


	
		public function communitylist($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('community', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('communitylist',$data);
	}
	

	
	public function propertylist($id="")
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('subcat_id'=>$id);
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('propertypost', 'id', 'ASC',$whr10);
	

	    
    		$this->load->view('propertylist',$data);
	}
	
	
		public function electroniclist()
	{
	    
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['postjob'] = $this->Common_model->getAllRecordsOrderById('postjob', 'id', 'ASC',$whr9);
	
	
		$whr10 = array('c_id'=>'15');
	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('venders_ads', 'id', 'ASC',$whr10);
	    
    	
    		$this->load->view('electroniclist',$data);
	}

	
	
	
	public function businessdetail($id="")
	{
	    
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'ASC',$whr9);

  


  $whr1 = array('1'=>'1');

	$data['similar'] = $this->Common_model->getAllRecordsOrderById('business_directory', 'id', 'ASC',$whr1);



	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

    		$this->load->view('businessdetail',$data);
	}
	
	
	
	
	
	public function motorsdetail($id="")
	{
	    
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('motorpost', 'id', 'ASC',$whr9);

  




	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);

    		$this->load->view('motorsdetail',$data);
	}
	
	
	
	public function matrimonialdetails($id="")
	{
	    
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('matrimonial', 'id', 'ASC',$whr9);

  




	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	$whr11 = array('1'=>'1');

	$data['similarprod'] = $this->Common_model->getAllRecordsOrderById('matrimonial', 'id', 'ASC',$$whr11);


    		$this->load->view('matrimonialdetails',$data);
	}	
	
	
	
	
	
	
		public function propertydetail($id="")
	{
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('propertypost', 'id', 'ASC',$whr9);

  


    		$this->load->view('propertydetail',$data);
	}
	
	
	
		
		public function classifieddetail($id="")
	{
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('classified', 'id', 'ASC',$whr9);

  


    		$this->load->view('classifieddetail',$data);
	}
	
	
	
	public function communitydetail($id="")
	{
	    
	     $whr1 = array('category_name'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr1);
 
  $whr3 = array('category_name'=>'2');

	$data['tax2'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);
	
	 $whr3 = array('category_name'=>'3');

	$data['tax3'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr3);


 $whr4 = array('category_name'=>'4');

	$data['tax4'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr4);
	
	$whr5 = array('category_name'=>'5');

	$data['tax5'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr5);


	$whr6 = array('category_name'=>'6');

	$data['tax6'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr6);

	$whr7 = array('category_name'=>'7');

	$data['tax7'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'ASC',$whr7);



 $whr2 = array('sub_id'=>'1');

	$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('subsubcategory', 'id', 'ASC',$$whr2);
	
	
		$whr9 = array('id'=>$id);

	$data['venders_ads'] = $this->Common_model->getAllRecordsOrderById('community', 'id', 'ASC',$whr9);

  


    		$this->load->view('communitydetail',$data);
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

    public function createcase($id="")
	{
		 $data = array();
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
                    	$insert_data['case_name'] = $_POST["case_name"];
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('case_n',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('case_n',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://krystalfashionjewellery.in/visaproject1/addcase');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('case_n', $whr);
	    
		}
        $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('createuser', 'id', 'DESC',$whr2);
	  
    		$this->load->view('createcase',$data);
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
    if ($this->input->method() === 'post') {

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
public function createproduct($id="")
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
			
            
             	
				if(isset($filearray['image'])) {
				$insert_data['image'] = $filearray['image'];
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
	  
		$this->load->view('createproduct',$data);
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
    if (!isset($_FILES[$key]) || !isset($_FILES[$key]['size']) || (int)$_FILES[$key]['size'] <= 0) {
        return false;
    }

    if (!empty($_FILES[$key]['error']) && (int)$_FILES[$key]['error'] !== UPLOAD_ERR_OK) {
        return ['error' => 'File upload failed. Please try again.'];
    }

    $orig_name = (string)($_FILES[$key]['name'] ?? '');
    $ext = strtolower(pathinfo($orig_name, PATHINFO_EXTENSION));
    $allowed_exts = array('gif', 'jpg', 'jpeg', 'png', 'pdf', 'mp4');
    if ($ext === '' || !in_array($ext, $allowed_exts, true)) {
        return ['error' => 'The filetype you are attempting to upload is not allowed.'];
    }

    if ((int)$_FILES[$key]['size'] > 104857600) {
        return ['error' => 'The file you are attempting to upload is larger than the permitted size (100 MB).'];
    }

    try {
        $config = array(
            'upload_path'   => "./upload/channels/",
            'allowed_types' => "gif|jpg|png|jpeg|pdf|PDF|mp4",
            'max_size'      => 102400, // in KB = 100 MB
            'detect_mime'   => TRUE,
            'encrypt_name'  => true,
            'remove_spaces' => true
        );

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload($key)) {
            $uploadData = $this->upload->data();
            return $uploadData['file_name'];
        } else {
            return ['error' => strip_tags($this->upload->display_errors())];
        }
    } catch (\Throwable $e) {
        error_log('uploadchannelfile error: ' . $e->getMessage());
        return ['error' => 'File upload could not be processed. Please try a valid PDF or image.'];
    }
}


	
	public function change_status(){
        $this->output->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 0, 'msg' => 'Unauthorized.')));
        return;
    }

 public function deleteRecord12($table, $where) {
    show_error('Forbidden', 403);
}

  public function deleteRecord()
    {
        $this->output->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 0, 'msg' => 'Unauthorized.')));
        return;
    }

    public function logout()
	{
		$this->session->unset_userdata(USER_SESSION);
		$this->session->sess_destroy();
		if (!headers_sent()) {
			$cookieName = $this->config->item('sess_cookie_name') ?: 'am_main_sess';
			$cookiePath = $this->config->item('cookie_path') ?: '/';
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
		redirect(base_url('login'));
	}
  public function create_password()
{
    $this->load->view('create_password');
}

public function save_password()
{
    $email = $this->input->post('email');
    $password = $this->input->post('password');
    $confirm_password = $this->input->post('confirm_password');

    if ($password !== $confirm_password) {
        $this->session->set_flashdata('error', 'Passwords do not match!');
        redirect('apply_broker/create_password');
        return;
    }

    // Check if email exists
    $this->db->where('email', $email);
    $query = $this->db->get('apply_broker');

    if ($query->num_rows() == 1) {
        $new_hash = password_hash($password, PASSWORD_DEFAULT);

        $this->db->where('email', $email);
        $this->db->update('apply_broker', ['password' => $new_hash]);

        $this->session->set_flashdata('success', 'Password updated successfully.');
        redirect(base_url('brokerpannel/'));
    } else {
        $this->session->set_flashdata('error', 'Email not found.');
        redirect(base_url('brokerpannel/'));
    }
}


 public function employee_password()
{
    $this->load->view('employee_password');
}


public function save_employee_password()
{
    $email = $this->input->post('email');
    $password = $this->input->post('password');
    $confirm_password = $this->input->post('confirm_password');

    if ($password !== $confirm_password) {
        $this->session->set_flashdata('error', 'Passwords do not match!');
        redirect(base_url('employeepannel/create_password'));
        return;
    }

    // Check if email exists
    $this->db->where('email', $email);
    $query = $this->db->get('employee');

    if ($query->num_rows() == 1) {
        $new_hash = password_hash($password, PASSWORD_DEFAULT);

        $this->db->where('email', $email);
        $this->db->update('employee', ['password' => $new_hash]);

        $this->session->set_flashdata('success', 'Password updated successfully.');
        redirect(base_url('employeepannel/'));
    } else {
        $this->session->set_flashdata('error', 'Email not found.');
        redirect(base_url('employeepannel/'));
    }
}
    
}
 
//  create password





    

