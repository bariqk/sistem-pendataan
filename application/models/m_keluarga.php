<?php
defined('BASEPATH') or exit('No direct script access allowed');

class m_keluarga extends CI_Model
{
    public function keluarga_list()
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $query = $this->db->get();
        return $query;
    }
    public function verifikasi_list()
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $this->db->where('status', 'Menunggu Verifikasi');
        $query = $this->db->get();
        return $query;
    }
    public function disetujui_list()
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $this->db->where('status', 'Disetujui');
        $query = $this->db->get();
        return $query;
    }
    public function ditolak_list()
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $this->db->where('status', 'Ditolak');
        $query = $this->db->get();
        return $query;
    }
    public function keluarga_detail($id)
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $this->db->where('id_keluarga', $id);
        $query = $this->db->get();
        return $query;
    }
    public function detail_keluarga($no_kk)
    {
        $this->db->select('*');
        $this->db->from('keluarga');
        $this->db->where('no_kk', $no_kk);
        $query = $this->db->get();
        return $query;
    }
    public function penduduk($no_kk)
    {
        $this->db->select('*');
        $this->db->from('penduduk');
        $this->db->where('no_kk', $no_kk);
        $query = $this->db->get();
        return $query->result();
    }
    function count_anggota_keluarga($no_kk){
        $query = $this->db->get_where('penduduk', array('no_kk' => $no_kk));
        echo $query->num_rows();
    }
    function count_data_penduduk($no_kk)
    {
        $this->db->select('*');
        $this->db->from('penduduk');
        $this->db->where('no_kk', $no_kk);
        $query = $this->db->count_all_results();
        return $query;
    }
    public function verifikasi()
    {
        $query = $this->db->get_where('keluarga', array('status' => 'Menunggu Verifikasi'));
        $jml = $query->num_rows();
        return $jml;
    }
    public function disetujui()
    {
        $query = $this->db->get_where('keluarga', array('status' => 'Disetujui'));
        $jml = $query->num_rows();
        return $jml;
    }
    public function ditolak()
    {
        $query = $this->db->get_where('keluarga', array('status' => 'Ditolak'));
        $jml = $query->num_rows();
        return $jml;
    }
}
