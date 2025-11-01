<?php
class Admin_model extends MY_Model {

    protected $table = 'admins'; // Your admins table name

    public function verifyUser($username, $password) {
        // Fetch the user by username
        $this->db->where('username', $username);
        $query = $this->db->get($this->table);

        if ($query->num_rows() == 1) {
            $user = $query->row_array();
            // Compare plain text passwords
            if ($password === $user['password']) {
                return $user; // Return user data if password matches
            }
        }
        return false; // Return false if user not found or password doesn't match
    }
    
    
}