<?php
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

        $start = microtime(true);
        // eksekusi fungsi/method
        $data = $this->pelangganM->getPelangganWithUser()->result_array();
        $end = microtime(true);
        $executionTime = $end - $start;

        echo "Waktu eksekusi: " . $executionTime . " detik";

        $before = memory_get_usage();
        // eksekusi fungsi
        $data = $this->pelangganM->getPelangganWithUser()->result_array();
        $after = memory_get_usage();

        echo "Penggunaan memori: " . ($after - $before) . " bytes";
    }
}
