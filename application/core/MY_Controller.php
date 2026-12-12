<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CORE: MY_Controller
 * -------------------------------------------------------------
 * Controller dasar untuk halaman yang WAJIB login.
 * Home dan Inventaris "extends MY_Controller", sehingga pengecekan
 * login cukup ditulis sekali di sini.
 */
class MY_Controller extends CI_Controller {

	/** Data pengguna yang sedang login (dipakai juga di view). */
	protected $user;

	public function __construct()
	{
		parent::__construct();

		// Belum login? Arahkan ke halaman login.
		if ( ! $this->session->userdata('login'))
		{
			$this->session->set_flashdata('gagal', 'Silakan login terlebih dahulu.');
			redirect('login');
		}

		$this->user = (object) array(
			'nama' => $this->session->userdata('nama'),
			'role' => $this->session->userdata('role'),
		);

		// Agar $user bisa dipakai di semua view tanpa dikirim manual.
		$this->load->vars(array('user' => $this->user));
	}

	/** Dipanggil di method yang hanya boleh dibuka admin. */
	protected function hanya_admin()
	{
		if ($this->user->role !== 'admin')
		{
			$this->session->set_flashdata('gagal', 'Hanya admin yang dapat menambah, mengubah, atau menghapus data.');
			redirect('inventaris');
		}
	}
}
