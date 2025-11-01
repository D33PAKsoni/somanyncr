<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Enquire extends Admin_Controller {

	protected $table="tbl_enquiry";
    // this Controller is ued for mange All  Add edit Delete and View 
    public function __construct()
    {
        parent::__construct();
        login_check('admin');
        $this->data['redirect']="admin/enquire";
        $this->data['current_active']="admin/enquire";
        // echo"<pre>";print_r($this->data['input_field']);die;
    }

    public function index($id='')
    {
        $this->get($id);
    }
    function get(){
        // echo"<pre>";print_r($this->router);die;
            $this->data['dashboard']=[];
            $this->data['view_for']='list';
            $this->admin_load_theme('enquire');
    } 


    function get_ajax(){
       
        $select="*";
        $search="name,class,phone,school";
            $group_by="";
            $where='';
            $json_data= $this->DataTable->getDataTable("$this->table",$select,$search,$where,[],$group_by);
            $i=1;
            foreach($json_data['aaData'] as $key => $value){

                // $checked= $value['form_status']==1?'checked':null;
                
                $json_data['aaData'][$key]['sr_no']=$i++;
                $json_data['aaData'][$key]['id']=''.$value['id'];
                $json_data['aaData'][$key]['action']="
                <a data-toggle='modal' data-target='#modal-default' onClick=delete_('".$value['id']."')>
                <button type='button' class='btn  btn-danger costume_action' title='Delete'><i class='fa fa-trash'></i></button>
                </a>";
            }
            die(json_encode($json_data));
    
    }
    function Delete()
    {
        $data = $this->security->xss_clean($this->input->post());
        $id=$data['token_key'];
        $response = $this->Curd_Model->Delete("$this->table",['id'=>$id]);

        if ($response) {
            $response = array(
                'status' => 'success',
                'message' => "deleted successfully."
            );
        } else {
            $response = array(
                'status' => 'fail',
                'message' => "Something Went Wrong Please Try Again Later."
            );
        }
        die(json_encode($response));
    }
}