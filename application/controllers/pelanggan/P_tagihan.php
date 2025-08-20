<?php
defined('BASEPATH') or exit('No direct script access allowed');

class P_tagihan extends MY_Controller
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
        $data['tagihan'] = $this->tagihanM->tagihanJOINwhere($this->session->userdata('id_user'))->result_array();

        $this->form_validation->set_rules('bank', 'bank', 'required|min_length[3]', [
            'required' => 'Bank Harus diIsi',
            'min_length' => 'Bank terlalu Pendek!'
        ]);
        $this->form_validation->set_rules('nama', 'nama', 'required', [
            'required' => 'Nama Pengirim Harus diIsi',
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('tamplate-pelanggan/v_headerP', $judul);
            $this->load->view('tamplate-pelanggan/v-navbarP', $user);
            $this->load->view('pengguna/tagihan', $data);
            $this->load->view('tamplate-pelanggan/v_footerP');
        } else {
            $id_pelanggan = $this->input->post('id_pelanggan');
            $id_tagihan = $this->input->post('id_tagihan');
            $upload = $this->upload('gambar');

            $cekdata = $this->tagihanM->getdatawhere($id_tagihan);
            if ($cekdata->num_rows() > 0) {
                $this->session->set_flashdata('error', 'anda sudah melakukan konfirmasi pembayaran');
                redirect('pelanggan/P_tagihan');
            } else {
                if ($upload['result'] == 'success') {
                    $foto = $upload['file'];
                    $data = [
                        'bank' => htmlspecialchars($this->input->post('bank')),
                        'nama_pengirim' => htmlspecialchars($this->input->post('nama')),
                        'bulan' => date('M'),
                        'gambar' => $foto,
                        'id_pelanggan' => $id_pelanggan,
                        'id_tagihan' => $id_tagihan
                    ];

                    $this->pembayaranM->simpandata($data);
                    $this->session->set_flashdata('success', 'Data Pembayaran berhasil diupload');
                    redirect('pelanggan/P_tagihan');
                } else {
                    $this->session->set_flashdata('error', $upload['error']);
                    redirect('pelanggan/P_tagihan');
                    return;
                }
            }
        }
    }
    public function historytagihan()
    {
        $judul['judul'] = 'Tagihan';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['tagihan'] = $this->tagihanM->tagihanM->tagihanJOINwhereUser($this->session->userdata('id_user'))->result_array();



        $this->form_validation->set_rules('bank', 'bank', 'required|min_length[3]', [
            'required' => 'Bank Harus diIsi',
            'min_length' => 'Bank terlalu Pendek!'
        ]);
        $this->form_validation->set_rules('nama', 'nama', 'required', [
            'required' => 'Nama Pengirim Harus diIsi',
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('tamplate-pelanggan/v_headerP', $judul);
            $this->load->view('tamplate-pelanggan/v-navbarP', $user);
            $this->load->view('pengguna/historytagihan', $data);
            $this->load->view('tamplate-pelanggan/v_footerP');
        } else {
            $id_pelanggan = $this->input->post('id_pelanggan');
            $id_tagihan = $this->input->post('id_tagihan');
            $bulan = date('M');
            $upload = $this->upload('gambar');

            $cekdata = $this->tagihanM->getdatawhere($id_tagihan);
            if ($cekdata->num_rows() > 0) {
                $this->session->set_flashdata('error', 'anda sudah melakukan konfirmasi pembayaran');
                redirect('pelanggan/P_tagihan/historytagihan');
            } else {
                if ($upload['result'] == 'success') {
                    $foto = $upload['file'];
                    $data = [
                        'bank' => htmlspecialchars($this->input->post('bank')),
                        'nama_pengirim' => htmlspecialchars($this->input->post('nama')),
                        'bulan' => date('M'),
                        'gambar' => $foto,
                        'id_pelanggan' => $id_pelanggan,
                        'id_tagihan' => $id_tagihan
                    ];

                    $this->pembayaranM->simpandata($data);
                    $this->session->set_flashdata('success', 'Data Pembayaran berhasil diupload');
                    redirect('pelanggan/P_tagihan/historytagihan');
                } else {
                    $this->session->set_flashdata('error', $upload['error']);
                    redirect('pelanggan/P_tagihan/historytagihan');
                    return;
                }
            }
        }
    }
}
