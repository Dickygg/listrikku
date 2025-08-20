<?php
defined('BASEPATH') or exit('No direct script access allowed');

class A_tagihan extends MY_Controller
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
        $judul['judul'] = 'Tagihan';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['tagihan'] = $this->tagihanM->tagihanJOIN()->result_array();



        $this->load->view('tamplate/header', $judul);
        $this->load->view('tamplate/sidebar',);
        $this->load->view('tamplate/topbar', $user);
        $this->load->view('admin/A_tagihan', $data);
        $this->load->view('tamplate/footer');
    }

    public function edit()
    {

        $id = $this->input->post('id_tagihan');

        $data = [
            'status' => $this->input->post('status')
        ];

        if ($this->tagihanM->editdata($data, $id)) {
            $this->session->set_flashdata('success', 'Status Pemabayaran berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal Status Pembayaran.');
        }

        redirect('admin/A_tagihan');
    }


    ///histroy tagihan

}
