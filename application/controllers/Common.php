<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Common extends Admin_Controller
{

    // this Controller is ued for mange All  Add edit Delete and View 
    public function __construct()
    {
        parent::__construct();
    }

    function state()
    {
        $search =    $this->input->get();
        $options =    "";
        $value='';
        if(!empty($search['value'])){
            $value=$search['value'];
        }
        $response = $this->Curd_Model->getAll("states",'', '', 'id,name','','name');
        foreach ($response as $key) {
            $options .=    "<option value='" . $key['id'] . "' ".($value==$key['id']?'selected':'').">" . $key['name'] . "</option>";
        }
        echo '<select id="state_id"  name="state_id" onchange="get_city()" class="form-control">
                    <option value=" " disabled selected>Select State</option>
                    ' . $options . '
                    </select>';
        die;
    }
    function city()
    {
        $search =    $this->input->get();
        $options =    "";
        $state_id=$search['state_id'];
        $value='';
        if(!empty($search['value'])){
            $value=$search['value'];
        }
        // echo"<pre>";print_r($search);die;
        $response = $this->Curd_Model->getAll("districts", ['state_id'=>$state_id], '', 'id,name','','name');
        // echo"<pre>";print_r($response);die;
        foreach ($response as $key) {
            $options .=    "<option value='" . $key['id'] . "' ".($value==$key['id']?'selected':'').">" . $key['name'] . "</option>";
        }
        echo '<select id="distt"  name="distt" class="form-control">
                    <option value=" " disabled selected>Select City</option>
                    ' . $options . '
                    </select>';
        die;
    }


    function postAcceptor_(){
        $file =  $this->Common_Model->uploadSingle( '/upload/cms',"file");
        echo  json_encode(['location'=> base_url().$file]);die;
    }

    public function postAcceptor()
    {
        
        
            $accepted_origins = array(base_url());
            reset($_FILES);
            $temp = current($_FILES);
            
            if (is_uploaded_file($temp['tmp_name'])){
                $file =  $this->Common_Model->uploadSingle( '/upload/cms',"file");
                echo  json_encode(['location'=> base_url().$file]);die;

            } else {
                // Notify editor that the upload failed
                header("HTTP/1.1 500 Server Error");
            }
}

function file_upload($tag_name='file',$path='/costum/upload'){

    if (!empty($_FILES["$tag_name"]["name"])) {
        if (!is_dir('.' . $path)) {
            mkdir('.' . $path, 0777, TRUE);
        }
        
        $config['file_ext_tolower'] = 'TRUE';
        $config['upload_path'] = '.' . $path;
        // $config["allowed_types"] = "txt|pdf|doc|jpg|jpeg|png|gif|JPG";
        $config['allowed_types'] = '*';
        $config["file_name"] = uniqid() . "-".str_replace(" ","_",$_FILES["$tag_name"]["name"]);
        $this->load->library("upload", $config);
        $this->upload->initialize($config);
        if ($this->upload->do_upload("$tag_name")) {
            $uploadData = $this->upload->data();
            return true;
        } else {
            $error = array('error' => $this->upload->display_errors());
            print_r($_FILES["$tag_name"]["name"]);
            print_r($error);
            die;
        }
    }
    // if ($this->db->affected_rows() > 0) {
    //     return true;
    // } else {
    //     return false;
    // }

}

function get_file(){
    $log_directory="costum/upload";
    $html='';
    foreach(glob($log_directory.'/*.*') as $file) {
        $url=base_url().$file;
       $html.='<a class="link-info col-md-12" href="'.$url.'">'.$url.'</a>
       ';
    }
    die($html);
}
public function remove($id)
{
    # code...
    $this->Common_Model->deleteFile(['id'=>$id]);
    redirect($_SERVER['HTTP_REFERER']);
}

public function image_()
    {
        $image='';
        $width=0;
        $height='';
        $get_data = $this->input->get();
        // echo "<pre>";print_r($get_data);die;
        if (!empty($get_data['file'])) {
            $image=$get_data['file'];
        }
        if (!empty($get_data['width'])) {
            $width=$get_data['width'];
        }
        
        if (!empty($get_data['height'])) {
            $height=$get_data['height'];
        }
        if ($image&&$width) {
            resizeImage($image, $width, $height);
        }
}
}
