<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('usersM');
    }

    public function index()
    {
        if ($this->session->userdata('id_user')) {
            if ($this->session->userdata('id_level') == 2) {
                redirect('admin/A_dashbroad');
            } else {
                redirect('pengguna/P_dashbroad');
            }
        }

        $this->form_validation->set_rules('username', 'username', 'required|trim', [
            'required' => 'username Harus DiIsi!',

        ]);

        $this->form_validation->set_rules('password', 'Password', 'required|trim', [
            'required' => 'Password Harus diIsi!',

        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('auth/header');
            $this->load->view('auth/login');
            $this->load->view('auth/footer');
        } else {
            $this->login();
        }
    }

    private function login()
    {
        $username = trim(htmlspecialchars($this->input->post('username', true)));
        $password = $this->input->post('password', true);
        $user = $this->usersM->get_user_where(['username' => $username])->row_array();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $data = [
                    'id_user' => $user['id_user'],
                    'id_level' => $user['id_level'],

                ];
                $this->session->set_userdata($data);
                if ($user['id_level'] == 1) {
                    redirect('pelanggan/P_dashbroad');
                } else {
                    redirect('admin/A_dashbroad');
                }
            } else {
                $this->session->set_flashdata('Auth', '<div class="alert alert-danger alert-massage" role="alert">Password Salah</div>');
                redirect('Auth');
            }
        } else {
            $this->session->set_flashdata('Auth', '<div class="alert alert-danger alert-massage" role="alert">username tidak terdaftar!</div>');
            redirect('Auth');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('id_user');


        $this->session->set_flashdata('Auth', '<div class="alert alert-success alert-message" role="alert">Anda telah logout!</div>');
        redirect('Auth');
    }
}
