<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}





function lite_des($data,$count){

    return character_limiter(strip_tags($data),$count);
}


function add_date($data){

    return date('Y/M/d');
}

/**
     * Return image File Option 
     * ---------------------------
     * pass some basic data for view file
     * @return: image or file tag data 
     */

    function get_alert(){
    $html="";        
    $CI=& get_instance();
    // session_destroy();
    // $_SESSION['key_'.date("h:i:s")]=current_url();
    // $_SESSION['pre_key_'.date("h:i:s")]=$_SERVER['HTTP_REFERER'];
    // echo"<pre>";print_r($_SESSION);
    // echo"<pre>";print_R($CI->session->userdata());
        if($CI->session->error){
            $html= "<div id='view_file_helper' class='alert alert-danger alert-dismissible fade show' role='alert'>
            <strong>".$CI->session->error."</strong><button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button></div>";
        } else if($CI->session->success){
            $html= "<div id='view_file_helper' class='alert alert-success alert-dismissible fade show' role='alert'>
            <strong>".$CI->session->success."</strong><button type='button' class='close' data-dismiss='alert' aria-label='Close'><span aria-hidden='true'>&times;</span></button></div>";
        }
            echo $html;
    }


    function empty_record(){

        echo '<h4 style="text-align:center;">No Record Found</h4>';
    }

    function costume_error(){
        ini_set('display_errors', 0);
    }

    function view_profile(){
        $CI=& get_instance();
    //     $CI->output->enable_profiler(False);
    //     $sections = array(
    //         'config'  => TRUE,
    //         'queries' => TRUE,
    //         'benchmarks'  => TRUE,
    //         'controller_info'  => TRUE,
    //         'get'  => TRUE,
    //         'http_headers'  => TRUE,
    //         'memory_usage'  => TRUE,
    //         'post'  => TRUE,
    //         'queries'  => TRUE,
    //         'uri_string'  => TRUE,
    //         'session_data'  => TRUE,
    //         'query_toggle_count'  => 25
    // );
    
    // $CI->output->set_profiler_sections($sections);
    }

    function all_header(){
        $header=[];
        $file_url=base_url('public/admin/');
        $header=[''.$file_url.'vendor/fontawesome-free/css/all.min.css',''.$file_url.'css/sb-admin-2.min.css','https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i',''.$file_url.'vendor/datatables/dataTables.bootstrap4.min.css',
        'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css'
        ];
        return $header;
    }
    function all_footer(){
        $footer=[];

        $file_url=base_url('public/admin/');
        $footer=[''.$file_url.'vendor/jquery/jquery.min.js'
        ,''.$file_url.'vendor/bootstrap/js/bootstrap.bundle.min.js'
        ,''.$file_url.'vendor/jquery-easing/jquery.easing.min.js'
        ,''.$file_url.'js/sb-admin-2.min.js'
        ,''.$file_url.'vendor/chart.js/Chart.min.js'
        ,''.$file_url.'js/demo/chart-area-demo.js'
        ,''.$file_url.'js/demo/chart-pie-demo.js'
        ,''.$file_url.'vendor/datatables/jquery.dataTables.min.js'
        ,''.$file_url.'vendor/datatables/dataTables.bootstrap4.min.js'
        ,''.$file_url.'js/demo/datatables-demo.js'
        ,''.$file_url.'js/demo/datatables-demo.js'
        ,''.$file_url.'js/custom_admin.js'
        ,'https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js'
        ];
        // echo"<pre>";print_r($footer);die;
        return $footer;
    }

function image_issue($contant_description){
            $url=base_url();
            // $contant_description=str_replace('"', '', $contant_description);;
		 	return str_replace('../../../', $url, $contant_description);
}    

function recaptcha($keySecret){
    $captcha_response = trim($_POST['g-recaptcha-response']);

		if($captcha_response != '')
		{
			$check = array(
				'secret'		=>	$keySecret,
				'response'		=>	$_POST['g-recaptcha-response']
			);
			$startProcess = curl_init();
			curl_setopt($startProcess, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
			curl_setopt($startProcess, CURLOPT_POST, true);
			curl_setopt($startProcess, CURLOPT_POSTFIELDS, http_build_query($check));
			curl_setopt($startProcess, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($startProcess, CURLOPT_RETURNTRANSFER, true);
			$receiveData = curl_exec($startProcess);
			$finalResponse = json_decode($receiveData, true);
            if($finalResponse['success']){
                return false;
            }else{
                $response = array(
                    'status' => 'error',
                    'message' => "Validation Fail Try Again"
                );
                die(json_encode($response));
            }
		}else{
            return false;
        }
}

function site_count(){
    $fp = fopen("counterlog.txt", "r"); 

  // Get the existing count 
  $count = fread($fp, 1024); 

  // Close the file 
  fclose($fp); 

  // Add 1 to the existing count 
  $count = $count + 1; 

  // Display the number of hits 
  // If you don't want to display it, comment out this line    
  echo "<p>" . $count . "</p>"; 

  // Reopen the file and erase the contents 
  $fp = fopen("counterlog.txt", "w"); 

  fwrite($fp, $count); 

  // Close the file 
  fclose($fp); 
}
function youtubeID($url){
    $res = explode("v",$url);
    if(isset($res[1])) {
       $res1 = explode('&',$res[1]);
       if(isset($res1[1])){
           $res[1] = $res1[0];
       }
       $res1 = explode('#',$res[1]);
       if(isset($res1[1])){
           $res[1] = $res1[0];
       }
    }
    return substr($res[1],1,12);
    return false;
}
