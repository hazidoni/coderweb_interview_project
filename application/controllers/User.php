<?php

class User extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('category_model');
        $this->load->model('products_model');
        $this->load->helper(array('form', 'url'));
        
    }
    
    
    public function index(){

        $data['header_categories'] = $this->category_model->get_all();

        $this->load->view('template/user_header', $data);
        $this->load->view('user/index');

    }

    public function products_category($category_id){

        $data['products'] = $this->products_model->get_by_category($category_id);
        $this->load->model('category_model');
        $data['category'] = $this->category_model->get_by_id($category_id);
        
        $data['header_categories'] = $this->category_model->get_all();

        $this->load->library("pagination");
        $config["base_url"] = base_url(). "index.php/user/products_category/" . $category_id;
        $config["total_rows"] = $this->products_model->record_count_by_categories($category_id);
        $config["per_page"] = 3;
        $config["uri_segment"] = 4;


        $config['full_tag_open'] = '<ul class="pagination justify-content-center my-4">';        
        $config['full_tag_close'] = '</ul>';        
        $config['first_link'] = 'First';        
        $config['last_link'] = 'Last';        
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['first_tag_close'] = '</span></li>';        
        $config['prev_link'] = '&laquo';        
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['prev_tag_close'] = '</span></li>';        
        $config['next_link'] = '&raquo';        
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['next_tag_close'] = '</span></li>';        
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['last_tag_close'] = '</span></li>';        
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';        
        $config['cur_tag_close'] = '</a></li>';        
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['num_tag_close'] = '</span></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        $data["results"] = $this->products_model->fetch_products_by_category($config["per_page"], $page, $category_id);
        $data["links"] = $this->pagination->create_links();

        $this->load->view('template/user_header', $data);
        $this->load->view('user/products_category', $data);
    }

    public function products(){
        $data['products'] = $this->products_model->get_all();
        $categories = array();
        foreach($data['products'] as $product):
            $categories[$product['id']] = $this->products_model->get_categories($product['id']);
        endforeach;
        $data['categories'] = $categories;

        $this->load->model('category_model');
        $data['header_categories'] = $this->category_model->get_all();

        $this->load->library("pagination");
        $config["base_url"] = base_url(). "index.php/user/products";
        $config["total_rows"] = $this->products_model->record_count();
        $config["per_page"] = 4;
        $config["uri_segment"] = 3;


        $config['full_tag_open'] = '<ul class="pagination justify-content-center my-4">';        
        $config['full_tag_close'] = '</ul>';        
        $config['first_link'] = 'First';        
        $config['last_link'] = 'Last';        
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['first_tag_close'] = '</span></li>';        
        $config['prev_link'] = '&laquo';        
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['prev_tag_close'] = '</span></li>';        
        $config['next_link'] = '&raquo';        
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['next_tag_close'] = '</span></li>';        
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['last_tag_close'] = '</span></li>';        
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';        
        $config['cur_tag_close'] = '</a></li>';        
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';        
        $config['num_tag_close'] = '</span></li>';

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $data["results"] = $this->products_model->fetch_products($config["per_page"], $page);
        $data["links"] = $this->pagination->create_links();


        $this->load->view('template/user_header', $data);
        $this->load->view('user/products', $data);
    }

}