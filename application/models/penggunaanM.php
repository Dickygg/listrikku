<?php
defined('BASEPATH') or exit('No direct script access allowed');

class penggunaanM extends CI_Model
{

    public function getdata()
    {
        return $this->db->get('penggunaan');
    }


    public function penggunaanJOIN()
    {
        $this->db->select('penggunaan.*,pelanggan.nama_pelanggan,pelanggan.id_tarif,
        (penggunaan.meter_akhir - penggunaan.meter_awal) AS total_meter ');
        $this->db->from('penggunaan');
        $this->db->join('pelanggan', 'penggunaan.id_pelanggan = pelanggan.id_pelanggan');
        return $this->db->get();
    }

    public function hapus($where)
    {
        $this->db->where('id_penggunaan', $where);
        return $this->db->delete('penggunaan');
    }

    public function simpandata($data =  NULL)
    {
        return $this->db->insert('penggunaan', $data);
    }

    public function getdatawheree($id_pelanggan, $bulan)
    {
        $this->db->where([
            'id_pelanggan' => $id_pelanggan,
            'bulan' => $bulan
        ]);
        return $this->db->get('penggunaan');
    }

    public function getdatawhere($id_pelanggan, $bulan, $tahun)
    {
        $this->db->where([
            'id_pelanggan' => $id_pelanggan,
            'bulan' => $bulan,
            'tahun' => $tahun
        ]);
        return $this->db->get('penggunaan');
    }
}
