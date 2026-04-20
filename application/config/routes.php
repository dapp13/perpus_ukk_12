<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'landing';

$route['login'] = 'auth';
$route['logout'] = 'auth/logout';

$route['register'] = 'auth/register';
$route['register/proses'] = 'auth/proses_register';

// ADMIN
$route['admin'] = 'admin/dashboard';

// SISWA (FIX)
$route['siswa'] = 'siswa/index';
$route['siswa/(:any)'] = 'siswa/$1';
$route['siswa/daftar_buku'] = 'siswa/daftar_buku';

// ADMIN BUKU
$route['admin/buku'] = 'admin/buku';
$route['admin/buku/hapus/(:num)'] = 'admin/buku/hapus/$1';
$route['admin/buku/edit/(:num)'] = 'admin/buku/edit/$1';
$route['admin/buku/update'] = 'admin/buku/update';

// ADMIN ANGGOTA
$route['admin/anggota'] = 'admin/anggota';
$route['admin/anggota/tambah'] = 'admin/anggota/tambah';
$route['admin/anggota/simpan'] = 'admin/anggota/simpan';
$route['admin/anggota/edit/(:num)'] = 'admin/anggota/edit/$1';
$route['admin/anggota/update/(:num)'] = 'admin/anggota/update/$1';
$route['admin/anggota/hapus/(:num)'] = 'admin/anggota/hapus/$1';

// TRANSAKSI
$route['admin/transaksi'] = 'admin/transaksi';
$route['admin/transaksi/tambah'] = 'admin/transaksi/tambah';
$route['admin/transaksi/simpan'] = 'admin/transaksi/simpan';
$route['admin/transaksi/kembali/(:num)'] = 'admin/transaksi/kembali/$1';
$route['admin/transaksi/hapus/(:num)'] = 'admin/transaksi/hapus/$1';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;