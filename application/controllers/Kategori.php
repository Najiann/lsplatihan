<?php

class Kategori extends CI_Controller {
    public function __construct() 
    {
        parent::__construct();
        $this->load->model('M_kategori');
        $this->load->library('session');
    }

    public function index()
    {
        $data['kategori'] = $this->M_kategori->getAll();
        $this->load->view('kategori/V_kategori', $data);
    }

    public function tambah()
    {
        return $this->load->view('kategori/V_tambah');
    }

    public function proses_tambah()
    {
        $data=[
            'nama_kategori' => $this->input->post('nama_kategori')
        ];
        $this->M_kategori->insert($data);
        redirect('kategori');
    }

    public function edit($id)
    {
        $data['kategori'] = $this->M_kategori->getById($id);
        $this->load->view('kategori/V_edit', $data);
    }

    public function update() 
    {
        $id = $this->input->post('id_kategori');
        $data=[
            'nama_kategori' => $this->input->post('nama_kategori')
        ];

        $this->M_kategori->update($id, $data);
        redirect('kategori');
    }

    public function delete($id)
    {
        $this->M_kategori->delete($id);
        redirect('kategori');
    }
}