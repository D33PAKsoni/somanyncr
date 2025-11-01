<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('feedback_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library(array('form_validation', 'session'));
        $this->load->library('email');
    }

    public function index() {
        $this->load->view('home/inner/feedback/submit_form');
    }

    public function submit() {
        // Set validation rules
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('user_type', 'User Type', 'required');
        $this->form_validation->set_rules('submission_type', 'Submission Type', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('department', 'Department', 'required');
        
        // Conditional validation rules based on user_type
        // if($this->input->post('user_type') == 'Student') {
        //     $this->form_validation->set_rules('department', 'Department', 'required');
        // } else if($this->input->post('user_type') == 'Staff') {
        //     $this->form_validation->set_rules('staff_department', 'Department', 'required');
        // } else if($this->input->post('user_type') == 'Parent') {
        //     $this->form_validation->set_rules('student_name', 'Student\'s Name', 'required');
        // }
        
        // Conditional validation rules based on submission_type
        if($this->input->post('submission_type') == 'Grievance') {
            $this->form_validation->set_rules('grievance_type', 'Grievance Category', 'required');
        } else if($this->input->post('submission_type') == 'Feedback') {
            $this->form_validation->set_rules('feedback_type', 'Feedback Category', 'required');
        } else if($this->input->post('submission_type') == 'Suggestion') {
            $this->form_validation->set_rules('suggestion_type', 'Suggestion Category', 'required');
        }
        
        if($this->form_validation->run() === FALSE) {
            // Form validation failed
            $this->load->view('home/inner/feedback/submit_form');
        } else {
            // Generate unique reference number
            $reference_number = 'REF-' . date('Ymd') . '-' . random_string('numeric', 4);
            
            // Prepare data for insertion
            $data = array(
                'reference_number' => $reference_number,
                'full_name' => $this->input->post('full_name'),
                'user_type' => $this->input->post('user_type'),
                'submission_type' => $this->input->post('submission_type'),
                'description' => $this->input->post('description'),
                'contact_email' => $this->input->post('contact_email'),
                'contact_phone' => $this->input->post('contact_phone'),
                'department' => $this->input->post('department'),
            );
            
            // Add conditional fields based on user_type
            // if($data['user_type'] == 'Student') {
            //     $data['department'] = $this->input->post('department');
            // } else if($data['user_type'] == 'Staff') {
            //     $data['staff_department'] = $this->input->post('staff_department');
            //     $data['designation'] = $this->input->post('designation');
            // } else if($data['user_type'] == 'Parent') {
            //     $data['student_name'] = $this->input->post('student_name');
            // }
            
            // Add conditional fields based on submission_type
            if($data['submission_type'] == 'Grievance') {
                $data['grievance_type'] = $this->input->post('grievance_type');
            } else if($data['submission_type'] == 'Feedback') {
                $data['feedback_type'] = $this->input->post('feedback_type');
            } else if($data['submission_type'] == 'Suggestion') {
                $data['suggestion_type'] = $this->input->post('suggestion_type');
            }
            
            
            
            
// Prepare email content
$email_message = "
    <h1>New Form Submission</h1>
    <p><strong>Reference Number:</strong> " . $data['reference_number'] . "</p>
    <p><strong>Full Name:</strong> " . $data['full_name'] . "</p>
    <p><strong>User Type:</strong> " . $data['user_type'] . "</p>
    <p><strong>Submission Type:</strong> " . $data['submission_type'] . "</p>
    <p><strong>Description:</strong> " . nl2br($data['description']) . "</p>
    <p><strong>Contact Email:</strong> " . $data['contact_email'] . "</p>
    <p><strong>Contact Phone:</strong> " . $data['contact_phone'] . "</p>
    <p><strong>Department:</strong> " . $data['department'] . "</p>
";

// Add conditional fields based on user_type
// if ($data['user_type'] == 'Student') {
//     $email_message .= "<p><strong>Department:</strong> " . $data['department'] . "</p>";
// } else if ($data['user_type'] == 'Staff') {
//     $email_message .= "<p><strong>Staff Department:</strong> " . $data['staff_department'] . "</p>";
//     $email_message .= "<p><strong>Designation:</strong> " . $data['designation'] . "</p>";
// } else if ($data['user_type'] == 'Parent') {
//     $email_message .= "<p><strong>Student Name:</strong> " . $data['student_name'] . "</p>";
// }

// Add conditional fields based on submission_type
if ($data['submission_type'] == 'Grievance') {
    $email_message .= "<p><strong>Grievance Type:</strong> " . $data['grievance_type'] . "</p>";
} else if ($data['submission_type'] == 'Feedback') {
    $email_message .= "<p><strong>Feedback Type:</strong> " . $data['feedback_type'] . "</p>";
} else if ($data['submission_type'] == 'Suggestion') {
    $email_message .= "<p><strong>Suggestion Type:</strong> " . $data['suggestion_type'] . "</p>";
}

// Email Settings
$to_email = ['mabom34179@cigidea.com', 'krishnadeepaksoni@gmail.com']; // Replace with email you want to send to
$from_email = 'grievance@somanyncr.in'; // Replace with the same email you added to config

// Prepare the Email
$this->email->from($from_email, 'SITM Grievance Portal');
$this->email->to($to_email);
$this->email->subject($data['submission_type']);
$this->email->message($email_message);            
            
                    // Send the Email
                  if ($this->email->send()) {
                     // Email sent successfully
                    //  echo "<script> alert('Email sent successfully!')</script>";
                  } else {
                     // Email sending failed
                    //   echo "<script>alert('Failed to send email. Error: ' . $this->email->print_debugger() . </script>";
                  }
                        
            
            
            
            
            
            
            
            
            // Insert data
            $result = $this->feedback_model->insert_submission($data);
            
            if($result) {
                // Success
                $this->session->set_flashdata('success', 'Your submission has been received. Your reference number is: ' . $reference_number);
                redirect('feedback/success/' . $reference_number);
            } else {
                // Error
                $this->session->set_flashdata('error', 'There was a problem submitting your form. Please try again.');
                $this->load->view('home/inner/feedback/submit_form');
            }
        }
    }
    
    public function success($reference_number) {
        $data['reference_number'] = $reference_number;
        $this->load->view('home/inner/feedback/success', $data);
    }
    
    public function track() {
        $this->load->view('home/inner/feedback/track_form');
    }
    
    public function check_status() {
        $reference_number = $this->input->post('reference_number');
        
        $this->form_validation->set_rules('reference_number', 'Reference Number', 'required');
        
        if($this->form_validation->run() === FALSE) {
            $this->load->view('home/inner/feedback/track_form');
        } else {
            $submission = $this->feedback_model->get_submission_by_reference($reference_number);
            
            if($submission) {
                $data['submission'] = $submission;
                $this->load->view('home/inner/feedback/submission_details', $data);
            } else {
                $this->session->set_flashdata('error', 'No submission found with the provided reference number.');
                redirect('home/inner/feedback/track');
            }
        }
    }
}