<?php
defined('BASEPATH') or exit('No direct script access allowed');

class A_penggunaan extends MY_Controller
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
        $judul['judul'] = 'Penggunaan Listrik';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['penggunaan'] = $this->penggunaanM->penggunaanJOIN()->result_array();
        $data['pelanggan'] = $this->pelangganM->getdata()->result_array();


        $this->form_validation->set_rules('id_pelanggan', 'id_pelanggan', 'required|trim', [
            'required' => 'Harus DiIsi!',

        ]);
        $this->form_validation->set_rules('bulan', 'bulan', 'required|trim|max_length[3]', [
            'required' => 'Harus DiIsi!',
            'min_length' => 'Bulan Terlalu Pendek!',

        ]);
        $this->form_validation->set_rules('tahun', 'tahun', 'required|trim|min_length[4]|numeric', [
            'required' => 'Harus DiIsi!',
            'min_length' => 'Bulan Terlalu Pendek!',
            'numeric' => 'Yang anda masukan bukan tahun!',

        ]);
        $this->form_validation->set_rules('meter_awal', 'meter_awal', 'required|trim|min_length[3]|numeric', [
            'required' => 'Harus DiIsi!',
            'min_length' => 'Bulan Terlalu Pendek!',
            'numeric' => 'Yang anda masukan bukan angka!',

        ]);
        $this->form_validation->set_rules('meter_akhir', 'meter_akhir', 'required|trim|min_length[3]|numeric', [
            'required' => 'Harus DiIsi!',
            'min_length' => 'Bulan Terlalu Pendek!',
            'numeric' => 'Yang anda masukan bukan angka!',

        ]);

        if ($this->form_validation->run() == false) {

            $this->load->view('tamplate/header.php', $judul);
            $this->load->view('tamplate/sidebar.php');
            $this->load->view('tamplate/topbar.php', $user);
            $this->load->view('admin/A_penggunaan.php', $data);
            $this->load->view('tamplate/footer.php');
        } else {
            $id_pelanggan = $this->input->post('id_pelanggan');
            $bulan = $this->input->post('bulan'); // dari form
            $tahun = $this->input->post('tahun'); // dari form

            $cekdata = $this->penggunaanM->getdatawhere($id_pelanggan, $bulan, $tahun);

            if ($cekdata->num_rows() > 0) {
                $this->session->set_flashdata('error', 'Data penggunaan untuk pelanggan ini pada bulan dan tahun tersebut sudah ada!');
                redirect('admin/A_penggunaan');
            } else {
                $data = [
                    'id_pelanggan' => $id_pelanggan,
                    'bulan' => htmlspecialchars($bulan),
                    'tahun' => htmlspecialchars($tahun),
                    'meter_awal' => htmlspecialchars($this->input->post('meter_awal')),
                    'meter_akhir' => htmlspecialchars($this->input->post('meter_akhir')),
                ];

                $this->penggunaanM->simpandata($data);
                $this->session->set_flashdata('success', 'Data penggunaan berhasil ditambahkan');
                redirect('admin/A_penggunaan');
            }
        }
    }

    public function hapus($id_pengunaan)
    {
        if ($this->penggunaanM->hapus($id_pengunaan)) {
            $this->session->set_flashdata('success', "Pelanggan berhasil di hapus");
            redirect('admin/A_penggunaan');
        } else {
            $this->session->set_flashdata('error', "gagal mengahpus Pelanggan");
            redirect('admin/A_penggunaan');
        }
    }
}
