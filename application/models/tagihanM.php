<?php
defined('BASEPATH') or exit('No direct script access allowed');

class tagihanM extends CI_Model
{
    public function get_tagihan()
    {
        return $this->db->get('tagihan');
    }
    public function get_tagihanWhere($where)
    {
        return $this->db->get_where('tagihan', $where);
    }


    public function tagihanJOIN()
    {
        $this->db->select('tagihan.*,pelanggan.nama_pelanggan, tarif.tarif_perkwh');
        $this->db->from('tagihan');
        $this->db->join('pelanggan', 'tagihan.id_pelanggan = pelanggan.id_pelanggan');
        $this->db->join('tarif', 'pelanggan.id_tarif = tarif.id_tarif');
        return $this->db->get();
    }

    public function tagihanJOINwhere($where)
    {
        $this->db->select('tagihan.*,pelanggan.nama_pelanggan ,pelanggan.id_user ,pelanggan.nomor_kwh ,tarif.tarif_perkwh,
        (tagihan.total_tagihan - biaya_admin) AS tagihan_pokok');
        $this->db->from('tagihan');
        $this->db->join('pelanggan', 'tagihan.id_pelanggan = pelanggan.id_pelanggan');
        $this->db->join('tarif', 'pelanggan.id_tarif = tarif.id_tarif');
        $this->db->where([
            'id_user' => $where,
            'bulan' => date('M')
        ]);
        return $this->db->get();
    }
    public function tagihanJOINwhereUser($where)
    {
        $this->db->select('tagihan.*,pelanggan.nama_pelanggan ,pelanggan.id_user ,pelanggan.nomor_kwh ,tarif.tarif_perkwh,
        (tagihan.total_tagihan - biaya_admin) AS tagihan_pokok');
        $this->db->from('tagihan');
        $this->db->join('pelanggan', 'tagihan.id_pelanggan = pelanggan.id_pelanggan');
        $this->db->join('tarif', 'pelanggan.id_tarif = tarif.id_tarif');
        $this->db->where([
            'id_user' => $where,
        ]);
        return $this->db->get();
    }
    public function getdatawhere($id_tagihan)
    {
        $this->db->where([
            'id_tagihan' => $id_tagihan
        ]);
        return $this->db->get('pembayaran');
    }

    public function hapus($where)
    {
        $this->db->where('id_tagihan', $where);
        return $this->db->delete('tagihan');
    }

    public function editdata($data, $id)
    {
        $this->db->where('id_tagihan', $id);
        return $this->db->update('tagihan', $data);
    }
}
