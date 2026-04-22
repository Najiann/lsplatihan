<?php

class Auth extends CI_Controller {

    public function __construct() 
    {
        parent::__construct();
        $this->load->model('M_auth');
        $this->load->library('session');
    }

    public function register()
    {
        if ($this->input->post()) {
            $data = [
                'nama'          => $this->input->post('nama'),
                'email'         => $this->input->post('email'),
                'password'      => $this->input->post('password'),
                'role'          => 'admin'
            ];

            $this->M_auth->register($data);
            redirect('auth/login');
        }
        $this->load->view('auth/register');
    }

    public function login()
    {
        if ($this->input->post()) {
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->M_auth->getByEmail($email);

            if ($user && $password == $user->password) {
                $this->session->set_userdata([
                    'id_user'           => $user->id_user,
                    'nama'              => $user->nama,
                    'email'             => $user->email,
                    'password'          => $user->password,
                    'role'              => $user->role,
                    'logged_in'         => true
                ]);

                if ($user->role == 'admin') {
                    redirect('kategori');
                } else {
                    redirect('barang/v_barang');
                }
            } else {
                $this->session->set_flashdata('error', 'SALAHLUKOCAG');
                redirect('auth/login');
            }
        }
        $this->load->view('auth/login');
    }
}