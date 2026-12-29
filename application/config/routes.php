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
$route['default_controller'] = 'home';
$route['beranda'] = 'home/index';
$route['tentang-kami'] = 'tentang/index';
$route['404_override'] = '';
$route['produk'] = 'produk/index';
$route['produk/(:any)'] = 'produk/detail/$1';
$route['informasi'] = 'informasi/index';
$route['informasi/(:any)'] = 'informasi/detail/$1';
$route['fasilitas'] = 'fasilitas/index';
$route['jajaran-struktur'] = 'struktur/index';
$route['kontak-kami'] = 'kontak/index';
$route['kontak-kami/kirim'] = 'kontak/kirim';
$route['translate_uri_dashes'] = FALSE;
$route['admin/dashboard'] = 'admin/dashboard/index';
$route['admin/footer'] = 'foot/index';
$route['admin/footer/simpan'] = 'foot/simpan';
$route['admin/anggota_struktur'] = 'admin/anggota_struktur/index';
$route['admin/anggota_struktur/tambah'] = 'admin/anggota_struktur/tambah';
$route['admin/anggota_struktur/simpan'] = 'admin/anggota_struktur/simpan';
$route['admin/anggota_struktur/edit/(:num)'] = 'admin/anggota_struktur/edit/$1';
$route['admin/anggota_struktur/update/(:num)'] = 'admin/anggota_struktur/update/$1';
$route['admin/anggota_struktur/hapus/(:num)'] = 'admin/anggota_struktur/hapus/$1';
$route['admin/fasilitas'] = 'admin/fasilitas/index';
$route['admin/fasilitas/tambah'] = 'admin/fasilitas/tambah';
$route['admin/fasilitas/simpan'] = 'admin/fasilitas/simpan';
$route['admin/fasilitas/edit/(:num)'] = 'admin/fasilitas/edit/$1';
$route['admin/fasilitas/update/(:num)'] = 'admin/fasilitas/update/$1';
$route['admin/fasilitas/hapus/(:num)'] = 'admin/fasilitas/hapus/$1';
