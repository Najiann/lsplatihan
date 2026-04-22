<?php

class Barang extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_barang');
        $this->load->model('M_kategori');
    }

    public function index()
    {
        $data['barang'] = $this->M_barang->getAll();
        $this->load->view('barang/V_barang', $data);
    }

    public function tambah()
    {
        $data['kategori'] = $this->M_kategori->getAll();
        $this->load->view('barang/V_tambah', $data);
    }

    public function proses_tambah()
    {
        $data = [
            'nama_barang'   => $this->input->post('nama_barang'),
            'stok'          => $this->input->post('stok'),
            'harga'         => $this->input->post('harga'),
            'id_kategori'   => $this->input->post('id_kategori')
        ];

        $this->M_barang->insert($data);
        redirect('barang');

    }

    public function edit($id)
    {
        $data['barang'] = $this->M_barang->getById($id);
        $data['kategori'] = $this->M_kategori->getAll();

        $this->load->view('barang/V_edit', $data);
    }

    public function update()
    {
        $id= $this->input->post('id_barang');

        $data=[
            'nama_barang'   => $this->input->post('nama_barang'),
            'id_kategori'   => $this->input->post('id_kategori'),
            'harga'         => $this->input->post('harga'),
            'stok'          => $this->input->post('stok'),
        ];
        $this->M_barang->update($id, $data);
        redirect('barang');
    }

    public function delete($id)
    {
        $this->M_barang->delete($id);
        redirect('barang');
    }
}