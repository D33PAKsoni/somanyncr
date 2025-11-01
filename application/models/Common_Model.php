<?php
class Common_Model extends MY_Model
{

    /**
     * This is can upload single file
     * --------------------------------
     * @param: file data
     * @param: mixed $path where file store
     * @param: mixed $val detail for file store in tbl_attachment
     */
    public function uploadSingleAttachment($val, $path, $tag_name = "file")
    {
        # code...
        if (!empty($_FILES["$tag_name"]["name"])) {
            if (!is_dir('.' . $path)) {
                mkdir('.' . $path, 0777, TRUE);
                // this is used for make new directory in folder 
            }
            $sql = $this->db->where($val)->get("tbl_attachment");
            $data = $sql->row();
            if ($sql->num_rows() > 0) {
                $this->db->where($val)->delete("tbl_attachment");
                @unlink($data->file_name);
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
                $attachDetail = array(
                    "ref_id"        =>    $val["ref_id"],
                    "file_name"     =>    $path . '/' . $uploadData['file_name'],
                    "title"         =>    $val["title"],
                    "file_for"      =>    $val["file_for"],
                    "add_date"      =>    date("Y-m-d h:i:s")
                );
                $this->db->insert("tbl_attachment", $attachDetail);
            } else {
                $error = array('error' => $this->upload->display_errors());
                print_r($_FILES["$tag_name"]["name"]);
                print_r($error);
                die;
            }
        }
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * this function used for Delete Single image or file 
     * @param: file data
     * @return: true and false 
     * true for success 
     * false for file not deleted  
     */
    public function deleteFile($val)
    {
        # code...
        $sql = $this->db->where($val)->get("tbl_attachment");
        $data = $sql->row();
        if ($sql->num_rows() > 0) {
            // echo trim_slashes($data->file_name);
            @unlink(trim_slashes($data->file_name));
            $this->db->where($val)->delete("tbl_attachment");

            if ($this->db->affected_rows() > 0) {
                return true;
            } else {
                return false;
            }
        }
    }
    /**
     * ==============================================================
     * this function used for upload multiple file upload in server 
     *  =============================================================
     * 
     */
    public function multipleFileUpload($val, $path, $tag_name = "images")
    {
        # code...

        if (!empty($_FILES["$tag_name"]["name"])) {
            foreach ($_FILES["$tag_name"]['name'] as $key => $image) {
                if (!is_dir('.' . $path)) {
                    mkdir('.' . $path, 0777, TRUE);
                    // this is used for make new directory in folder 
                }
                $_FILES['file']['name']     =  $_FILES["$tag_name"]['name'][$key];
                $_FILES['file']['type']     =  $_FILES["$tag_name"]['type'][$key];
                $_FILES['file']['tmp_name'] =  $_FILES["$tag_name"]['tmp_name'][$key];
                $_FILES['file']['error']    =  $_FILES["$tag_name"]['error'][$key];
                $_FILES['file']['size']     =  $_FILES["$tag_name"]['size'][$key];
                $config['file_ext_tolower'] = 'TRUE';
                $config['upload_path'] = '.' . $path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|txt|doc|csv|xlsx|mp4|svg';
                // $config['allowed_types'] = '*';

                $config['file_name'] = uniqid() . "-".str_replace(" ","_",$_FILES["$tag_name"]["name"][$key]);
                //Load upload library and initialize configuration
                $this->load->library("upload", $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload("file")) {
                    $uploadData = $this->upload->data();
                    $attachDetail = array(
                        "ref_id"    =>   $val["ref_id"],
                        "title"     =>   $val["title"],
                        "file" =>   $path . '/' . $uploadData['file_name'],
                        "add_on"  =>   date("Y-m-d h:i:s")
                    );
                    $this->db->insert("tbl_attachment", $attachDetail);
                } else {
                    $error = array('error' => $this->upload->display_errors());
                    print_r($error);
                    die;
                }
            }
            if ($this->db->affected_rows() > 0) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * this function used for Delete Single image or file 
     * @param: file data
     * @return: true and false 
     * true for success 
     * false for file not deleted  
     */
    function deleteMultipleFile($val)
    {
        # code...
        $sql = $this->db->where($val)->get("tbl_attachment");
        $data = $sql->result();
        if ($sql->num_rows() > 0) {
            foreach ($data as $key) {
                @unlink(trim_slashes($data->file_name));
                $this->db->where("id", $key->id)->delete("tbl_attachment");
            }
            if ($this->db->affected_rows() > 0) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * this function used for Get Images or file by using ref_id
     * @param: file data
     * @return: array 
     */
    function getImages($val)
    {
        # code...
        $sql = $this->db->where($val)->get("tbl_attachment");
        return $sql->result();
    }
    function getFileExtension($file)
    {
        $array = explode('.', $file);
        $extension = end($array);
        $filename =  base_url() . "public/icon/" . $extension . '.png';
        if (!file_exists($filename)) {
            // echo base_url()."public/icon/image.png";
            echo $filename;
        } else {
            echo $filename;
        }
    }
    public function uploadSingle($path, $tag_name = "file",$condition=null,$table='')
    {
        if (!empty($_FILES["$tag_name"]["name"])) {
            // echo"";print_r($condition);die;
            if(isset($condition)){
            $sql = $this->db->where($condition)->get("$table");
            $data = $sql->row();
            if ($sql->num_rows() > 0) {
                @unlink('.'.$data->image_file);
            }
            }
           //echo '<pre>'; print_r($data);exit;
            if (!is_dir('.' . $path)) {
                mkdir('.' . $path, 0777, TRUE);
                // this is used for make new directory in folder 
            }
            $config["upload_path"] = '.' . $path;
            // $config["allowed_types"] = "txt|pdf|doc|jpg|jpeg|png|gif";
            $config["allowed_types"] = "*";

            $config["file_name"] = uniqid() . "-".str_replace(" ","_",$_FILES["$tag_name"]["name"]);
            $this->load->library("upload", $config);
            $this->upload->initialize($config);
            if ($this->upload->do_upload("$tag_name")) {
                $uploadData = $this->upload->data();
                return $path . '/' . $uploadData['file_name'];
            }
        } else {
            $error = array('error' => $this->upload->display_errors());
            print_r($error);
            die;
        }
    }

    // this function is used for convert multidimensional array to single dimensional array 
    function get_array_singleDimensional($array, $key)
    {
        $array = array_column($array, $key);
        return $array;
    }

    //this function is used for get unique array result 
    function super_unique($array, $key)
    {
        $temp_array = [];
        foreach ($array as &$v) {
            if (!isset($temp_array[$v[$key]]))
                $temp_array[$v[$key]] = &$v;
        }
        $array = array_values($temp_array);
        return $array;
    }

    function get_uniqueRandom()
    {
        $this->load->helper('string');
        return sha1(random_string('alnum', mt_rand('5', 20)));
    }
    //  hour range between one day
    function hoursRange($lower = 0, $upper = 86400, $step = 3600, $format = '')
    {
        $times = array();

        if (empty($format)) {
            $format = 'g:i a';
        }

        foreach (range($lower, $upper, $step) as $increment) {
            $increment = gmdate('H:i', $increment);

            list($hour, $minutes) = explode(':', $increment);

            $date = new DateTime($hour . ':' . $minutes);

            $times[(string) $increment] = $date->format($format);
        }

        return $times;
    }

    
    function createColumnsArray($end_column, $first_letters = '')
        {
        $columns = array();
        $length = strlen($end_column);
        $letters = range('A', 'Z');

        // Iterate over 26 letters.
        foreach ($letters as $letter) {
            // Paste the $first_letters before the next.
            $column = $first_letters . $letter;

            // Add the column to the final array.
            $columns[] = $column;

            // If it was the end column that was added, return the columns.
            if ($column == $end_column)
                return $columns;
        }

        // Add the column children.
        foreach ($columns as $column) {
            // Don't itterate if the $end_column was already set in a previous itteration.
            // Stop iterating if you've reached the maximum character length.
            if (!in_array($end_column, $columns) && strlen($column) < $length) {
                $new_columns = $this->createColumnsArray($end_column, $column);
                // Merge the new columns which were created with the final columns array.
                $columns = array_merge($columns, $new_columns);
            }
        }
        return $columns;
        }

        // this function is used for return alphabet position
        function toNum($data) {
            $alphabet = array( 'a', 'b', 'c', 'd', 'e',
                               'f', 'g', 'h', 'i', 'j',
                               'k', 'l', 'm', 'n', 'o',
                               'p', 'q', 'r', 's', 't',
                               'u', 'v', 'w', 'x', 'y',
                               'z'
                               );
            $alpha_flip = array_flip($alphabet);
            $return_value = -1;
            $length = strlen($data);
            for ($i = 0; $i < $length; $i++) {
                $return_value +=
                    ($alpha_flip[$data[$i]] + 1) * pow(26, ($length - $i - 1));
            }
            return $return_value;
        }

      /**
* Converts an integer into the alphabet base (A-Z).
*
* @param int $n This is the number to convert.
* @return string The converted number.
* @author Theriault
* 
*/
function num2alpha($n) {
    $r = '';
    for ($i = 1; $n >= 0 && $i < 10; $i++) {
    $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
    $n -= pow(26, $i);
    }
    return $r;
}
/**
* Converts an alphabetic string into an integer.
*
* @param int $n This is the number to convert.
* @return string The converted number.
* @author Theriault
* 
*/
function alpha2num($a) {
    $r = 0;
    $l = strlen($a);
    for ($i = 0; $i < $l; $i++) {
    $r += pow(26, $i) * (ord($a[$l - $i - 1]) - 0x40);
    }
    return $r - 1;
}

public function makeFixedLength($number,$length=7){
    return str_pad($number, $length, '0', STR_PAD_LEFT);
}


function getLocationInfoByIp(){
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = @$_SERVER['REMOTE_ADDR'];
    $result  = array('country'=>'', 'city'=>'');
    if(filter_var($client, FILTER_VALIDATE_IP)){
        $ip = $client;
    }elseif(filter_var($forward, FILTER_VALIDATE_IP)){
        $ip = $forward;
    }else{
        $ip = $remote;
    }
    $ip_data = @json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=".$ip));    
    if($ip_data && $ip_data->geoplugin_countryName != null){
        $result['country'] = $ip_data->geoplugin_countryCode;
        $result['city'] = $ip_data->geoplugin_city;
    }
    return $result;
}

function make_COLUMN(){
    //school_branch_id
//SELECT * FROM INFORMATION_SCHEMA.COLUMNS where TABLE_SCHEMA='shskanpur_new'and COLUMN_NAME='id'
//    $this->db->query("ALTER TABLE table_name ADD column_name TEXT NULL");
//ALTER TABLE Employee
        // ADD Phone VARCHAR(15) Not NULL;

}
}
