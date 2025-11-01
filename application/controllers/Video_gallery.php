<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video_gallery extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Video_model');
        $this->load->library('pagination');
        $this->load->helper(array('url', 'html'));
    }

    public function index($page = 0) {
        // Pagination configuration
        $config['base_url'] = base_url('video_gallery/index');
        $config['total_rows'] = $this->Video_model->count_videos();
        $config['per_page'] = 12; // 12 videos per page (4x3 grid)
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;
        $config['page_query_string'] = FALSE;
        
        // Pagination styling
        $config['full_tag_open'] = '<nav><ul class="pagination">';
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

        $this->pagination->initialize($config);

        // Calculate offset
        $page = ($page > 0) ? $page : 1;
        $offset = ($page - 1) * $config['per_page'];

        // Get videos for current page
        $data['videos'] = $this->Video_model->get_videos($config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        $data['total_videos'] = $config['total_rows'];
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($config['total_rows'] / $config['per_page']);

        $this->load->view('video_gallery/header');
        $this->load->view('video_gallery/index', $data);
        $this->load->view('video_gallery/footer');
    }

    public function view($id) {
        $data['video'] = $this->Video_model->get_video($id);
        
        if (empty($data['video'])) {
            show_404();
        }

        // Update view count
        $this->Video_model->increment_views($id);

        $this->load->view('video_gallery/header');
        $this->load->view('video_gallery/view', $data);
        $this->load->view('video_gallery/footer');
    }

    public function search() {
        $search_term = $this->input->get('q', TRUE);
        
        if (empty($search_term)) {
            redirect('video_gallery');
        }

        // Pagination for search results
        $config['base_url'] = base_url('video_gallery/search?q=' . urlencode($search_term));
        $config['total_rows'] = $this->Video_model->count_search_videos($search_term);
        $config['per_page'] = 12;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';
        
        // Apply same styling as main pagination
        $config['full_tag_open'] = '<nav><ul class="pagination">';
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

        $this->pagination->initialize($config);

        $page = (int) $this->input->get('page', TRUE);
        $page = ($page > 0) ? $page : 1;
        $offset = ($page - 1) * $config['per_page'];

        $data['videos'] = $this->Video_model->search_videos($search_term, $config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        $data['search_term'] = $search_term;
        $data['total_videos'] = $config['total_rows'];

        $this->load->view('video_gallery/header');
        $this->load->view('video_gallery/search_results', $data);
        $this->load->view('video_gallery/footer');
    }
}