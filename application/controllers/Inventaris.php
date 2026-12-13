<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER: Inventaris
 * -------------------------------------------------------------
 * Mengatur alur CRUD data inventaris:
 *   index()   -> READ   : daftar barang + cari, filter, pagination
 *   tambah()  -> menampilkan form tambah
 *   simpan()  -> CREATE : validasi lalu insert ke database
 *   edit()    -> menampilkan form edit (data lama sudah terisi)
 *   update()  -> UPDATE : validasi lalu update ke database
 *   hapus()   -> DELETE : hanya lewat POST setelah konfirmasi modal
 *   cetak()   -> halaman siap cetak / simpan PDF (ikut filter)
 *   kode_berikutnya() -> kode barang otomatis (JSON) untuk form tambah
 */
class Inventaris extends MY_Controller {

	/** id barang yang sedang diedit (dipakai callback cek kode unik). */
	private $id_edit = NULL;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Inventaris_model');
		$this->load->library('pagination');
	}

	/* =========================================================
	 * READ
	 * ======================================================= */
	public function index()
	{
		$filter = array(
			'q'        => trim((string) $this->input->get('q', TRUE)),
			'kategori' => (string) $this->input->get('kategori'),
			'lokasi'   => (string) $this->input->get('lokasi'),
			'kondisi'  => (string) $this->input->get('kondisi'),
		);

		$per_halaman = 8;
		$offset      = max(0, (int) $this->input->get('hal'));
		$total_baris = $this->Inventaris_model->count_all($filter);

		$this->pagination->initialize($this->_config_pagination($total_baris, $per_halaman));

		$data = array(
			'judul'       => 'Data Inventaris',
			'menu'        => 'inventaris',
			'filter'      => $filter,
			'barang'      => $this->Inventaris_model->get_all($filter, $per_halaman, $offset),
			'total_baris' => $total_baris,
			'offset'      => $offset,
			'opsi'        => $this->_opsi(),
			'pagination'  => $this->pagination->create_links(),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('inventaris/index', $data);
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Halaman cetak / simpan PDF daftar barang.
	 * Filter yang sedang dipakai di halaman daftar ikut terbawa,
	 * tetapi tanpa pagination (semua baris ditampilkan).
	 */
	public function cetak()
	{
		$filter = array(
			'q'        => trim((string) $this->input->get('q', TRUE)),
			'kategori' => (string) $this->input->get('kategori'),
			'lokasi'   => (string) $this->input->get('lokasi'),
			'kondisi'  => (string) $this->input->get('kondisi'),
		);
		$barang = $this->Inventaris_model->get_all($filter);

		$total_unit = 0;
		foreach ($barang as $b)
		{
			$total_unit += (int) $b->jumlah;
		}

		$this->load->view('inventaris/cetak', array(
			'judul'      => 'Cetak Data Inventaris',
			'filter'     => $filter,
			'barang'     => $barang,
			'total_unit' => $total_unit,
		));
	}

	/* =========================================================
	 * CREATE
	 * ======================================================= */
	public function tambah()
	{
		$this->hanya_admin();
		$this->_tampil_form('Tambah Barang', 'inventaris/simpan', NULL);
	}

	public function simpan()
	{
		$this->hanya_admin();
		if ($this->input->method() !== 'post')
		{
			redirect('inventaris/tambah');
		}

		$this->_aturan_validasi();

		if ($this->form_validation->run() === FALSE)
		{
			// Validasi gagal: tampilkan form lagi beserta pesan error.
			return $this->_tampil_form('Tambah Barang', 'inventaris/simpan', NULL);
		}

		$this->Inventaris_model->insert($this->_ambil_input());
		$this->session->set_flashdata('sukses', 'Barang baru berhasil ditambahkan ke inventaris.');
		redirect('inventaris');
	}

	/**
	 * Mengembalikan kode barang berikutnya (JSON) untuk kategori yang dipilih.
	 * Dipanggil oleh JavaScript di form tambah: inventaris/kode-berikutnya?kategori=...
	 */
	public function kode_berikutnya()
	{
		$this->hanya_admin();
		$kode = $this->Inventaris_model->kode_berikutnya((string) $this->input->get('kategori'));
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('kode' => $kode)));
	}

	/* =========================================================
	 * UPDATE
	 * ======================================================= */
	public function edit($id = NULL)
	{
		$this->hanya_admin();
		$item = $this->_cari_atau_404($id);
		$this->_tampil_form('Ubah Data Barang', 'inventaris/update/' . $item->id_barang, $item);
	}

	public function update($id = NULL)
	{
		$this->hanya_admin();
		$item = $this->_cari_atau_404($id);

		if ($this->input->method() !== 'post')
		{
			redirect('inventaris/edit/' . $item->id_barang);
		}

		$this->id_edit = $item->id_barang;
		$this->_aturan_validasi();

		if ($this->form_validation->run() === FALSE)
		{
			return $this->_tampil_form('Ubah Data Barang', 'inventaris/update/' . $item->id_barang, $item);
		}

		$this->Inventaris_model->update($item->id_barang, $this->_ambil_input());
		$this->session->set_flashdata('sukses', 'Data barang "' . $item->nama_barang . '" berhasil diubah.');
		redirect('inventaris');
	}

	/* =========================================================
	 * DELETE
	 * ======================================================= */
	public function hapus($id = NULL)
	{
		$this->hanya_admin();
		// Hapus hanya boleh lewat POST (tombol di modal konfirmasi),
		// supaya data tidak terhapus hanya karena sebuah link dibuka.
		if ($this->input->method() !== 'post')
		{
			show_error('Metode tidak diizinkan.', 405);
		}

		$item = $this->_cari_atau_404($id);

		// Barang yang masih dipinjam tidak boleh dihapus.
		$this->load->model('Peminjaman_model');
		if ($this->Peminjaman_model->sedang_dipinjam($item->id_barang) > 0)
		{
			$this->session->set_flashdata('gagal', 'Barang "' . $item->nama_barang . '" masih dipinjam, tunggu sampai dikembalikan.');
			redirect('inventaris');
		}

		$this->Inventaris_model->delete($item->id_barang);
		$this->session->set_flashdata('sukses', 'Barang "' . $item->nama_barang . '" berhasil dihapus.');
		redirect('inventaris');
	}

	/* =========================================================
	 * Fungsi bantu
	 * ======================================================= */

	private function _aturan_validasi()
	{
		$fv = $this->form_validation;

		$fv->set_rules('kode_barang', 'Kode barang',
			'required|trim|max_length[20]|regex_match[/^[A-Za-z0-9\-]+$/]|callback__kode_unik');
		$fv->set_rules('nama_barang', 'Nama barang',
			'required|trim|min_length[3]|max_length[100]');
		$fv->set_rules('kategori', 'Kategori',
			'required|in_list[' . implode(',', Inventaris_model::$kategori) . ']');
		$fv->set_rules('lokasi', 'Lokasi',
			'required|in_list[' . implode(',', Inventaris_model::$lokasi) . ']');
		$fv->set_rules('jumlah', 'Jumlah',
			'required|trim|is_natural|less_than_equal_to[100000]');
		$fv->set_rules('satuan', 'Satuan',
			'required|in_list[' . implode(',', Inventaris_model::$satuan) . ']');
		$fv->set_rules('kondisi', 'Kondisi',
			'required|in_list[' . implode(',', Inventaris_model::$kondisi) . ']');
		$fv->set_rules('tanggal_masuk', 'Tanggal masuk',
			'required|callback__cek_tanggal');
		$fv->set_rules('keterangan', 'Keterangan',
			'trim|max_length[500]');

		// Pesan error berbahasa Indonesia
		$fv->set_message('required', '{field} wajib diisi.');
		$fv->set_message('in_list', 'Pilih {field} dari daftar yang tersedia.');
		$fv->set_message('min_length', '{field} minimal {param} karakter.');
		$fv->set_message('max_length', '{field} maksimal {param} karakter.');
		$fv->set_message('is_natural', '{field} harus berupa angka 0 atau lebih.');
		$fv->set_message('less_than_equal_to', '{field} maksimal {param}.');
		$fv->set_message('regex_match', '{field} hanya boleh huruf, angka, dan tanda minus (contoh: KOM-001).');
		$fv->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
	}

	/** Callback: kode barang tidak boleh sama dengan barang lain. */
	public function _kode_unik($kode)
	{
		if ($this->Inventaris_model->kode_sudah_ada(strtoupper($kode), $this->id_edit))
		{
			$this->form_validation->set_message('_kode_unik', '{field} "' . html_escape($kode) . '" sudah dipakai barang lain.');
			return FALSE;
		}
		return TRUE;
	}

	/** Callback: tanggal harus format YYYY-MM-DD yang valid dan tidak di masa depan. */
	public function _cek_tanggal($tanggal)
	{
		$d = DateTime::createFromFormat('Y-m-d', (string) $tanggal);
		if ( ! $d OR $d->format('Y-m-d') !== $tanggal)
		{
			$this->form_validation->set_message('_cek_tanggal', 'Format {field} tidak valid.');
			return FALSE;
		}
		if ($tanggal > date('Y-m-d'))
		{
			$this->form_validation->set_message('_cek_tanggal', '{field} tidak boleh melebihi hari ini.');
			return FALSE;
		}
		return TRUE;
	}

	private function _ambil_input()
	{
		$keterangan = trim((string) $this->input->post('keterangan', TRUE));

		return array(
			'kode_barang'   => strtoupper(trim($this->input->post('kode_barang'))),
			'nama_barang'   => $this->input->post('nama_barang', TRUE),
			// kolom pilihan sudah dijamin aman oleh aturan in_list
			'kategori'      => $this->input->post('kategori'),
			'lokasi'        => $this->input->post('lokasi'),
			'jumlah'        => (int) $this->input->post('jumlah'),
			'satuan'        => $this->input->post('satuan'),
			'kondisi'       => $this->input->post('kondisi'),
			'tanggal_masuk' => $this->input->post('tanggal_masuk'),
			'keterangan'    => $keterangan === '' ? NULL : $keterangan,
		);
	}

	private function _cari_atau_404($id)
	{
		$item = $this->Inventaris_model->get_by_id($id);
		if ( ! $item)
		{
			show_404();
		}
		return $item;
	}

	private function _opsi()
	{
		return array(
			'kategori' => Inventaris_model::$kategori,
			'lokasi'   => Inventaris_model::$lokasi,
			'kondisi'  => Inventaris_model::$kondisi,
			'satuan'   => Inventaris_model::$satuan,
		);
	}

	private function _tampil_form($judul, $action, $item)
	{
		$data = array(
			'judul'  => $judul,
			'menu'   => 'form',
			'action' => $action,
			'item'   => $item,
			'opsi'   => $this->_opsi(),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('inventaris/form', $data);
		$this->load->view('templates/footer', $data);
	}

	private function _config_pagination($total, $per_halaman)
	{
		return array(
			'base_url'             => site_url('inventaris'),
			'total_rows'           => $total,
			'per_page'             => $per_halaman,
			'page_query_string'    => TRUE,
			'query_string_segment' => 'hal',
			'reuse_query_string'   => TRUE,
			'num_links'            => 2,
			// Markup pagination Bootstrap 5
			'full_tag_open'   => '<nav aria-label="Navigasi halaman"><ul class="pagination pagination-rj justify-content-center mb-0">',
			'full_tag_close'  => '</ul></nav>',
			'first_link'      => '&laquo;',
			'last_link'       => '&raquo;',
			'next_link'       => '&rsaquo;',
			'prev_link'       => '&lsaquo;',
			'first_tag_open'  => '<li class="page-item">', 'first_tag_close' => '</li>',
			'last_tag_open'   => '<li class="page-item">', 'last_tag_close'  => '</li>',
			'next_tag_open'   => '<li class="page-item">', 'next_tag_close'  => '</li>',
			'prev_tag_open'   => '<li class="page-item">', 'prev_tag_close'  => '</li>',
			'num_tag_open'    => '<li class="page-item">', 'num_tag_close'   => '</li>',
			'cur_tag_open'    => '<li class="page-item active" aria-current="page"><span class="page-link">',
			'cur_tag_close'   => '</span></li>',
			'attributes'      => array('class' => 'page-link'),
		);
	}
}
