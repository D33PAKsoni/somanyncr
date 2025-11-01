<?php
class DataTable extends MY_Model
{

/*  $postData is get all Post Data
    var $table = "table Name";
    var $select_column = array("banner_id", "banner_title", "banner_text", "banner_image");
    var $search = array("banner_id", "banner_title", "banner_text", null, null);
    
    */


    function getDataTable($table,$select_string='',$search='',$where='',$join=[],$group_by='',$like=[],$order_by=[],$having="",$oder_type=0){

  
        $postData = $this->security->xss_clean($this->input->post());
        if(!empty($search)){
            $searchData = $search;
        }else{
            $searchData = $select_string;
        }
        $response = array();
        ## Read value
        // die;
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowPerPage = $postData['length']>0?$postData['length']:100; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $table.'.'.$postData['columns'][$columnIndex]['data']; // Column name
        $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
        $searchValue = $postData['search']['value']; // Search value
        if($order_by){
            $columnName = !empty($order_by[$columnIndex])? $order_by[$columnIndex]:$table.'.'.$postData['columns'][$columnIndex]['data'];
            // 
        }
        if($oder_type){
            $columnSortOrder ="desc";
        }

        // echo"<pre>";print_r($columnSortOrder);die;
        ## Search 
        $searchQuery = "";
        $array_like = explode(',', $searchData);

        if($searchValue != ''){
        foreach($array_like as $key => $value) {
    if($key == 0) {
        $searchQuery .=  "$value like '".$searchValue."%'";
    } else {
        // $searchQuery .=  "or $value like '%".$searchValue."%'";
        $searchQuery .=  "or $value like '%".$searchValue."%'";
    }
    }
    $searchQuery ="($searchQuery)";
        }       
        ## Total number of records without filtering
        $this->db->select($select_string);
        foreach($join as $key){
            $this->db->join($key['table'],$key['condition'],$key['type']);
            }
        if($where != '')
        $this->db->where($where);
        foreach($like as $key_){
            $this->db->like($key_['label'], $key_['value']);
            }
            if($group_by){
                $this->db->group_by($group_by);  
            }
        $totalRecords = $this->db->get("$table")->num_rows();
        // die($totalRecords);
        ## Total number of record with filtering
        $this->db->select($select_string);
        foreach($join as $key){
            $this->db->join($key['table'],$key['condition'],$key['type']);
            }
        if($searchQuery != '')
           $this->db->where($searchQuery);
           if($where != '')
           $this->db->where($where);
           foreach($like as $key_){
            $this->db->like($key_['label'], $key_['value']);
            }
            if($group_by){
                $this->db->group_by($group_by);  
            }
            if($having){
                $this->db->having($having);  
            }

        $totalRecordWithFilter = $this->db->get("$table")->num_rows();
        ## Fetch records
        $this->db->select($select_string);
        foreach($join as $key){
            $this->db->join($key['table'],$key['condition'],$key['type']);
            }
        if($searchQuery != '')
           $this->db->where($searchQuery);
           if($where != '')
           $this->db->where($where);
           foreach($like as $key_){
            $this->db->like($key_['label'], $key_['value']);
            }
        if($group_by){
            $this->db->group_by($group_by);  
        } 
        if($having){
            $this->db->having($having);  
        }
        $this->db->order_by('id', 'desc');
        $this->db->order_by($columnName, $columnSortOrder);
        $this->db->limit($rowPerPage, $start);
        $query = $this->db->get("$table");
        $records = $query->result_array();
        ## Response
        $response = array(
           "draw" => intval($draw),
           "iTotalRecords" => $totalRecords,
           "iTotalDisplayRecords" => $totalRecordWithFilter,
           "aaData" => $records
        ); 
        return $response; 
      }
}