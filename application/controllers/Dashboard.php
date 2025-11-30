<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load model yang diperlukan
        $this->load->model('Pos_model');
        $this->load->database(); // Pastikan database terload
    }

    public function index() {
        $data['title'] = 'Dashboard - POS Warung';
        $data['active_menu'] = 'dashboard';
        
        try {
            // Ambil data untuk dashboard
            $data['total_produk'] = $this->Pos_model->get_total_produk();
            $data['total_transaksi_hari_ini'] = $this->Pos_model->get_total_transaksi_hari_ini();
            $data['total_penjualan_hari_ini'] = $this->Pos_model->get_total_penjualan_hari_ini();
            $data['produk_habis'] = $this->Pos_model->get_produk_habis();
            $data['transaksi_terbaru'] = $this->Pos_model->get_transaksi_terbaru();
        } catch (Exception $e) {
            // Handle error gracefully
            $data['total_produk'] = 0;
            $data['total_transaksi_hari_ini'] = 0;
            $data['total_penjualan_hari_ini'] = 0;
            $data['produk_habis'] = array();
            $data['transaksi_terbaru'] = array();
            
            // Log error
            log_message('error', 'Dashboard error: ' . $e->getMessage());
        }
        
        $data['content'] = 'dashboard/index';
        $this->load->view('template', $data);
    }
}
?>