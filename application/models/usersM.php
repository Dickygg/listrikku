<?php
defined('BASEPATH') or exit('No direct script access allowed');

class usersM extends CI_Model
{

    public function simpandata($data =  NULL)
    {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function get_user_Where($where = null)
    {
        return $this->db->get_where('users', $where);
    }

    public function get_user()
    {
        return $this->db->get('users');
    }
}
