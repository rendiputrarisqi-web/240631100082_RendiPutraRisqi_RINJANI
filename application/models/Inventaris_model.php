<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL: Inventaris_model
 * -------------------------------------------------------------
 * Satu-satunya bagian aplikasi yang berkomunikasi dengan tabel
 * `inventaris` di database MySQL. Controller memanggil fungsi di
 * sini; view tidak pernah mengakses database secara langsung.
 */
class Inventaris_model extends CI_Model {

	protected $table = 'inventaris';
	protected $pk    = 'id_barang';

	/** Pilihan kategori barang (dipakai di form & filter). */
	public static $kategori = array(
		'Komputer & Laptop',
		'Jaringan',
		'Multimedia',
		'Elektronika & IoT',
		'Furnitur',
		'Alat Tulis & Habis Pakai',
		'Lainnya',
	);

	/** Pilihan lokasi / ruang. */
	public static $lokasi = array(
		'Lab SIP',
		'Lab KOMJAR',
		'Lab BEP',
		'Ruang Jurusan',
		'Gudang Jurusan',
	);

	/** Pilihan kondisi (sama dengan ENUM di database). */
	public static $kondisi = array('Baik', 'Rusak Ringan', 'Rusak Berat');

	/** Awalan kode barang per kategori (dipakai untuk kode otomatis). */
	public static $awalan_kode = array(
		'Komputer & Laptop'        => 'KOM',
		'Jaringan'                 => 'JAR',
		'Multimedia'               => 'MUL',
		'Elektronika & IoT'        => 'ELK',
		'Furnitur'                 => 'FUR',
		'Alat Tulis & Habis Pakai' => 'ATK',
		'Lainnya'                  => 'LNY',
	);

	/** Pilihan satuan. */
	public static $satuan = array('unit', 'set', 'buah', 'roll', 'rim', 'pak');

	/* =========================================================
	 * READ
	 * ======================================================= */

	/**
	 * Daftar barang dengan filter opsional.
	 * $filter = ['q' => kata kunci, 'kategori' => .., 'lokasi' => .., 'kondisi' => ..]
	 */
	public function get_all($filter = array(), $limit = NULL, $offset = 0)
	{
		// Kolom tambahan "dipinjam": jumlah unit yang sedang dipinjam (tabel peminjaman).
		$this->db->select($this->table . '.*, (SELECT COALESCE(SUM(p.jumlah), 0) FROM peminjaman p'
			. ' WHERE p.id_barang = ' . $this->table . '.id_barang AND p.status = \'Dipinjam\') AS dipinjam', FALSE);
		$this->_terapkan_filter($filter);
		$this->db->order_by('kode_barang', 'ASC');

		if ($limit !== NULL)
		{
			$this->db->limit($limit, $offset);
		}

		return $this->db->get($this->table)->result();
	}

	/** Jumlah baris sesuai filter (untuk pagination). */
	public function count_all($filter = array())
	{
		$this->_terapkan_filter($filter);
		return $this->db->count_all_results($this->table);
	}

	/** Satu barang berdasarkan primary key. */
	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array($this->pk => (int) $id))->row();
	}

	/** Barang yang paling baru dicatat. */
	public function terbaru($limit = 4)
	{
		$this->db->order_by('created_at', 'DESC');
		$this->db->order_by($this->pk, 'DESC');
		return $this->db->get($this->table, $limit)->result();
	}

	/** Angka ringkasan untuk halaman utama. */
	public function statistik()
	{
		$row = $this->db->query(
			"SELECT COUNT(*) AS jenis,
			        COALESCE(SUM(jumlah), 0) AS total_unit,
			        COALESCE(SUM(CASE WHEN kondisi = 'Baik' THEN jumlah ELSE 0 END), 0) AS unit_baik,
			        COALESCE(SUM(CASE WHEN kondisi <> 'Baik' THEN 1 ELSE 0 END), 0) AS jenis_rusak,
			        COUNT(DISTINCT lokasi) AS jumlah_lokasi
			 FROM {$this->table}"
		)->row();

		$row->persen_baik = $row->total_unit > 0
			? round($row->unit_baik / $row->total_unit * 100)
			: 0;

		return $row;
	}

	/** Rekap jumlah per kategori. */
	public function rekap_kategori()
	{
		$this->db->select('kategori, COUNT(*) AS jenis, SUM(jumlah) AS total');
		$this->db->group_by('kategori');
		$this->db->order_by('total', 'DESC');
		return $this->db->get($this->table)->result();
	}

	/** Cek apakah kode barang sudah dipakai (kecuali id tertentu saat edit). */
	public function kode_sudah_ada($kode, $kecuali_id = NULL)
	{
		$this->db->where('kode_barang', $kode);
		if ($kecuali_id)
		{
			$this->db->where($this->pk . ' !=', (int) $kecuali_id);
		}
		return $this->db->count_all_results($this->table) > 0;
	}

	/**
	 * Kode barang berikutnya untuk sebuah kategori.
	 * Contoh: jika kode Komputer terakhir KOM-003, hasilnya KOM-004.
	 */
	public function kode_berikutnya($kategori)
	{
		if ( ! isset(self::$awalan_kode[$kategori]))
		{
			return '';
		}
		$awalan = self::$awalan_kode[$kategori];

		$this->db->select('kode_barang');
		$this->db->like('kode_barang', $awalan . '-', 'after');
		$terbesar = 0;
		foreach ($this->db->get($this->table)->result() as $row)
		{
			$angka = (int) substr($row->kode_barang, strlen($awalan) + 1);
			$terbesar = max($terbesar, $angka);
		}

		return $awalan . '-' . str_pad($terbesar + 1, 3, '0', STR_PAD_LEFT);
	}

	/* =========================================================
	 * CREATE / UPDATE / DELETE
	 * ======================================================= */

	public function insert($data)
	{
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$data['updated_at'] = date('Y-m-d H:i:s');
		$this->db->where($this->pk, (int) $id);
		return $this->db->update($this->table, $data);
	}

	public function delete($id)
	{
		$this->db->where($this->pk, (int) $id);
		return $this->db->delete($this->table);
	}

	/* =========================================================
	 * Helper internal
	 * ======================================================= */

	private function _terapkan_filter($filter)
	{
		if ( ! empty($filter['q']))
		{
			$this->db->group_start();
			$this->db->like('nama_barang', $filter['q']);
			$this->db->or_like('kode_barang', $filter['q']);
			$this->db->or_like('keterangan', $filter['q']);
			$this->db->group_end();
		}

		foreach (array('kategori', 'lokasi', 'kondisi') as $kolom)
		{
			if ( ! empty($filter[$kolom]))
			{
				$this->db->where($kolom, $filter[$kolom]);
			}
		}
	}
}
