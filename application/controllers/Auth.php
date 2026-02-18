<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}
	public function index()
	{
		$data['title'] = 'Login';
		$this->load->view('login', $data);
	}
	public function login()
	{
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required|trim');

		if ($this->form_validation->run() == false) {
			$data['title'] = 'Login';
			$this->load->view('login', $data);
		} else {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$admin = $this->db->get_where('admin', ['username_admin' => $username])->row_array();

			if ($admin) {
				if ($password == $admin['pass_admin']) {
					$data = [
						'username' => $admin['username_admin'],
						'name' => $admin['nama_admin'],
						'id' => $admin['id_admin'],
						'role' => $admin['role']
					];
					$this->session->set_userdata($data);

					redirect('dashboard');
				} else {
					$this->session->set_flashdata('pesan', 'Password salah!');
					redirect('auth');
				}
			} else {
				$this->session->set_flashdata('pesan', 'Username tidak terdaftar');
				redirect('auth');
			}
		}
	}
	public function logout()
	{
		// Removing session data
		$this->session->unset_userdata('username');
		$this->session->unset_userdata('name');
		$this->session->unset_userdata('role');
		$this->session->unset_userdata('id');
		$this->session->set_flashdata('pesan', 'Anda Berhasil Keluar');
		redirect('auth');
	}
	public function login_user()
	{
		$data['title'] = 'Login';
		$this->load->view('auth/login', $data);
	}
	public function cek_login()
	{
		$this->form_validation->set_rules('username', 'username', 'required|trim');
		$this->form_validation->set_rules('password', 'password', 'required|trim');

		if ($this->form_validation->run() == false) {
			$data['title'] = 'Login';
			$this->load->view('login_user', $data);
		} else {
			$username = $this->input->post('username');
			$password = md5($this->input->post('password'));

			$user = $this->db->get_where('user', ['username' => $username])->row_array();

			if ($user) {
				if ($password == $user['pass_user']) {
					$data = [
						'username' => $user['username'],
						'nama' => $user['nama_user'],
						'id' => $user['id_user'],
						'no_kk' => $user['no_kk'],
						'no_hp' => $user['no_hp']
					];
					$this->session->set_userdata($data);

					redirect('form');
				} else {
					$this->session->set_flashdata('pesan', 'Password salah!');
					redirect('login_user');
				}
			} else {
				$this->session->set_flashdata('pesan', 'Username tidak terdaftar');
				redirect('login_user');
			}
		}
	}
	public function register()
	{
		$data['title'] = 'Register';
		$this->load->view('auth/register', $data);
		$this->form_validation->set_rules('username', 'username', 'required|trim');
		$this->form_validation->set_rules('password', 'password', 'required|trim');
	}
	public function register_user()
	{
		$this->form_validation->set_rules('nama', 'Nama', 'required');
		$this->form_validation->set_rules('username', 'username', 'required|min_length[5]|is_unique[user.username]');
		$this->form_validation->set_rules('no_hp', 'No Hp', 'required|trim|min_length[10]');
		$this->form_validation->set_rules('no_kk', 'No KK', 'required|trim|exact_length[16]|is_unique[user.no_kk]',);
		$this->form_validation->set_rules('pass', 'Password', 'required|trim|min_length[8]');
		$this->form_validation->set_message('min_length', '{field} minimal terdiri {param} karakter.');
		$this->form_validation->set_message('exact_length', '{field} harus terdiri dari {param} karakter.');
		$this->form_validation->set_message('is_unique', '{field} sudah terdaftar.');
		if ($this->form_validation->run() == false) {
			
				$this->load->view('auth/register');
		}
			else {
				$data = [
					'nama_user' => $this->input->post('nama'),
					'id_user' => $this->input->post('id_user'),
					'username' => $this->input->post('username'),
					'pass_user' => md5($this->input->post('pass')),
					'no_kk' => $this->input->post('no_kk'),
					'no_hp' => $this->input->post('no_hp')
				];
				$this->db->insert('user', $data);
				redirect('login_user');
				}
		
	}
	public function logout_user()
	{
		// Removing session data
		$this->session->unset_userdata('username');
		$this->session->unset_userdata('name');
		$this->session->unset_userdata('no_kk');
		$this->session->unset_userdata('no_hp');
		$this->session->unset_userdata('id');
		$this->session->set_flashdata('pesan', 'Anda Berhasil Keluar');
		redirect('login_user');
	}
}
