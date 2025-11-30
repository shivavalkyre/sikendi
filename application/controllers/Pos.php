<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pos_model');
        $this->load->library('form_validation');
    }

    // ==================================================
    // DASHBOARD WARUNG MAKAN
    // ==================================================
    
    public function index() {
        $data['title'] = 'Dashboard Warung Makan';
        $data['active_menu'] = 'dashboard';
        
        // Data untuk dashboard
        $data['total_menu'] = $this->Pos_model->get_total_menu();
        $data['total_transaksi_hari_ini'] = $this->Pos_model->get_total_transaksi_hari_ini();
        $data['total_penjualan_hari_ini'] = $this->Pos_model->get_total_penjualan_hari_ini();
        $data['bahan_habis'] = $this->Pos_model->get_bahan_habis();
        $data['transaksi_terbaru'] = $this->Pos_model->get_transaksi_terbaru();
        $data['menu_populer'] = $this->Pos_model->get_menu_populer_hari_ini();
        $data['menu_hampir_habis'] = $this->Pos_model->get_menu_hampir_habis();
        
        // Data untuk chart
        $data['chart_hari'] = $this->Pos_model->get_chart_hari();
        $data['chart_penjualan'] = $this->Pos_model->get_chart_penjualan();
        
        $data['content'] = 'dashboard/index';
        $this->load->view('template', $data);
    }

    // ==================================================
    // KASIR & TRANSAKSI
    // ==================================================
    
    // Halaman Kasir Warung Makan
    // public function kasir() {
    //     $data['title'] = 'Kasir Warung Makan';
    //     $data['active_menu'] = 'kasir';
    //     $data['menu'] = $this->Pos_model->get_all_menu();
    //     $data['kategori'] = $this->Pos_model->get_all_kategori();
    //     $data['content'] = 'pos/kasir';
    //     $this->load->view('template', $data);
    // }
    public function kasir() {
        $data['title'] = 'Kasir Warung Makan';
        $data['active_menu'] = 'kasir';
        $data['menu'] = $this->Pos_model->get_all_menu();
        $data['kategori'] = $this->Pos_model->get_all_kategori();
        $data['pending_list'] = $this->Pos_model->get_all_pending(); // Tambahkan ini
        $data['content'] = 'pos/kasir';
        $this->load->view('template', $data);
    }

    // Proses transaksi warung makan
    public function proses_transaksi() {
        $this->form_validation->set_rules('total_harga', 'Total Harga', 'required|numeric');
        $this->form_validation->set_rules('total_bayar', 'Total Bayar', 'required|numeric');
        $this->form_validation->set_rules('metode_bayar', 'Metode Bayar', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $transaksi = array(
                'no_transaksi' => $this->generate_no_transaksi(),
                'tanggal_transaksi' => date('Y-m-d H:i:s'),
                'total_harga' => $this->input->post('total_harga'),
                'total_bayar' => $this->input->post('total_bayar'),
                'kembalian' => $this->input->post('total_bayar') - $this->input->post('total_harga'),
                'metode_bayar' => $this->input->post('metode_bayar'),
                'status_pesanan' => 'diproses' // untuk kitchen display
            );

            $keranjang = json_decode($this->input->post('keranjang'), true);

            $result = $this->Pos_model->simpan_transaksi($transaksi, $keranjang);

            if ($result) {
                $response = array(
                    'status' => 'success', 
                    'message' => 'Transaksi berhasil', 
                    'no_transaksi' => $transaksi['no_transaksi'],
                    'kembalian' => $transaksi['kembalian']
                );
            } else {
                $response = array('status' => 'error', 'message' => 'Transaksi gagal');
            }
        }

        echo json_encode($response);
    }

    // Generate nomor transaksi
    private function generate_no_transaksi() {
        $prefix = 'WM'; // Warung Makan
        $date = date('Ymd');
        $last = $this->Pos_model->get_last_transaksi_today();
        
        $number = 1;
        if ($last) {
            $number = intval(substr($last->no_transaksi, -4)) + 1;
        }
        
        return $prefix . $date . sprintf('%04d', $number);
    }

    // AJAX - Get menu by kategori
    public function get_menu_by_kategori($id_kategori) {
        $menu = $this->Pos_model->get_menu_by_kategori($id_kategori);
        echo json_encode($menu);
    }

    // AJAX - Get detail menu
    public function get_detail_menu($id_menu) {
        $menu = $this->Pos_model->get_menu_by_id($id_menu);
        echo json_encode($menu);
    }

    // ==================================================
    // MANAJEMEN MENU
    // ==================================================
    
    // Data Menu Warung
    public function menu() {
        $data['title'] = 'Manajemen Menu Warung';
        $data['active_menu'] = 'menu';
        $data['menu'] = $this->Pos_model->get_all_menu_with_kategori();
        $data['kategori'] = $this->Pos_model->get_all_kategori();
        $data['bahan_baku'] = $this->Pos_model->get_all_bahan_baku(); // untuk komposisi menu
        $data['content'] = 'pos/menu';
        $this->load->view('template', $data);
    }

    // Tambah Menu
    public function tambah_menu() {
        $this->form_validation->set_rules('kode_menu', 'Kode Menu', 'required|is_unique[menu.kode_menu]');
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
        $this->form_validation->set_rules('harga_pokok', 'Harga Pokok', 'required|numeric');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'kode_menu' => $this->input->post('kode_menu'),
                'nama_menu' => $this->input->post('nama_menu'),
                'id_kategori' => $this->input->post('id_kategori'),
                'harga_pokok' => $this->input->post('harga_pokok'),
                'harga_jual' => $this->input->post('harga_jual'),
                'stok_tersedia' => $this->input->post('stok_tersedia'),
                'stok_minimal' => $this->input->post('stok_minimal') ?: 0,
                'satuan' => $this->input->post('satuan'),
                'deskripsi' => $this->input->post('deskripsi'),
                'foto' => $this->upload_foto_menu(),
                'status' => 'aktif'
            );

            $id_menu = $this->Pos_model->insert_menu($data);
            
            // Simpan komposisi bahan baku
             $bahan_baku = $this->input->post('bahan_baku');
            if ($bahan_baku && $id_menu) {
                $this->Pos_model->simpan_komposisi_menu($id_menu, $bahan_baku);
            }

            if ($id_menu) {
                $this->session->set_flashdata('success', 'Menu berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan menu');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/menu');
    }

    // Edit Menu
    public function edit_menu($id_menu) {
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required');
        $this->form_validation->set_rules('harga_pokok', 'Harga Pokok', 'required|numeric');
        $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nama_menu' => $this->input->post('nama_menu'),
                'id_kategori' => $this->input->post('id_kategori'),
                'harga_pokok' => $this->input->post('harga_pokok'),
                'harga_jual' => $this->input->post('harga_jual'),
                'stok_tersedia' => $this->input->post('stok_tersedia'),
                'stok_minimal' => $this->input->post('stok_minimal'),
                'satuan' => $this->input->post('satuan'),
                'deskripsi' => $this->input->post('deskripsi'),
                'status' => $this->input->post('status')
            );

            // Upload foto jika ada
            $foto = $this->upload_foto_menu();
            if ($foto) {
                $data['foto'] = $foto;
            }

            // Update menu
            if ($this->Pos_model->update_menu($id_menu, $data)) {
                // Update komposisi bahan baku
                $bahan_baku = $this->input->post('bahan_baku');
                if ($bahan_baku) {
                    $this->Pos_model->update_komposisi_menu($id_menu, $bahan_baku);
                }
                
                $this->session->set_flashdata('success', 'Menu berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate menu');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/menu');
    }

    // Hapus Menu
    public function hapus_menu($id_menu) {
        if ($this->Pos_model->delete_menu($id_menu)) {
            $this->session->set_flashdata('success', 'Menu berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus menu');
        }
        redirect('pos/menu');
    }

    // Upload foto menu
    private function upload_foto_menu() {
        $config['upload_path'] = './uploads/menu/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
            return $this->upload->data('file_name');
        }
        return null;
    }

    // Kategori Menu
    public function kategori() {
        $data['title'] = 'Kategori Menu';
        $data['active_menu'] = 'kategori';
        $data['kategori'] = $this->Pos_model->get_all_kategori();
        $data['content'] = 'pos/kategori';
        $this->load->view('template', $data);
    }

    // Tambah Kategori
    public function tambah_kategori() {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nama_kategori' => $this->input->post('nama_kategori'),
                'deskripsi' => $this->input->post('deskripsi')
            );

            if ($this->Pos_model->insert_kategori($data)) {
                $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan kategori');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/kategori');
    }

    // ==================================================
    // MANAJEMEN BAHAN BAKU
    // ==================================================
    
    // Data Bahan Baku

    public function bahan_baku() {
        $data['title'] = 'Manajemen Bahan Baku';
        $data['active_menu'] = 'bahan_baku';
        $data['bahan_baku'] = $this->Pos_model->get_all_bahan_baku();
        $data['supplier'] = $this->Pos_model->get_all_supplier();
        $data['content'] = 'pos/bahan_baku'; // Pastikan path ini benar
        $this->load->view('template', $data);
    }

    // Tambah Bahan Baku
    public function tambah_bahan_baku() {
        $this->form_validation->set_rules('nama_bahan', 'Nama Bahan', 'required');
        $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');
        $this->form_validation->set_rules('satuan', 'Satuan', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'kode_bahan' => $this->generate_kode_bahan(),
                'nama_bahan' => $this->input->post('nama_bahan'),
                'stok' => $this->input->post('stok'),
                'satuan' => $this->input->post('satuan'),
                'stok_minimal' => $this->input->post('stok_minimal'),
                'harga_beli' => $this->input->post('harga_beli'),
                'id_supplier' => $this->input->post('id_supplier'),
                'keterangan' => $this->input->post('keterangan')
            );

            if ($this->Pos_model->insert_bahan_baku($data)) {
                $this->session->set_flashdata('success', 'Bahan baku berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan bahan baku');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/bahan_baku');
    }


    

    // Generate kode bahan baku
    private function generate_kode_bahan() {
        $prefix = 'BB'; // Bahan Baku
        $last = $this->Pos_model->get_last_bahan_baku();
        
        $number = 1;
        if ($last) {
            $number = intval(substr($last->kode_bahan, -4)) + 1;
        }
        
        return $prefix . sprintf('%04d', $number);
    }

    // Update stok bahan baku
    public function update_stok_bahan() {
        $id_bahan = $this->input->post('id_bahan');
        $jumlah = $this->input->post('jumlah');
        $tipe = $this->input->post('tipe'); // masuk atau keluar

        if ($this->Pos_model->update_stok_bahan($id_bahan, $jumlah, $tipe)) {
            $response = array('status' => 'success', 'message' => 'Stok berhasil diupdate');
        } else {
            $response = array('status' => 'error', 'message' => 'Gagal mengupdate stok');
        }

        echo json_encode($response);
    }

    // ==================================================
    // LAPORAN & ANALISIS
    // ==================================================
    
    // ==================================================
// LAPORAN HARIAN - METHOD YANG DIPERBAIKI
// ==================================================

public function laporan_harian() {
    $data['title'] = 'Laporan Harian Warung';
    $data['active_menu'] = 'laporan';
    
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    $data['tanggal'] = $tanggal;
    
    // Ambil data dari model
    $data['transaksi'] = $this->Pos_model->get_laporan_transaksi_harian($tanggal);
    $data['summary'] = $this->Pos_model->get_summary_laporan_harian($tanggal);
    $data['menu_terlaris'] = $this->Pos_model->get_menu_terlaris_harian($tanggal);
    $data['metode_bayar_stats'] = $this->Pos_model->get_metode_bayar_stats($tanggal);
    $data['kategori_terlaris'] = $this->Pos_model->get_kategori_terlaris_harian($tanggal);
    $data['chart_penjualan_per_jam'] = $this->Pos_model->get_penjualan_per_jam($tanggal);
    
    $data['content'] = 'pos/laporan_harian';
    $this->load->view('template', $data);
}

// Cetak Laporan Harian
public function cetak_laporan_harian() {
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    
    $data['tanggal'] = $tanggal;
    $data['transaksi'] = $this->Pos_model->get_laporan_transaksi_harian($tanggal);
    $data['summary'] = $this->Pos_model->get_summary_laporan_harian($tanggal);
    $data['menu_terlaris'] = $this->Pos_model->get_menu_terlaris_harian($tanggal);
    $data['warung'] = $this->Pos_model->get_setting_warung();
    
    $this->load->view('pos/cetak_laporan_harian', $data);
}

// Export Excel Laporan Harian
public function export_excel_harian() {
    $tanggal = $this->input->get('tanggal') ?: date('Y-m-d');
    
    $data['tanggal'] = $tanggal;
    $data['transaksi'] = $this->Pos_model->get_laporan_transaksi_harian($tanggal);
    $data['summary'] = $this->Pos_model->get_summary_laporan_harian($tanggal);
    $data['menu_terlaris'] = $this->Pos_model->get_menu_terlaris_harian($tanggal);
    
    $this->load->view('pos/export_excel_harian', $data);
}

// AJAX Get Detail Transaksi
public function get_detail_transaksi($id_transaksi) {
    $detail = $this->Pos_model->get_detail_transaksi_complete($id_transaksi);
    $transaksi = $this->Pos_model->get_transaksi_by_id($id_transaksi);
    
    if ($detail && $transaksi) {
        $response = array(
            'status' => 'success',
            'transaksi' => $transaksi,
            'detail' => $detail
        );
    } else {
        $response = array('status' => 'error', 'message' => 'Data tidak ditemukan');
    }
    
    echo json_encode($response);
}

// Cetak Struk
public function cetak_struk($id_transaksi) {
    $data['transaksi'] = $this->Pos_model->get_transaksi_by_id($id_transaksi);
    $data['detail'] = $this->Pos_model->get_detail_transaksi_complete($id_transaksi);
    $data['warung'] = $this->Pos_model->get_setting_warung();
    
    if (!$data['transaksi']) {
        show_404();
    }
    
    $this->load->view('pos/cetak_struk', $data);
}

    // Laporan Keuangan
    public function laporan_keuangan() {
        $data['title'] = 'Laporan Keuangan Warung';
        $data['active_menu'] = 'keuangan';
        
        $bulan = $this->input->get('bulan') ?: date('Y-m');
        $data['bulan'] = $bulan;
        $data['penjualan'] = $this->Pos_model->get_laporan_penjualan_bulanan($bulan);
        $data['pengeluaran'] = $this->Pos_model->get_pengeluaran_bulanan($bulan);
        $data['laba_rugi'] = $this->Pos_model->get_laporan_laba_rugi($bulan);
        
        $data['content'] = 'pos/laporan_keuangan';
        $this->load->view('template', $data);
    }

    // Analisis HPP Menu
    public function analisis_hpp() {
        $data['title'] = 'Analisis HPP Menu';
        $data['active_menu'] = 'hpp';
        
        $bulan = $this->input->get('bulan') ?: date('Y-m');
        $data['bulan'] = $bulan;
        $data['hpp_menu'] = $this->Pos_model->get_analisis_hpp_menu($bulan);
        
        $data['content'] = 'pos/analisis_hpp';
        $this->load->view('template', $data);
    }

    // Laporan Stok
    public function laporan_stok() {
        $data['title'] = 'Laporan Stok Bahan Baku';
        $data['active_menu'] = 'stok';
        $data['bahan_baku'] = $this->Pos_model->get_laporan_stok_bahan();
        $data['menu_stok'] = $this->Pos_model->get_laporan_stok_menu();
        $data['content'] = 'pos/laporan_stok';
        $this->load->view('template', $data);
    }

    // ==================================================
    // KITCHEN & OPERASIONAL
    // ==================================================
    
    // Kitchen Display
    public function kitchen_display() {
        $data['title'] = 'Kitchen Display - Pesanan';
        $data['active_menu'] = 'kitchen';
        $data['pesanan'] = $this->Pos_model->get_pesanan_baru();
        $data['content'] = 'pos/kitchen_display';
        $this->load->view('template', $data);
    }

    // Update status pesanan
    public function update_status_pesanan() {
        $id_transaksi = $this->input->post('id_transaksi');
        $status = $this->input->post('status');

        if ($this->Pos_model->update_status_pesanan($id_transaksi, $status)) {
            $response = array('status' => 'success', 'message' => 'Status pesanan berhasil diupdate');
        } else {
            $response = array('status' => 'error', 'message' => 'Gagal mengupdate status pesanan');
        }

        echo json_encode($response);
    }

    // ==================================================
    // MANAJEMEN SUPPLIER
    // ==================================================
    
    public function supplier() {
        $data['title'] = 'Data Supplier Bahan';
        $data['active_menu'] = 'supplier';
        $data['supplier'] = $this->Pos_model->get_all_supplier();
        $data['content'] = 'pos/supplier';
        $this->load->view('template', $data);
    }

    // Tambah Supplier
    public function tambah_supplier() {
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nama_supplier' => $this->input->post('nama_supplier'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'keterangan' => $this->input->post('keterangan')
            );

            if ($this->Pos_model->insert_supplier($data)) {
                $this->session->set_flashdata('success', 'Supplier berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan supplier');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/supplier');
    }

    // Method untuk edit supplier
    public function edit_supplier($id_supplier) {
        $data['title'] = 'Edit Supplier';
        $data['active_menu'] = 'supplier';
        $data['supplier'] = $this->Pos_model->get_all_supplier();
        $data['edit_supplier'] = $this->Pos_model->get_supplier_by_id($id_supplier);
        $data['content'] = 'pos/supplier';
        $this->load->view('template', $data);
    }

    // Method untuk update supplier
    public function update_supplier($id_supplier) {
        $this->form_validation->set_rules('nama_supplier', 'Nama Supplier', 'required');
        $this->form_validation->set_rules('telepon', 'Telepon', 'required');

        if ($this->form_validation->run() == TRUE) {
            $data = array(
                'nama_supplier' => $this->input->post('nama_supplier'),
                'kontak_person' => $this->input->post('kontak_person'),
                'telepon' => $this->input->post('telepon'),
                'email' => $this->input->post('email'),
                'alamat' => $this->input->post('alamat'),
                'kota' => $this->input->post('kota'),
                'kode_pos' => $this->input->post('kode_pos'),
                'status' => $this->input->post('status'),
                'keterangan' => $this->input->post('keterangan')
            );

            if ($this->Pos_model->update_supplier($id_supplier, $data)) {
                $this->session->set_flashdata('success', 'Supplier berhasil diupdate');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate supplier');
            }
        } else {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
        }

        redirect('pos/supplier');
    }

    // Method untuk hapus supplier
    public function hapus_supplier($id_supplier) {
        if ($this->Pos_model->delete_supplier($id_supplier)) {
            $this->session->set_flashdata('success', 'Supplier berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus supplier');
        }
        redirect('pos/supplier');
    }

    // ==================================================
    // PENGATURAN
    // ==================================================
    
    // Manajemen Staff
    public function pengguna() {
        $data['title'] = 'Manajemen Staff';
        $data['active_menu'] = 'pengguna';
        $data['content'] = 'pos/pengguna';
        $this->load->view('template', $data);
    }

    // Pengaturan Warung
    public function setting() {
        $data['title'] = 'Pengaturan Warung';
        $data['active_menu'] = 'setting';
        $data['warung'] = $this->Pos_model->get_setting_warung();
        $data['content'] = 'pos/setting';
        $this->load->view('template', $data);
    }

    // Update pengaturan warung
    public function update_setting() {
        $data = array(
            'nama_warung' => $this->input->post('nama_warung'),
            'alamat' => $this->input->post('alamat'),
            'telepon' => $this->input->post('telepon'),
            'email' => $this->input->post('email'),
            'pajak' => $this->input->post('pajak'),
            'service_charge' => $this->input->post('service_charge')
        );

        if ($this->Pos_model->update_setting_warung($data)) {
            $this->session->set_flashdata('success', 'Pengaturan berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate pengaturan');
        }

        redirect('pos/setting');
    }

    // ==================================================
    // PENDING TRANSAKSI METHODS
    // ==================================================

    // Simpan transaksi pending
    public function simpan_pending() {
        $this->form_validation->set_rules('total_harga', 'Total Harga', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $response = array('status' => 'error', 'message' => validation_errors());
        } else {
            $pending_data = array(
                'no_pending' => $this->generate_no_pending(),
                'keranjang_data' => $this->input->post('keranjang'),
                'total_harga' => $this->input->post('total_harga'),
                'catatan' => $this->input->post('catatan'),
                'created_at' => date('Y-m-d H:i:s'),
                'status' => 'pending'
            );

            $result = $this->Pos_model->insert_pending($pending_data);

            if ($result) {
                $response = array(
                    'status' => 'success', 
                    'message' => 'Transaksi berhasil disimpan sebagai pending',
                    'no_pending' => $pending_data['no_pending']
                );
            } else {
                $response = array('status' => 'error', 'message' => 'Gagal menyimpan pending transaksi');
            }
        }

        echo json_encode($response);
    }

    // Ambil data pending by ID
    public function get_pending($id_pending) {
        $pending = $this->Pos_model->get_pending_by_id($id_pending);
        if ($pending) {
            $response = array('status' => 'success', 'data' => $pending);
        } else {
            $response = array('status' => 'error', 'message' => 'Data pending tidak ditemukan');
        }
        echo json_encode($response);
    }

    // List semua pending transaksi
    public function list_pending() {
        $data['title'] = 'Pending Transaksi';
        $data['active_menu'] = 'pending';
        $data['pending_list'] = $this->Pos_model->get_all_pending();
        $data['content'] = 'pos/list_pending';
        $this->load->view('template', $data);
    }

    // Hapus pending transaksi
    public function hapus_pending($id_pending) {
        if ($this->Pos_model->delete_pending($id_pending)) {
            $this->session->set_flashdata('success', 'Pending transaksi berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pending transaksi');
        }
        redirect('pos/list_pending');
    }

    // Proses pending menjadi transaksi normal
    public function proses_pending() {
        $id_pending = $this->input->post('id_pending');
        
        // Ambil data pending
        $pending = $this->Pos_model->get_pending_by_id($id_pending);
        
        if (!$pending) {
            $response = array('status' => 'error', 'message' => 'Data pending tidak ditemukan');
            echo json_encode($response);
            return;
        }

        // Proses seperti transaksi normal
        $transaksi = array(
            'no_transaksi' => $this->generate_no_transaksi(),
            'tanggal_transaksi' => date('Y-m-d H:i:s'),
            'total_harga' => $pending->total_harga,
            'total_bayar' => $this->input->post('total_bayar'),
            'kembalian' => $this->input->post('total_bayar') - $pending->total_harga,
            'metode_bayar' => $this->input->post('metode_bayar'),
            'status_pesanan' => 'diproses',
            'id_pending' => $id_pending // Link ke pending
        );

        $keranjang = json_decode($pending->keranjang_data, true);

        $result = $this->Pos_model->simpan_transaksi($transaksi, $keranjang);

        if ($result) {
            // Update status pending menjadi diproses
            $this->Pos_model->update_status_pending($id_pending, 'diproses');
            
            $response = array(
                'status' => 'success', 
                'message' => 'Pending transaksi berhasil diproses', 
                'no_transaksi' => $transaksi['no_transaksi'],
                'kembalian' => $transaksi['kembalian']
            );
        } else {
            $response = array('status' => 'error', 'message' => 'Gagal memproses pending transaksi');
        }

        echo json_encode($response);
    }

    // Generate nomor pending
    private function generate_no_pending() {
        $prefix = 'PND';
        $date = date('Ymd');
        $last = $this->Pos_model->get_last_pending_today();
        
        $number = 1;
        if ($last) {
            $number = intval(substr($last->no_pending, -4)) + 1;
        }
        
        return $prefix . $date . sprintf('%04d', $number);
    }
    
    // Method untuk AJAX get all pending
    public function get_all_pending_ajax() {
        $pending_list = $this->Pos_model->get_all_pending();
        $response = array('status' => 'success', 'data' => $pending_list);
        echo json_encode($response);
    }

    // Method untuk get kitchen orders
public function get_kitchen_orders() {
    $orders = $this->Pos_model->get_pesanan_baru();
    
    // Add items to each order
    foreach ($orders as $order) {
        $order->items = $this->Pos_model->get_detail_pesanan($order->id_transaksi);
    }
    
    $response = array(
        'status' => 'success',
        'orders' => $orders
    );
    
    echo json_encode($response);
}

// ==================================================
// MANAJEMEN STOK BAHAN
// ==================================================

// Halaman Stok Bahan
public function stok_bahan() {
    $data['title'] = 'Manajemen Stok Bahan';
    $data['active_menu'] = 'stok_bahan';
    $data['content'] = 'pos/stok_bahan';
    $this->load->view('template', $data);
}

// ==================================================
// EDIT BAHAN BAKU - METHOD YANG DIPERBAIKI
// ==================================================

public function edit_bahan_baku($id_bahan) {
    $data['title'] = 'Edit Bahan Baku';
    $data['active_menu'] = 'bahan_baku';
    $data['bahan_edit'] = $this->Pos_model->get_bahan_baku_by_id($id_bahan);
    $data['bahan_baku'] = $this->Pos_model->get_all_bahan_baku();
    $data['supplier'] = $this->Pos_model->get_all_supplier();
    $data['edit_mode'] = true; // TANDAKAN BAHWA SEDANG EDIT MODE
    $data['content'] = 'pos/bahan_baku';
    $this->load->view('template', $data);
}

// ==================================================
// UPDATE BAHAN BAKU - METHOD YANG DIPERBAIKI
// ==================================================

public function update_bahan_baku() {
    $this->form_validation->set_rules('nama_bahan', 'Nama Bahan', 'required');
    $this->form_validation->set_rules('stok_minimal', 'Stok Minimal', 'required|numeric');
    $this->form_validation->set_rules('satuan', 'Satuan', 'required');

    if ($this->form_validation->run() == TRUE) {
        $id_bahan = $this->input->post('id_bahan');
        
        $data = array(
            'nama_bahan' => $this->input->post('nama_bahan'),
            'kategori' => $this->input->post('kategori'),
            'stok_minimal' => $this->input->post('stok_minimal'),
            'satuan' => $this->input->post('satuan'),
            'harga_beli' => $this->input->post('harga_beli'),
            'id_supplier' => $this->input->post('id_supplier'),
            'keterangan' => $this->input->post('keterangan'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if ($this->Pos_model->update_bahan_baku($id_bahan, $data)) {
            $this->session->set_flashdata('success', 'Bahan baku berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate bahan baku');
        }
    } else {
        $errors = validation_errors();
        $this->session->set_flashdata('error', $errors);
    }

    redirect('pos/bahan_baku');
}

// ==================================================
// HAPUS BAHAN BAKU
// ==================================================

public function hapus_bahan_baku() {
    $id_bahan = $this->input->post('id_bahan');

    if (!$id_bahan) {
        echo json_encode(['status' => 'error', 'message' => 'ID bahan baku tidak valid!']);
        return;
    }

    // Cek apakah bahan baku digunakan dalam komposisi menu
    if ($this->Pos_model->is_bahan_used_in_menu($id_bahan)) {
        echo json_encode(['status' => 'error', 'message' => 'Bahan baku tidak dapat dihapus karena digunakan dalam menu!']);
        return;
    }

    if ($this->Pos_model->delete_bahan_baku($id_bahan)) {
        echo json_encode(['status' => 'success', 'message' => 'Bahan baku berhasil dihapus!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus bahan baku!']);
    }
}

// AJAX - Get data stok bahan untuk view
public function get_stok_bahan() {
    $bahan_baku = $this->Pos_model->get_all_bahan_baku();
    
    // Format data dengan status stok
    $formatted_data = array();
    foreach ($bahan_baku as $bahan) {
        // Tentukan status stok
        $status = 'aman';
        if ($bahan->stok <= 0) {
            $status = 'habis';
        } elseif ($bahan->stok <= $bahan->stok_minimal) {
            $status = 'menipis';
        }
        
        $formatted_data[] = array(
            'id' => $bahan->id_bahan,
            'nama_bahan' => $bahan->nama_bahan,
            'kategori' => $bahan->kategori ?: 'lainnya',
            'stok_sekarang' => $bahan->stok,
            'stok_minimum' => $bahan->stok_minimal,
            'satuan' => $bahan->satuan,
            'status' => $status,
            'terakhir_update' => $bahan->updated_at ?: $bahan->created_at
        );
    }
    
    $response = array(
        'status' => 'success',
        'bahan' => $formatted_data
    );
    
    echo json_encode($response);
}


}
?>