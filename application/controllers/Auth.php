<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER: Auth
 * -------------------------------------------------------------
 * Login dan logout. Controller ini extends CI_Controller (bukan
 * MY_Controller) karena halaman login harus bisa dibuka sebelum login.
 */
class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	/** Tampilkan form login, atau proses login jika form dikirim (POST). */
	public function login()
	{
		// Sudah login? langsung ke beranda.
		if ($this->session->userdata('login'))
		{
			redirect('home');
		}

		// Kolom 'username' di form login bisa diisi username ATAU NIM (khusus mahasiswa).
		$this->form_validation->set_rules('username', 'Username atau NIM', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required');
		$this->form_validation->set_message('required', '{field} wajib diisi.');
		$this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');

		if ($this->form_validation->run() === TRUE)
		{
			$user = $this->User_model->cek_login(
				$this->input->post('username', TRUE),
				$this->input->post('password')
			);

			if ($user)
			{
				// Buat ulang ID sesi untuk keamanan, lalu simpan data login.
				$this->session->sess_regenerate(TRUE);
				$this->session->set_userdata(array(
					'login'   => TRUE,
					'id_user' => $user->id_user,
					'nama'    => $user->nama,
					'role'    => $user->role,
				));
				$this->session->set_flashdata('sukses', 'Selamat datang, ' . $user->nama . '.');
				redirect('home');
			}

			$this->session->set_flashdata('gagal', 'Username/NIM atau password salah.');
			redirect('login');
		}

		$this->load->view('auth/login', array('judul' => 'Login'));
	}

	/**
	 * Halaman buat akun. Akun yang dibuat lewat halaman ini selalu
	 * berperan "mahasiswa"; akun admin hanya dibuat langsung di database.
	 */
	public function daftar()
	{
		if ($this->session->userdata('login'))
		{
			redirect('home');
		}

		$fv = $this->form_validation;
		$fv->set_rules('nama', 'Nama lengkap', 'required|trim|min_length[3]|max_length[100]');
		$fv->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[50]|alpha_dash|is_unique[users.username]');
		$fv->set_rules('nim', 'NIM', 'required|trim|numeric|exact_length[12]|is_unique[users.nim]', array(
			'numeric'      => 'NIM hanya boleh berisi angka.',
			'exact_length' => 'NIM harus 12 digit.',
			'is_unique'    => 'NIM sudah terdaftar.',
		));
		$fv->set_rules('password', 'Password', 'required|min_length[6]');
		$fv->set_rules('konfirmasi', 'Konfirmasi password', 'required|matches[password]');

		$fv->set_message('required', '{field} wajib diisi.');
		$fv->set_message('min_length', '{field} minimal {param} karakter.');
		$fv->set_message('max_length', '{field} maksimal {param} karakter.');
		$fv->set_message('alpha_dash', '{field} hanya boleh huruf, angka, garis bawah, dan tanda minus.');
		$fv->set_message('is_unique', '{field} sudah dipakai, coba yang lain.');
		$fv->set_message('matches', '{field} tidak sama dengan password.');
		$fv->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');

		if ($fv->run() === TRUE)
		{
			$this->User_model->daftar(
				$this->input->post('nama', TRUE),
				$this->input->post('username', TRUE),
				$this->input->post('nim', TRUE),
				$this->input->post('password')
			);
			$this->session->set_flashdata('sukses', 'Akun berhasil dibuat. Silakan login.');
			redirect('login');
		}

		$this->load->view('auth/daftar', array('judul' => 'Buat Akun'));
	}

	/** Hapus data sesi lalu kembali ke halaman login. */
	public function logout()
	{
		$this->session->unset_userdata(array('login', 'id_user', 'nama', 'role'));
		$this->session->set_flashdata('sukses', 'Anda telah keluar.');
		redirect('login');
	}
}
