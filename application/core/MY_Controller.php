<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CORE: MY_Controller
 * -------------------------------------------------------------
 * Controller dasar untuk halaman yang WAJIB login.
 * Home, Inventaris, dan Peminjaman "extends MY_Controller", sehingga pengecekan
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
			'id'   => (int) $this->session->userdata('id_user'),
			'nama' => $this->session->userdata('nama'),
			'role' => $this->session->userdata('role'),
		);

		// Jumlah pengajuan peminjaman yang menunggu (badge di menu admin).
		$this->load->model('Peminjaman_model');
		$menunggu = 0;
		if ($this->user->role === 'admin')
		{
			$per_status = $this->Peminjaman_model->hitung_per_status();
			$menunggu   = $per_status['Menunggu'];
		}

		// Agar $user dan $pinjam_menunggu bisa dipakai di semua view tanpa dikirim manual.
		$this->load->vars(array('user' => $this->user, 'pinjam_menunggu' => $menunggu));
	}

	/** Dipanggil di method yang hanya boleh dibuka mahasiswa (mis. mengajukan peminjaman). */
	protected function hanya_mahasiswa()
	{
		if ($this->user->role !== 'mahasiswa')
		{
			$this->session->set_flashdata('gagal', 'Pengajuan peminjaman hanya untuk akun mahasiswa.');
			redirect('peminjaman');
		}
	}

	/** Dipanggil di method yang hanya boleh dibuka admin. */
	protected function hanya_admin()
	{
		if ($this->user->role !== 'admin')
		{
			$this->session->set_flashdata('gagal', 'Hanya admin yang dapat melakukan aksi ini.');
			redirect('inventaris');
		}
	}
}
