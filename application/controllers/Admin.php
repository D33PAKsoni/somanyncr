<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session'); // Load session library
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login'); // Redirect to login if not authenticated
        }
    }

    public function index() {
        // Load the admin dashboard view from the correct directory
        $this->load->view('home/inner/admin/dashboard');
    }
    

    
    
}