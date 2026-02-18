<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LandingPage extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_penduduk');

    }
    public function index()
    {
        $data['jml_data_penduduk'] = $this->m_penduduk->count_data_penduduk();
        $data['jml_keluarga_mv'] = $this->m_penduduk->count_keluarga_MV();
        $data['jml_keluarga_disetujui'] = $this->m_penduduk->count_keluarga_disetujui();
        // $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $this->load->view('LandingPage/index', $data);
    }
}