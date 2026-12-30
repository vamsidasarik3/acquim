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

		$method = strtolower((string)$this->router->fetch_method());
		$public_methods = array('index', 'logout');
		if (!in_array($method, $public_methods, true)) {
			$is_json = $this->input->is_ajax_request();
			$this->_require_employee((bool)$is_json);
		}
	}

	private function _require_employee($json = false)
	{
		$userdata = $this->session->userdata(EMPLOYEE_SESSION);
		$emp_id = !empty($userdata['id']) ? (int)$userdata['id'] : 0;
		$db_emp = $emp_id > 0
			? $this->db->where('id', $emp_id)->where('status', 1)->limit(1)->get('employee')->row_array()
			: array();
		if (empty($db_emp)) {
			$this->session->unset_userdata(EMPLOYEE_SESSION);
			if ($json) {
				$this->output->set_status_header(401)
					->set_content_type('application/json')
					->set_output(json_encode(array('status' => 0, 'msg' => 'Unauthorized session. Please login again.')));
				exit;
			}
			redirect(base_url());
			exit;
		}
		unset($db_emp['password'], $db_emp['reset_token']);
		return $db_emp;
	}

     public function managerlist() {
        show_error('Access denied. Restricted to Admin panel.', 403);
}



public function changebidstatus($id="") {
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];
    $data = array();

    if ($this->input->post()) {
        $post_id = (int)$this->input->post("id");
        if ($post_id <= 0) {
            $post_id = (int)$id;
        }
        $status = trim((string)$this->input->post("status"));
        if ($post_id <= 0 || !in_array($status, array('0', '1', '2', '3', '4'), true)) {
            show_error('Invalid bid ID or status.', 400);
            return;
        }

        $bid_row = $this->db->select('di.id, di.deal_id, o.employee_id')
            ->from('deals_interest di')
            ->join('oppounity o', 'o.id = di.deal_id', 'inner')
            ->where('di.id', $post_id)
            ->limit(1)->get()->row_array();
        if (empty($bid_row) || (int)$bid_row['employee_id'] !== $emp_id) {
            show_error('You are not authorized to update this bid.', 403);
            return;
        }

        $result_id = $this->Common_model->updateRecords('deals_interest', array('status' => (int)$status), array('id' => $post_id));
        if ($result_id) {
            redirect(base_url('allbids'));
            return;
        }
    }

    if (!empty($id)) {
        $bid_id = (int)$id;
        $bid_row = $this->db->select('di.*, o.employee_id')
            ->from('deals_interest di')
            ->join('oppounity o', 'o.id = di.deal_id', 'inner')
            ->where('di.id', $bid_id)
            ->limit(1)->get()->row_array();
        if (empty($bid_row) || (int)$bid_row['employee_id'] !== $emp_id) {
            show_error('You are not authorized to view this bid.', 403);
            return;
        }
        $data['tax_data'] = $bid_row;
    }

    $this->load->view('changebidstatus', $data);
}

public function statusupdatebids($id = "") {
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];
    $data = array();

    if ($this->input->post()) {
        $post_id = (int)$this->input->post("id");
        if ($post_id <= 0) {
            $post_id = (int)$id;
        }
        $status = trim((string)$this->input->post("status"));
        if ($post_id <= 0 || !in_array($status, array('0', '1', '2', '3', '4'), true)) {
            show_error('Invalid bid ID or status.', 400);
            return;
        }

        $bid_row = $this->db->select('di.id, di.deal_id, o.employee_id')
            ->from('deals_interest di')
            ->join('oppounity o', 'o.id = di.deal_id', 'inner')
            ->where('di.id', $post_id)
            ->limit(1)->get()->row_array();
        if (empty($bid_row) || (int)$bid_row['employee_id'] !== $emp_id) {
            show_error('You are not authorized to update this bid.', 403);
            return;
        }

        $result_id = $this->Common_model->updateRecords('deals_interest', array('status' => (int)$status), array('id' => $post_id));
        if ($result_id) {
            redirect(base_url('allbids'));
            return;
        }
    }

    if (!empty($id)) {
        $bid_id = (int)$id;
        $bid_row = $this->db->select('di.*, o.employee_id')
            ->from('deals_interest di')
            ->join('oppounity o', 'o.id = di.deal_id', 'inner')
            ->where('di.id', $bid_id)
            ->limit(1)->get()->row_array();
        if (empty($bid_row) || (int)$bid_row['employee_id'] !== $emp_id) {
            show_error('You are not authorized to view this bid.', 403);
            return;
        }
        $data['tax_data'] = $bid_row;
    }

    $this->load->view('changebidstatus', $data);
}

public function statusupdateoppounity($id = "")
{
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];
    $data = array();

    if ($this->input->post()) {
        $opp_id = (int)$this->input->post("id");
        $status = trim((string)$this->input->post("status"));
        if ($opp_id <= 0 || !in_array($status, array('1', '2', '3', '4'), true)) {
            show_error('Invalid proposal ID or status.', 400);
            return;
        }

        $opp = $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id, 'employee_id' => $emp_id));
        if (empty($opp)) {
            show_error('You are not authorized to update this proposal.', 403);
            return;
        }

        $result_id = $this->Common_model->updateRecords(
            'oppounity',
            array('status' => $status),
            array('id' => $opp_id, 'employee_id' => $emp_id)
        );
        if ($result_id) {
            redirect(base_url('alllisting'));
            return;
        }
    }
    if (!empty($id)) {
        $opp_id = (int)$id;
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', array('id' => $opp_id, 'employee_id' => $emp_id));
        if (empty($data['tax_data'])) {
            show_error('You are not authorized to view this proposal.', 403);
            return;
        }
    }
    $this->load->view('postlisting', $data);
}

  public function deactiveuserlist(){
        show_error('Access denied. Restricted to Admin panel.', 403);
}

 public function alluserlist(){
        show_error('Access denied. Restricted to Admin panel.', 403);
}

public function allbids(){
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];

    $this->db->select('di.*, o.opportunity_title, c.full_name AS buyer_name, c.email AS buyer_email, c.mobile_no AS buyer_phone');
    $this->db->from('deals_interest di');
    $this->db->join('oppounity o', 'o.id = di.deal_id', 'inner');
    $this->db->join('customerlist c', 'c.id = di.user_id', 'left');
    $this->db->where('o.employee_id', $emp_id);
    $this->db->order_by('di.id', 'DESC');
    $data['taxlist'] = $this->db->get()->result_array();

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

public function activate_user() {
    $this->output->set_status_header(403)
        ->set_content_type('application/json')
        ->set_output(json_encode(array('status' => 0, 'msg' => 'Unauthorized. User activation is restricted to Admin.')));
    return;

    // Fetch user data
    $user = $this->Common_model->getSingleRecordById('customerlist', ['id' => $userId]);

    if ($user) {
        // Update status to active
        $this->Common_model->updateRecord('customerlist', ['status' => 1], ['id' => $userId]);

        // Send activation email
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



public function registrationfee() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('venders_ads', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('registrationfee', $data);
}
public function postlisting($id="") {
    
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
				$result_id = $this->Common_model->updateRecords('oppounity',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('oppounity',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://acquimer.com/acquimerger_admin/activeopportunitie');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
	    
		}
     $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);
  
    
   
    $this->load->view('postlisting',$data);
}


 public function newcategorylist(){
    
    
      $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('subcategory', 'id', 'DESC', $whr1);


            $this->load->view('categorylist', $data);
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
//             redirect('https://acquimer.com/brokerpannel/newcategorylist');
//         }
//     }

//     if (!empty($id)) {
//         $whr = array('id' => $id);
//         $data['tax_data'] = $this->Common_model->getSingleRecordById('category', $whr);
//     }



//     $this->load->view('createcategory', $data);
// }

public function createcategory($id = "")
{
    $data = array();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $insert_data = array();
        $insert_data['category_name'] = $_POST["category_name"];
        $insert_data['subcategory_name'] = $_POST["subcategory_name"];

        // Update ya insert ka check
        if (!empty($_POST['id'])) {
            $result_id = $this->Common_model->updateRecords('subcategory', $insert_data, array('id' => $_POST['id']));
        } else {
            $result_id = $this->Common_model->addRecords('subcategory', $insert_data);
        }

        if ($result_id) {
            redirect('https://acquimer.com/brokerpannel/newcategorylist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('subcategory', $whr);
    }
    
    
    
    
    $whr2 = array('1'=>1);

$data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('category', 'id', 'ASC',$whr2);

    

    $this->load->view('createcategory', $data);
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
            redirect('https://acquimer.com/brokerpannel/postjoblist');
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
            redirect('https://acquimer.com/brokerpannel/subcategorylist');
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

public function categorylist(){
    
    

            $this->load->view('categorylist');
}


public function dashboard(){
    
    

            $this->load->view('dashboard');
}
public function accesslog(){
    
    

            $this->load->view('accesslog');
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
            redirect('https://acquimer.com/brokerpannel/subcategorylist');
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
            redirect('https://acquimer.com/brokerpannel/managerlist');
        }
    }

    if (!empty($id)) {
        $whr = array('id' => $id);
        $data['tax_data'] = $this->Common_model->getSingleRecordById('manager', $whr);
    }



    $this->load->view('createmanager', $data);
}


  public function activeuserlist() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('activeuserlist', $data);
}


public function activelisting() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('venders_ads', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('activelisting', $data);
}

public function deactivelisting() {
    $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('venders_ads', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo
    $this->load->view('deactivelisting', $data);
}

public function alllisting() {
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];

    $whr1 = array('employee_id' => $emp_id);
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr1);

    $this->load->view('alllisting', $data);
}

  public function assingplan() {
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];

    $whr1 = array('employee_id' => $emp_id);
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr1);
    $this->load->view('assingplan', $data);
}

  public function pendingdeal() {
    show_error('Access denied. Restricted to Admin panel.', 403);
}
public function progressdeal() {
    show_error('Access denied. Restricted to Admin panel.', 403);
}
public function documentationdeal() {
    show_error('Access denied. Restricted to Admin panel.', 403);
}
public function confirmdeal() {
    show_error('Access denied. Restricted to Admin panel.', 403);
}
public function completedeal() {
    show_error('Access denied. Restricted to Admin panel.', 403);
}

public function plans($id="") {
    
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
				$result_id = $this->Common_model->updateRecords('oppounity',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('oppounity',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://acquimer.com/acquimerger_admin/activeopportunitie');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
	    
		}
     $whr1 = array('1'=>'1');  
            $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('employee', 'id', 'DESC', $whr1);
            
            $whr2 = array('1'=>'1');  
            $data['taxlist2'] = $this->Common_model->getAllRecordsOrderById('plan', 'id', 'DESC', $whr2);

   
    $this->load->view('plans',$data);
}


public function document() {
    $emp = $this->_require_employee();
    $emp_id = (int)$emp['id'];

    $whr3 = array('employee_id' => $emp_id);
    $oppList = $this->Common_model->getAllRecordsOrderById('oppounity', 'id', 'DESC', $whr3);
    $data['taxlist1'] = $oppList;

    $customerIds = array_values(array_unique(array_filter(array_map('intval', array_column($oppList, 'user_id')))));

    if (!empty($customerIds)) {
        $this->db->where_in('id', $customerIds);
        $data['taxlist'] = $this->db->order_by('id', 'DESC')->get('customerlist')->result_array();
    } else {
        $data['taxlist'] = [];
    }

    $docs = !empty($customerIds)
        ? $this->db->where_in('user_id', $customerIds)->order_by('id', 'DESC')->get('doc_upload')->result_array()
        : array();

    $userDocs = [];
    foreach ($docs as $doc) {
        if (!empty($doc['pan_card'])) {
            $files = [
                'type' => ucfirst($doc['document_type']),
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
    
     $whr1 = array('1'=>'1');  
    $data['taxlist'] = $this->Common_model->getAllRecordsOrderById('customerlist', 'id', 'DESC', $whr1);

   // echo "<pre>"; print_r($data['taxlist']); exit; // Debugging ke liye print karo   
    $this->load->view('inquiry', $data);
} 

public function alllead() {
    
  
    $this->load->view('alllead');
} 

public function assinglead() {
    
  
    $this->load->view('assinglead');
} 
public function openlead() {
    
  
    $this->load->view('openlead');
} 
public function rejectedlead() {
    
  
    $this->load->view('rejectedlead');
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

	
public function editprofile($id = "")
{
    $userdata = $this->session->userdata(EMPLOYEE_SESSION);
    

       if (empty($userdata) || empty($userdata['id'])) {
        redirect('https://acquimer.com/employeepannel/'); 
        exit;
    }
    $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';

    $data = [];

    if (!empty($_POST)) {
        $insert_data = [];

        $insert_data['id'] = $subscriber_id;
        $insert_data['employee_name'] = $_POST["employee_name"];
        $insert_data['email'] = $_POST["email"];
        $insert_data['phone_no'] = $_POST["phone_no"];

        if (!empty($_POST["password"])) {
            // Encrypt new password only if it's provided
            $insert_data['password'] = md5($_POST["password"]);
        }

        if (!empty($subscriber_id)) {
           

            $result_id = $this->Common_model->updateRecords('employee', $insert_data, ['id' => $subscriber_id]);
        } else {
            $result_id = $this->Common_model->addRecords('employee', $insert_data);
        }

        if ($result_id) {
            redirect('https://acquimer.com/employeepannel/assingplan');
        }
    }

    if (!empty($subscriber_id)) {
        $data['tax_data'] = $this->Common_model->getSingleRecordById('employee', ['id' => $subscriber_id]);
    }

    $this->load->view('editprofile', $data);
}
	
	
	public function homebanner($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(EMPLOYEE_SESSION);
      $subscriber_id = !empty($userdata['id']) ? $userdata['id'] : '';
      
		if(isset($_POST) && !empty($_POST)){
			$insert_data = array();
			  if (isset($_FILES['images']) && $_FILES['images']['size'] > 0) {
            $upload_data = $this->uploadchannelfile('images'); // Ensure this function handles the file upload
            if ($upload_data) {
                $insert_data['images'] = $upload_data; // Store the image path
            } else {
                $this->session->set_flashdata('error_fileupload', 'Error uploading file!');
            }
        }
			
		
                       
			if (isset($_POST['id']) &&  !empty($_POST['id'])){
				$result_id = $this->Common_model->updateRecords('banner',$insert_data,array('id'=>$_POST['id']));
			}else{
				$result_id = $this->Common_model->addRecords('banner',$insert_data);
				//redirect('https://ezheal.ai/admin/appointlist')
			}
			        if ($result_id) {
            redirect('https://acquimer.com/brokerpannel/bannerlist');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('banner', $whr);
	    
		}
		
	
	  
    	
    		$this->load->view('homebanner',$data);
	}
	
	
		public function bannerlist()
	{
		 $whr1 = array('1'=>'1');

	$data['taxlist'] = $this->Common_model->getAllRecordsOrderById('banner', 'id', 'DESC',$whr1);
	
    		$this->load->view('bannerlist',$data);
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
            redirect('https://acquimer.com/brokerpannel/vendorlist');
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


public function updateplan($id = "")
{
    $data = array();
 
    if ($this->input->post()) {
        $insert_data = array();
        $insert_data['plan_id'] = $this->input->post("plan_id");
 
        // fetch plan details
        $plan = $this->Common_model->getSingleRecordById('plan', ['id' => $insert_data['plan_id']]);
 
        if (!empty($plan) && $plan['price'] == '0') {
            $insert_data['payment'] = 1;
        }
 
        if (!empty($this->input->post('id'))) {
    // update oppounity
    $result_id = $this->Common_model->updateRecords('oppounity', $insert_data, ['id' => $this->input->post('id')]);
 
    // fetch oppounity details (to get user_id)
    $oppData = $this->Common_model->getSingleRecordById('oppounity', ['id' => $this->input->post('id')]);
 
    if (!empty($oppData['user_id'])) {
        // update customerlist plan_id by user_id
        $this->Common_model->updateRecords('customerlist', ['plan_id' => $insert_data['plan_id']], ['id' => $oppData['user_id']]);
 
        // fetch customer info
        $customer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $oppData['user_id']]);
        if (!empty($customer['email'])) {
            // Get plan name
            $plan = $this->Common_model->getSingleRecordById('plan', ['id' => $insert_data['plan_id']]);
            $planName = !empty($plan['plan_name']) ? $plan['plan_name'] : 'a plan';
 
            $to = $customer['email'];
            $subject = "Plan Updated - Acquimerge";
 
$message = '
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <title>Acquimerge Seller Plan Activation</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f6f6f6;
      margin: 0;
      padding: 0;
    }
    .email-container {
      background: #ffffff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      max-width: 600px;
      margin: 20px auto;
    }
    .email-header {
      background: #FFD200;
      padding: 20px;
      text-align: center;
    }
    .logo {
      max-height: 50px;
    }
    .email-body {
      padding: 30px;
      color: #555;
      font-size: 16px;
      line-height: 1.5;
    }
    .email-body h2 {
      color: #333;
      margin-top: 0;
    }
    .cta-container {
      text-align: center;
      margin: 30px 0;
    }
    .cta-button {
      background: #FFD200;
      color: #000;
      text-decoration: none;
      padding: 14px 28px;
      border-radius: 6px;
      font-weight: bold;
      font-size: 16px;
      display: inline-block;
    }
    .email-footer {
      background: #f0f0f0;
      padding: 15px;
      text-align: center;
      font-size: 13px;
      color: #777;
    }
  </style>
</head>
<body>
  <table class="email-container" align="center" width="100%" cellpadding="0" cellspacing="0">
    <tr>
      <td class="email-header">
        <img src="https://acquimer.com/home/assets/img/companylogo.jpeg" alt="Acquimerge" class="logo" />
      </td>
    </tr>
    <tr>
      <td class="email-body">
        <h2>Welcome to Acquimerge!</h2>
        <p>Dear <strong>' . (isset($customer['full_name']) ? $customer['full_name'] : 'Seller') . '</strong>,</p>
        <p>
          Thank you for choosing <strong>Acquimerge</strong>. Your seller plan has been created successfully.  
          To start posting your opportunities, please complete your plan payment.
        </p>
        <p>
          Once payment is confirmed, you will be able to <strong>post opportunities</strong> and connect with potential buyers and investors.
        </p>

        <div class="cta-container">
          <a href="' . $paymentLink . '" class="cta-button">Complete Payment</a>
        </div>

        <p>
          After payment, you can log in to your dashboard and <strong>post your first opportunity</strong> immediately.
        </p>

        <p>
          If you have any questions, feel free to reach out to our support team at  
          <a href="mailto:support@acquimerge.com">support@acquimerge.com</a>.
        </p>

        <p class="signature">
          Best regards,<br/>
          <strong>The Acquimerge Team</strong>
        </p>
      </td>
    </tr>
    <tr>
      <td class="email-footer">
        © ' . date('Y') . ' Acquimerge. All rights reserved.
      </td>
    </tr>
  </table>
</body>
</html>';

            
            
            
            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: support@acquimerge.com\r\n";
 
            mail($to, $subject, $message, $headers);
        }
    }
}
else {
            // insert oppounity
            $result_id = $this->Common_model->addRecords('oppounity', $insert_data);
 
            // अगर insert के बाद user_id मिलता है तो customerlist update कर सकते हैं
           if ($result_id) {
    // Get oppounity data
    $oppData = $this->Common_model->getSingleRecordById('oppounity', ['id' => $result_id]);
 
    if (!empty($oppData['user_id'])) {
        // Get customer email and name using user_id
        $customer = $this->Common_model->getSingleRecordById('customerlist', ['id' => $oppData['user_id']]);
 
        if (!empty($customer['email'])) {
            // Get plan details using plan_id
            $plan = $this->Common_model->getSingleRecordById('plan', ['id' => $insert_data['plan_id']]);
 
            $planName = !empty($plan['plan_name']) ? $plan['plan_name'] : 'a plan';
 
            $to = $customer['email'];
            $subject = "Plan Assigned Successfully - Acquimerge";
 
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
                    .header { text-align: center; padding-bottom: 20px; }
                    .footer { margin-top: 30px; font-size: 13px; color: #999999; text-align: center; }
                </style>
            </head>
            <body>
                <div class="email-container">
                    <div class="header">
                        <img src="https://acquimer.com/home/assets/img/companylogo.jpeg" alt="Acquimerge Logo" height="50">
                        <h2>Plan Assigned Successfully</h2>
                    </div>
                    <p>Hi <strong>' . (isset($customer['full_name']) ? $customer['full_name'] : 'User') . '</strong>,</p>
                    <p>We are pleased to inform you that the following plan has been assigned to your account:</p>
                    <p><strong>' . htmlspecialchars($planName) . '</strong></p>
                    <p>You can now access the features included in this plan. If you have any questions, feel free to contact our support team.</p>
                    <p>Cheers,<br><strong>Team Acquimerge</strong></p>
                    <div class="footer">
                        &copy; ' . date('Y') . ' Acquimerge. All rights reserved.
                    </div>
                </div>
            </body>
            </html>';
 
            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8\r\n";
            $headers .= "From: support@acquimerge.com\r\n";
 
            // Send the email
            mail($to, $subject, $message, $headers);
 
        } else {
            $this->session->set_flashdata('error_message', 'Email not found for the user.');
        }
    } else {
        $this->session->set_flashdata('error_message', 'User not found in oppounity record.');
    }
 
    // Redirect after everything
    redirect('https://acquimer.com/employeepannel/assingplan');
    return;
}
 
        }
 
        if ($result_id) {
            redirect('https://acquimer.com/employeepannel/assingplan');
        }
    }
 
    // अगर edit view के लिए ID आया है
    if (!empty($id)) {
        $whr = ['id' => $id];
        $data['tax_data'] = $this->Common_model->getSingleRecordById('oppounity', $whr);
    }
 
    $this->load->view('addlisting', $data);
}
 


public function createcustomer($id = "")
{
    show_error('Access denied. Customer management is restricted to the Admin panel.', 403);
}
public function index() {
    $data = array();
    
    if (!empty($_POST)) {
        $email    = trim((string)$this->input->post('email', TRUE));
        $plain_pw = (string)$this->input->post('password');

        $chkreturnrequest = $this->Common_model->getSingleRecordById('employee', array('email' => $email));
        $pw_ok = false;
        if ($chkreturnrequest && !empty($chkreturnrequest['password'])) {
            $stored = (string)$chkreturnrequest['password'];
            if (password_verify($plain_pw, $stored)) {
                $pw_ok = true;
            } elseif (preg_match('/^[a-f0-9]{32}$/i', $stored) && hash_equals(strtolower($stored), md5($plain_pw))) {
                $pw_ok = true;
                $this->Common_model->updateRecords(
                    'employee',
                    array('password' => password_hash($plain_pw, PASSWORD_DEFAULT)),
                    array('id' => (int)$chkreturnrequest['id'])
                );
            }
        }

        if ($pw_ok) {
            if ((int)$chkreturnrequest['status'] === 1) {
                $this->session->sess_regenerate(TRUE);
                unset($chkreturnrequest['password'], $chkreturnrequest['c_password']);
                $this->session->set_userdata(EMPLOYEE_SESSION, $chkreturnrequest);
                $data['success'] = "Successfully logged in";
                redirect(base_url('alllisting'));


                // Check user role and redirect accordingly
               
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


	
	
	
	
	public function aboutus($id="")
	{
		 $data = array();
		   $userdata = $this->session->userdata(EMPLOYEE_SESSION);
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
            redirect('https://acquimer.com/brokerpannel/Welcome/aboutus/1');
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
		   $userdata = $this->session->userdata(EMPLOYEE_SESSION);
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
            redirect('https://acquimer.com/brokerpannel/Welcome/privacypolicy/1');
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
		   $userdata = $this->session->userdata(EMPLOYEE_SESSION);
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
            redirect('https://acquimer.com/brokerpannel/Welcome/frauddisclaim/1');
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
		   $userdata = $this->session->userdata(EMPLOYEE_SESSION);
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
            redirect('https://acquimer.com/brokerpannel/Welcome/termcondition/1');
        } 

		}
		if(!empty($id))
		{
			$whr = array('id'=>$id);
			$data['tax_data'] = $this->Common_model->getSingleRecordById('termcondition', $whr);
	    
		}
	  
    		$this->load->view('termcondition',$data);
	}




    
   
	
	

    

	
  	
	
	
	public function change_status(){
        $this->output->set_status_header(403)
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 0, 'msg' => 'Unauthorized.')));
        return;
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
		$this->session->unset_userdata(EMPLOYEE_SESSION);
		$this->session->sess_destroy();
		if (!headers_sent()) {
			$cookieName = $this->config->item('sess_cookie_name') ?: 'am_emp_sess';
			$cookiePath = $this->config->item('cookie_path') ?: '/employeepannel';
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
