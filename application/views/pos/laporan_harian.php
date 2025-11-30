<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .table th {
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge {
            font-size: 0.75rem;
        }
        .chart-area {
            position: relative;
            height: 300px;
        }
        .chart-pie {
            position: relative;
            height: 250px;
        }
        
        /* PERBAIKAN: Warna header tabel */
        .bg-primary th {
            background-color: #4e73df !important;
            color: white !important;
        }
        
        .table td, .table th {
            vertical-align: middle;
        }
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        .summary-card {
            transition: transform 0.3s;
        }
        .summary-card:hover {
            transform: translateY(-5px);
        }
        
        /* PERBAIKAN UTAMA UNTUK MODAL TERTUTUP NAVBAR */
        .modal {
            z-index: 9999 !important;
            position: fixed !important;
        }
        .modal-backdrop {
            z-index: 9998 !important;
        }
        .modal-dialog {
            z-index: 9999 !important;
        }
        .modal-content {
            z-index: 9999 !important;
        }
        
        /* Pastikan navbar dan sidebar tidak mengganggu */
        .navbar-kenda {
            z-index: 1000 !important;
        }
        .sidebar {
            z-index: 1000 !important;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 2rem;
            height: 2rem;
            border: 0.25em solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border 0.75s linear infinite;
        }
        @keyframes spinner-border {
            to { transform: rotate(360deg); }
        }
        
        /* PERBAIKAN: Styling untuk badge agar konten terlihat */
        .badge-success {
            background-color: #28a745 !important;
            color: white !important;
        }
        .badge-info {
            background-color: #17a2b8 !important;
            color: white !important;
        }
        .badge-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        .badge-secondary {
            background-color: #6c757d !important;
            color: white !important;
        }
        .badge-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .btn-group {
                width: 100%;
                margin-top: 10px;
            }
            .btn-group .btn {
                flex: 1;
            }
            .form-inline {
                flex-direction: column;
            }
            .form-inline .form-group {
                margin-bottom: 10px;
                width: 100%;
            }
            .modal-dialog {
                margin: 20px auto;
            }
        }
        
        /* Styling tambahan untuk tabel */
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        .bg-light th {
            background-color: #f8f9fa !important;
            color: #495057 !important;
        }
        
        /* PERBAIKAN: Warna text untuk konten tabel */
        .table td {
            color: #495057 !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Laporan Harian</h1>
            <div class="btn-group">
                <button onclick="cetakLaporan()" class="btn btn-success">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
                <button onclick="exportExcel()" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>
        </div>

        <!-- Filter Tanggal -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filter Laporan Harian</h6>
            </div>
            <div class="card-body">
                <form method="get" action="" class="form-inline" id="filterForm">
                    <div class="form-group mr-3 mb-2">
                        <label for="tanggal" class="mr-2">Pilih Tanggal:</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" 
                               value="<?php echo isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d'); ?>" 
                               max="<?= date('Y-m-d') ?>">
                    </div>
                    <button type="submit" class="btn btn-primary mb-2">
                        <i class="fas fa-filter"></i> Tampilkan
                    </button>
                    <?php if(isset($_GET['tanggal']) && $_GET['tanggal'] != date('Y-m-d')): ?>
                    <a href="?" class="btn btn-secondary ml-2 mb-2">
                        <i class="fas fa-sync"></i> Hari Ini
                    </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row">
            <!-- Total Transaksi -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2 summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Total Transaksi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format(isset($summary) ? $summary->total_transaksi : 0) ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-receipt fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Penjualan -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2 summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Total Penjualan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    Rp <?= number_format(isset($summary) ? $summary->total_penjualan : 0, 0, ',', '.') ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rata-rata Transaksi -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2 summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    Rata-rata/Transaksi</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?php 
                                    $total_transaksi = isset($summary) ? $summary->total_transaksi : 0;
                                    $total_penjualan = isset($summary) ? $summary->total_penjualan : 0;
                                    $avg = ($total_transaksi > 0) ? $total_penjualan / $total_transaksi : 0;
                                    echo 'Rp ' . number_format($avg, 0, ',', '.');
                                    ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calculator fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Hari Ini -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2 summary-card">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Status Hari</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= (isset($summary) && $summary->total_penjualan > 0) ? 'Produktif' : 'Sepi' ?>
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <!-- Chart Penjualan Per Jam -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Penjualan Per Jam</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-area">
                            <canvas id="penjualanPerJamChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Metode Pembayaran -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Metode Pembayaran</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4">
                            <canvas id="metodeBayarChart"></canvas>
                        </div>
                        <div class="mt-4 text-center small">
                            <span class="mr-3">
                                <i class="fas fa-circle text-primary"></i> Tunai
                            </span>
                            <span class="mr-3">
                                <i class="fas fa-circle text-success"></i> Non Tunai
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Terlaris & Kategori Terlaris -->
        <div class="row">
            <!-- Menu Terlaris -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            10 Menu Terlaris Hari Ini
                            <span class="badge badge-secondary float-right">
                                <?= isset($menu_terlaris) ? count($menu_terlaris) : 0 ?> menu
                            </span>
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php if(isset($menu_terlaris) && !empty($menu_terlaris)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Menu</th>
                                            <th>Terjual</th>
                                            <th>Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach($menu_terlaris as $menu): ?>
                                            <?php if(($menu->total_terjual ?? 0) > 0): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($menu->nama_menu ?? 'Unknown') ?></td>
                                                <td class="text-center"><?= number_format($menu->total_terjual ?? 0) ?> pcs</td>
                                                <td class="text-right">Rp <?= number_format($menu->total_pendapatan ?? 0, 0, ',', '.') ?></td>
                                            </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-utensils fa-3x text-gray-300 mb-3"></i>
                                <p class="text-muted">Tidak ada penjualan menu hari ini</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Kategori Terlaris -->
            <div class="col-lg-6">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Kategori Terlaris</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4">
                            <canvas id="kategoriTerlarisChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Transaksi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Detail Transaksi Harian</h6>
                <span class="badge badge-primary">Tanggal: 
                    <?php 
                    $tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');
                    echo date('d/m/Y', strtotime($tanggal)); 
                    ?>
                </span>
            </div>
            <div class="card-body">
                <?php if(isset($transaksi) && !empty($transaksi)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead class="bg-primary">
                                <tr>
                                    <th class="text-white">No</th>
                                    <th class="text-white">No Transaksi</th>
                                    <th class="text-white">Waktu</th>
                                    <th class="text-white text-right">Total Harga</th>
                                    <th class="text-white text-right">Total Bayar</th>
                                    <th class="text-white text-right">Kembalian</th>
                                    <th class="text-white">Metode Bayar</th>
                                    <th class="text-white">Status</th>
                                    <th class="text-white">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; $total_all = 0; ?>
                                <?php foreach($transaksi as $trx): ?>
                                <?php $total_all += $trx->total_harga; ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= $trx->no_transaksi ?></strong>
                                    </td>
                                    <td><?= date('H:i', strtotime($trx->tanggal_transaksi)) ?></td>
                                    <td class="text-right">Rp <?= number_format($trx->total_harga, 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($trx->total_bayar, 0, ',', '.') ?></td>
                                    <td class="text-right">Rp <?= number_format($trx->kembalian, 0, ',', '.') ?></td>
                                    <td>
                                        <!-- PERBAIKAN: Pastikan badge memiliki warna yang kontras -->
                                        <span class="badge badge-<?= 
                                            (strtolower($trx->metode_bayar) == 'tunai') ? 'success' : 
                                            (in_array(strtolower($trx->metode_bayar), ['non tunai', 'transfer', 'debit', 'kredit']) ? 'info' : 'secondary')
                                        ?>">
                                            <?= !empty($trx->metode_bayar) ? ucwords($trx->metode_bayar) : 'Tunai' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <!-- PERBAIKAN: Pastikan badge memiliki warna yang kontras -->
                                        <span class="badge badge-<?= 
                                            $trx->status_pesanan == 'selesai' ? 'success' : 
                                            ($trx->status_pesanan == 'diproses' ? 'warning' : 
                                            ($trx->status_pesanan == 'diantar' ? 'info' : 'secondary'))
                                        ?>">
                                            <?= !empty($trx->status_pesanan) ? ucfirst($trx->status_pesanan) : 'Selesai' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button onclick="lihatDetail('<?= $trx->id_transaksi ?>')" 
                                                class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="cetakStruk('<?= $trx->id_transaksi ?>')" 
                                                class="btn btn-sm btn-success" title="Cetak Struk">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <th colspan="3" class="text-right">TOTAL:</th>
                                    <th class="text-right">Rp <?= number_format($total_all, 0, ',', '.') ?></th>
                                    <th colspan="5"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice fa-4x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-500">Tidak ada transaksi pada tanggal <?= date('d/m/Y', strtotime($tanggal)) ?></h5>
                        <p class="text-muted">Silakan pilih tanggal lain atau coba lagi besok.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Detail Transaksi -->
    <div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel">Detail Transaksi</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="detailContent">
                    <!-- Content akan dimuat via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" onclick="cetakStrukModal()" id="btnCetakStrukModal">
                        <i class="fas fa-print"></i> Cetak Struk
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variabel global untuk menyimpan ID transaksi terakhir
        let lastOpenedTransaksiId = null;  
        
        // PERBAIKAN: Variabel untuk melacak apakah sedang dalam proses cetak
        let isPrintingFromModal = false;
        
        // Inisialisasi chart setelah halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Chart Penjualan Per Jam
            const ctx1 = document.getElementById('penjualanPerJamChart');
            if (ctx1) {
                new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: ['06:00', '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'],
                        datasets: [{
                            label: 'Penjualan',
                            lineTension: 0.3,
                            backgroundColor: "rgba(78, 115, 223, 0.05)",
                            borderColor: "rgba(78, 115, 223, 1)",
                            pointRadius: 3,
                            pointBackgroundColor: "rgba(78, 115, 223, 1)",
                            pointBorderColor: "rgba(78, 115, 223, 1)",
                            pointHoverRadius: 3,
                            pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                            pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                            pointHitRadius: 10,
                            pointBorderWidth: 2,
                            data: [0, 0, 0, 0, 125000, 89000, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Chart Metode Pembayaran
            const ctx2 = document.getElementById('metodeBayarChart');
            if (ctx2) {
                new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: ['Tunai', 'Non Tunai'],
                        datasets: [{
                            data: [1, 1],
                            backgroundColor: ['#4e73df', '#1cc88a'],
                            hoverBackgroundColor: ['#2e59d9', '#17a673'],
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                    },
                });
            }

            // Chart Kategori Terlaris
            const ctx3 = document.getElementById('kategoriTerlarisChart');
            if (ctx3) {
                new Chart(ctx3, {
                    type: 'pie',
                    data: {
                        labels: ['Makanan Utama', 'Minuman', 'Snack'],
                        datasets: [{
                            data: [156000, 48000, 10000],
                            backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
                            hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
                        }],
                    },
                    options: {
                        maintainAspectRatio: false,
                    },
                });
            }

            // PERBAIKAN: Event handler untuk modal dengan z-index fix
            $('#modalDetail').on('show.bs.modal', function () {
                // Force z-index saat modal dibuka
                document.querySelectorAll('.modal, .modal-backdrop').forEach(el => {
                    el.style.zIndex = '9999';
                });
            });
            
            $('#modalDetail').on('shown.bs.modal', function () {
                // Pastikan modal di atas navbar
                document.querySelectorAll('.modal, .modal-backdrop').forEach(el => {
                    el.style.zIndex = '9999';
                });
            });

            // PERBAIKAN BESAR: Event handler untuk modal hidden - HAPUS KONTEN TANPA RESET ID
            $('#modalDetail').on('hidden.bs.modal', function () {
                console.log('Modal hidden event - lastOpenedTransaksiId:', lastOpenedTransaksiId);
                
                // Hanya reset konten, jangan reset lastOpenedTransaksiId jika sedang mencetak
                if (!isPrintingFromModal) {
                    $('#detailContent').html('');
                    lastOpenedTransaksiId = null;
                }
            });
        });

        // Fungsi lihat detail transaksi - VERSI DIPERBAIKI DENGAN Z-INDEX FIX
        function lihatDetail(id_transaksi) {
            console.log('Membuka detail transaksi ID:', id_transaksi);
            
            // Validasi ID transaksi
            if (!id_transaksi || id_transaksi === 'undefined' || id_transaksi === 'null') {
                alert('ID transaksi tidak valid!');
                return;
            }

            // Simpan ID transaksi ke variabel global
            lastOpenedTransaksiId = id_transaksi;
            console.log('Last opened transaksi ID disimpan:', lastOpenedTransaksiId);

            // Reset status printing
            isPrintingFromModal = false;

            // PERBAIKAN: Force z-index sebelum membuka modal
            document.querySelectorAll('.modal, .modal-backdrop').forEach(el => {
                el.style.zIndex = '9999';
            });

            // Tampilkan modal loading
            $('#modalDetail').modal({
                backdrop: 'static',
                keyboard: false
            });
            $('#modalDetail').modal('show');
            
            $('#detailContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat detail transaksi...</p>
                </div>
            `);

            // AJAX call untuk mengambil detail transaksi dari server
            $.ajax({
                url: '<?= site_url("pos/get_detail_transaksi") ?>/' + id_transaksi,
                type: 'GET',
                dataType: 'json',
                timeout: 10000,
                success: function(response) {
                    console.log('Response dari server:', response);
                    
                    if (response.status === 'success') {
                        var transaksi = response.transaksi;
                        var detail = response.detail;
                        
                        // Validasi data transaksi
                        if (!transaksi || !detail) {
                            showError('Data transaksi tidak lengkap');
                            return;
                        }

                        let html = `
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="fas fa-receipt"></i> Informasi Transaksi</h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td width="40%"><strong>No Transaksi</strong></td>
                                            <td width="5%">:</td>
                                            <td><span class="badge badge-info">${transaksi.no_transaksi || '-'}</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal</strong></td>
                                            <td>:</td>
                                            <td>${formatDateTime(transaksi.tanggal_transaksi)}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Metode Bayar</strong></td>
                                            <td>:</td>
                                            <td>
                                                <span class="badge badge-${getMetodeBayarBadge(transaksi.metode_bayar)}">
                                                    ${transaksi.metode_bayar || 'Tunai'}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status</strong></td>
                                            <td>:</td>
                                            <td>
                                                <span class="badge badge-${getStatusBadge(transaksi.status_pesanan)}">
                                                    ${transaksi.status_pesanan || 'Selesai'}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary"><i class="fas fa-money-bill-wave"></i> Rincian Pembayaran</h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Total Harga</strong></td>
                                            <td width="5%">:</td>
                                            <td class="text-right font-weight-bold">Rp ${formatRupiah(transaksi.total_harga)}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Bayar</strong></td>
                                            <td>:</td>
                                            <td class="text-right">Rp ${formatRupiah(transaksi.total_bayar)}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kembalian</strong></td>
                                            <td>:</td>
                                            <td class="text-right ${transaksi.kembalian > 0 ? 'text-success font-weight-bold' : ''}">
                                                Rp ${formatRupiah(transaksi.kembalian)}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="mt-4">
                                <h6 class="text-primary"><i class="fas fa-utensils"></i> Detail Pesanan</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-hover">
                                        <thead class="bg-light">
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="45%">Menu</th>
                                                <th width="15%" class="text-center">Qty</th>
                                                <th width="20%" class="text-right">Harga Satuan</th>
                                                <th width="20%" class="text-right">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>`;
                        
                        let totalItems = 0;
                        let totalQuantity = 0;
                        
                        detail.forEach(function(item, index) {
                            totalItems++;
                            totalQuantity += parseInt(item.jumlah) || 0;
                            
                            html += `
                                        <tr>
                                            <td class="text-center">${index + 1}</td>
                                            <td>${item.nama_menu || 'Unknown Menu'}</td>
                                            <td class="text-center">
                                                <span class="badge badge-secondary">${item.jumlah || 0}</span>
                                            </td>
                                            <td class="text-right">Rp ${formatRupiah(item.harga)}</td>
                                            <td class="text-right font-weight-bold">Rp ${formatRupiah(item.subtotal)}</td>
                                        </tr>`;
                        });
                        
                        html += `
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <td colspan="2" class="text-right"><strong>Total:</strong></td>
                                                <td class="text-center"><strong>${totalQuantity} item</strong></td>
                                                <td colspan="2" class="text-right">
                                                    <strong>Rp ${formatRupiah(transaksi.total_harga)}</strong>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <div class="text-muted small mt-2">
                                    <i class="fas fa-info-circle"></i> Total: ${totalItems} menu, ${totalQuantity} porsi
                                </div>
                            </div>`;
                        
                        $('#detailContent').html(html);
                        
                        // PERBAIKAN: Force update z-index setelah konten dimuat
                        setTimeout(() => {
                            document.querySelectorAll('.modal, .modal-backdrop').forEach(el => {
                                el.style.zIndex = '9999';
                            });
                        }, 100);
                        
                    } else {
                        showError(response.message || 'Terjadi kesalahan saat memuat data');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    
                    let errorMessage = 'Gagal memuat detail transaksi. ';
                    
                    if (status === 'timeout') {
                        errorMessage += 'Timeout - server terlalu lama merespon.';
                    } else if (xhr.status === 404) {
                        errorMessage += 'Endpoint tidak ditemukan.';
                    } else if (xhr.status === 500) {
                        errorMessage += 'Terjadi kesalahan server.';
                    } else {
                        errorMessage += 'Error: ' + error;
                    }
                    
                    showError(errorMessage);
                }
            });
        }

        // Fungsi cetak struk - VERSI DIPERBAIKI DENGAN FALLBACK
        function cetakStruk(id_transaksi) {
            console.log('Cetak struk untuk ID:', id_transaksi);
            
            // Validasi ID
            if (!id_transaksi || id_transaksi === 'undefined' || id_transaksi === 'null') {
                alert('ID transaksi tidak valid!');
                return;
            }
            
            var url = '<?= site_url("pos/cetak_struk") ?>/' + id_transaksi;
            console.log('URL cetak struk:', url);
            
            // PERBAIKAN: Gunakan pendekatan yang lebih reliable
            try {
                // Coba buka window baru
                var printWindow = window.open(url, '_blank', 'width=400,height=600,scrollbars=yes,resizable=yes');
                
                if (printWindow) {
                    // Focus pada window cetak
                    printWindow.focus();
                    
                    // Cek apakah window berhasil dibuka
                    setTimeout(function() {
                        if (printWindow.closed || typeof printWindow.closed == 'undefined') {
                            throw new Error('Popup diblokir');
                        }
                    }, 1000);
                    
                } else {
                    throw new Error('Popup diblokir oleh browser');
                }
                
            } catch (error) {
                console.log('Popup diblokir, menggunakan fallback:', error);
                
                // FALLBACK 1: Redirect langsung
                window.location.href = url;
            }
        }

        // PERBAIKAN BESAR: Fungsi cetak struk dari modal - SOLUSI BARU
        function cetakStrukModal() {
            console.log('cetakStrukModal dipanggil, lastOpenedTransaksiId:', lastOpenedTransaksiId);
            
            if (lastOpenedTransaksiId && lastOpenedTransaksiId !== 'undefined' && lastOpenedTransaksiId !== 'null') {
                console.log('Mencetak struk untuk ID:', lastOpenedTransaksiId);
                
                // Set flag bahwa kita sedang mencetak dari modal
                isPrintingFromModal = true;
                
                // Simpan ID ke variabel lokal untuk menghindari masalah scope
                const transaksiIdToPrint = lastOpenedTransaksiId;
                console.log('ID yang akan dicetak:', transaksiIdToPrint);
                
                // Tutup modal terlebih dahulu
                $('#modalDetail').modal('hide');
                
                // PERBAIKAN: Gunakan setTimeout langsung tanpa event listener
                setTimeout(function() {
                    console.log('Setelah modal tertutup - Mencetak struk untuk:', transaksiIdToPrint);
                    cetakStruk(transaksiIdToPrint);
                    
                    // Reset flag setelah selesai mencetak
                    setTimeout(function() {
                        isPrintingFromModal = false;
                        lastOpenedTransaksiId = null;
                        $('#detailContent').html('');
                    }, 1000);
                    
                }, 500); // Delay lebih panjang untuk memastikan modal tertutup
                
            } else {
                console.error('ID transaksi tidak valid:', lastOpenedTransaksiId);
                alert('Tidak dapat menemukan ID transaksi. Silakan tutup modal dan buka kembali detail transaksi.');
            }
        }

        // Helper function untuk menampilkan error
        function showError(message) {
            $('#detailContent').html(`
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h6 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Kesalahan</h6>
                    <hr>
                    <p class="mb-0">${message}</p>
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="text-center mt-3">
                    <button class="btn btn-primary" onclick="location.reload()">
                        <i class="fas fa-redo"></i> Refresh Halaman
                    </button>
                </div>
            `);
        }

        // Helper function untuk badge metode bayar
        function getMetodeBayarBadge(metode) {
            if (!metode) return 'secondary';
            
            const method = metode.toLowerCase();
            if (method === 'tunai') return 'success';
            if (method === 'non tunai' || method === 'transfer' || method === 'debit' || method === 'kredit') return 'info';
            if (method === 'qris' || method === 'e-wallet') return 'warning';
            return 'secondary';
        }

        // Helper function untuk badge status
        function getStatusBadge(status) {
            if (!status) return 'secondary';
            
            const stat = status.toLowerCase();
            if (stat === 'selesai') return 'success';
            if (stat === 'diproses') return 'warning';
            if (stat === 'diantar') return 'info';
            if (stat === 'dibatalkan') return 'danger';
            return 'secondary';
        }

        // Helper functions
        function formatRupiah(angka) {
            if (!angka && angka !== 0) return '0';
            return new Intl.NumberFormat('id-ID').format(angka);
        }

        function formatDateTime(datetime) {
            if (!datetime) return '-';
            try {
                var date = new Date(datetime);
                if (isNaN(date.getTime())) return '-';
                return date.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                }) + ' ' + date.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            } catch (e) {
                return datetime;
            }
        }

        // Fungsi cetak laporan
        function cetakLaporan() {
            var tanggal = document.getElementById('tanggal').value;
            
            // Validasi tanggal
            if (!tanggal) {
                alert('Pilih tanggal terlebih dahulu!');
                return;
            }
            
            // Build URL dengan parameter
            var url = '<?= site_url("pos/cetak_laporan_harian") ?>?tanggal=' + tanggal;
            
            console.log('Membuka URL cetak:', url);
            
            // Buka jendela baru untuk cetak
            var printWindow = window.open(url, '_blank', 'width=800,height=600');
            
            // Fallback jika popup diblokir
            if (!printWindow || printWindow.closed || typeof printWindow.closed == 'undefined') {
                window.open(url, '_blank');
            }
        }

        // Fungsi export excel
        function exportExcel() {
            var tanggal = document.getElementById('tanggal').value;
            
            if (!tanggal) {
                alert('Pilih tanggal terlebih dahulu!');
                return;
            }
            
            var url = '<?= site_url("pos/export_excel_harian") ?>?tanggal=' + tanggal;
            
            console.log('Export Excel URL:', url);
            
            // Download file Excel
            window.location.href = url;
        }
    </script>
</body>
</html>