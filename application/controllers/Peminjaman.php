<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER: Peminjaman
 * -------------------------------------------------------------
 * Mahasiswa mengajukan peminjaman barang, admin memprosesnya.
 *   index()           -> daftar peminjaman (admin: semua, mahasiswa: miliknya)
 *   ajukan($id)       -> form pengajuan untuk satu barang (mahasiswa)
 *   simpan($id)       -> CREATE: validasi lalu simpan dengan status "Menunggu"
 *   setujui($id)      -> UPDATE status: Menunggu -> Dipinjam (admin)
 *   tolak($id)        -> UPDATE status: Menunggu -> Ditolak (admin)
 *   kembalikan($id)   -> UPDATE status: Dipinjam -> Dikembalikan (admin)
 *   batal($id)        -> DELETE: mahasiswa membatalkan pengajuan yang masih menunggu
 * Semua perubahan data hanya lewat POST.
 */
class Peminjaman extends MY_Controller {

	/** Barang yang sedang diajukan (dipakai callback cek jumlah). */
	private $barang = NULL;

	public function __construct()
	{
		parent::__construct();
		// Peminjaman_model sudah dimuat di MY_Controller.
		$this->load->model('Inventaris_model');
	}

	/* =========================================================
	 * READ
	 * ======================================================= */
	public function index()
	{
		$admin   = ($this->user->role === 'admin');
		$id_user = $admin ? NULL : $this->user->id;

		$status = (string) $this->input->get('status');
		if ( ! in_array($status, Peminjaman_model::$status, TRUE))
		{
			$status = '';
		}

		$data = array(
			'judul'      => 'Peminjaman Barang',
			'menu'       => 'peminjaman',
			'admin'      => $admin,
			'status'     => $status,
			'per_status' => $this->Peminjaman_model->hitung_per_status($id_user),
			'daftar'     => $this->Peminjaman_model->get_all($status, $id_user),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/index', $data);
		$this->load->view('templates/footer', $data);
	}

	/* =========================================================
	 * CREATE (mahasiswa)
	 * ======================================================= */
	public function ajukan($id_barang = NULL)
	{
		$this->hanya_mahasiswa();
		$this->_siapkan_barang($id_barang);
		$this->_tampil_form();
	}

	public function simpan($id_barang = NULL)
	{
		$this->hanya_mahasiswa();
		$this->_siapkan_barang($id_barang);

		if ($this->input->method() !== 'post')
		{
			redirect('peminjaman/ajukan/' . $this->barang->id_barang);
		}

		$fv = $this->form_validation;
		$fv->set_rules('jumlah', 'Jumlah', 'required|trim|is_natural_no_zero|callback__cek_jumlah');
		$fv->set_rules('tanggal_pinjam', 'Tanggal pinjam', 'required|callback__cek_tanggal_pinjam');
		$fv->set_rules('tanggal_kembali', 'Tanggal kembali', 'required|callback__cek_tanggal_kembali');
		$fv->set_rules('keperluan', 'Keperluan', 'required|trim|min_length[5]|max_length[255]');

		$fv->set_message('required', '{field} wajib diisi.');
		$fv->set_message('is_natural_no_zero', '{field} minimal 1.');
		$fv->set_message('min_length', '{field} minimal {param} karakter.');
		$fv->set_message('max_length', '{field} maksimal {param} karakter.');
		$fv->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');

		if ($fv->run() === FALSE)
		{
			return $this->_tampil_form();
		}

		$this->Peminjaman_model->insert(array(
			'id_barang'       => $this->barang->id_barang,
			'id_user'         => $this->user->id,
			'jumlah'          => (int) $this->input->post('jumlah'),
			'tanggal_pinjam'  => $this->input->post('tanggal_pinjam'),
			'tanggal_kembali' => $this->input->post('tanggal_kembali'),
			'keperluan'       => $this->input->post('keperluan', TRUE),
		));

		$this->session->set_flashdata('sukses', 'Pengajuan peminjaman "' . $this->barang->nama_barang . '" terkirim. Tunggu persetujuan admin.');
		redirect('peminjaman');
	}

	/* =========================================================
	 * UPDATE status (admin)
	 * ======================================================= */
	public function setujui($id = NULL)
	{
		$this->hanya_admin();
		$p = $this->_cari_post($id, 'Menunggu');
		$barang = $this->Inventaris_model->get_by_id($p->id_barang);

		// Cek lagi stoknya, karena bisa saja sudah dipinjam orang lain sejak diajukan.
		if ($p->jumlah > $this->Peminjaman_model->tersedia($barang))
		{
			$this->session->set_flashdata('gagal', 'Stok "' . $barang->nama_barang . '" tidak cukup untuk disetujui.');
			redirect('peminjaman');
		}

		$this->Peminjaman_model->ubah_status($p->id_pinjam, 'Dipinjam');
		$this->session->set_flashdata('sukses', 'Peminjaman "' . $barang->nama_barang . '" disetujui.');
		redirect('peminjaman');
	}

	public function tolak($id = NULL)
	{
		$this->hanya_admin();
		$p = $this->_cari_post($id, 'Menunggu');
		$this->Peminjaman_model->ubah_status($p->id_pinjam, 'Ditolak');
		$this->session->set_flashdata('sukses', 'Pengajuan peminjaman ditolak.');
		redirect('peminjaman');
	}

	public function kembalikan($id = NULL)
	{
		$this->hanya_admin();
		$p = $this->_cari_post($id, 'Dipinjam');
		$this->Peminjaman_model->ubah_status($p->id_pinjam, 'Dikembalikan');
		$this->session->set_flashdata('sukses', 'Barang ditandai sudah dikembalikan. Stok tersedia bertambah lagi.');
		redirect('peminjaman');
	}

	/* =========================================================
	 * DELETE (mahasiswa membatalkan pengajuannya sendiri)
	 * ======================================================= */
	public function batal($id = NULL)
	{
		$this->hanya_mahasiswa();
		$p = $this->_cari_post($id, 'Menunggu');
		if ((int) $p->id_user !== $this->user->id)
		{
			show_404();
		}
		$this->Peminjaman_model->delete($p->id_pinjam);
		$this->session->set_flashdata('sukses', 'Pengajuan peminjaman dibatalkan.');
		redirect('peminjaman');
	}

	/* =========================================================
	 * Callback validasi
	 * ======================================================= */

	/** Jumlah tidak boleh melebihi stok yang tersedia. */
	public function _cek_jumlah($jumlah)
	{
		$tersedia = $this->Peminjaman_model->tersedia($this->barang);
		if ((int) $jumlah > $tersedia)
		{
			$this->form_validation->set_message('_cek_jumlah', 'Jumlah melebihi stok tersedia (' . $tersedia . ' ' . $this->barang->satuan . ').');
			return FALSE;
		}
		return TRUE;
	}

	/** Tanggal pinjam valid dan tidak sebelum hari ini. */
	public function _cek_tanggal_pinjam($tanggal)
	{
		if ( ! $this->_tanggal_valid($tanggal))
		{
			$this->form_validation->set_message('_cek_tanggal_pinjam', 'Format {field} tidak valid.');
			return FALSE;
		}
		if ($tanggal < date('Y-m-d'))
		{
			$this->form_validation->set_message('_cek_tanggal_pinjam', '{field} tidak boleh sebelum hari ini.');
			return FALSE;
		}
		return TRUE;
	}

	/** Tanggal kembali tidak sebelum tanggal pinjam dan paling lama 30 hari. */
	public function _cek_tanggal_kembali($tanggal)
	{
		$pinjam = (string) $this->input->post('tanggal_pinjam');
		if ( ! $this->_tanggal_valid($tanggal))
		{
			$this->form_validation->set_message('_cek_tanggal_kembali', 'Format {field} tidak valid.');
			return FALSE;
		}
		if ($this->_tanggal_valid($pinjam))
		{
			if ($tanggal < $pinjam)
			{
				$this->form_validation->set_message('_cek_tanggal_kembali', '{field} tidak boleh sebelum tanggal pinjam.');
				return FALSE;
			}
			if ($tanggal > date('Y-m-d', strtotime($pinjam . ' +30 days')))
			{
				$this->form_validation->set_message('_cek_tanggal_kembali', 'Lama peminjaman maksimal 30 hari.');
				return FALSE;
			}
		}
		return TRUE;
	}

	/* =========================================================
	 * Fungsi bantu
	 * ======================================================= */

	private function _tanggal_valid($tanggal)
	{
		$d = DateTime::createFromFormat('Y-m-d', (string) $tanggal);
		return $d && $d->format('Y-m-d') === $tanggal;
	}

	/** Ambil barang yang mau dipinjam; tolak jika rusak berat atau stok habis. */
	private function _siapkan_barang($id_barang)
	{
		$this->barang = $this->Inventaris_model->get_by_id($id_barang);
		if ( ! $this->barang)
		{
			show_404();
		}
		if ($this->barang->kondisi === 'Rusak Berat')
		{
			$this->session->set_flashdata('gagal', 'Barang dengan kondisi rusak berat tidak dapat dipinjam.');
			redirect('inventaris');
		}
		if ($this->Peminjaman_model->tersedia($this->barang) < 1)
		{
			$this->session->set_flashdata('gagal', 'Stok "' . $this->barang->nama_barang . '" sedang habis dipinjam.');
			redirect('inventaris');
		}
	}

	/** Ambil data peminjaman untuk aksi POST dengan status yang diharapkan. */
	private function _cari_post($id, $status_harus)
	{
		if ($this->input->method() !== 'post')
		{
			show_error('Metode tidak diizinkan.', 405);
		}
		$p = $this->Peminjaman_model->get_by_id($id);
		if ( ! $p)
		{
			show_404();
		}
		if ($p->status !== $status_harus)
		{
			$this->session->set_flashdata('gagal', 'Status peminjaman sudah berubah, muat ulang halaman.');
			redirect('peminjaman');
		}
		return $p;
	}

	private function _tampil_form()
	{
		$data = array(
			'judul'    => 'Ajukan Peminjaman',
			'menu'     => 'peminjaman',
			'barang'   => $this->barang,
			'tersedia' => $this->Peminjaman_model->tersedia($this->barang),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('peminjaman/form', $data);
		$this->load->view('templates/footer', $data);
	}
}
