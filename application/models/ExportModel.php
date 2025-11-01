<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ExportModel extends CI_Model 
{
    function getTeamDetails(){
        
        $response = array();
           
        // Select record
        $this->db->select('id,name,role_type,role,mobile_number,email_id,address,facebook,twitter,linkedin,instagram,description,date');
        $q = $this->db->get('tbl_user');
        $response = $q->result_array();
        
        return $response;
    }

    function getMemberDetails(){
        
        $response = array();
           
        // Select record
        $this->db->select('id,name,class,phone,school,email,message,add_date');
        $q = $this->db->order_by('id','desc')->get('tbl_enquiry');
        $response = $q->result_array();
        
        return $response;
    }

  

   

    public function getMemberDetailsExcel() {

        $response = array();

		$this->db->select('id,name,class,phone,school,email,message,add_date');
		$q = $this->db->get('tbl_enquiry');
		$response = $q->result_array();
        return $response;
	}

   

    

}