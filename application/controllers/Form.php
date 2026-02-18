<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Form extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
		if (!$this->session->userdata('username')) {
			redirect('login_user');
			$this->load->model('m_keluarga');
			$this->load->library(['form_validation', 'session']);
		}
		$this->load->model('m_penduduk');
	}
	public function index()
	{
		$data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
		$no_kk_user = $this->session->userdata('no_kk');
		$no_kk_keluarga = $this->m_keluarga->detail_keluarga($no_kk_user)->row_array();
		if ($no_kk_keluarga !== null) {
			$data['form'] = 'hidden';
			$data['nav_status'] = '';
			$data['card_status'] = '';
			$data['jml_anggota'] =  $this->db->get_where('penduduk', array('no_kk' => $no_kk_user))->num_rows();
			$data['keluarga'] = $this->m_keluarga->detail_keluarga($no_kk_user)->row_array();
			$data['data_keluarga'] = 'Data Keluarga';
			$data['data_anggota'] = 'Data Anggota';
		}else{
			$data['keluarga'] = '';
			$data['form'] = '';
			$data['nav_status'] = 'style="display:none"';
			$data['card_status'] = 'hidden';
		}
		$this->load->view('form/template', $data);
		$this->load->view('form/index', $data);
		$this->load->view('form/footer', $data);
	}
	public function add_data()
	{
		$user = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
		$no_kk = $user['no_kk'];
		$this->form_validation->set_rules('nama_kk', 'Nama Kepala Keluarga', 'required');
		$this->form_validation->set_rules('alamat', 'Alamat', 'required');
		$this->form_validation->set_rules('rt', 'RT', 'required|max_length[3]');
		$this->form_validation->set_rules('rw', 'RW', 'required|max_length[3]');
		$this->form_validation->set_rules('desa', 'Desa/Kelurahan', 'required');
		$this->form_validation->set_rules('kec', 'Kecamatan', 'required');
		$this->form_validation->set_rules('kab', 'Kabupaten', 'required');
		$this->form_validation->set_rules('kode_pos', 'Kode Pos', 'required|max_length[5]');
		$this->form_validation->set_rules('provinsi', 'Provinsi', 'required');
		// $this->form_validation->set_rules('foto_kk', 'Foto KK', 'required');
		$this->form_validation->set_rules('nik[]', 'NIK', 'required|trim|exact_length[16]|is_unique[penduduk.nik]');
		$this->form_validation->set_message('max_length', '{field} maksimal terdiri {param} karakter.');
		$this->form_validation->set_message('exact_length', '{field} harus terdiri dari {param} karakter.');
		$this->form_validation->set_message('is_unique', '{field} sudah terdaftar.');
		if ($this->form_validation->run() == false) {
			$data['user'] = $this->db->get_where('user', ['id_user' => $this->session->userdata('id')])->row_array();
			$data['nav_status'] = 'style="display: none;';
			$data['card_status'] = 'hidden';
			$this->load->view('form/template', $data);
			$this->load->view('form/index', $data);
			$this->load->view('form/footer', $data);
		} else {
			$data['data_keluarga'] = 'Form Pendataan';
			$data = [
				'no_kk' => $no_kk,
				'nama_kk' => $this->input->post('nama_kk'),
				'alamat' => $this->input->post('alamat'),
				'rt' => $this->input->post('rt'),
				'rw' => $this->input->post('rw'),
				'desa' => $this->input->post('desa'),
				'kecamatan' => $this->input->post('kec'),
				'kabupaten' => $this->input->post('kab'),
				'kodepos' => $this->input->post('kode_pos'),
				'provinsi' => $this->input->post('provinsi'),
				'file_kk' => $this->input->post('foto_kk'),
				'status' => "Menunggu Verifikasi"
			];
			$this->db->insert('keluarga', $data);
			$result = array();
			foreach ($_POST['nik'] as $key => $val) {
				$result[] = array(
					'nik' => $_POST['nik'][$key],
					'no_kk' => $no_kk,
					'nama_lengkap' => $_POST['nama'][$key],
					'jenis_kelamin' => $_POST['jk'][$key],
					'tempat_lahir' => $_POST['tmpt_lahir'][$key],
					'tanggal_lahir' => $_POST['tgl_lahir'][$key],
					'agama' => $_POST['agama'][$key],
					'pendidikan' => $_POST['pendidikan'][$key],
					'jenis_pekerjaan' => $_POST['pekerjaan'][$key],
					'status_perkawinan' => $_POST['sts_kawin'][$key],
					'status_hubungan' => $_POST['sts_hub'][$key],
					'kewarganegaraan' => $_POST['kewarganegaraan'][$key],
					'nama_ayah' => $_POST['nama_ayah'][$key],
					'nama_ibu' => $_POST['nama_ibu'][$key]
				);
			}
			$this->db->insert_batch('penduduk', $result);
			$data['nav_status'] = '';
			$data['card_status'] = '';
			$data['form'] = 'hidden';
			$this->load->view('form/template', $data);
			$this->load->view('form/index', $data);
			$this->load->view('form/footer', $data);
		}
	}
	public function profil_user()
	{
		$data['user'] = $this->db->get_where('user', ['username' => $this->session->userdata('username')])->row_array();
		$no_kk_user = $this->session->userdata('no_kk');
		$no_kk_keluarga = $this->m_keluarga->detail_keluarga($no_kk_user)->row_array();
		if ($no_kk_keluarga !== null) {
			$data['form'] = 'hidden';
			$data['nav_status'] = '';
			$data['card_status'] = '';
			$data['jml_anggota'] =  $this->db->get_where('penduduk', array('no_kk' => $no_kk_user))->num_rows();
			$data['keluarga'] = $this->m_keluarga->detail_keluarga($no_kk_user)->row_array();
			$data['data_keluarga'] = 'Data Keluarga';
			$data['data_anggota'] = 'Data Anggota';
		}
		$this->load->view('form/template', $data);
		$this->load->view('form/profil_user', $data);
		$this->load->view('form/footer', $data);
	}
	public function update_data()
	{
		$data = [
			'nama_user' => $this->input->post('nama'),
			'username' => $this->input->post('username'),
			'no_kk' => $this->input->post('no_kk'),
			'no_hp' => $this->input->post('no_hp'),
			'pass_user' => $this->input->post('pass'),
		];

		$this->db->update('user', $data, array("id_user" => $this->session->userdata('id')));
		$this->session->set_flashdata('pesan', '<div class="alert alert-primary" role="alert">
	Data member berhasil diperbaharui! </div>');
		redirect('form/profil_user');
	}
}
