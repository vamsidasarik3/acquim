<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Common_model extends CI_Model {
	function getAllRecords($table){
		$query = $this->db->get($table);
		return $query->result_array();
	}
	
	
	public function update_accept_status($bidId, $status) {
        $this->db->where('id', $bidId);
        return $this->db->update('deals_interest', ['accept_status' => $status]);
    }
	

	function getSingleRecordById($table,$conditions){
		$query = $this->db->get_where($table,$conditions);
		//echo $this->db->last_query();
		return $query->row_array();
	}




   

	function getAllRecordsById($table,$conditions){
		$query = $this->db->get_where($table,$conditions);
		return $query->result_array();
	}

	function getwhere($table,$conditions)
	{
		$query = $this->db->get_where($table,$conditions);
		return $query->result_array();
	}
	function getwhere1($table,$conditions)
	{
		echo "string";
		// $query = $this->db->get_where($table,$conditions);
		// return $query->result_array();
	}
	function getAllRecordsOrderById($table, $field, $short, $conditions){

		$this->db->order_by($field, $short);

		$query = $this->db->get_where($table,$conditions);

		return $query->result_array();
	}

	function addRecords($table,$post_data){
		$this->db->insert($table,$post_data); 
		return $this->db->insert_id();
	}

	function insertMultiple($table, $data){
		$this->db->insert_batch($table, $data); 
	}

	function updateRecords($table, $post_data, $where_condition){
		$this->db->where($where_condition);
		//echo $this->db->last_query();die();
		return $this->db->update($table, $post_data); 
	}

	public function updateData($tab,$data,$whr){

		$this->db->update($tab,$data,$whr);
		//echo $this->db->last_query(); die();
		return true;
	}

	function deleteRecords($table,$where_condition){
		$this->db->where($where_condition);
		return $this->db->delete($table);
	}
	function getRecordCount($table, $where_condition) 

	{

	    $this->db->where($where_condition);

		$query = $this->db->get($table);

		$rd = $query->num_rows();

		// echo $this->db->last_query(); die();

		return $rd;

	}

	function getSingleRecord($table,$conditions)

	{

		// $this->db->order_by('id','desc');

	   	$query = $this->db->get_where($table,$conditions);

	   	return $query->row_array();

	}

	

   

	
	function uploadfile($key)

	{

	    $message = array();

	    if($_FILES[$key]['size'] > 0)

	    {

	    $config = array(

	            'upload_path' => "./uploads/",

	            'allowed_types' => "gif|jpg|png|jpeg",

	            /*'overwrite' => TRUE*/

	            'max_size' => 500,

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

	            $image_name = $uploadData['file_name'];

	            $message['success'] = 'Your uploaded image file is blank.';

	            return $image_name;

	        }

	        else

	        {

	            return $this->upload->display_errors();

	        }

	    }

	    else

	    {

	        return 'Your uploaded image file is blank.';

	    }

	}
}



