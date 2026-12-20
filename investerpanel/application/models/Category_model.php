
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller {

    public function create()
    {
        $this->load->model('Category_model'); // Model load karo
        $data['categories'] = $this->Category_model->get_categories(); // Category fetch karo
        
        $this->load->view('createsubcategory', $data); // View load karo
    }
}
