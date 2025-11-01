<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

if (!function_exists('redirect_url')) {
    function redirect_url($url_ = '')
    {
        if ($url_) {
            $url = base_url() . $url_;
        } else {
            $url = $_SERVER['HTTP_REFERER'];
        }
        redirect($url);
    }
}

if (!function_exists('clean_data')) {
    function clean_data($post_name, $replace = '', $replace_to = ' ')
    {
        $name = trim($post_name);
        $post_name = str_replace($replace_to, $replace, $name);
        return preg_replace('/[^A-Za-z0-9\-]/', '', $post_name);
    }
}

if (!function_exists('costume_date')) {
    function costume_date($date, $for = '')
    {
        $date_ = date("d/M/Y", strtotime($date));
        if ($for == "date_time") {
            $date_ = date("d/m/Y H:i:s", strtotime($date));
        }
        return $date_;
    }
}

if (!function_exists('login_check')) {
    function login_check($role = '')
    {
        $CI = &get_instance();
        //  || $CI->session->role != $role
        if (!$CI->session->is_login) {
            redirect_url('login');
        }
    }
}

if (!function_exists('permission_check')) {
    function permission_check($action)
    {
        $CI = &get_instance();

        $all_feature=[
            'dashboard',
            'state',
            'district',
            'role',
            'organization_type',
            'user_add',
            'user_list',
            'exclusive_add',
            'exclusive_list',
            'disttcenters_add',
            'disttcenters_list',
            'education_course',
            'education_stream',
            'education_subject',
            'student_add',
            'student_list',
            'school',
            'hospital',
            'employer',
            'account_student',
            'account_distt_center',
            'library',
            'assignment',
            'assignment_submission',
            'exam_master',
            'exam_question',
            'exam_result',
            'students_result'
    ];
        ${''.$CI->session->role}=[];
        $admin = [];
        $manager = ['dashboard',
        'state',
        'district',
        'role',
        'organization_type',
        'user_add',
        'user_list',
        'exclusive_add',
        'exclusive_list',
        'disttcenters_add',
        'disttcenters_list',
        'education_course',
        'education_stream',
        'education_subject',
        'student_add',
        'student_list',
        'student_add',
        'school',
        'hospital',
        'employer',
        'account_student',
        'account_distt_center',
        'library',
        'assignment',
        'assignment_submission',
        'exam_master',
        'exam_question',
        'exam_result',
        'students_result'];

        $disttcenter = ['dashboard',
        'student_add',
        'student_list'];
        $exclusive = ['dashboard',
        'student_add',
        'student_list',
        'account_distt_center'];

        // echo $CI->session->role;die;
        if ($CI->session->is_login) {
            if ($CI->session->role == 'admin') {
                return true;
            } else if ($CI->session->role) {
                
                if (in_array($action, ${''.$CI->session->role})) {
                    return true;
                } else {
                    return false;
                }
            }
        } else {
            return false;
        }
    }
}



if (!function_exists('mysend_email')) {
    function mysend_email($to_email, $subject, $mail_data)
    {
$headers = 'From: noreply@somanyncr.com' . "\r\n" .
           'Reply-To: noreply@somanyncr.com' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();


if (mail($to_email, $subject, $mail_data, $headers)) {
   return true;

} else {
    // Fetch the last error
    // $error = error_get_last();
    // echo 'Failed to send email.';
    // echo 'Error message: ' . $error['message'];
    // die;
    return true;
}
        
        
        $CI = &get_instance();
        $config = Array(
            'protocol' => 'SMTP',
            'smtp_host' => 'somanyncr.com',
            'smtp_port' => 465,
            'smtp_user' => 'noreply@somanyncr.com',
            'smtp_pass' => 'X-3P^zAt5=pq',
            'smtp_timeout' => '4',
            'mailtype'  => 'html',
            'charset'   => 'utf-8'
        );
        $CI->load->library('email',$config);
        $CI->email->clear();
        $CI->email->from('noreply@somanyncr.com','somanyitmncr');
        $CI->email->to($to_email);
        $CI->email->subject($subject);
        $CI->email->set_newline("\r\n");
        $msg = $mail_data;
        $CI->email->message($msg);
        if ($CI->email->send() === TRUE) {
            return true;
        } else {
          echo   show_error($CI->email->print_debugger());die;
        }
    }
}



if (!function_exists('pluck')) {
    function pluck($array, $value, $key = NULL)
    {
        $returnArray = array();
        if (count($array)) {
            foreach ($array as $item) {
                if ($key != NULL) {
                    $returnArray[$item[$key]][] = $item;
                } else {
                    $returnArray[] = $item[$value];
                }
            }
        }
        return $returnArray;
    }
}

if (!function_exists('single_pluck')) {
    function single_pluck($array, $value, $key = NULL)
    {
        $returnArray = array();
        if (count($array)) {
            foreach ($array as $item) {
                if ($key != NULL && $value) {
                    $returnArray[$item[$key]] = $item[$value];
                }
                else if ($key != NULL && !$value) {
                    $returnArray[$item[$key]] = $item;
                }
                else {
                    $returnArray[] = $item[$value];
                }
            }
        }
        return $returnArray;
    }
}

if (!function_exists('resizeImage')) {
    function resizeImage($imagepath, $imagewidth, $thumbHeight = '')
    {
        // $imagepath =  str_replace(base_url(), "", "$imagepath");
        if ($imagepath != "") {
            $thumbWidth = $imagewidth;
            $img = false;
            try {
                $arrContextOptions=array(
                    "ssl"=>array(
                        "verify_peer"=>false,
                        "verify_peer_name"=>false,
                    ),
                );
                $img = file_get_contents( $imagepath,false, stream_context_create($arrContextOptions));

                // $img = file_get_contents($imagepath);
            } catch (Exception $e) {
                header("HTTP/1.0 404 Not Found");
                exit;
            }
            // $img = file_get_contents($imagepath);
            if ($img === FALSE) {
                header("HTTP/1.0 404 Not Found");
                exit;
            }
            $im = imagecreatefromstring($img);

            $width = imagesx($im);
            $height = imagesy($im);
            // calculate thumbnail size
            $new_width = $thumbWidth;
            $new_height = floor($height * ($thumbWidth / $width));
            if ($thumbHeight) {
                $new_height = $thumbHeight;
                // echo $new_height;die;
            }
            // create a new temporary image
            $tmp_img = imagecreatetruecolor($new_width, $new_height);
            // copy and resize old image into new image 
            imagecopyresized($tmp_img, $im, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            header('Content-Type: image/jpeg');
            imagejpeg($tmp_img);
        }
    }
}

/**
 * Get File
 * ------------------------
 * @param: mixed|null $data
 * @return: File Name
 */
function crop_image($url, $width = 150)
{
    echo  base_url('image?') . 'file=' . $url . '&width=' . $width;
}
function crop_image_($url, $width = 150, $height = '')
{
    $url_ = 'file=' . $url . '&width=' . $width;
    if ($height) {
        $url_ .= '&height=' . $height;
    }
    return  base_url('image?') . $url_;
}

function view_file($src='',$size='',$height_=''){
    $src=base_url().$src;
    if(!$src){
        return;
    }
    if($size){$src= crop_image_($src,$size,$height_);}
    // echo "<pre>";print_r($src);
    return $src;
}



/**
 * Clean All Sepcial Char from String
 * ------------------------
 * @param: mixed|null $data
 * @return: String Data
 */
if (!function_exists('clean_data')) {
    function clean_data($post_name, $replace = '', $replace_to = ' ')
    {
        $name = trim($post_name);
        $post_name = str_replace($replace_to, $replace, $name);
        return preg_replace('/[^A-Za-z0-9\-]/', '', $post_name);
    }
}

/**
 * Set Deault currecy FOr View in html
 * ------------------------
 * @return: String
 */

function currency()
{

    return ' fa-usd';
}

/**
 * get_image_location
 * Returns an array of latitude and longitude from the Image file
 * @param $image file path
 * @return multitype:array|boolean
 */


function gps2Num($coordPart)
{
    $parts = explode('/', $coordPart);
    if (count($parts) <= 0)
        return 0;
    if (count($parts) == 1)
        return $parts[0];
    return floatval($parts[0]) / floatval($parts[1]);
}

function formatSizeUnits($bytes)
{
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }

    return $bytes;
}


/**
 * Announcement
 * ------------------------
 * @return: Show All Html Data in alret form 
 */
function announcement()
{

    $CI = &get_instance();
    $CI->load->model('Curd_Model');
    $obj = $CI->Curd_Model->getAll("tbl_announcement", ['status' => 'active']);
    $html = '';
    foreach ($obj as $value) {
        $html .= '<div class="alert ' . $value['type'] . ' alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>' . $value['description'] . '<a href="#" class="alert-link"></a></div>';
    }
    return $html;
}
/**
 * Save log
 * ------------------------
 * @param: mixed|null $data
 * @return: Nothing
 */
function log_save($user_id = null, $action = null)
{
    $CI = &get_instance();
    $CI->load->library('user_agent');

    $ip = $CI->input->ip_address();
    if ($CI->agent->is_browser()) {
        $agent = $CI->agent->browser() . ' ' . $CI->agent->version();
    } elseif ($CI->agent->is_robot()) {
        $agent = $CI->agent->robot();
    } elseif ($CI->agent->is_mobile()) {
        $agent = $CI->agent->mobile();
    } else {
        $agent = 'Unidentified User Agent';
    }
    $platform = $CI->agent->platform(); // Platform info (Windows, Linux, Mac, etc.)
    $insert = array(
        'user_id' => $user_id,
        'ip_address' => $ip,
        'platform' => $platform,
        'agent' => $agent,
        'action' => $action,
        'date' => date('Y-m-d H:i:s'),
    );
    $CI->db->insert('tbl_user_log', $insert);
}

/**
 * Time Diff
 * ------------------------
 * @param: mixed|null $data
 * @description: this function used like as faceoook time diff betweeb file two time
 * @return: Time Diff
 */

function facebook_time_ago($timestamp)
{
    $time_ago = strtotime($timestamp);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes      = round($seconds / 60);           // value 60 is seconds  
    $hours           = round($seconds / 3600);           //value 3600 is 60 minutes * 60 sec  
    $days          = round($seconds / 86400);          //86400 = 24 * 60 * 60;  
    $weeks          = round($seconds / 604800);          // 7*24*60*60;  
    $months          = round($seconds / 2629440);     //((365+365+365+365+366)/5/12)*24*60*60  
    $years          = round($seconds / 31553280);     //(365+365+365+365+366)/5 * 24 * 60 * 60  
    //   echo $hours;
    if ($seconds <= 60) {
        return "Just Now";
    } else if ($minutes <= 60) {
        if ($minutes == 1) {
            return "one minute ago";
        } else {
            return "$minutes minutes ago";
        }
    } else if ($hours <= 24) {
        if ($hours == 1) {
            return "an hour ago";
        } else {
            return "$hours hrs ago";
        }
    } else if ($days <= 7) {
        if ($days == 1) {
            return "yesterday";
        } else {
            return "$days days ago";
        }
    } else if ($weeks <= 4.3) //4.3 == 52/12  
    {
        if ($weeks == 1) {
            return "a week ago";
        } else {
            return "$weeks weeks ago";
        }
    } else if ($months <= 12) {
        if ($months == 1) {
            return "a month ago";
        } else {
            return "$months months ago";
        }
    } else {
        if ($years == 1) {
            return "one year ago";
        } else {
            return "$years years ago";
        }
    }
}

/**
 * Code Encript and decript 
 * ------------------------
 * @param: mixed|null $data
 * @return: Data
 */

if (!function_exists('decode_date')) {
    function encrypt_decrypt($action, $string)
    {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $secret_key = 'gtsdashboard';
        $secret_iv = '1234567891011121';
        // hash
        $key = hash('sha256', $secret_key);

        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);
        if ($action == 'encrypt') {
            $string = json_encode($string);
            // echo"<pre>";print_r($string);die;
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if ($action == 'decrypt') {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
            $output = json_decode($output, true);
        }
        return $output;
    }
}


function key_con_($str)
{
    if (preg_match('%^[a-zA-Z0-9/+]*={0,2}$%', $str)) {
        return base64_decode($str);
    } else {
        return $str;
    }
}

/**
 * url Encdoe
 * ------------------------
 * @param: String
 * @return: String data
 */
function urlencodeId($id)
{
    // $uniq_id = str_replace(array('+','/','='),array('-','_',''),base64_encode($id));
    // return $uniq_id;
    return $id;
}

function current_date($for = 'today')
{
    return date('Y-m-d H:i:s');
}


function http_refer()
{
    $CI = &get_instance();
    $CI->load->library('user_agent');
    if ($CI->agent->referrer()) {
        return $CI->agent->referrer();
    } else {
        return $CI->uri->uri_string();;
    }
}


function pass_word($input_password='',$has_password='',$type=''){
    $response='';
    if($type=='gen'){
        $response= md5($input_password);
    }else if($type=='verify'){
        $response= (md5($input_password)==$has_password)?true:false;
    }
    return $response;
}
function getIndianCurrency(float $number)
{
    $decimal = round($number - ($no = floor($number)), 2) * 100;
    $hundred = null;
    $digits_length = strlen($no);
    $i = 0;
    $str = array();
    $words = array(0 => '', 1 => 'one', 2 => 'two',
        3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
        7 => 'seven', 8 => 'eight', 9 => 'nine',
        10 => 'ten', 11 => 'eleven', 12 => 'twelve',
        13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
        16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
        19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
        40 => 'forty', 50 => 'fifty', 60 => 'sixty',
        70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
    $digits = array('', 'hundred','thousand','lakh', 'crore');
    while( $i < $digits_length ) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
            $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
            $str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
        } else $str[] = null;
    }
    $Rupees = implode('', array_reverse($str));
    $paise = ($decimal > 0) ? "." . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
    return ($Rupees ? $Rupees . ' ' : '');
    // . $paise;
}
 function random_strings($length_of_string=8)
    {
        $str_result = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
        return substr(str_shuffle($str_result), 0, $length_of_string);
    }
    function buildTree(array $elements, $parentId = 0,$key='parent_id') {
        $branch = array();
        foreach ($elements as $element) {
            if ($element[$key] == $parentId) {
                $children = buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }
        return $branch;
    }