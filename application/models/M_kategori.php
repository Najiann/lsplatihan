<?php

class M_kategori extends CI_Model {
    public function getAll() {
        return $this->db->get('kategori')->result();
    }

    public function getById($id) {
        return $this->db->get_where('kategori', ['id_kategori' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data) {
        $this->db->where('id_kategori', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id) {
        $this->db->where('id_kategori', $id);
        return $this->db->delete('kategori');
    }
}

// crud
// create,read,update,delete
// ambil semua datanya, ambil per id kategori, update, delete, insert