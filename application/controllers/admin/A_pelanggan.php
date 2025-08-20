<?php

/**
 * Menampilkan halaman utama data pelanggan dan menangani proses penambahan data pelanggan baru.
 *
 * Fungsi ini memiliki dua alur utama:
 * 1. Jika validasi form gagal, maka akan menampilkan halaman form input pelanggan dengan data yang sudah ada.
 * 2. Jika validasi form berhasil, maka akan menyimpan data user baru dan data pelanggan ke database,
 *    lalu menampilkan notifikasi sukses dan mengalihkan ke halaman utama pelanggan.
 *
 * Parameter GET/POST yang digunakan:
 * - 'tarif' (int)            : ID tarif yang dipilih.
 * - 'nama_pelanggan' (string): Nama pelanggan.
 * - 'no_kwh' (string)        : Nomor KWH pelanggan.
 * - 'alamat' (string)        : Alamat pelanggan.
 * - 'email' (string)         : Email pelanggan.
 * - 'username' (string)      : Username akun pelanggan.
 * - 'password' (string)      : Password akun pelanggan (akan di-hash).
 *
 * Algoritma:
 * - Ambil data session user.
 * - Ambil seluruh data pelanggan dan tarif.
 * - Validasi semua input form.
 * - Jika validasi gagal → tampilkan kembali form input.
 * - Jika validasi berhasil → simpan data ke tabel `users` dan `pelanggan`, lalu redirect.
 *
 * Eksepsi:
 * - Validasi form menggunakan CodeIgniter `form_validation`.
 * - Duplicate email akan digagalkan oleh aturan `is_unique`.
 *
 * View yang digunakan:
 * - `tamplate/header`
 * - `tamplate/sidebar`
 * - `tamplate/topbar`
 * - `admin/A_pelanggan`
 * - `tamplate/footer`
 *
 * @return void
 */

defined('BASEPATH') or exit('No direct script access allowed');

class A_pelanggan extends MY_Controller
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

        $judul['judul'] = 'Pelanggan';
        $user['user'] = $this->usersM->get_user_where(['id_user' => $this->session->userdata('id_user')])->row_array();
        $data['pelanggan'] = $this->pelangganM->getPelangganWithUser()->result_array();
        $data['user'] = $this->pelangganM->getPelangganWithUser()->result_array();
        $data['tarif'] = $this->tarifM->get_tarif()->result_array();

        $this->form_validation->set_rules('tarif', 'tarif', 'required|trim', [
            'required' => 'Tarif Harus DiIsi!',

        ]);
        $this->form_validation->set_rules('nama_pelanggan', 'nama_pelanggan', 'required|trim', [
            'required' => 'Nama Pelanggan Harus DiIsi!',

        ]);
        $this->form_validation->set_rules('no_kwh', 'no_kwh', 'required|min_length[12]|numeric', [
            'required' => 'No KWH Harus DiIsi!',
            'min_length' => 'Nomer KWH Terlalu Pendek!',
            'numeric' => 'Yang anda Input bukan Angka'

        ]);
        $this->form_validation->set_rules('alamat', 'alamat', 'required|min_length[5]', [
            'required' => 'Alamat Harus DiIsi!',
            'min_length' => 'Alamat Terlalu Pendek!',


        ]);
        $this->form_validation->set_rules('email', 'email', 'required|trim|min_length[5]|valid_email|is_unique[pelanggan.email]', [
            'required' => 'Email Harus DiIsi!',
            'min_length' => 'Email Terlalu Pendek!',
            'valid_email' => 'Email Harus benar!',
            'is_unique' => 'Email Sudah Terdaftar!',
        ]);
        $this->form_validation->set_rules('username', 'username', 'required|trim|min_length[3]|is_unique[users.username]', [
            'required' => 'Username Harus DiIsi!',
            'min_length' => 'Username Terlalu Pendek!',
            'is_unique' => 'Username sudah Terdaftar',
        ]);
        $this->form_validation->set_rules('password', 'password', 'required|trim|min_length[5]', [
            'required' => 'Password Harus DiIsi!',
            'min_length' => 'Password Terlalu Pendek!',
        ]);

        if ($this->form_validation->run() == false) {
            $this->load->view('tamplate/header', $judul);
            $this->load->view('tamplate/sidebar',);
            $this->load->view('tamplate/topbar', $user);
            $this->load->view('admin/A_pelanggan', $data);
            $this->load->view('tamplate/footer');
        } else {
            //menyusun array data user berdasarkan input dari form yang dikirm melalui POST
            $data_user = [
                // username pelanggan, diambil dari input 'username',disanitasi dengan htmlspecialchars untuk keamanan XSS
                'username' => htmlspecialchars($this->input->post('username')),
                // password pelanggan, diambil dari input password yang dihash menggunakan algoritma BCRYPT agar password disimpan dalam bentuk asli didatabase.
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                // id level pelanggan yang menentukan hak akses.
                'id_level' => 1 // pelanggan
            ];

            // Menyimpan data akun user terlebih dahulu melalui model usersM dan mendapatkan ID user yang baru disimpan.
            $id_user = $this->usersM->simpandata($data_user);
            // Menyusun array data pelanggan berdasarkan input dari form yang dikirim melalui POST
            $data_pelanggan = [
                // Nomor KWH pelanggan, diambil dari input 'no_kwh'
                'nomor_kwh' => $this->input->post('no_kwh'),
                // Nama pelanggan, disanitasi dengan htmlspecialchars untuk keamanan XSS
                'nama_pelanggan' => htmlspecialchars($this->input->post('nama_pelanggan')),
                // Alamat pelanggan, juga disanitasi
                'alamat' => htmlspecialchars($this->input->post('alamat')),
                // Email pelanggan, disanitasi
                'email' => htmlspecialchars($this->input->post('email')),
                // ID tarif listrik yang dipilih, dari form
                'id_tarif' => $this->input->post('tarif'),
                // ID user yang dihasilkan dari proses penyimpanan akun user sebelumnya
                'id_user' => $id_user
            ];
            // Menyimpan data pelanggan ke dalam database melalui model pelangganM
            $this->pelangganM->simpandata($data_pelanggan);
            // Menyimpan flashdata (notifikasi sementara) bahwa data berhasil ditambahkan
            $this->session->set_flashdata('success', 'Data pelanggan berhasil ditambahkan');
            // Mengarahkan kembali ke halaman daftar pelanggan
            redirect('admin/A_pelanggan');
        }
    }

    public function editdata()
    {
        $id = $this->input->post('id_pelanggan');
        $data = [
            'id_tarif' => $this->input->post('id_tarif'),
            'alamat' => $this->input->post('alamat')
        ];

        if ($this->pelangganM->editdata($data, $id)) {
            $this->session->set_flashdata('success', 'Data pelanggan berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Data Pelanggan Gagal Diupdate.');
        }

        redirect('admin/A_pelanggan');
    }
}
