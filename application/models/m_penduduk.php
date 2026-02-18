<?php
class m_penduduk extends CI_Model
{
    public function __construct()
    {
        $this->load->database();
    }
    function get_data()
    {
        $this->db->select('*');
        $this->db->from('penduduk');
        $query = $this->db->get();
        return $query;
    }
    function count_data_penduduk()
    {
        $this->db->select('*');
        $this->db->from('penduduk');
        $query = $this->db->count_all_results();
        return $query;
    }
    function count_keluarga_MV()
    {
       $query = $this->db->get_where('keluarga', array('status' => 'Menunggu Verifikasi'));
       $jml = $query->num_rows();
        return $jml;
    }
    function count_keluarga_disetujui()
    {
       $query = $this->db->get_where('keluarga', array('status' => 'Disetujui'));
       $jml = $query->num_rows();
        return $jml;
    }
}
