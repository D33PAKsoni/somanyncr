<?php
// Controller: Contact.php (application/controllers/Contact.php)
class Contact extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('email');
        $this->load->helper('form');
        $this->load->library('form_validation');
    }
    
    public function send_email() {
        // Set validation rules - adjust field names based on your image
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('phone', 'Phone', 'required|trim');
        $this->form_validation->set_rules('subject', 'Subject', 'required|trim');
        $this->form_validation->set_rules('message', 'Message', 'required|trim');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'status' => 'error',
                'message' => validation_errors()
            );
        } else {
            // Get form data
            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $subject = $this->input->post('subject');
            $message = $this->input->post('message');
            
            // Prepare email content
            $email_message = "
            <h3>New Inquiry Form Submission</h3>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Message:</strong></p>
            <p>{$message}</p>
            ";
            
            // Configure email
            $this->email->from('grievance@somanyncr.in', 'SITM Enquiry');
            $this->email->to('somanyitmncr@gmail.com'); // Replace with your email
            $this->email->subject($subject);
            $this->email->message($email_message);
            $this->email->set_mailtype('html');
            
            if ($this->email->send()) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Thank you! Your enquiry has been sent successfully.'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Sorry, there was an error enquiry your message. Please try again.'
                );
            }
        }
        
        // Return JSON response for AJAX
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}
?>