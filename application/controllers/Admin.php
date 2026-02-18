<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_penduduk');
		$this->load->model('m_keluarga');
		if (!$this->session->userdata('id')) {
			redirect('admin');
			$this->load->library(['form_validation', 'session']);
			$data['admin'] = $this->db->get_where('admin', ['username_admin' => $this->session->userdata('username')])->row_array();
	}
	}

	public function index()
	{
        $data['title'] = 'Dashboard';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';
		$data['total_data'] = $this->m_penduduk->count_data_penduduk();
		$data['total_verifikasi'] = $this->m_keluarga->verifikasi();
		$data['total_disetujui'] = $this->m_keluarga->disetujui();
		$data['total_ditolak'] = $this->m_keluarga->ditolak();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/dashboard', $data);
		$this->load->view('template/footer', $data);
	}
	public function user()
	{
        $data['title'] = 'Data User';
        $data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data['role'] = 'Admin';

        $data['user'] = $this->m_user->user_list()->result_array();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/user', $data);
		$this->load->view('template/footer', $data);
	}
	public function admin()
	{
        $data['title'] = 'Data Admin';
				$data['list_admin'] = $this->m_user->admin_list()->result_array();
				$data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();

				$data['role'] = 'Admin';

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/admin', $data);
		$this->load->view('template/footer', $data);
	}
	public function edit_profile(){
		$data['title'] = 'Data User';
		$data['admin'] = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();

		$this->load->view('template/header', $data);
		$this->load->view('template/navbar', $data);
		$this->load->view('template/sidebar', $data);
		$this->load->view('admin/profil', $data);
		$this->load->view('template/footer', $data);
	}
	public function update_data()
	{
		$admin = $this->db->get_where('admin', ['id_admin' => $this->session->userdata('id')])->row_array();
		$data = [
			'nama_admin' => $this->input->post('nama'),
			'username_admin' => $this->input->post('username'),
			'pass_admin' => $this->input->post('pass'),
			'role' => $admin['role']

		];

		$this->db->update('admin', $data, array("id_admin" => $this->session->userdata('id')));
		$this->session->set_flashdata('pesan', '<div class="alert alert-primary" role="alert">
	Data member berhasil diperbaharui! </div>');

		redirect('edit_profile');
	}

}