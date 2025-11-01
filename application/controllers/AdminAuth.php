<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminAuth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model'); // Load the admin model
        $this->load->helper('url'); // Load URL helper
        $this->load->library('session'); // Load session library
        $this->load->model('Grievance_model');
    }

    // public function login() {
    //     // Check if the form is submitted
    //     if ($this->input->post()) {
    //         $username = $this->input->post('username');
    //         $password = $this->input->post('password');

    //         // Verify user credentials
    //         $user = $this->Admin_model->verifyUser($username, $password);

    //         if ($user) {
    //             // Set session data
    //             $this->session->set_userdata('admin_logged_in', true);
    //             $this->session->set_userdata('admin_id', $user['id']);
    //             // redirect('admin/dashboard'); // Redirect to admin dashboard
    //             $data['grievances'] = $this->Grievance_model->get_all_grievances();
        
    //             // Load the view to display grievances in the specified location
    //             $this->load->view('home/inner/admin/dashboard', $data);
    //             return;
    //         } else {
    //             // Show error message
    //             $this->session->set_flashdata('error', 'Invalid username or password');
    //             redirect('admin/login'); // Redirect back to login page
    //         }
    //     }

    //     // Load the login view from the correct directory
    //     $this->load->view('home/inner/admin/login');
    // }
    
    
    
     public function login() {
        // Check if the form is submitted
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            // Verify user credentials
            $user = $this->Admin_model->verifyUser($username, $password);
            if ($user) {
                // Set session data
                $this->session->set_userdata('admin_logged_in', true);
                $this->session->set_userdata('admin_id', $user['id']);
                
                // Redirect to admin dashboard with grievances as default view
                redirect('admin/dashboard'); 
            } else {
                // Show error message
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('admin/login'); // Redirect back to login page
            }
        }
        // Load the login view from the correct directory
        $this->load->view('home/inner/admin/login');
    }

    public function logout() {
        // Destroy session and redirect to login page
        $this->session->unset_userdata('admin_logged_in');
        $this->session->unset_userdata('admin_id');
        redirect('admin/login');
    }
    
    public function check_status() {
        
        // $token = $token ?: $this->input->post('token');
            $token = $this->input->post('token');
        if (!$token) {
            $data['error'] = 'No tracking token provided';
            // $this->load->view('track_grievance', $data);
            $this->load->view('home/inner/grievance/status_details', $data);
            return;
        }
        

        
        // // Validate token format
        // if (!preg_match('/^\d{8}_\d+$/', $token)) {
        //     $data['error'] = 'Invalid token format. Please enter a valid token.';
        //     $this->load->view('home/inner/grievance/track_form', $data);
        //     return;
        // }
        
        // // Extract grievance ID from token
        // $parts = explode('_', $token);
        // $grievance_id = $parts[1];
        
        // // Get grievance details
        // $grievance = $this->grievance_model->get_grievance_by_id($grievance_id);
        
        // if ($grievance) {
        //     $data['grievance'] = $grievance;
        //     $this->load->view('home/inner/grievance/status_details', $data);
        // } else {
        //     $data['error'] = 'Grievance not found. Please check your token and try again.';
        //     $this->load->view('home/inner/grievance/track_form', $data);
        // }
    }    
    
    
    //  public function index() {
    //     // Fetch all grievance records
    //     $data['grievances'] = $this->Grievance_model->get_all_grievances();
        
    //     // Load the view to display grievances in the specified location
    //     $this->load->view('home/inner/admin/dashboard', $data);
    // }

    // public function view_details($id) {
    //     // Fetch specific grievance details
    //     $data['grievance'] = $this->Grievance_model->get_grievance_by_id($id);
        
    //     // Load the view for detailed grievance information
    //     $this->load->view('home/inner/admin/grievance_details', $data);
    // }

    // public function filter() {
    //     // Handle filtering of grievances
    //     $status = $this->input->post('status');
    //     $department = $this->input->post('department');

    //     $filters = [];
    //     if (!empty($status)) {
    //         $filters['status'] = $status;
    //     }
    //     if (!empty($department)) {
    //         $filters['department'] = $department;
    //     }

    //     $data['grievances'] = $this->Grievance_model->get_filtered_grievances($filters);
    //     $this->load->view('home/inner/admin/grievances_list', $data);
    // }
    
    
}