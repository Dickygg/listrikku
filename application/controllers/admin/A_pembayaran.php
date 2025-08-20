<?php
defined('BASEPATH') or exit('No direct script access allowed');

class A_pembayaran extends MY_Controller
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
        $judul['judul'] = 'Konfirmasi Pembayaran';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['pembayaran'] = $this->pembayaranM->pembayaranJOINpelanggan()->result_array();

        $this->load->view('tamplate/header.php', $judul);
        $this->load->view('tamplate/sidebar.php');
        $this->load->view('tamplate/topbar.php', $user);
        $this->load->view('admin/A_pembayaran.php', $data);
        $this->load->view('tamplate/footer.php');
    }

    public function hapus($id_pembayaran)
    {
        if ($this->pembayaranM->hapus($id_pembayaran)) {
            $this->session->set_flashdata('success', "Pembayaran berhasil di hapus");
            redirect('admin/A_pembayaran');
        } else {
            $this->session->set_flashdata('error', "gagal mengahapus Pembayaran");
            redirect('admin/A_pembayaran');
        }
    }
}
