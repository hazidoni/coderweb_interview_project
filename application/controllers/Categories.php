<?php

class Categories extends CI_Controller{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('category_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    public function index(){
        $data['categories'] = $this->category_model->get_all();
        $data['header_categories'] = $data['categories'];
        $this->load->view('template/header.php', $data);
        $this->load->view('categories/index.php', $data);
    }

    public function create(){

        $this->form_validation->set_rules('name', 'Név', array('required'));
        $this->form_validation->set_rules('description', 'Leírás', 'required');

        if ($this->form_validation->run() === FALSE){
            $this->load->view('categories/create');
        }
        else{
            $data['name'] = $this->input->post('name');
            $data['description'] = $this->input->post('description');
            $this->category_model->create($data);

            redirect('categories');
        }
    }

    public function edit($id){

        $viewdata['category'] = $this->category_model->get_by_id($id);

        $this->form_validation->set_rules('name', 'Név', 'required');
        $this->form_validation->set_rules('description', 'Leírás', 'required');

        if ($this->form_validation->run() === FALSE){
            $this->load->view('categories/edit', $viewdata);
        }
        else{
            $data['name'] = $this->input->post('name');
            $data['description'] = $this->input->post('description');
            $this->category_model->update($id, $data);

            redirect('categories');
        }
    }

    public function delete($id){

        $this->category_model->delete($id);

        redirect('categories');

    }
}