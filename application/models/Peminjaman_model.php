<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL: Peminjaman_model
 * -------------------------------------------------------------
 * Mengelola tabel `peminjaman` (mahasiswa meminjam barang lab).
 * Alur status:
 *   Menunggu  -> Dipinjam (disetujui admin) -> Dikembalikan
 *   Menunggu  -> Ditolak
 * Stok tersedia sebuah barang = jumlah barang - jumlah yang sedang Dipinjam.
 */
class Peminjaman_model extends CI_Model {

	protected $table = 'peminjaman';
	protected $pk    = 'id_pinjam';

	/** Semua status (sama dengan ENUM di database). */
	public static $status = array('Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak');

	/**
	 * Daftar peminjaman beserta data barang dan peminjam.
	 * $id_user diisi untuk mahasiswa (hanya miliknya), NULL untuk admin (semua).
	 */
	public function get_all($status = '', $id_user = NULL)
	{
		$this->db->select('p.*, i.kode_barang, i.nama_barang, i.satuan, i.lokasi, u.nama AS nama_peminjam, u.nim');
		$this->db->from($this->table . ' p');
		$this->db->join('inventaris i', 'i.id_barang = p.id_barang');
		$this->db->join('users u', 'u.id_user = p.id_user');

		if ($status !== '')
		{
			$this->db->where('p.status', $status);
		}
		if ($id_user !== NULL)
		{
			$this->db->where('p.id_user', (int) $id_user);
		}

		// Yang menunggu persetujuan tampil paling atas, lalu yang terbaru.
		$this->db->order_by("FIELD(p.status, 'Menunggu', 'Dipinjam', 'Dikembalikan', 'Ditolak')", '', FALSE);
		$this->db->order_by('p.created_at', 'DESC');
		return $this->db->get()->result();
	}

	/** Jumlah data per status (untuk tab filter dan badge di navbar). */
	public function hitung_per_status($id_user = NULL)
	{
		$this->db->select('status, COUNT(*) AS total');
		if ($id_user !== NULL)
		{
			$this->db->where('id_user', (int) $id_user);
		}
		$this->db->group_by('status');

		$hasil = array_fill_keys(self::$status, 0);
		foreach ($this->db->get($this->table)->result() as $row)
		{
			$hasil[$row->status] = (int) $row->total;
		}
		return $hasil;
	}

	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, array($this->pk => (int) $id))->row();
	}

	/** Jumlah unit sebuah barang yang sedang dipinjam. */
	public function sedang_dipinjam($id_barang)
	{
		$row = $this->db->select('COALESCE(SUM(jumlah), 0) AS total', FALSE)
			->where(array('id_barang' => (int) $id_barang, 'status' => 'Dipinjam'))
			->get($this->table)->row();
		return (int) $row->total;
	}

	/** Unit yang masih bisa dipinjam = jumlah barang - yang sedang dipinjam. */
	public function tersedia($barang)
	{
		return max(0, (int) $barang->jumlah - $this->sedang_dipinjam($barang->id_barang));
	}

	public function insert($data)
	{
		$data['status']     = 'Menunggu';
		$data['created_at'] = date('Y-m-d H:i:s');
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	/** Ubah status (dipakai saat setujui, tolak, dan kembalikan). */
	public function ubah_status($id, $status)
	{
		$data = array('status' => $status, 'updated_at' => date('Y-m-d H:i:s'));
		if ($status === 'Dikembalikan')
		{
			$data['dikembalikan_pada'] = date('Y-m-d H:i:s');
		}
		$this->db->where($this->pk, (int) $id);
		return $this->db->update($this->table, $data);
	}

	public function delete($id)
	{
		$this->db->where($this->pk, (int) $id);
		return $this->db->delete($this->table);
	}
}
