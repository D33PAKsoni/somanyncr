<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_images($category = 'all', $limit = 12, $offset = 0) {
        $this->db->select('*');
        $this->db->from('images');
        
        if ($category != 'all') {
            $this->db->where('category', $category);
        }
        
        $this->db->where('status', 'active'); // Only active images
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_images_count($category = 'all') {
        $this->db->from('images');
        
        if ($category != 'all') {
            $this->db->where('category', $category);
        }
        
        $this->db->where('status', 'active');
        return $this->db->count_all_results();
    }

    public function get_image_by_id($id) {
        $this->db->select('*');
        $this->db->from('images');
        $this->db->where('id', $id);
        $this->db->where('status', 'active');
        
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_categories_with_count() {
        $this->db->select('category, COUNT(*) as count');
        $this->db->from('images');
        $this->db->where('status', 'active');
        $this->db->group_by('category');
        
        $query = $this->db->get();
        return $query->result_array();
    }
}