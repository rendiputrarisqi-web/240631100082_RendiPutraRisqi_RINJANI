<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper format tampilan.
 * Dimuat otomatis lewat config/autoload.php ('format').
 */

if ( ! function_exists('tanggal_indo'))
{
	/** Contoh: tanggal_indo('2026-12-05') => "5 Desember 2026" */
	function tanggal_indo($tanggal)
	{
		$bulan = array(
			1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
		);
		$waktu = strtotime((string) $tanggal);
		if ($waktu === FALSE)
		{
			return $tanggal;
		}
		return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu)] . ' ' . date('Y', $waktu);
	}
}

if ( ! function_exists('angka'))
{
	/** Contoh: angka(1250) => "1.250" */
	function angka($n)
	{
		return number_format((int) $n, 0, ',', '.');
	}
}

if ( ! function_exists('kelas_kondisi'))
{
	/** Kelas CSS label kondisi barang. */
	function kelas_kondisi($kondisi)
	{
		switch ($kondisi)
		{
			case 'Baik':         return 'kondisi-baik';
			case 'Rusak Ringan': return 'kondisi-ringan';
			default:             return 'kondisi-berat';
		}
	}
}

if ( ! function_exists('ikon_kategori'))
{
	/**
	 * Menampilkan ikon kategori buatan sendiri dari folder assets/img/ikon/.
	 * Nama file mengikuti daftar di bawah. Jika file belum ada, tidak menampilkan apa-apa.
	 */
	function ikon_kategori($kategori, $class = 'cat-icon')
	{
		$file = array(
			'Komputer & Laptop'        => 'komputer.png',
			'Jaringan'                 => 'jaringan.png',
			'Multimedia'               => 'multimedia.png',
			'Elektronika & IoT'        => 'elektronika.png',
		);
		if ( ! isset($file[$kategori]) OR ! is_file(FCPATH . 'assets/img/ikon/' . $file[$kategori]))
		{
			return '';
		}
		return '<span class="' . $class . '"><img src="' . base_url('assets/img/ikon/' . $file[$kategori])
			. '" alt="" width="28" height="28"></span>';
	}
}
