<?php function file_upload($name,$value,$type='single'){
    if($type=="single"){
        $value_html='';
        if($value !=''){
            $value_html='<img src="'.base_url().$value.'" class="img-responsive" style="height: 100px;width: 130px;">';
        }
        echo '<input name="'.$name.'" type="file" id="" accept="image/*"><br>'.$value_html.'';
    }
}
?>