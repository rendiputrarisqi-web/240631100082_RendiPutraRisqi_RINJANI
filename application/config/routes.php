<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| ROUTES
| -------------------------------------------------------------------
| Halaman utama diarahkan ke controller Home. Rute inventaris dibuat
| eksplisit agar URL rapi dan mudah dijelaskan saat demonstrasi.
*/
$route['default_controller']   = 'home';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

$route['login']                    = 'auth/login';
$route['logout']                   = 'auth/logout';
$route['daftar']                   = 'auth/daftar';

$route['inventaris']               = 'inventaris/index';
$route['inventaris/tambah']        = 'inventaris/tambah';
$route['inventaris/simpan']        = 'inventaris/simpan';
$route['inventaris/edit/(:num)']   = 'inventaris/edit/$1';
$route['inventaris/update/(:num)'] = 'inventaris/update/$1';
$route['inventaris/hapus/(:num)']  = 'inventaris/hapus/$1';
