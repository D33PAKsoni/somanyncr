<?php
class Curd_Model extends MY_Model
{ 
    /**
     * Return Array Of All Pages
     * ---------------------------
     * @return: {array} data
     */
    // this function is used for get all record from table order wise 
    public function getAll($table,$data='',$order='',$select='*',$row=null,$group_by='')
    {
    	# code...
         $this->db->select("$select")->from("$table");
        if($data){
        $this->db->where($data);
        }
        if($order){
            $this->db->order_by($order);
        }
        if($group_by){
            $this->db->group_by($group_by);  
        } 
        $sql =$this->db->get();
        if($row){
            return $sql->row_array();
        }else{
            return $sql->result_array();
        }
        
        
    }
    public function  saveEnquiry($data)
    {
          
        if(!$data['id'])
         {
             $this->db->insert("tbl_enquiry", $data);
         }
         elseif($data['id'])
         {
             $this->db->where("id", $data['id'])->update("tbl_enquiry", $data);
         }
         
         if ($this->db->affected_rows() > 0)
         {
             return array(
                 "status" => TRUE,
                 "id"     => $data['id']?$data['id']:$this->db->insert_id(),
                 "message" => $data['id']?'Updated Successfully':'Saved  Successfully',
                
             );
         }
         else
         {
             return array(
                 "status" => FALSE,
             );
         }
    }
     /**
     * Save Record
     * ------------------------
     * @param: mixed|null $data
     * @param: table name
     * @return: bool
     */
    public function add($table,$data,$do='add',$where=[])
    {
        if($do=='add')
        {
            $this->db->insert("$table", $data);
        }
        else
        {
            $this->db->where($where)->update("$table", $data);
        }
        if ($this->db->affected_rows() > 0)
        {
            return array(
                "status" => TRUE,
                "message" => $do=='add' ?  " added successfully.": " updated successfully.",
                "id" => $do=='add' ? $this->db->insert_id():reset($where) 
            );
        }
        else
        
        {  
            return array(
                "message" =>  "Something Went Wrong Please Try Again Later.",
                "id" => $do=='add' ? '':reset($where) 
            );
        }
    }
     /**
     * Save multiple Record
     * ------------------------
     * @param: mixed|null $data
     * @param:  table name 
     * @return: bool
     */
    public function batch_add($table,$data)
    {

            $this->db->insert_batch("$table", $data);
        
        if ($this->db->affected_rows() > 0)
        {
            return array(
                "status" => TRUE,
                "message" => "Successfully.",
            );
        }
        else
        
        {  
            return array(
                "message" =>  "Something Went Wrong Please Try Again Later.",
            );
        }
    }
      /**
     * Update multiple Record
     * ------------------------
     * @param: mixed|null $data
     * @param:  table name 
     * @return: bool
     */
    public function batch_update($table,$data,$where)
    {
        $this->db->update_batch("$table", $data,$where);
        if ($this->db->affected_rows() > 0)
        {
            return array(
                "status" => TRUE,
                "message" => "Successfully.",
            );
        }
        else        
        {  
            return array(
                "message" =>  "Something Went Wrong Please Try Again Later.",
            );
        }
    }
     /**
     * Delete
     * ------------------------
       * @param: mixed|null $data
     * @param:  table name 
     * @return: bool
     */

    public function Delete($table,$where)
    {   
        $sql = $this->db->where($where)->delete("$table");
        if ($this->db->affected_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

     /**
     * AlreadyExit
     * ------------------------
     * @param: mixed|null $data
     * @param:  table name 
     * @param:  its function is used for check for same value or key record is exits or not 
     * @return: bool
     */
    public function AlreadyExit($table,$where)
    {   
     $record = $this->db->get_where("$table",$where);
     $count_row = $record->num_rows();
        if ($count_row > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    /**
     * getAllBYWhere_in
     * ------------------------
     * @param: mixed|null $data
     * @param:  table name 
     * @param:  $id its which colum follow for the check 
     * @param:  where_in its a collection of array
     * @param:  its function is used for check for same value or key record is exits or not 
     * @return: bool
     */
    public function getAllBYWhere_in($table,$data='',$id='',$where_in='')
    {
    	# code...
         $this->db->select("*")->from("$table");
        if($data){
        $this->db->where($data);
        }
        if($id && $where_in){
            $this->db->where_in($id, $where_in);

        }
        $sql =$this->db->order_by('id', 'DESC')->get();
        return $sql->result_array();
    }
    // this function is used for get record from table which is where not in this table
    public function getAllBYWhere_not_in($table,$data='',$id='',$where_not_in='')
    {
    	# code...
         $this->db->select("*")->from("$table");
        if($data){
        $this->db->where($data);
        }
        if($id && $where_not_in){
            $this->db->where_not_in($id, $where_not_in);
        }
        $sql =$this->db->order_by('id', 'DESC')->get();
        return $sql->result_array();
    }

    public function plain_sql($SELECT,$search='',$limit='',$forCount='')
    {
    if($search != ''){ $search     = "Where 1 $search"; }
    $SQL = $SELECT ." ". $search ." ". $limit;    
        $query = $this->db->query($SQL);
           if(!$forCount)
            {
                return $query->result_array();
            }else{
                return $query->num_rows();
            }
    }
    public function plain_sqlRow($SELECT,$search='',$limit='')
    {
    if($search != ''){ $search     = "Where 1 $search"; }
    $SQL = $SELECT ." ". $search ." ". $limit;    
        $query = $this->db->query($SQL);
        return $query->row_array();

    }

     // this function is used for join record with using valid credential
     function getAll_join($table,$join,$where='',$select='*',$order='',$limit='',$group_by='',$having=""){
        //  echo "<pre>";print_r($where);die;
        $this->db->select("$select");
        $this->db->from("$table");
        foreach($join as $key){
        $this->db->join($key['table'],$key['condition'],$key['type']);
        }
        if($where){
        $this->db->where($where);
        }
        if($order){
            $this->db->order_by($order);
        }
        if($limit){
            $this->db->limit($limit);
        }
        if($group_by){
            $this->db->group_by($group_by);  
        } 
        if($having){
            $this->db->having($having);  
        }

        $sql = $this->db->get();
		return $sql->result_array();
    }

    function get_Next_id($data,$table){
        $sql=" SELECT MAX(cast($data as int))+1 as last FROM $table";
        $next = $this->db->query($sql);
        return $next->row_array();
    }
    function get_Next_Data($data,$table,$search=''){
        if($search != ''){ $search = "Where $search"; }

        $sql=" SELECT MAX($data) as last FROM $table ".$search."";
        $next = $this->db->query($sql);
        $result=$next->row_array();
        $result =preg_replace('/[^0-9]/', '',$result['last'])+1;
        return $result;
    }

}
