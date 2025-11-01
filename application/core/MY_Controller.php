<?php

define('THEMES_DIR', 'themes');
define('BASE_URI', str_replace('index.php', '', $_SERVER['SCRIPT_NAME']));

class MY_Controller extends CI_Controller
{
    protected $langs = array();
    protected $main_active='';
    protected $sub_active='';
    public function __construct()
    {
        parent::__construct();
    }

    function load_theme($file){
        $this->data['folder'] = 'inner';
        $this->data["php_file"] = $file;
        $this->data["main_active"] = $this->main_active;
        $this->data["sub_active"] = $this->sub_active;
        $this->load->view('admin/index', $this->data);
    }

}

class Admin_Controller extends MY_Controller
{
    protected $main_active='';
    protected $sub_active='';
    
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('common'));
        $this->load->model(array('Curd_Model','Common_Model','DataTable'));
        // login_check('admin');
        $this->data['current_page']='';
    }
    function admin_load_theme($file){

        // $setting   = $this->Curd_Model->getAll("tbl_setting",'','','id,value');
        $this->data['folder'] = 'inner';
        $this->data["php_file"] = $file;
        $this->data['setting']=[];
        // foreach($setting as $set){
        //     $this->data['setting'][$set['id']]=$set['value'];
        // }

        $this->data["main_active"] = $this->main_active;
        $this->data["sub_active"] = $this->sub_active;
        $this->load->view('admin/index', $this->data);
    } 

    function file_check($str,$file_name){
        //  echo $str;die;
        $CI = &get_instance();
        $CI->load->library('form_validation');
        $allowed_mime_type_arr = array('application/pdf','image/gif','image/jpeg','image/pjpeg','image/png','image/x-png');
        $mime = get_mime_by_extension($_FILES[$file_name]['name']);

        if(isset($_FILES[$file_name]['name']) && $_FILES[$file_name]['name']!=""){

            if(in_array($mime, $allowed_mime_type_arr)){
                return true;
            }else{
                $CI->form_validation->set_message('file_check', 'Please select only pdf/gif/jpg/png file In {field}.');
                return false;
            }
        }else{
            $CI->form_validation->set_message('file_check', 'Please choose a file to upload In {field}.');
            return false;
        }
    }
}

class Student_Controller extends MY_Controller
{
    protected $main_active='';
    protected $sub_active='';
    
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('common'));
        $this->load->model(array('Curd_Model','Common_Model','DataTable'));
        // login_check('admin');
        $this->data['current_page']='';
    }
    function student_load_theme($file){
        $this->data['folder'] = 'student';
        $this->data["php_file"] = $file;
        $this->data['setting']=[];
        $this->data["main_active"] = $this->main_active;
        $this->data["sub_active"] = $this->sub_active;
        $this->load->view('admin/student', $this->data);
    }

    
}


