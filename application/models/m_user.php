<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_user extends CI_Model
{
    public function user_list()
    {
        $this->db->select('*');
        $this->db->from('user');
        $query = $this->db->get();
        return $query;
    }
    public function admin_list()
    {
        $this->db->select('*');
        $this->db->from('admin');
        $query = $this->db->get();
        return $query;
    }
}