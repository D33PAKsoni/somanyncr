<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Web extends CI_Controller
{
 private  $data=[];
 private  $token_money=[];
 private  $org_='';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('user_agent');
        $this->load->model(array('Curd_Model','Common_Model'));
        $this->org_=1;
       
    }

      function load_theme($file){
        // $this->data['top_nav']    = buildTree($this->Curd_Model->getAll("front_cms_menu_items",['menu_id'=>1],'parent_id ASC, weight ASC',"*"));
        // $this->data['footer_nav']    = buildTree($this->Curd_Model->getAll("front_cms_menu_items",['menu_id'=>1,'show_link'=>1],'parent_id ASC, weight ASC',"*"));
        // $this->data['setting'] =single_pluck($this->Curd_Model->getAll("general_settings"),'description','type','','5');
        $this->data['folder'] = 'inner';
        $this->data["php_file"] = $file;
        //  echo"<pre>";print_r($this->data['gallery']);die;
        $this->load->view('home/index', $this->data);
    }


    public function index()
    {  
       
        $this->load_theme('landing');
    }
     public function privacy_policy()
    {  
       
        $this->load_theme('privacy_policy');
    }
    public function terms_conditions()
    {  
       
        $this->load_theme('terms_conditions');
    }
    
        public function notif()
    {  
       
        $this->load_theme('notif');
    }
    
        
        public function contact()
    {  
       
        $this->load_theme('navigation/contact');
    }
    
    
          public function about()
    {  
       
        $this->load_theme('navigation/about');
    }
    
          public function vision()
    {  
       
        $this->load_theme('navigation/vision');
    }
    
          public function honored()
    {  
       
        $this->load_theme('navigation/honored');
    }
        
          public function message()
    {  
       
        $this->load_theme('navigation/message');
    }
    public function board()
    {  
       
        $this->load_theme('navigation/board');
    }
    public function approvals()
    {  
       
        $this->load_theme('navigation/approvals');
    }    
    
    public function placement()
    {  
       
        $this->load_theme('navigation/placement');
    }
    
    public function career()
    {  
       
        $this->load_theme('navigation/career');
    }
    
    public function studentlife()
    {  
       
        $this->load_theme('navigation/studentlife');
    }
    
    public function hostel()
    {  
       
        $this->load_theme('navigation/hostel');
    }
    
    public function infrastructure()
    {  
       
        $this->load_theme('navigation/infrastructure');
    }
        public function admission()
    {  
       
        $this->load_theme('navigation/admission');
    }
    public function scholarship()
    {  
       
        $this->load_theme('navigation/scholarship');
    }
    public function brochure()
    {  
       
        $this->load_theme('navigation/brochure');
    }    
     public function feedback()
    {  
       
        $this->load_theme('navigation/feedback');
    }   
     public function workshops()
    {  
       
        $this->load_theme('navigation/workshops');
    }    
     public function visits()
    {  
       
        $this->load_theme('navigation/visits');
    }    
     public function industyprogram()
    {  
       
        $this->load_theme('navigation/industyprogram');
    }    
    public function gallery($category = null)
    {
        // Default to main gallery page if no category
        if(empty($category)) {
            // $this->load_theme('gallery');
            return;
        }
    
        // List of allowed manual categories
        $valid_categories = ['events', 'activities', 'awards', 'lab', 'sports', 'placement', 'classroom', 'companies', 'seminar'];
        
        // Block invalid categories
        if(!in_array($category, $valid_categories)) {
            show_404();
        }
    
        // Load category-specific view: gallery/events.php, gallery/activities.php etc
        $this->load_theme("gallery/{$category}");
    }
    
    public function course($category = null)
    {
        // Default to main course page if no category
        if(empty($category)) {
            $this->load_theme('course'); // Loads course.php (category list)
            return;
        }
    
        // List of allowed manual categories
        $valid_categories = ['bcse', 'mcse', 'bme', 'mme', 'bpt', 'mpt', 'bece', 'mece', 'bmlt', 'mba', 'bba', 'bca', 'dpharma','robotics'];
        
        // Block invalid categories
        if(!in_array($category, $valid_categories)) {
            show_404();
        }
    
        $this->load_theme("course/{$category}");
    }



    public function page($slug)
    {
        $page = urldecode($slug);   
        $side_nav=[];
       
       $menu= $this->Curd_Model->getAll("front_cms_menu_items",['slug'=>$page],'','','row');
        if($menu['ext_url_link']){
            redirect($menu['ext_url_link']);
        }else{

        //    print_r($menu);die;
            if(($menu['parent_id']!=0)){  
                // echo "<pre>";print_R($side_nav['parent_id']);die;
              
             $side_nav  = $this->Curd_Model->getAll("front_cms_menu_items",['parent_id'=>$menu['parent_id']],'',"*");
            //  consol.log('juli');
            }
            $this->data['side_nav'] =$side_nav;
        $page_detail    = $this->Curd_Model->getAll("front_cms_contant",['contant_auto_id'=>$menu['page_id']],'','','row');
        if($page_detail){
            $this->data['page_detail']= $page_detail;
            if($this->data['page_detail']){
                $cms_gallery = $this->Curd_Model->getAll("tbl_attachment",['ref_id'=>$menu['page_id'],'title'=>'cms_gallery'],'','');
                    if($cms_gallery){
                        $this->data['page_detail']['cms_gallery']=$cms_gallery;
                    }
                    $cms_doc = $this->Curd_Model->getAll("tbl_attachment",['ref_id'=>$menu['page_id'],'title'=>'cms_doc'],'','');
                    if($cms_doc){
                        $this->data['page_detail']['cms_doc']=$cms_doc;
                    }
                    $_inner_pages = $this->Curd_Model->getAll("front_cms_contant",['page_id'=>$page_detail['contant_auto_id']],'','');
                    if($_inner_pages){
                        $this->data['page_detail']['sub_page']=$_inner_pages;
                    }
                }
                $this->load_theme('page_detail');
        }else{
            $this->load_theme('error');
        }
        
    }
  
    }

  
    public function read($slug)
    {
        $page = urldecode($slug);    
        $this->data['page_detail']    = $this->Curd_Model->getAll("front_cms_contant",['slug'=>$page],'','','row');
        $side_nav=[];
        $parent_id    = $this->Curd_Model->getAll("front_cms_menu_items",['page_id'=>$this->data['page_detail']['contant_auto_id']],'',"parent_id",'row');
      
        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data);die;

        $this->data['side_nav'] =$side_nav;
        if($this->data['page_detail']){
        $cms_gallery = $this->Curd_Model->getAll("tbl_attachment",['ref_id'=>$this->data['page_detail']['contant_auto_id'],'title'=>'cms_gallery'],'','');
            if($cms_gallery){
                $this->data['page_detail']['cms_gallery']=$cms_gallery;
            }
            $cms_doc = $this->Curd_Model->getAll("tbl_attachment",['ref_id'=>$this->data['page_detail']['contant_auto_id'],'title'=>'cms_doc'],'','');
            if($cms_doc){
                $this->data['page_detail']['cms_doc']=$cms_doc;
            }
            $_inner_pages = $this->Curd_Model->getAll("front_cms_contant",['page_id'=>$this->data['page_detail']['contant_auto_id']],'','');
            if($_inner_pages){
                $this->data['page_detail']['sub_page']=$_inner_pages;
            }
        }
        

        $this->load_theme('page_detail');
    }


  

    

 

    



    


    // public function enquery()
    // {
	// 	$info = $this->security->xss_clean($this->input->post());
		
    //     $insert = array(
    //         'id'            		 	    => '' ,
    //         'cus_name'              		=> $info['cus_name'] ,
    //         'father_name'              		=> $info['father_name'] ,
    //         'class'              		    => $info['class'] ,
    //         'cus_phone'            		 	=> $info['cus_phone'] ,
    //         'address'            		 	=> $info['address'] ,
	// 		'cus_email'     				=> $info['cus_email'],
	// 		'cus_message'     			    => $info['cus_message'],
			
    //     );
    //     // echo"<pre>";print_r($insert);die;
    //     $id = $this->Curd_Model->saveEnquiry($insert);
    //     if($insert)
    //     {
    //         $this->session->set_flashdata("success", 'Thank You Your Enquire Successfully !..');
    //     }
    //     else
    //     {
    //         $this->session->set_flashdata("error", "Something Went Wrong Please Try Again Later.");
    //     }

	// 	redirect($_SERVER['HTTP_REFERER']);
    // }




   function enquire(){
        $sitekey='6Lc9ewcqAAAAAMpksSdMMFj-OM_fU0qwL880ssK6';
        if($this->input->post()){
            

            $rules = array(
			
                array(
                    'field' => 'name',
                    'label' => "name",
                    'rules' => 'trim|required|xss_clean'
                ),
                array(
                    'field' => 'email',
                    'label' => "Email",
                    'rules' => 'trim|required|xss_clean'
                ),
                array(
                    'field' => 'phone',
                    'label' => "Phone",
                    'rules' => 'trim|required|xss_clean'
                ),
                array(
                    'field' => 'class',
                    'label' => "Class",
                    'rules' => 'trim|required|xss_clean'
                ),
                array(
                    'field' => 'school',
                    'label' => "School",
                    'rules' => 'trim|required|xss_clean'
                ),
                array(
                    'field' => 'message',
                    'label' => "Message",
                   
                ),
            );
           
                
            $this->form_validation->set_error_delimiters('', '<br/>');
            $data = $this->security->xss_clean($this->input->post());
        $this->form_validation->set_rules($rules);
			if ($this->form_validation->run() == true) {
                // unset($data['project_details']);
                $data["add_date"]=             date("Y-m-d H:i:s");
                 unset($data['g-recaptcha-response']);
                $response_ = $this->Curd_Model->add("tbl_enquiry",$data);
                if($response_)
                {
                
                //mysend_email('somanyitmncr@gmail.com',"Contact US",$this->mail_message("Contact US"));
                mysend_email('alimrewa@gmail.com',"Contact US",$this->mail_message("Contact US"));
                // die;
                // mysend_email('mlpinternationalschool@gmail.com',"Contact Us",$this->mail_message("Contact Us"));
        
                    $this->session->set_flashdata("success", 'Thank You Your Enquire Form Successfully Submit !');
                }
                else
                {
                    $this->session->set_flashdata("error", "Something Went Wrong Please Try Again Later.");
                }
            }else{
                $this->session->set_flashdata("error", validation_errors());
            }
            redirect($_SERVER['HTTP_REFERER']); 
        }else{
             $this->data['sitekey']=$sitekey;
            $this->load_theme('landing');
        }
    }


//     function admission(){
//         if($this->input->post()){
//             $rules = array(
//                 array(
//                     'field' => 'name',
//                     'label' => "Name",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
              
//                 array(
//                     'field' => 'father_name',
//                     'label' => "Father Name",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
//                 array(
//                     'field' => 'date_of_brith',
//                     'label' => "Date of Brith",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
             
//                 array(
//                     'field' => 'gender',
//                     'label' => "Gender",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
//                 array(
//                     'field' => 'phone',
//                     'label' => "Phone",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
//                 array(
//                     'field' => 'current_class',
//                     'label' => "Current Class",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
//                 array(
//                     'field' => 'address',
//                     'label' => "Address",
//                     'rules' => 'trim|required|xss_clean'
//                 ),
//             );
//             $this->form_validation->set_error_delimiters('', '<br/>');
//             $data = $this->security->xss_clean($this->input->post());
//         $this->form_validation->set_rules($rules);
// 			if ($this->form_validation->run() == true) {
//                  unset($data['g-recaptcha-response']);
//                 $response_ = $this->Curd_Model->add("tbl_admission",$data);
//                 // echo '<pre>';print_R($response_);die;
//                 if($response_)
//                 {
//                 // mysend_email('mlpinternationalschool@gmail.com',"Admission",$this->mail_message("Admission"));
             
        
//                     $this->session->set_flashdata("success", 'Your Admission Form Submit Sucessfully Our Team Connect Shortly !');
//                 }
//                 else
//                 {
//                     $this->session->set_flashdata("error", "Something Went Wrong Please Try Again Later.");
//                 }
//             }else{
//                 $this->session->set_flashdata("error", validation_errors());
//             }
//             redirect($_SERVER['HTTP_REFERER']); 
//         }else{
//             $this->data['heading']="Admission";
//             $this->load_theme('admission');
//         }
//     }
    


function mail_message($key){

        $data=$_POST;
        unset($data['g-recaptcha-response']);
        $data_POST='';
        foreach( $data as $kay=>$value){
            $data_POST.='<tr>
            <td style="padding:0 15px;">
                <h1 style="color:#1e1e2d; font-weight:500; margin:0;font-size:32px;font-family:Rubik,sans-serif;">'.str_replace('_', ' ', $kay).': '.$value.'</h1>
            </td>
        </tr>';
        }
$Body = '<!doctype html>
<html lang="en-US">
<head>
    <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
    <title>'.ucwords($key).'</title>
    <meta name="description" content="'.ucwords($key).'.">
    <style type="text/css">
        a:hover {text-decoration: underline !important;}
    </style>
</head>

<body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
    <!--100% body table-->
    <table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8"
        style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700); font-family: Open Sans, sans-serif;">
        <tr>
            <td>
                <table style="background-color: #f2f3f8; max-width:670px;  margin:0 auto;" width="100%" border="0"
                    align="center" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="height:80px;">&nbsp;</td>
                    </tr>
                    
                    <tr>
                        <td style="height:20px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td>
                            <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0"
                                style="max-width:670px;background:#fff; border-radius:3px; text-align:center;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06);">
                                <tr>
                                    <td style="height:40px;">&nbsp;</td>
                                </tr>'.$data_POST.'
                                <tr>
                                    <td style="height:40px;">&nbsp;</td>
                                </tr>
                            </table>
                        </td>
                    <tr>
                        <td style="height:20px;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="text-align:center;">
                            <p style="font-size:14px; color:rgba(69, 80, 86, 0.7411764705882353); line-height:18px; margin:0 0 0;">&copy; <strong>'.base_url().'</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:80px;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <!--/100% body table-->
</body>
</html>';
        return $Body;
    }


    
   

}