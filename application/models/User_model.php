<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    public function __construct(){
		parent::__construct();
		$this->load->database();
	}

    /** Implement function get_all for get all rows  our user table */
    public function get_all()
    {
        //$this->db->limit($start, $page_size);
        $q = $this->db->get('azure_api_user');
        return $q;        
    }

    /** Implement function get_by_id for get row with id our user table */
    public function get_by_id($id)
    {        
        $q = $this->db->get_where("azure_api_user", ['id' => $id]);
        return $q;
    }

    public function save($data)
    {     
        return $this->db->insert('azure_api_user', $data);        
    }

    public function edit($id, $data)
    {        
        $this->db->where('id', $id);
        return $this->db->update('azure_api_user', $data);        
    }

    public function delete($id)
    {        
        $this->db->where('id', $id);        
       return $this->db->delete('azure_api_user');        
    }
}