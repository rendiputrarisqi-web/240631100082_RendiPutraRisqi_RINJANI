<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MODEL: User_model
 * -------------------------------------------------------------
 * Mengambil data pengguna dari tabel `users` untuk proses login.
 */
class User_model extends CI_Model {

	protected $table = 'users';

	/** Cari pengguna berdasarkan username. */
	public function get_by_username($username)
	{
		return $this->db->get_where($this->table, array('username' => $username))->row();
	}

	/** Simpan akun baru. Password di-hash dulu sebelum disimpan. */
	public function daftar($nama, $username, $nim, $password)
	{
		return $this->db->insert($this->table, array(
			'nama'     => $nama,
			'username' => $username,
			'nim'      => $nim,
			'password' => password_hash($password, PASSWORD_DEFAULT),
			'role'     => 'mahasiswa', // akun baru selalu mahasiswa
		));
	}

	/**
	 * Cek username + password.
	 * Mengembalikan data pengguna jika cocok, atau NULL jika salah.
	 * Password dibandingkan dengan password_verify() karena di database
	 * yang disimpan adalah hash, bukan password asli.
	 */
	public function cek_login($username, $password)
	{
		$user = $this->get_by_username($username);
		if ($user && password_verify($password, $user->password))
		{
			return $user;
		}
		return NULL;
	}
}
