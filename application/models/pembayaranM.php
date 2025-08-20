<?php
defined('BASEPATH') or exit('No direct script access allowed');

class pembayaranM extends CI_Model
{

    // Function Simpan Data Pemabyaran//
    public function simpandata($data)
    {
        return $this->db->insert('pembayaran', $data);
    }

    // Function get Data Pemabayaran Join Pelanggan
    public function pembayaranJOINpelanggan()
    {
        $this->db->select('pembayaran.*, pelanggan.nama_pelanggan');
        $this->db->from('pembayaran');
        $this->db->join('pelanggan', 'pembayaran.id_pelanggan = pelanggan.id_pelanggan');
        return $this->db->get();
    }

    // Fungction get Data Pembayaran JOIN(pelanggan,tagihan) Where id_users 
    public function pembayaranJOINwhere($where)
    {
        $this->db->select('pembayaran.*, pelanggan.id_user, tagihan.jumlah_meter, tagihan.total_tagihan, tagihan.status, tagihan.bulan');
        $this->db->from('pembayaran');
        $this->db->join('pelanggan', 'pembayaran.id_pelanggan = pelanggan.id_pelanggan');
        $this->db->join('tagihan', 'pembayaran.id_tagihan = tagihan.id_tagihan');
        $this->db->where('id_user', $where);
        return $this->db->get();
    }

    public function getdataPembayaran($id_tagihan)
    {
        return $this->db->get_where('pembayaran', [
            'id_tagihan' => $id_tagihan,
        ]);
    }



    // Function Hapus Data Pembayaran
    public function hapus($where)
    {
        $this->db->where('id_pembayaran', $where);
        return $this->db->delete('pembayaran');
    }
}
