<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| KONFIGURASI DATABASE
| -------------------------------------------------------------------
| Sesuaikan 'username' dan 'password' dengan MySQL/MariaDB di komputer
| Anda. Default XAMPP: username 'root' dan password kosong.
*/
$active_group = 'default';
$query_builder = TRUE;

// Koneksi dipilih otomatis: XAMPP di laptop, atau akun MySQL di hosting.
$di_localhost = in_array(isset($_SERVER['HTTP_HOST']) ? preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST']) : 'localhost', array('localhost', '127.0.0.1'), TRUE);

if ($di_localhost)
{
	$koneksi = array('localhost', 'root', '', 'db_rinjani');            // XAMPP
}
else
{
	// ISI dengan data dari panel InfinityFree (menu MySQL Databases)
	$koneksi = array('ISI_MYSQL_HOSTNAME', 'ISI_MYSQL_USERNAME', 'ISI_MYSQL_PASSWORD', 'ISI_NAMA_DATABASE');
}

$db['default'] = array(
	'dsn'      => '',
	'hostname' => $koneksi[0],
	'username' => $koneksi[1],
	'password' => $koneksi[2],
	'database' => $koneksi[3],
	'dbdriver' => 'mysqli',
	'dbprefix' => '',
	'pconnect' => FALSE,
	'db_debug' => (ENVIRONMENT !== 'production'),
	'cache_on' => FALSE,
	'cachedir' => '',
	'char_set' => 'utf8mb4',
	'dbcollat' => 'utf8mb4_general_ci',
	'swap_pre' => '',
	'encrypt'  => FALSE,
	'compress' => FALSE,
	'stricton' => FALSE,
	'failover' => array(),
	'save_queries' => TRUE
);
