<?php
defined('BASEPATH') or exit('No direct script access allowed');

class P_dashbroad extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->cek_login();
        $this->cek_pengguna();
    }

    public function index()
    {
        $judul['judul'] = 'Tagihan';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['tarif'] = $this->tarifM->tarifJOINpelanggan($this->session->userdata('id_user'))->result_array();

        $this->load->view('tamplate-pelanggan/v_headerP', $judul);
        $this->load->view('tamplate-pelanggan/v-navbarP', $user);
        $this->load->view('pengguna/dashbroad', $data);
        $this->load->view('tamplate-pelanggan/v_footerP');
    }
}
