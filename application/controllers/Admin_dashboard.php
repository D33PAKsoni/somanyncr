<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('feedback_model');
        $this->load->library('pagination');
        
        // Add admin authentication check
        $this->check_admin_login();
    }
    
    // Check if admin is logged in
    private function check_admin_login() {
        // Check if admin session exists
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }
    
    // Default method - shows grievances
    public function index() {
        $this->grievances();
    }
    
    // Grievances tab
    public function grievances() {
        // Pagination config
        $config = $this->get_pagination_config();
        $config['base_url'] = base_url('admin/dashboard/grievances');
        $config['total_rows'] = $this->feedback_model->count_grievances();
        $this->pagination->initialize($config);
        
        // Get page number from URL
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        
        // Get data
        $data['grievances'] = $this->feedback_model->get_grievances($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        $data['active_tab'] = 'grievances';
        
        // Load views using your directory structure

        $this->load->view('home/inner/admin/dashboard', $data);

    }
    
    // Feedback tab
    public function feedbacks() {
        // Pagination config
        $config = $this->get_pagination_config();
        $config['base_url'] = base_url('admin/dashboard/feedbacks');
        $config['total_rows'] = $this->feedback_model->count_feedbacks();
        $this->pagination->initialize($config);
        
        // Get page number from URL
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        
        // Get data
        $data['feedbacks'] = $this->feedback_model->get_feedbacks($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        $data['active_tab'] = 'feedbacks';
        
        // Load views using your directory structure

        $this->load->view('home/inner/admin/dashboard', $data);

    }
    
    // Suggestions tab
    public function suggestions() {
        // Pagination config
        $config = $this->get_pagination_config();
        $config['base_url'] = base_url('admin/dashboard/suggestions');
        $config['total_rows'] = $this->feedback_model->count_suggestions();
        $this->pagination->initialize($config);
        
        // Get page number from URL
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        
        // Get data
        $data['suggestions'] = $this->feedback_model->get_suggestions($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        $data['active_tab'] = 'suggestions';
        
        // Load views using your directory structure

        $this->load->view('home/inner/admin/dashboard', $data);

    }
    
    // Common pagination config
    private function get_pagination_config() {
        $config['per_page'] = 10;
        $config['uri_segment'] = 4; // For admin/dashboard/type/page
        $config['num_links'] = 2;
        
        // Pagination styling
        $config['full_tag_open'] = '<div class="pagination">';
        $config['full_tag_close'] = '</div>';
        
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<span class="page-link">';
        $config['first_tag_close'] = '</span>';
        
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<span class="page-link">';
        $config['last_tag_close'] = '</span>';
        
        $config['next_link'] = '&raquo;';
        $config['next_tag_open'] = '<span class="page-link">';
        $config['next_tag_close'] = '</span>';
        
        $config['prev_link'] = '&laquo;';
        $config['prev_tag_open'] = '<span class="page-link">';
        $config['prev_tag_close'] = '</span>';
        
        $config['cur_tag_open'] = '<span class="current-page">';
        $config['cur_tag_close'] = '</span>';
        
        $config['num_tag_open'] = '<span class="page-link">';
        $config['num_tag_close'] = '</span>';
        
        return $config;
    }
}