<?php

class Products_model extends CI_Model{

    public function __construct()
    {
        $this->load->database();
    }

    public function get_all() {
        $query = $this->db->get('products');
        return $query->result_array();
    }

    public function get_by_id($id) {
        $query = $this->db->get_where('products', array('id' => $id));
        return $query->row_array();
    }

    public function create($data) {

        $this->db->insert('products', $data);

        return $this->db->insert_id();

    }

    public function update($id, $data){

        $this->db->where('id', $id);
        $query = $this->db->update('products', $data);
        return $query;
    }

    public function delete($id){

        $this->db->where('id', $id);
        $query = $this->db->delete('products');
        return $query;

    }

    public function get_by_category($category_id){
        $this->db->from('products');
        $this->db->join('product_categories', 'product_categories.product_id = products.id');
        $this->db->where('product_categories.category_id', $category_id);
        $this->db->where('products.is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_categories($product_id){
        $this->db->from('categories');
        $this->db->join('product_categories', 'product_categories.category_id = categories.id');
        $this->db->where('product_categories.product_id', $product_id);
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_categories_id($product_id){
        $this->db->from('product_categories');
        $this->db->where('product_id', $product_id);
        $this->db->select('category_id');
        $query = $this->db->get();
        $cat_ids = $query->result_array();
        $category_ids = array();
        foreach($cat_ids as $cat_id):
            $category_ids[] = $cat_id['category_id'];
        endforeach;
        return $category_ids;
    }

    public function product_categories_set($product_id, $category_selected){
        $this->db->from('product_categories');
        $this->db->where('product_id', $product_id);
        $this->db->delete();

        foreach($category_selected as $category):
            $this->db->insert('product_categories', 
            array('product_id' => $product_id, 'category_id' => $category));
        endforeach;
    }

    public function record_count(){
        return $this->db->count_all('products');
    }

    public function fetch_products($limit, $start){
        $this->db->limit($limit, $start);
        $query = $this->db->get('products');

        if($query->num_rows() > 0){
            return $query->result_array();
        }
        return false;
    }

    public function get_all_object(){
        $query = $this->db->get('products');
        return $query;
    }

    public function fetch_products_by_category($limit, $start, $category_id){
        $this->db->limit($limit, $start);
        $this->db->from('products');
        $this->db->join('product_categories', 'product_categories.product_id = products.id');
        $this->db->where('product_categories.category_id', $category_id);
        $this->db->where('products.is_active', 1);
        $query = $this->db->get();
        

        if($query->num_rows() > 0){
            return $query->result_array();
        }
        return false;
    }

    public function record_count_by_categories($category_id){
        $this->db->from('products');
        $this->db->join('product_categories', 'product_categories.product_id = products.id');
        $this->db->where('product_categories.category_id', $category_id);
        $this->db->where('products.is_active', 1);
        return $this->db->count_all_results();
    }
}