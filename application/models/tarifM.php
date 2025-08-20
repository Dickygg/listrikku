<?php
defined('BASEPATH') or exit('No direct script access allowed');

class tarifM extends CI_Model
{
    public function get_tarif()
    {
        return $this->db->get('tarif');
    }

    public function tarifJOINpelanggan($where)
    {
        $this->db->select('tarif.*,pelanggan.nomor_kwh, pelanggan.id_user');
        $this->db->from('tarif');
        $this->db->join('pelanggan', 'tarif.id_tarif = pelanggan.id_tarif');
        $this->db->where('id_user', $where);
        return $this->db->get();
    }

    public function simpandata($data)
    {
        return $this->db->insert('tarif', $data);
    }

    public function hapus($where)
    {
        $this->db->where('id_tarif', $where);
        return $this->db->delete('tarif');
    }

    public function editdata($data, $id)
    {
        $this->db->where('id_tarif', $id);
        return $this->db->update('tarif', $data);
    }
}
