<?php

class Products extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('products_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|png|jpeg|webp';
        $this->load->library('upload', $config);
    }

    public function index(){
        $data['products'] = $this->products_model->get_all();
        $categories = array();
        foreach($data['products'] as $product):
            $categories[$product['id']] = $this->products_model->get_categories($product['id']);
        endforeach;
        $data['categories'] = $categories;

        $this->load->model('category_model');
        $data['header_categories'] = $this->category_model->get_all();

        $this->load->library("pagination");
        $config["base_url"] = base_url(). "index.php/products/index/";
        $config["total_rows"] = $this->products_model->record_count();
        $config["per_page"] = 5;
        $config["uri_segment"] = 3;


        $config['full_tag_open'] = '<ul class="pagination justify-content-center my-3">';        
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

        $this->load->view('template/header', $data);
        $this->load->view('products/index', $data);
    }

    public function edit($id){

        $viewdata['product'] = $this->products_model->get_by_id($id);
        $this->load->model('category_model');
        $viewdata['categories'] = $this->category_model->get_all();
        $viewdata['selected_categories'] = $this->products_model->get_categories_id($id);
        $viewdata['redirect_to'] = $this->input->get('redirect_to');
        $this->form_validation->set_rules('name', 'Név', 'required');
        $this->form_validation->set_rules('description', 'Leírás', 'required');
        $this->form_validation->set_rules('price', 'Ár', 'required');

        if ($this->form_validation->run() === FALSE){
            $this->load->view('products/edit', $viewdata);
        }
        else{
            $data['name'] = $this->input->post('name');
            $data['price'] = $this->input->post('price');
            $data['description'] = $this->input->post('description');
            if(!empty($_FILES['image_path']['name'])):
                $this->upload->do_upload('image_path');
                $data['image_path'] = $this->upload->data('file_name');
            endif;
            $data['is_active'] = $this->input->post('is_active');
            if(!empty($data['is_active'])):
                $data['is_active'] = 1;
            else:
                $data['is_active'] = 0;
            endif;
            $this->products_model->update($id, $data);
            
            $categories_selected = $this->input->post('categories[]');
            $this->products_model->product_categories_set($id, $categories_selected);

            $url = $this->input->post('redirect_to');

            redirect($url);
        }
    }

    public function delete($id){

        $this->products_model->delete($id);

        redirect('products');
    }

    public function create(){
        $this->load->model('category_model');
        $viewdata['categories'] = $this->category_model->get_all();
        $this->form_validation->set_rules('name', 'Név', 'required');
        $this->form_validation->set_rules('description', 'Leírás', 'required');
        $this->form_validation->set_rules('price', 'Ár', 'required');

        if ($this->form_validation->run() === FALSE){
            $this->load->view('products/create', $viewdata);
        }
        else{
            $data['name'] = $this->input->post('name');
            $data['description'] = $this->input->post('description');
            $data['price'] = $this->input->post('price');
            if(!empty($_FILES['image_path']['name'])):
                $this->upload->do_upload('image_path');
                $data['image_path'] = $this->upload->data('file_name');
            endif;
            $data['is_active'] = $this->input->post('is_active');
            if(!empty($data['is_active'])):
                $data['is_active'] = 1;
            else:
                $data['is_active'] = 0;
            endif;
            $new_data = $this->products_model->create($data);

            $categories_selected = $this->input->post('categories[]');
            $this->products_model->product_categories_set($new_data,$categories_selected);

            redirect('products');
        }
    }

    public function category_products($category_id){

        $data['products'] = $this->products_model->get_by_category($category_id);
        $this->load->model('category_model');
        $data['category'] = $this->category_model->get_by_id($category_id);

        $data['header_categories'] = $this->category_model->get_all();

        $this->load->library("pagination");
        $config["base_url"] = base_url(). "index.php/products/category_products/" . $category_id;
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
        
        $this->load->view('template/header', $data);
        $this->load->view('products/category_products', $data);
    }

    public function export_csv(){

        $this->load->dbutil();
        $this->load->helper('download');

        $query = $this->products_model->get_all_object();

        $excel = $this->dbutil->csv_from_result($query, ";", "\r\n");

        $filename = "products_" . date('m/d/Y_H:i') . ".csv";

        $excel = "\xEF\xBB\xBF".$excel;

        force_download($filename, $excel, true);


    }

}