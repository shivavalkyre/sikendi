<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pos_model extends CI_Model {

    // ==================================================
    // DASHBOARD METHODS
    // ==================================================
    
    public function get_total_menu() {
        return $this->db->where('status', 'aktif')->count_all_results('menu');
    }

    public function get_total_transaksi_hari_ini() {
        $today = date('Y-m-d');
        return $this->db->where('DATE(tanggal_transaksi)', $today)
                       ->count_all_results('transaksi');
    }

    public function get_total_penjualan_hari_ini() {
        $today = date('Y-m-d');
        $result = $this->db->select_sum('total_harga')
                          ->where('DATE(tanggal_transaksi)', $today)
                          ->get('transaksi')
                          ->row();
        return $result->total_harga ?: 0;
    }

    public function get_bahan_habis() {
        return $this->db->where('stok <=', 0)
                       ->get('bahan_baku')
                       ->result();
    }

    public function get_transaksi_terbaru() {
        $today = date('Y-m-d');
        return $this->db->where('DATE(tanggal_transaksi)', $today)
                       ->order_by('tanggal_transaksi', 'DESC')
                       ->limit(5)
                       ->get('transaksi')
                       ->result();
    }

    public function get_menu_populer_hari_ini() {
        $today = date('Y-m-d');
        return $this->db->select('m.nama_menu, SUM(dt.jumlah) as total_terjual, SUM(dt.subtotal) as total_pendapatan')
                       ->from('detail_transaksi dt')
                       ->join('transaksi t', 'dt.id_transaksi = t.id_transaksi')
                       ->join('menu m', 'dt.id_menu = m.id_menu')
                       ->where('DATE(t.tanggal_transaksi)', $today)
                       ->group_by('dt.id_menu')
                       ->order_by('total_terjual', 'DESC')
                       ->limit(5)
                       ->get()
                       ->result();
    }

    public function get_menu_hampir_habis() {
        return $this->db->where('stok_tersedia <= stok_minimal')
                       ->where('stok_tersedia >', 0)
                       ->get('menu')
                       ->result();
    }

    public function get_chart_hari() {
        return ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    }

    public function get_chart_penjualan() {
        // Contoh data statis, bisa diganti dengan query dinamis
        return [1200000, 1800000, 1500000, 2200000, 1900000, 2500000, 2100000];
    }

    // ==================================================
    // MENU METHODS
    // ==================================================
    
    public function get_all_menu() {
        return $this->db->where('status', 'aktif')->get('menu')->result();
    }

    public function get_all_menu_with_kategori() {
        return $this->db->select('m.*, k.nama_kategori')
                       ->from('menu m')
                       ->join('kategori k', 'm.id_kategori = k.id_kategori')
                       ->get()
                       ->result();
    }

    public function get_menu_by_id($id_menu) {
        return $this->db->where('id_menu', $id_menu)->get('menu')->row();
    }

    public function get_menu_by_kategori($id_kategori) {
        return $this->db->where('id_kategori', $id_kategori)
                       ->where('status', 'aktif')
                       ->get('menu')
                       ->result();
    }

    public function insert_menu($data) {
        $this->db->insert('menu', $data);
        return $this->db->insert_id();
    }

    public function update_menu($id_menu, $data) {
        return $this->db->where('id_menu', $id_menu)->update('menu', $data);
    }

    public function delete_menu($id_menu) {
        return $this->db->where('id_menu', $id_menu)->update('menu', ['status' => 'nonaktif']);
    }

    // ==================================================
    // KOMPOSISI MENU METHODS
    // ==================================================
    
// Ganti method simpan_komposisi_menu dengan ini:

    public function simpan_komposisi_menu($id_menu, $bahan_baku) {
        // Hapus komposisi lama
        $this->db->where('id_menu', $id_menu)->delete('komposisi_menu');
        
        // Simpan komposisi baru hanya jika ada data yang valid
        foreach ($bahan_baku as $bahan) {
            // Validasi data
            if (!empty($bahan['id_bahan']) && !empty($bahan['jumlah']) && !empty($bahan['satuan'])) {
                $data = array(
                    'id_menu' => $id_menu,
                    'id_bahan' => $bahan['id_bahan'],
                    'jumlah' => $bahan['jumlah'],
                    'satuan' => $bahan['satuan']
                );
                $this->db->insert('komposisi_menu', $data);
            }
        }
        return true;
    }

    public function update_komposisi_menu($id_menu, $bahan_baku) {
        return $this->simpan_komposisi_menu($id_menu, $bahan_baku);
    }

    public function get_komposisi_menu($id_menu) {
        return $this->db->select('km.*, bb.nama_bahan, bb.stok')
                       ->from('komposisi_menu km')
                       ->join('bahan_baku bb', 'km.id_bahan = bb.id_bahan')
                       ->where('km.id_menu', $id_menu)
                       ->get()
                       ->result();
    }

    // ==================================================
    // KATEGORI METHODS
    // ==================================================
    
    public function get_all_kategori() {
        return $this->db->get('kategori')->result();
    }

    public function insert_kategori($data) {
        return $this->db->insert('kategori', $data);
    }

    // ==================================================
    // BAHAN BAKU METHODS
    // ==================================================
    
    public function get_all_bahan_baku() {
        return $this->db->select('bb.*, s.nama_supplier')
                       ->from('bahan_baku bb')
                       ->join('supplier s', 'bb.id_supplier = s.id_supplier', 'left')
                       ->get()
                       ->result();
    }

    public function get_last_bahan_baku() {
        return $this->db->order_by('id_bahan', 'DESC')->get('bahan_baku')->row();
    }

    public function insert_bahan_baku($data) {
        return $this->db->insert('bahan_baku', $data);
    }

    public function update_stok_bahan($id_bahan, $jumlah, $tipe) {
        $operator = $tipe == 'masuk' ? '+' : '-';
        $this->db->set('stok', "stok $operator $jumlah", FALSE);
        $this->db->where('id_bahan', $id_bahan);
        
        // Simpan history
        $history = array(
            'id_bahan' => $id_bahan,
            'tipe' => $tipe,
            'jumlah' => $jumlah,
            'keterangan' => 'Update stok manual'
        );
        $this->db->insert('stok_bahan_history', $history);
        
        return $this->db->update('bahan_baku');
    }

    // ==================================================
    // TRANSAKSI METHODS
    // ==================================================
    
    public function get_last_transaksi_today() {
        $today = date('Y-m-d');
        return $this->db->where('DATE(tanggal_transaksi)', $today)
                       ->order_by('id_transaksi', 'DESC')
                       ->get('transaksi')
                       ->row();
    }

    // public function simpan_transaksi($transaksi, $keranjang) {
    //     $this->db->trans_start();
        
    //     // Simpan transaksi
    //     $this->db->insert('transaksi', $transaksi);
    //     $id_transaksi = $this->db->insert_id();
        
    //     // Simpan detail transaksi
    //     foreach ($keranjang as $item) {
    //         $detail = array(
    //             'id_transaksi' => $id_transaksi,
    //             'id_menu' => $item['id_menu'],
    //             'jumlah' => $item['jumlah'],
    //             'harga' => $item['harga'],
    //             'subtotal' => $item['subtotal']
    //         );
    //         $this->db->insert('detail_transaksi', $detail);
            
    //         // Update stok menu
    //         $this->db->set('stok_tersedia', "stok_tersedia - {$item['jumlah']}", FALSE);
    //         $this->db->where('id_menu', $item['id_menu']);
    //         $this->db->update('menu');
            
    //         // Update stok bahan baku (jika ada komposisi)
    //         $this->update_stok_bahan_dari_menu($item['id_menu'], $item['jumlah']);
    //     }
        
    //     $this->db->trans_complete();
    //     return $this->db->trans_status();
    // }

    private function update_stok_bahan_dari_menu($id_menu, $jumlah) {
        $komposisi = $this->get_komposisi_menu($id_menu);
        foreach ($komposisi as $bahan) {
            $jumlah_pengurangan = $bahan->jumlah * $jumlah;
            $this->update_stok_bahan($bahan->id_bahan, $jumlah_pengurangan, 'keluar');
        }
    }

    // ==================================================
    // LAPORAN METHODS
    // ==================================================
    
    public function get_laporan_transaksi($start_date, $end_date) {
        return $this->db->where('DATE(tanggal_transaksi) >=', $start_date)
                       ->where('DATE(tanggal_transaksi) <=', $end_date)
                       ->order_by('tanggal_transaksi', 'DESC')
                       ->get('transaksi')
                       ->result();
    }

    public function get_summary_laporan($start_date, $end_date) {
        return $this->db->select('COUNT(*) as total_transaksi, SUM(total_harga) as total_penjualan')
                       ->where('DATE(tanggal_transaksi) >=', $start_date)
                       ->where('DATE(tanggal_transaksi) <=', $end_date)
                       ->get('transaksi')
                       ->row();
    }

    public function get_menu_terlaris_harian($tanggal) {
        return $this->db->select('
            m.nama_menu,
            m.kode_menu,
            SUM(dt.jumlah) as total_terjual,
            SUM(dt.subtotal) as total_pendapatan  
        ')
        ->from('detail_transaksi dt')
        ->join('transaksi t', 'dt.id_transaksi = t.id_transaksi')
        ->join('menu m', 'dt.id_menu = m.id_menu')
        ->where('DATE(t.tanggal_transaksi)', $tanggal)
        ->where('t.status_pesanan !=', 'dibatalkan')
        ->group_by('dt.id_menu')
        ->order_by('total_terjual', 'DESC')
        ->limit(10)
        ->get()
        ->result();
    }

    // Di Model Pos_model.php - tambahkan method ini
public function get_kategori_terlaris_harian($tanggal) {
    return $this->db->select('
        k.nama_kategori,
        COUNT(dt.id_menu) as total_terjual,
        SUM(dt.subtotal) as total_penjualan
    ')
    ->from('detail_transaksi dt')
    ->join('transaksi t', 'dt.id_transaksi = t.id_transaksi')
    ->join('menu m', 'dt.id_menu = m.id_menu')
    ->join('kategori k', 'm.id_kategori = k.id_kategori')
    ->where('DATE(t.tanggal_transaksi)', $tanggal)
    ->where('t.status_pesanan !=', 'dibatalkan')
    ->group_by('k.id_kategori')
    ->order_by('total_penjualan', 'DESC')
    ->get()
    ->result();
}

public function get_penjualan_per_jam($tanggal) {
    return $this->db->select('
        HOUR(tanggal_transaksi) as jam,
        COUNT(*) as jumlah_transaksi,
        SUM(total_harga) as total_penjualan
    ')
    ->where('DATE(tanggal_transaksi)', $tanggal)
    ->where('status_pesanan !=', 'dibatalkan')
    ->group_by('HOUR(tanggal_transaksi)')
    ->order_by('jam', 'ASC')
    ->get('transaksi')
    ->result();
}

    public function get_laporan_stok_bahan() {
        return $this->db->get('bahan_baku')->result();
    }

    public function get_laporan_stok_menu() {
        return $this->db->get('menu')->result();
    }

    // ==================================================
    // KITCHEN METHODS
    // ==================================================
    
    // public function get_pesanan_baru() {
    //     return $this->db->where('status_pesanan', 'diproses')
    //                    ->order_by('tanggal_transaksi', 'ASC')
    //                    ->get('transaksi')
    //                    ->result();
    // }

    public function update_status_pesanan($id_transaksi, $status) {
        return $this->db->where('id_transaksi', $id_transaksi)
                       ->update('transaksi', ['status_pesanan' => $status]);
    }

    // ==================================================
    // SUPPLIER METHODS
    // ==================================================
    
    public function get_all_supplier() {
        return $this->db->get('supplier')->result();
    }

    public function insert_supplier($data) {
        return $this->db->insert('supplier', $data);
    }

    // ==================================================
    // PENGATURAN METHODS
    // ==================================================
    
    public function get_setting_warung() {
        return $this->db->get('pengaturan')->row();
    }

    public function update_setting_warung($data) {
        return $this->db->update('pengaturan', $data);
    }

    public function get_jumlah_menu_by_kategori($id_kategori) {
    return $this->db->where('id_kategori', $id_kategori)
                   ->where('status', 'aktif')
                    ->count_all_results('menu');
    }

    public function update_kategori($id_kategori, $data) {
        return $this->db->where('id_kategori', $id_kategori)->update('kategori', $data);
    }

    public function delete_kategori($id_kategori) {
        // Set kategori menu menjadi NULL untuk menu yang menggunakan kategori ini
        $this->db->where('id_kategori', $id_kategori)
                ->update('menu', ['id_kategori' => NULL]);
        
        // Hapus kategori
        return $this->db->where('id_kategori', $id_kategori)->delete('kategori');
    }
    public function get_bahan_baku_by_id($id_bahan) {
        return $this->db->where('id_bahan', $id_bahan)->get('bahan_baku')->row();
    }

    // Get orders for kitchen display
    public function get_pesanan_baru() {
        $today = date('Y-m-d');
        return $this->db->where('DATE(tanggal_transaksi)', $today)
                    ->where('status_pesanan !=', 'dibatalkan')
                    ->order_by('tanggal_transaksi', 'ASC')
                    ->get('transaksi')
                    ->result();
    }

    // Get order items
    public function get_detail_pesanan($id_transaksi) {
        return $this->db->select('dt.jumlah, m.nama_menu')
                    ->from('detail_transaksi dt')
                    ->join('menu m', 'dt.id_menu = m.id_menu')
                    ->where('dt.id_transaksi', $id_transaksi)
                    ->get()
                    ->result();
    }

    // ==================================================
    // PENDING TRANSAKSI METHODS
    // ==================================================

    public function insert_pending($data) {
        return $this->db->insert('pending_transaksi', $data);
    }

    public function get_all_pending() {
        return $this->db->where('status', 'pending')
                    ->order_by('created_at', 'DESC')
                    ->get('pending_transaksi')
                    ->result();
    }

    public function get_pending_by_id($id_pending) {
        return $this->db->where('id_pending', $id_pending)
                    ->get('pending_transaksi')
                    ->row();
    }

    public function get_last_pending_today() {
        $today = date('Y-m-d');
        return $this->db->where('DATE(created_at)', $today)
                    ->order_by('id_pending', 'DESC')
                    ->get('pending_transaksi')
                    ->row();
    }

    public function delete_pending($id_pending) {
        return $this->db->where('id_pending', $id_pending)
                    ->delete('pending_transaksi');
    }

    public function update_status_pending($id_pending, $status) {
        return $this->db->where('id_pending', $id_pending)
                    ->update('pending_transaksi', ['status' => $status]);
    }

    // Update method simpan_transaksi untuk handle id_pending
    public function simpan_transaksi($transaksi, $keranjang) {
        $this->db->trans_start();
        
        // Simpan transaksi
        $this->db->insert('transaksi', $transaksi);
        $id_transaksi = $this->db->insert_id();
        
        // Simpan detail transaksi
        foreach ($keranjang as $item) {
            $detail = array(
                'id_transaksi' => $id_transaksi,
                'id_menu' => $item['id_menu'],
                'jumlah' => $item['jumlah'],
                'harga' => $item['harga'],
                'subtotal' => $item['subtotal']
            );
            $this->db->insert('detail_transaksi', $detail);
            
            // Update stok menu
            $this->db->set('stok_tersedia', "stok_tersedia - {$item['jumlah']}", FALSE);
            $this->db->where('id_menu', $item['id_menu']);
            $this->db->update('menu');
            
            // Update stok bahan baku
            $this->update_stok_bahan_dari_menu($item['id_menu'], $item['jumlah']);
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ==================================================
// INVENTORY METHODS - TAMBAHKAN INI
// ==================================================

public function get_all_bahan_baku_with_status() {
    $bahan_baku = $this->get_all_bahan_baku();
    
    // Tambahkan status stok
    foreach ($bahan_baku as $bahan) {
        if ($bahan->stok <= 0) {
            $bahan->status_stok = 'habis';
        } elseif ($bahan->stok <= $bahan->stok_minimal) {
            $bahan->status_stok = 'menipis';
        } else {
            $bahan->status_stok = 'aman';
        }
    }
    
    return $bahan_baku;
}

// ==================================================
// UPDATE BAHAN BAKU
// ==================================================

public function update_bahan_baku($id_bahan, $data) {
    return $this->db->where('id_bahan', $id_bahan)->update('bahan_baku', $data);
}

// ==================================================
// DELETE BAHAN BAKU
// ==================================================

public function delete_bahan_baku($id_bahan) {
    return $this->db->where('id_bahan', $id_bahan)->delete('bahan_baku');
}

// ==================================================
// CEK BAHAN BAKU DIGUNAKAN DI MENU
// ==================================================

public function is_bahan_used_in_menu($id_bahan) {
    $this->db->where('id_bahan', $id_bahan);
    $result = $this->db->get('komposisi_menu')->num_rows();
    return $result > 0;
}

// Method untuk update stok dengan history
public function update_stok_bahan_with_history($id_bahan, $jumlah, $tipe, $keterangan = '') {
    $this->db->trans_start();
    
    // Update stok
    $operator = $tipe == 'masuk' ? '+' : '-';
    $this->db->set('stok', "stok $operator $jumlah", FALSE);
    $this->db->set('updated_at', date('Y-m-d H:i:s'));
    $this->db->where('id_bahan', $id_bahan);
    $this->db->update('bahan_baku');
    
    // Simpan history
    $history = array(
        'id_bahan' => $id_bahan,
        'tipe' => $tipe,
        'jumlah' => $jumlah,
        'keterangan' => $keterangan ?: 'Update stok manual',
        'created_at' => date('Y-m-d H:i:s')
    );
    $this->db->insert('stok_bahan_history', $history);
    
    $this->db->trans_complete();
    return $this->db->trans_status();
}

// ==================================================
// SUPPLIER METHODS - TAMBAHKAN INI
// ==================================================

public function get_supplier_by_id($id_supplier) {
    return $this->db->where('id_supplier', $id_supplier)->get('supplier')->row();
}

public function update_supplier($id_supplier, $data) {
    return $this->db->where('id_supplier', $id_supplier)->update('supplier', $data);
}

public function delete_supplier($id_supplier) {
    return $this->db->where('id_supplier', $id_supplier)->delete('supplier');
}

// ==================================================
// LAPORAN HARIAN METHODS
// ==================================================

public function get_laporan_transaksi_harian($tanggal) {
    return $this->db->where('DATE(tanggal_transaksi)', $tanggal)
                   ->where('status_pesanan !=', 'dibatalkan') // Exclude canceled orders
                   ->order_by('tanggal_transaksi', 'DESC')
                   ->get('transaksi')
                   ->result();
}

public function get_summary_laporan_harian($tanggal) {
    $result = $this->db->select('
        COUNT(*) as total_transaksi,
        SUM(total_harga) as total_penjualan,
        SUM(total_bayar) as total_pembayaran,
        AVG(total_harga) as rata_rata_transaksi
    ')
    ->where('DATE(tanggal_transaksi)', $tanggal)
    ->where('status_pesanan !=', 'dibatalkan')
    ->get('transaksi')
    ->row();
    
    // Jika tidak ada data, return object kosong
    if (!$result->total_transaksi) {
        $result = (object) [
            'total_transaksi' => 0,
            'total_penjualan' => 0,
            'total_pembayaran' => 0,
            'rata_rata_transaksi' => 0
        ];
    }
    
    return $result;
}

// public function get_menu_terlaris_harian($tanggal) {
//     return $this->db->select('
//         m.nama_menu,
//         m.kode_menu,
//         SUM(dt.jumlah) as total_terjual,
//         SUM(dt.subtotal) as total_pendapatan
//     ')
//     ->from('detail_transaksi dt')
//     ->join('transaksi t', 'dt.id_transaksi = t.id_transaksi')
//     ->join('menu m', 'dt.id_menu = m.id_menu')
//     ->where('DATE(t.tanggal_transaksi)', $tanggal)
//     ->where('t.status_pesanan !=', 'dibatalkan')
//     ->group_by('dt.id_menu')
//     ->order_by('total_terjual', 'DESC')
//     ->limit(10)
//     ->get()
//     ->result();
// }

public function get_metode_bayar_stats($tanggal) {
    return $this->db->select('
        metode_bayar,
        COUNT(*) as jumlah_transaksi,
        SUM(total_harga) as total_nominal
    ')
    ->where('DATE(tanggal_transaksi)', $tanggal)
    ->where('status_pesanan !=', 'dibatalkan')
    ->group_by('metode_bayar')
    ->get('transaksi')
    ->result();
}

public function get_detail_transaksi_complete($id_transaksi) {
    return $this->db->select('
        dt.*,
        m.nama_menu,
        m.kode_menu,
        m.satuan
    ')
    ->from('detail_transaksi dt')
    ->join('menu m', 'dt.id_menu = m.id_menu')
    ->where('dt.id_transaksi', $id_transaksi)
    ->get()
    ->result();
}

public function get_transaksi_by_id($id_transaksi) {
    return $this->db->where('id_transaksi', $id_transaksi)->get('transaksi')->row();
}

// Method untuk laporan keuangan (jika belum ada)
public function get_laporan_penjualan_bulanan($bulan) {
    $start_date = $bulan . '-01';
    $end_date = date('Y-m-t', strtotime($start_date));
    
    return $this->db->select('
        DATE(tanggal_transaksi) as tanggal,
        COUNT(*) as jumlah_transaksi,
        SUM(total_harga) as total_penjualan
    ')
    ->where('DATE(tanggal_transaksi) >=', $start_date)
    ->where('DATE(tanggal_transaksi) <=', $end_date)
    ->where('status_pesanan !=', 'dibatalkan')
    ->group_by('DATE(tanggal_transaksi)')
    ->order_by('tanggal', 'ASC')
    ->get('transaksi')
    ->result();
}

public function get_pengeluaran_bulanan($bulan) {
    $start_date = $bulan . '-01';
    $end_date = date('Y-m-t', strtotime($start_date));
    
    // Contoh: ambil dari tabel pembelian bahan baku
    $pembelian_bahan = $this->db->select('SUM(total_harga) as total')
                               ->where('DATE(tanggal_pembelian) >=', $start_date)
                               ->where('DATE(tanggal_pembelian) <=', $end_date)
                               ->get('pembelian_bahan_baku')
                               ->row();
    
    // Contoh: ambil dari tabel pengeluaran lain
    $pengeluaran_lain = $this->db->select('SUM(jumlah) as total')
                                ->where('DATE(tanggal) >=', $start_date)
                                ->where('DATE(tanggal) <=', $end_date)
                                ->get('pengeluaran_lain')
                                ->row();
    
    return ($pembelian_bahan->total ?: 0) + ($pengeluaran_lain->total ?: 0);
}

public function get_laporan_laba_rugi($bulan) {
    $start_date = $bulan . '-01';
    $end_date = date('Y-m-t', strtotime($start_date));
    
    // Total Penjualan
    $penjualan = $this->db->select('SUM(total_harga) as total')
                         ->where('DATE(tanggal_transaksi) >=', $start_date)
                         ->where('DATE(tanggal_transaksi) <=', $end_date)
                         ->where('status_pesanan !=', 'dibatalkan')
                         ->get('transaksi')
                         ->row();
    
    // Total HPP (Harga Pokok Penjualan)
    $hpp = $this->db->select('SUM(dt.jumlah * m.harga_pokok) as total')
                   ->from('detail_transaksi dt')
                   ->join('transaksi t', 'dt.id_transaksi = t.id_transaksi')
                   ->join('menu m', 'dt.id_menu = m.id_menu')
                   ->where('DATE(t.tanggal_transaksi) >=', $start_date)
                   ->where('DATE(t.tanggal_transaksi) <=', $end_date)
                   ->where('t.status_pesanan !=', 'dibatalkan')
                   ->get()
                   ->row();
    
    // Total Pengeluaran
    $pengeluaran = $this->get_pengeluaran_bulanan($bulan);
    
    $laba_kotor = ($penjualan->total ?: 0) - ($hpp->total ?: 0);
    $laba_bersih = $laba_kotor - $pengeluaran;
    
    return (object) [
        'penjualan' => $penjualan->total ?: 0,
        'hpp' => $hpp->total ?: 0,
        'pengeluaran' => $pengeluaran,
        'laba_kotor' => $laba_kotor,
        'laba_bersih' => $laba_bersih
    ];
}

}
?>