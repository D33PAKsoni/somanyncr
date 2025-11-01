<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get videos with pagination
     */
    public function get_videos($limit, $offset) {
        $this->db->select('*');
        $this->db->from('videos');
        $this->db->where('status', 'active');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Count total videos
     */
    public function count_videos() {
        $this->db->where('status', 'active');
        return $this->db->count_all_results('videos');
    }

    /**
     * Get single video by ID
     */
    public function get_video($id) {
        $this->db->select('*');
        $this->db->from('videos');
        $this->db->where('id', $id);
        $this->db->where('status', 'active');
        
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Search videos
     */
    public function search_videos($search_term, $limit, $offset) {
        $this->db->select('*');
        $this->db->from('videos');
        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->like('title', $search_term);
        $this->db->or_like('description', $search_term);
        $this->db->or_like('tags', $search_term);
        $this->db->group_end();
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Count search results
     */
    public function count_search_videos($search_term) {
        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->like('title', $search_term);
        $this->db->or_like('description', $search_term);
        $this->db->or_like('tags', $search_term);
        $this->db->group_end();
        
        return $this->db->count_all_results('videos');
    }

    /**
     * Increment video views
     */
    public function increment_views($id) {
        $this->db->where('id', $id);
        $this->db->set('views', 'views + 1', FALSE);
        $this->db->update('videos');
    }

    /**
     * Get related videos
     */
    public function get_related_videos($current_id, $tags, $limit = 6) {
        if (empty($tags)) {
            $this->db->select('*');
            $this->db->from('videos');
            $this->db->where('status', 'active');
            $this->db->where('id !=', $current_id);
            $this->db->order_by('RAND()');
            $this->db->limit($limit);
        } else {
            $tag_array = explode(',', $tags);
            $this->db->select('*');
            $this->db->from('videos');
            $this->db->where('status', 'active');
            $this->db->where('id !=', $current_id);
            
            $this->db->group_start();
            foreach ($tag_array as $tag) {
                $this->db->or_like('tags', trim($tag));
            }
            $this->db->group_end();
            
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }
}

/*
SQL Table Structure for videos table:

CREATE TABLE `videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `video_url` varchar(500) NOT NULL,
  `thumbnail_url` varchar(500) NOT NULL,
  `duration` varchar(20) DEFAULT NULL,
  `views` int(11) DEFAULT '0',
  `tags` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
*/