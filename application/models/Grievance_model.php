<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Grievance_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_grievances($limit = 10, $offset = 0) {
        // Fetch all grievances, ordered by most recent first
        $query = $this->db->limit($limit, $offset)->order_by('submitted_date', 'DESC')
                          ->get('grievance');
        return $query->result();
    }

    public function get_grievance_by_id($id) {
        // Fetch a specific grievance by its ID
        $query = $this->db->where('id', $id)
                          ->get('grievance');
        return $query->row();
    }

    public function get_filtered_grievances($filters = []) {
        // Optional method for filtering grievances
        if (!empty($filters)) {
            foreach ($filters as $key => $value) {
                $this->db->where($key, $value);
            }
        }
        
        $query = $this->db->order_by('submitted_date', 'DESC')
                          ->get('grievance');
        return $query->result();
    }
    
    public function insert_grievance($data) {
        $this->db->insert('grievance', $data);
        return $this->db->insert_id();
    }
    
    
     public function update_grievance($id, $status, $resolution_details, $resolved_date) {
            $data = array(
                'status' => $status,
                'resolution_details' => $resolution_details
            );
            
            // Add resolved_date if it's not NULL
            if ($resolved_date !== NULL) {
                $data['resolved_date'] = $resolved_date;
            }
            
            $this->db->where('id', $id);
            return $this->db->update('grievance', $data);
        }    
    
    
    

}








    /**
     * Insert a new grievance into the database
     * 
     * @param array $data Grievance data to be inserted
     * @return int The inserted grievance ID
     */

    

    
    /**
     * Get all grievances submitted by a student ID
     */
    // public function get_grievances_by_student_id($student_id) {
    //     $this->db->where('student_id', $student_id);
    //     $this->db->order_by('submitted_date', 'DESC');
    //     $query = $this->db->get('grievance');
    //     return $query->result_array();
    // }
    
    /**
     * Update the status and resolution details of a grievance
     * 
     * @param int $id Grievance ID
     * @param array $data Update data (status, resolution_details, resolved_date)
     * @return bool Success or failure
     */
    // public function update_grievance_status($id, $data) {
    //     $this->db->where('id', $id);
    //     return $this->db->update('grievance', $data);
    // }
    
    /**
     * Get all grievances (for admin view)
     * 
     * @return array List of all grievances
     */
    // public function get_all_grievances() {
    //     $this->db->order_by('submitted_date', 'DESC');
    //     $query = $this->db->get('grievance');
    //     return $query->result_array();
    // }
    
    /**
     * Get grievances filtered by status
     * 
     * @param string $status Status to filter by
     * @return array List of filtered grievances
     */
     
    // public function get_grievances_by_status($status) {
    //     $this->db->where('status', $status);
    //     $this->db->order_by('submitted_date', 'DESC');
    //     $query = $this->db->get('grievance');
    //     return $query->result_array();
    // }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
//     <?php
// defined('BASEPATH') OR exit('No direct script access allowed');

// class Grievance_model extends CI_Model {

//     public function __construct() {
//         parent::__construct();
//         $this->load->database();
//     }

//     public function get_all_grievances() {
//         // Fetch all grievances, ordered by most recent first
//         $query = $this->db->order_by('submitted_date', 'DESC')
//                           ->get('grievance');
//         return $query->result();
//     }

//     public function get_grievance_by_id($id) {
//         // Fetch a specific grievance by its ID
//         $query = $this->db->where('id', $id)
//                           ->get('grievance');
//         return $query->row();
//     }

//     public function get_filtered_grievances($filters = []) {
//         // Optional method for filtering grievances
//         if (!empty($filters)) {
//             foreach ($filters as $key => $value) {
//                 $this->db->where($key, $value);
//             }
//         }
        
//         $query = $this->db->order_by('submitted_date', 'DESC')
//                           ->get('grievance');
//         return $query->result();
//     }
// }
    
    
    
    
    
    
    
    