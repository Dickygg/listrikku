<?php
defined('BASEPATH') or exit('No direct script access allowed');

class A_dashbroad extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->load->model('usersM');
        $this->cek_login();
        $this->cek_admin();
    }

    public function index()
    {

        $judul['judul'] = 'Dashbroad';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        date_default_timezone_set("Asia/Jakarta");

        $this->load->view('tamplate/header', $judul);
        $this->load->view('tamplate/sidebar',);
        $this->load->view('tamplate/topbar', $user);
        $this->load->view('admin/A_dashbroad');
        $this->load->view('tamplate/footer');
    }
}
