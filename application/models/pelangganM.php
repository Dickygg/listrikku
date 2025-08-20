<?php
defined('BASEPATH') or exit('No direct script access allowed');

class pelangganM extends CI_Model
{
    // fungtion get data Pelanggan
    public function getdata()
    {
        return $this->db->get('pelanggan');
    }

    //function Get data Pelanggan Where
    public function get_pelanggan_Where($where = null)
    {
        return $this->db->get_where('pelanggan', $where);
    }

    // Function simpan Data Pelanggan
    public function simpandata($data =  NULL)
    {
        return $this->db->insert('pelanggan', $data);
    }

    //fungction get data pelanggan JOIN user
    public function getPelangganWithUser()
    {
        $this->db->select('pelanggan.*, users.username, users.id_level');
        $this->db->from('pelanggan');
        $this->db->join('users', 'pelanggan.id_user = users.id_user');
        $this->db->where('users.id_level', 1);
        return $this->db->get();
    }

    // function hapus data pelanggan
    public function hapus($where)
    {
        $this->db->where('id_pelanggan', $where);
        return $this->db->delete('pelanggan');
    }

    //function edit data pelanggan
    public function editdata($data, $id)
    {
        $this->db->where('id_pelanggan', $id);
        return $this->db->update('pelanggan', $data);
    }
}
