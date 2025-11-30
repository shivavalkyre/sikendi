<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Dashboard
$route['default_controller'] = 'pos';
$route['dashboard'] = 'pos';

// Kasir & Transaksi
$route['kasir'] = 'pos/kasir';
$route['proses-transaksi'] = 'pos/proses_transaksi';
$route['get-menu-by-kategori/(:num)'] = 'pos/get_menu_by_kategori/$1';
$route['get-detail-menu/(:num)'] = 'pos/get_detail_menu/$1';

// Menu Management
$route['menu'] = 'pos/menu';
$route['tambah-menu'] = 'pos/tambah_menu';
$route['edit-menu/(:num)'] = 'pos/edit_menu/$1';
$route['hapus-menu/(:num)'] = 'pos/hapus_menu/$1';

// Kategori
$route['kategori'] = 'pos/kategori';
$route['tambah-kategori'] = 'pos/tambah_kategori';

// Bahan Baku & Inventory
// Bahan Baku
$route['bahan-baku'] = 'pos/bahan_baku';
$route['tambah-bahan-baku'] = 'pos/tambah_bahan_baku';
$route['edit-bahan-baku/(:num)'] = 'pos/edit_bahan_baku/$1';
$route['update-bahan-baku'] = 'pos/update_bahan_baku';
$route['hapus-bahan-baku'] = 'pos/hapus_bahan_baku';
$route['update-stok-bahan'] = 'pos/update_stok_bahan';

// Laporan
$route['laporan-harian'] = 'pos/laporan_harian';
$route['laporan-keuangan'] = 'pos/laporan_keuangan';
$route['analisis-hpp'] = 'pos/analisis_hpp';
$route['laporan-stok'] = 'pos/laporan_stok';
// Laporan - Cetak & Export
$route['cetak-laporan-harian'] = 'pos/cetak_laporan_harian';
$route['export-excel-harian'] = 'pos/export_excel_harian';
$route['cetak-struk/(:num)'] = 'pos/cetak_struk/$1';
$route['get-detail-transaksi/(:num)'] = 'pos/get_detail_transaksi/$1';

// Kitchen
$route['kitchen-display'] = 'pos/kitchen_display';
$route['update-status-pesanan'] = 'pos/update_status_pesanan';
$route['get-kitchen-orders'] = 'pos/get_kitchen_orders'; // TAMBAHKAN INI

// Supplier
$route['supplier'] = 'pos/supplier';
$route['tambah-supplier'] = 'pos/tambah_supplier';
$route['edit-supplier/(:num)'] = 'pos/edit_supplier/$1';
$route['update-supplier/(:num)'] = 'pos/update_supplier/$1';
$route['hapus-supplier/(:num)'] = 'pos/hapus_supplier/$1';

// Pending Transaksi
$route['pending'] = 'pos/list_pending';
$route['simpan-pending'] = 'pos/simpan_pending';
$route['get-pending/(:num)'] = 'pos/get_pending/$1';
$route['hapus-pending/(:num)'] = 'pos/hapus_pending/$1';
$route['proses-pending'] = 'pos/proses_pending';
$route['get-all-pending'] = 'pos/get_all_pending_ajax';

// Pengaturan
$route['pengguna'] = 'pos/pengguna';
$route['pengaturan'] = 'pos/setting';
$route['update-pengaturan'] = 'pos/update_setting';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
?>