<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Gallery_model');
        $this->load->library('pagination');
        $this->load->helper('url');
    }

    public function index($category = 'all', $page = 0) {
        $data['categories'] = [
            'all' => 'All Images',
            'classroom' => 'Classroom',
            'lab' => 'Lab',
            'event' => 'Event',
            'student_activities' => 'Student Activities',
            'awards' => 'Awards',
            'sports' => 'Sports',
            'seminar' => 'Seminar',
            'news' => 'News'
        ];
        
        $data['active_category'] = $category;
        
        // Pagination configuration
        $config['base_url'] = base_url('gallery/index/' . $category);
        $config['per_page'] = 12; // Images per page
        $config['uri_segment'] = 4;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = FALSE;
        
        // Pagination styling
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['first_link'] = 'First';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_link'] = 'Last';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = 'Next';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = 'Previous';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        // Get total records
        $total_records = $this->Gallery_model->get_images_count($category);
        $config['total_rows'] = $total_records;
        
        $this->pagination->initialize($config);
        
        // Calculate offset
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 1;

        $offset = ($page - 1) * $config['per_page'];
        if ($offset < 0) $offset = 0;
        
        // Get images for current page
        $data['images'] = $this->Gallery_model->get_images($category, $config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        $data['total_images'] = $total_records;
        
        $this->load->view('gallery/index', $data);
    }
    
    public function get_image($id) {
        $image = $this->Gallery_model->get_image_by_id($id);
        if (!$image) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Image not found']));
            return;
        }
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($image));
    }
}