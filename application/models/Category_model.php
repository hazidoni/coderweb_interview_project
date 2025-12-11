<?php

class Category_model extends CI_Model {

    public function __construct()
    {
        $this->load->database();
    }

    public function get_all() {
        $query = $this->db->get('categories');
        return $query->result_array();
    }

    public function get_by_id($id) {
        $query = $this->db->get_where('categories', array('id' => $id));
        return $query->row_array();
    }

    public function create($data) {

        $this->db->insert('categories', $data);

    }

    public function update($id, $data){

        $this->db->where('id', $id);
        $query = $this->db->update('categories', $data);
        return $query;
    }

    public function delete($id){

        $this->db->where('id', $id);
        $query = $this->db->delete('categories');
        return $query;

    }

}