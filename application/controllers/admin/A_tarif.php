<?php
defined('BASEPATH') or exit('No direct script access allowed');

class A_tarif extends MY_Controller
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
        $judul['judul'] = 'Daftar Tagihan';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['tarif'] = $this->tarifM->get_tarif()->result_array();

        $this->form_validation->set_rules('daya', 'daya', 'required|trim|min_length[3]|numeric', [
            'required' => 'Harus DiIsi!',
            'min_length' => 'Daya Terlalu Pendek!',
            'numeric' => 'Yang anda masukan bukan Angka!',

        ]);

        $this->form_validation->set_rules('tarif_perkwh', 'tarif_perkwh', 'required|trim|numeric', [
            'required' => 'Harus DiIsi!',
            'numeric' => 'Yang anda masukan bukan Angka!',

        ]);

        if ($this->form_validation->run() == false) {

            $this->load->view('tamplate/header', $judul);
            $this->load->view('tamplate/sidebar',);
            $this->load->view('tamplate/topbar', $user);
            $this->load->view('admin/A_tarif', $data);
            $this->load->view('tamplate/footer');
        } else {

            $data = [
                'daya' => $this->input->post('daya'),
                'tarif_perkwh' => $this->input->post('tarif_perkwh')
            ];

            $this->tarifM->simpandata($data);
            $this->session->set_flashdata('success', 'Data Tarif berhasil ditambahkan');
            redirect('admin/A_tarif');
        }
    }

    public function hapus($id_tarif)
    {
        if ($this->tarifM->hapus($id_tarif)) {
            $this->session->set_flashdata('success', "Tarif berhasil di hapus");
            redirect('admin/A_tarif');
        } else {
            $this->session->set_flashdata('error', "gagal menghapus Tarif");
            redirect('admin/A_tarif');
        }
    }

    public function editdata()
    {
        $id = $this->input->post('id_tarif');
        $data = [
            'daya' => $this->input->post('daya'),
            'tarif_perkwh' => $this->input->post('tarif_perkwh')
        ];

        if ($this->tarifM->editdata($data, $id)) {
            $this->session->set_flashdata('success', 'Data Tarif berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Data Tarif Gagal Diupdate.');
        }

        redirect('admin/A_tarif');
    }
}
