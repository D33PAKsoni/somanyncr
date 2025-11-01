<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grievance extends CI_Controller {

    // public function __construct() {
    //     parent::__construct();
    //     // Load the database and model
    //     $this->load->model('Grievance_model');
    // }
    
    
    public function __construct() {
        parent::__construct();
        $this->load->model('grievance_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('email');
    }

    public function index() {
        // Fetch all grievance records
        // $data['grievances'] = $this->Grievance_model->get_all_grievances();
        
        // Load the view to display grievances in the specified location
        // $this->load->view('home/inner/admin/grievances_list', $data);
                $this->load->view('home/inner/grievance/submit_form');
    }

    public function view_details($id) {
        // Fetch specific grievance details
        $data['grievance'] = $this->Grievance_model->get_grievance_by_id($id);
        
        // Load the view for detailed grievance information
        $this->load->view('home/inner/admin/grievance_details', $data);
    }

    public function filter() {
        // Handle filtering of grievances
        $status = $this->input->post('status');
        $department = $this->input->post('department');

        $filters = [];
        if (!empty($status)) {
            $filters['status'] = $status;
        }
        if (!empty($department)) {
            $filters['department'] = $department;
        }

        $data['grievances'] = $this->Grievance_model->get_filtered_grievances($filters);
        $this->load->view('home/inner/admin/grievances_list', $data);
    }
    
    public function submit() {
        // Set validation rules
        $this->form_validation->set_rules('student_name', 'Name', 'required');
        $this->form_validation->set_rules('student_id', 'Student ID', 'required');
        $this->form_validation->set_rules('department', 'Department', 'required');
        $this->form_validation->set_rules('grievance_type', 'Grievance Type', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('contact_email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('contact_phone', 'Phone', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again with errors
            $this->load->view('home/inner/grievance/submit_form');
        } else {
            // Prepare data for insertion
            $grievance_data = array(
                'student_name' => $this->input->post('student_name'),
                'student_id' => $this->input->post('student_id'),
                'department' => $this->input->post('department'),
                'grievance_type' => $this->input->post('grievance_type'),
                'description' => $this->input->post('description'),
                'contact_email' => $this->input->post('contact_email'),
                'contact_phone' => $this->input->post('contact_phone')
            );
            
            
            
                   // Prepare email content
                    $email_message = "
                      <h1>Grievance Submission</h1>
                      <p><strong>Student Name:</strong> " . $grievance_data['student_name'] . "</p>
                      <p><strong>Student ID:</strong> " . $grievance_data['student_id'] . "</p>
                      <p><strong>Department:</strong> " . $grievance_data['department'] . "</p>
                      <p><strong>Grievance Type:</strong> " . $grievance_data['grievance_type'] . "</p>
                      <p><strong>Description:</strong> " . nl2br($grievance_data['description']) . "</p>
                      <p><strong>Contact Email:</strong> " . $grievance_data['contact_email'] . "</p>
                      <p><strong>Contact Phone:</strong> " . $grievance_data['contact_phone'] . "</p>
                    ";
                                    
                   // Email Settings
                   $to_email = 'grievance@somanyncr.in'; // Replace with email you want to send to
                   $from_email = 'grievance@somanyncr.in'; // Replace with the same email you added to config
                    
                    // Prepare the Email
                   $this->email->from($from_email, 'SITM Grievance Portal');
                   $this->email->to($to_email);
                   $this->email->subject('New Form Submission');
                   $this->email->message($email_message);
                
                    // Send the Email
                  if ($this->email->send()) {
                     // Email sent successfully
                     echo "Email sent successfully!";
                  } else {
                     // Email sending failed
                      echo 'Failed to send email. Error: ' . $this->email->print_debugger();
                  }
            
            
            // Insert grievance and get ID
            $grievance_id = $this->grievance_model->insert_grievance($grievance_data);
            
            // Generate token in the format DDMMYYYY_ID
            $token = date('dmY') . '_' . $grievance_id;
            
            // Load success view with token
            $data['token'] = $token;
            $data['grievance_id'] = $grievance_id;
            $this->load->view('home/inner/grievance/submit_success', $data);
        }
    }    
    
    public function track() {
        $this->load->view('home/inner/grievance/track_form');

    }    
    
    public function check_status() {
        $token = $this->input->post('token');
        
        // Validate token format
        if (!preg_match('/^\d{8}_\d+$/', $token)) {
            $data['error'] = 'Invalid token format. Please enter a valid token.';
            $this->load->view('home/inner/grievance/track_form', $data);
            return;
        }
        
        // Extract grievance ID from token
        $parts = explode('_', $token);
        $grievance_id = $parts[1];
        
        // Get grievance details
        $grievance = $this->grievance_model->get_grievance_by_id($grievance_id);
        
        if ($grievance) {
            $data['grievance'] = $grievance;
            $this->load->view('home/inner/grievance/status_details', $data);
        } else {
            $data['error'] = 'Grievance not found. Please check your token and try again.';
            $this->load->view('home/inner/grievance/track_form', $data);
        }
    }    
    
    
    
    
    
}














// <?php
// defined('BASEPATH') OR exit('No direct script access allowed');

// class Grievance extends CI_Controller {

    
//     /**
//      * Default view - shows the grievance submission form
//      */
//     public function index() {
//         $this->load->view('templates/header');
//         $this->load->view('grievance/submit_form');
//         $this->load->view('templates/footer');
//     }
    
//     /**
//      * Handle the submission of a new grievance
//      */
//     public function submit() {
//         // Set validation rules
//         $this->form_validation->set_rules('student_name', 'Name', 'required');
//         $this->form_validation->set_rules('student_id', 'Student ID', 'required');
//         $this->form_validation->set_rules('department', 'Department', 'required');
//         $this->form_validation->set_rules('grievance_type', 'Grievance Type', 'required');
//         $this->form_validation->set_rules('description', 'Description', 'required');
//         $this->form_validation->set_rules('contact_email', 'Email', 'required|valid_email');
//         $this->form_validation->set_rules('contact_phone', 'Phone', 'required');
        
//         if ($this->form_validation->run() === FALSE) {
//             // Validation failed, show form again with errors
//             $this->load->view('templates/header');
//             $this->load->view('grievance/submit_form');
//             $this->load->view('templates/footer');
//         } else {
//             // Prepare data for insertion
//             $grievance_data = array(
//                 'student_name' => $this->input->post('student_name'),
//                 'student_id' => $this->input->post('student_id'),
//                 'department' => $this->input->post('department'),
//                 'grievance_type' => $this->input->post('grievance_type'),
//                 'description' => $this->input->post('description'),
//                 'contact_email' => $this->input->post('contact_email'),
//                 'contact_phone' => $this->input->post('contact_phone')
//             );
            
//             // Insert grievance and get ID
//             $grievance_id = $this->grievance_model->insert_grievance($grievance_data);
            
//             // Generate token in the format DDMMYYYY_ID
//             $token = date('dmY') . '_' . $grievance_id;
            
//             // Load success view with token
//             $data['token'] = $token;
//             $data['grievance_id'] = $grievance_id;
            
//             $this->load->view('templates/header');
//             $this->load->view('grievance/submit_success', $data);
//             $this->load->view('templates/footer');
//         }
//     }
    
//     /**
//      * Show the status tracking form
//      */
//     public function track() {
//         $this->load->view('templates/header');
//         $this->load->view('grievance/track_form');
//         $this->load->view('templates/footer');
//     }
    
//     /**
//      * Process the tracking request
//      */
//     public function check_status() {
//         $token = $this->input->post('token');
        
//         // Validate token format
//         if (!preg_match('/^\d{8}_\d+$/', $token)) {
//             $data['error'] = 'Invalid token format. Please enter a valid token.';
//             $this->load->view('templates/header');
//             $this->load->view('grievance/track_form', $data);
//             $this->load->view('templates/footer');
//             return;
//         }
        
//         // Extract grievance ID from token
//         $parts = explode('_', $token);
//         $grievance_id = $parts[1];
        
//         // Get grievance details
//         $grievance = $this->grievance_model->get_grievance_by_id($grievance_id);
        
//         if ($grievance) {
//             $data['grievance'] = $grievance;
//             $this->load->view('templates/header');
//             $this->load->view('grievance/status_details', $data);
//             $this->load->view('templates/footer');
//         } else {
//             $data['error'] = 'Grievance not found. Please check your token and try again.';
//             $this->load->view('templates/header');
//             $this->load->view('grievance/track_form', $data);
//             $this->load->view('templates/footer');
//         }
//     }
    
//     /**
//      * Show all grievances by a student ID
//      */
//     public function my_grievances() {
//         $student_id = $this->input->post('student_id');
        
//         if ($student_id) {
//             $data['grievances'] = $this->grievance_model->get_grievances_by_student_id($student_id);
//             $data['student_id'] = $student_id;
            
//             $this->load->view('templates/header');
//             $this->load->view('grievance/my_grievances', $data);
//             $this->load->view('templates/footer');
//         } else {
//             $this->load->view('templates/header');
//             $this->load->view('grievance/student_id_form');
//             $this->load->view('templates/footer');
//         }
//     }
    
//     /**
//      * Admin section to view and manage all grievances (would typically have authentication)
//      */
//     public function admin() {
//         // Note: In a real application, this would have proper authentication
        
//         $status = $this->input->get('status');
        
//         if ($status && in_array($status, array('Pending', 'Resolved', 'Rejected'))) {
//             $data['grievances'] = $this->grievance_model->get_grievances_by_status($status);
//         } else {
//             $data['grievances'] = $this->grievance_model->get_all_grievances();
//         }
        
//         $data['current_status'] = $status ? $status : 'All';
        
//         $this->load->view('templates/header');
//         $this->load->view('grievance/admin_view', $data);
//         $this->load->view('templates/footer');
//     }
    
//     /**
//      * Update the status of a grievance (admin function)
//      */
//     public function update_status($id) {
//         // Note: In a real application, this would have proper authentication
        
//         $this->form_validation->set_rules('status', 'Status', 'required');
//         $this->form_validation->set_rules('resolution_details', 'Resolution Details', 'required');
        
//         if ($this->form_validation->run() === FALSE) {
//             // Get the grievance for the form
//             $data['grievance'] = $this->grievance_model->get_grievance_by_id($id);
            
//             $this->load->view('templates/header');
//             $this->load->view('grievance/update_status_form', $data);
//             $this->load->view('templates/footer');
//         } else {
//             $update_data = array(
//                 'status' => $this->input->post('status'),
//                 'resolution_details' => $this->input->post('resolution_details')
//             );
            
//             // Add resolved date if status is Resolved
//             if ($this->input->post('status') === 'Resolved') {
//                 $update_data['resolved_date'] = date('Y-m-d H:i:s');
//             }
            
//             $this->grievance_model->update_grievance_status($id, $update_data);
            
//             redirect('grievance/admin');
//         }
//     }
// }















// <?php
// defined('BASEPATH') OR exit('No direct script access allowed');

// class Grievance extends CI_Controller {

//     public function __construct() {
//         parent::__construct();
//         // Load the database and model
//         $this->load->model('Grievance_model');
//     }

//     public function index() {
//         // Fetch all grievance records
//         $data['grievances'] = $this->Grievance_model->get_all_grievances();
        
//         // Load the view to display grievances in the specified location
//         $this->load->view('home/inner/admin/grievances_list', $data);
//     }

//     public function view_details($id) {
//         // Fetch specific grievance details
//         $data['grievance'] = $this->Grievance_model->get_grievance_by_id($id);
        
//         // Load the view for detailed grievance information
//         $this->load->view('home/inner/admin/grievance_details', $data);
//     }

//     public function filter() {
//         // Handle filtering of grievances
//         $status = $this->input->post('status');
//         $department = $this->input->post('department');

//         $filters = [];
//         if (!empty($status)) {
//             $filters['status'] = $status;
//         }
//         if (!empty($department)) {
//             $filters['department'] = $department;
//         }

//         $data['grievances'] = $this->Grievance_model->get_filtered_grievances($filters);
//         $this->load->view('home/inner/admin/grievances_list', $data);
//     }
// }






