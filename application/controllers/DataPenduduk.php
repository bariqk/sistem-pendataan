<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DataPenduduk extends CI_Controller {
	public function verifikasi()
	{
		$data['title'] = 'Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $data['keluarga'] = $this->m_keluarga->verifikasi_list()->result_array();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/verifikasi', $data);
		$this->load->view('template/footer', $data);
	}
	public function disetujui()
	{
		$data['title'] = 'Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $data['keluarga'] = $this->m_keluarga->disetujui_list()->result_array();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/disetujui', $data);
		$this->load->view('template/footer', $data);
	}
	public function ditolak()
	{
		$data['title'] = 'Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $data['keluarga'] = $this->m_keluarga->ditolak_list()->result_array();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/ditolak', $data);
		$this->load->view('template/footer', $data);
	}
	public function detail($id)
	{
		$data['title'] = 'Detail Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $data['keluarga'] = $this->m_keluarga->keluarga_detail($id)->row_array();
		
		

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/detail', $data);
		$this->load->view('template/footer', $data);
	}
	public function data_disetujui($id)
	{
		$data['title'] = 'Detail Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $this->db->where('id_keluarga', $id);
        $this->db->set('status','Disetujui');
        $this->db->update('keluarga');
        redirect('datapenduduk/detail/'.$id);
	}
	public function data_ditolak($id)
	{
		$data['title'] = 'Detail Data Penduduk';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $this->db->where('id_keluarga', $id);
        $this->db->set('status','Ditolak');
        $this->db->update('keluarga');
        redirect('datapenduduk/detail/'.$id);
	}
}