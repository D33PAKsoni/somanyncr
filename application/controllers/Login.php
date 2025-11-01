<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
	// Controller is used for set and unset user login credential in session 
	// https://www.rebasedata.com/convert-dbf-to-mysql-online
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Curd_Model');
	}


	function check_login()
	{
		$data = [];
		if ($this->session->is_login) {
			$data['response'] = true;
		} else {
			$data['response'] = false;
		}
		echo json_encode($data);
	}

	public function index()
	{
		if ($this->session->is_login) {
			$this->logout();
		}
		$this->loginPage();
	}

	function student(){
		$this->form_validation->set_rules('email', 'User ID', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		
		if ($this->form_validation->run() == true) {
			//Field validation failed.  User redirected to login page
			$info = $this->security->xss_clean($this->input->post());
			// echo"<pre>";print_r($info);die;
			$response = [];
			$users['enrollment_id'] = $info['email'];
			$users['dateofbirth'] = $info['password'];
			// $users['roleID'] = 5;

			$response=[];
				// $response = $this->Curd_Model->getAll("users", $users,'','',true);
				
				// $user = array(
				// 	'id'=>$response['id'],
				// 	'name' 		=> $response['name'],
				// 	'email' 	    => $response['email'],
				// 	'is_login'			=> true,
				// 	"password" => $response['password'],
				// 	"parent_id" => $response['parent_id'],
				// 	"roleID" => $response['roleID'],
				// 	"orgID" => $response['orgID']
				// );
				// if($response['roleID']==1){
				// 	$user['role']='admin';
				// } else if($response['roleID']==2){
				// 	$user['role']='manager';
				// } else if($response['roleID']==3){
				// 	$user['role']='disttcenter';
				// } else if($response['roleID']==4){
				// 	$user['role']='traing_center';
				// } else if($response['roleID']==5){
				// 	$user['role']='student';
				// }
				
			// }
			//  echo"<pre>";print_r($info);
			// echo"<pre>";print_r($user);die;
			$students = $this->Curd_Model->getAll("students", $users,'','',true);
			if ($students) {
				$users_['email'] = $students['emailid'];
				$users_['roleID'] = 5;

					$response = $this->Curd_Model->getAll("users", $users_,'','',true);
				$user = array(
					'id'=>$response['id'],
					'name' 		=> $response['name'],
					'email' 	    => $response['email'],
					'is_login'			=> true,
					"password" => $response['password'],
					"parent_id" => $response['parent_id'],
					"roleID" => $response['roleID'],
					"orgID" => $response['orgID']
				);
				if($response['roleID']==1){
					$user['role']='admin';
				} else if($response['roleID']==2){
					$user['role']='manager';
				} else if($response['roleID']==3){
					$user['role']='disttcenter';
				} else if($response['roleID']==4){
					$user['role']='traing_center';
				} else if($response['roleID']==5){
					$user['role']='student';
				}


					$this->session->set_userdata($user);
					if($user['role']=='student'){
						redirect(base_url('student'),'refresh');
					}else{
						redirect(base_url('admin/enquire'),'refresh');
					}
					
				
			} else {
				$this->session->set_flashdata('error', "Enter Valid Credential");
			}
			redirect(base_url() . "student/login",'refresh');
		} else {
			$this->load->view('admin/student_login');
		}
	}

	public function loginPage()
	{
		
		$this->form_validation->set_rules('email', 'User ID', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		if ($this->form_validation->run() == true) {
			//Field validation failed.  User redirected to login page
			$info = $this->security->xss_clean($this->input->post());
			$response = [];
			$users['email'] = $info['email'];
			$users['roleID'] = 1;

			$user=[];
			if ($this->Curd_Model->AlreadyExit("users", $users)) {
				$response = $this->Curd_Model->getAll("users", $users,'','',true);
				
				$user = array(
					'id'=>$response['id'],
					'name' 		=> $response['name'],
					'email' 	    => $response['email'],
					'is_login'			=> true,
					"password" => $response['password'],
					"parent_id" => $response['parent_id'],
					"roleID" => $response['roleID'],
					"orgID" => 1
				);
				$user['role']='admin';
			}
			
			// echo"<pre>";print_r($user);die;
			if ($user) {
				
				if (pass_word($info['password'],$user['password'],'verify')) {
					$this->session->set_userdata($user);
					redirect(base_url('admin/enquire'),'refresh');
					
				} else {
					$this->session->set_flashdata('error', "Please Check User Id Or Password.");
				}
			} else {
				$this->session->set_flashdata('error', "User Not Found");
			}
			redirect(base_url() . "login",'refresh');
			// $this->load->view('admin/login');
		} else {
			$this->load->view('admin/login');
		}
	}

	/**
	 * Function For  logout
	 * ------------------------
	 * @param:Session destroy
	 * ------------------------
	 * @return: redirect  url
	 */

	public function logout()
	{
		// echo "<pre>";print_r($_COOKIE);die;
		$this->session->unset_userdata('ci_seesion_key');
		$this->session->unset_userdata('ci_session_key_generate');
		$this->session->sess_destroy();
		$this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
		$this->output->set_header("Pragma: no-cache");
		redirect('login');
	}

}
