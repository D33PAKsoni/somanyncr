<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Insert a new submission
     * 
     * @param array $data The data to be inserted
     * @return bool True on success, false on failure
     */
    public function insert_submission($data) {
        return $this->db->insert('feedback_submissions', $data);
    }
    
    /**
     * Get a submission by its reference number
     * 
     * @param string $reference_number The reference number to search for
     * @return array|bool The submission data as an array, or false if not found
     */
    public function get_submission_by_reference($reference_number) {
        $query = $this->db->get_where('feedback_submissions', array('reference_number' => $reference_number));
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return false;
    }
    
    /**
     * Get all submissions with optional filtering
     * 
     * @param array $filters Optional filters to apply
     * @param int $limit Optional limit on number of results
     * @param int $offset Optional offset for pagination
     * @return array Array of submissions
     */
    public function get_submissions($filters = array(), $limit = null, $offset = 0) {
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if ($value !== '') {
                    $this->db->where($key, $value);
                }
            }
        }
        
        $this->db->order_by('submission_date', 'DESC');
        
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get('feedback_submissions');
        return $query->result_array();
    }
    
    /**
     * Count submissions with optional filtering
     * 
     * @param array $filters Optional filters to apply
     * @return int Number of matching submissions
     */
    public function count_submissions($filters = array()) {
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                if ($value !== '') {
                    $this->db->where($key, $value);
                }
            }
        }
        
        return $this->db->count_all_results('feedback_submissions');
    }
    
    /**
     * Update a submission
     * 
     * @param string $reference_number The reference number of the submission to update
     * @param array $data The data to update
     * @return bool True on success, false on failure
     */
    public function update_submission($reference_number, $data) {
        $this->db->where('reference_number', $reference_number);
        return $this->db->update('feedback_submissions', $data);
    }
    
    /**
     * Delete a submission
     * 
     * @param string $reference_number The reference number of the submission to delete
     * @return bool True on success, false on failure
     */
    public function delete_submission($reference_number) {
        $this->db->where('reference_number', $reference_number);
        return $this->db->delete('feedback_submissions');
    }
    
    /**
     * Get statistics about submissions
     * 
     * @return array Statistics data
     */
    public function get_statistics() {
        // Total submissions
        $stats['total'] = $this->db->count_all('feedback_submissions');
        
        // Submissions by type
        $this->db->select('submission_type, COUNT(*) as count');
        $this->db->group_by('submission_type');
        $query = $this->db->get('feedback_submissions');
        $stats['by_type'] = array();
        
        foreach ($query->result() as $row) {
            $stats['by_type'][$row->submission_type] = $row->count;
        }
        
        // Submissions by status
        $this->db->select('status, COUNT(*) as count');
        $this->db->group_by('status');
        $query = $this->db->get('feedback_submissions');
        $stats['by_status'] = array();
        
        foreach ($query->result() as $row) {
            $stats['by_status'][$row->status] = $row->count;
        }
        
        // Submissions by user type
        $this->db->select('user_type, COUNT(*) as count');
        $this->db->group_by('user_type');
        $query = $this->db->get('feedback_submissions');
        $stats['by_user_type'] = array();
        
        foreach ($query->result() as $row) {
            $stats['by_user_type'][$row->user_type] = $row->count;
        }
        
        return $stats;
    }
    
    /**
     * Get recent submissions
     * 
     * @param int $limit Number of submissions to retrieve
     * @return array Array of recent submissions
     */
    public function get_recent_submissions($limit = 5) {
        $this->db->order_by('submission_date', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get('feedback_submissions');
        return $query->result_array();
    }
    
    
    
    
    
    
    // Get grievance entries with pagination
    public function get_grievances($limit, $offset) {
        $this->db->select('id, full_name, user_type, department, grievance_type, description, contact_email, contact_phone');
        $this->db->from('feedback_submissions');
        $this->db->where('submission_type', 'Grievance');
        $this->db->limit($limit, $offset);
        $this->db->order_by('submission_date', 'DESC');
        
        return $this->db->get()->result();
    }
    
    // Get feedback entries with pagination
    public function get_feedbacks($limit, $offset) {
        $this->db->select('id, full_name, user_type, department, feedback_type, description');
        $this->db->from('feedback_submissions');
        $this->db->where('submission_type', 'Feedback');
        $this->db->limit($limit, $offset);
        $this->db->order_by('submission_date', 'DESC');
        
        return $this->db->get()->result();
    }
    
    // Get suggestion entries with pagination
    public function get_suggestions($limit, $offset) {
        $this->db->select('id, full_name, user_type, department, suggestion_type, description');
        $this->db->from('feedback_submissions');
        $this->db->where('submission_type', 'Suggestion');
        $this->db->limit($limit, $offset);
        $this->db->order_by('submission_date', 'DESC');
        
        return $this->db->get()->result();
    }
    
    // Count total grievances
    public function count_grievances() {
        $this->db->where('submission_type', 'Grievance');
        return $this->db->count_all_results('feedback_submissions');
    }
    
    // Count total feedbacks
    public function count_feedbacks() {
        $this->db->where('submission_type', 'Feedback');
        return $this->db->count_all_results('feedback_submissions');
    }
    
    // Count total suggestions
    public function count_suggestions() {
        $this->db->where('submission_type', 'Suggestion');
        return $this->db->count_all_results('feedback_submissions');
    }    
    
    
    
    
}