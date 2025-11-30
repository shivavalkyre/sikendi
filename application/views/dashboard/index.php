<div class="welcome-section">
    <div class="welcome-content">
        <h1>Selamat Datang di POS Warung KENDA</h1>
        <h3>Sistem Kasir Modern untuk Warung Makan Anda</h3>
        <p>Kelola transaksi, menu, bahan baku, dan laporan keuangan dengan mudah dan efisien</p>
    </div>
</div>

<!-- Statistik Cepat -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number"><?= number_format($total_menu) ?></div>
        <div class="stat-label">Total Menu</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-utensils me-1"></i> Terdaftar
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?= number_format($total_transaksi_hari_ini) ?></div>
        <div class="stat-label">Transaksi Hari Ini</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-shopping-cart me-1"></i> Aktif
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number">Rp <?= number_format($total_penjualan_hari_ini, 0, ',', '.') ?></div>
        <div class="stat-label">Pendapatan Hari Ini</div>
        <div class="stat-trend trend-up">
            <i class="fas fa-chart-line me-1"></i> Revenue
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-number"><?= count($bahan_habis) ?></div>
        <div class="stat-label">Bahan Habis</div>
        <div class="stat-trend trend-down">
            <i class="fas fa-exclamation-triangle me-1"></i> Perlu Restock
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Chart Penjualan -->
        <div class="card chart-card">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Grafik Penjualan 7 Hari Terakhir
                </h5>
            </div>
            <div class="card-body">
                <div id="salesChart" style="height: 300px;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <!-- Aktivitas Terbaru -->
        <div class="card activity-card">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-history me-2"></i>Transaksi Terbaru
                </h5>
            </div>
            <div class="card-body">
                <?php if ($transaksi_terbaru): ?>
                    <?php foreach ($transaksi_terbaru as $transaksi): ?>
                        <div class="activity-item">
                            <div class="activity-time">
                                <?= date('H:i', strtotime($transaksi->tanggal_transaksi)) ?>
                            </div>
                            <div class="activity-content">
                                <strong><?= $transaksi->no_transaksi ?></strong>
                                <div class="text-muted small">
                                    Rp <?= number_format($transaksi->total_harga, 0, ',', '.') ?> • 
                                    <?= ucfirst($transaksi->metode_bayar) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-receipt fa-2x mb-2"></i>
                        <p>Belum ada transaksi hari ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Bahan Habis -->
        <div class="card activity-card mt-3">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Bahan Baku Habis
                </h5>
            </div>
            <div class="card-body">
                <?php if ($bahan_habis): ?>
                    <?php foreach ($bahan_habis as $bahan): ?>
                        <div class="activity-item">
                            <div class="activity-time bg-danger">
                                <i class="fas fa-times"></i>
                            </div>
                            <div class="activity-content">
                                <strong><?= $bahan->nama_bahan ?></strong>
                                <div class="text-danger small">
                                    Stok: <?= number_format($bahan->stok, 2) ?> <?= $bahan->satuan ?>
                                </div>
                                <?php if ($bahan->menu_terdampak): ?>
                                    <div class="text-warning small">
                                        Mengganggu: <?= $bahan->menu_terdampak ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-success py-3">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p>Semua bahan baku tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Menu Populer -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-fire me-2"></i>Menu Populer Hari Ini
                </h5>
            </div>
            <div class="card-body">
                <?php if ($menu_populer): ?>
                    <?php foreach ($menu_populer as $index => $menu): ?>
                        <div class="activity-item">
                            <div class="activity-time bg-primary text-white">
                                #<?= $index + 1 ?>
                            </div>
                            <div class="activity-content">
                                <strong><?= $menu->nama_menu ?></strong>
                                <div class="text-muted small">
                                    Terjual: <?= number_format($menu->total_terjual) ?> porsi • 
                                    Rp <?= number_format($menu->total_pendapatan, 0, ',', '.') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-utensils fa-2x mb-2"></i>
                        <p>Belum ada penjualan menu hari ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-clock me-2"></i>Menu Hampir Habis
                </h5>
            </div>
            <div class="card-body">
                <?php if ($menu_hampir_habis): ?>
                    <?php foreach ($menu_hampir_habis as $menu): ?>
                        <div class="activity-item">
                            <div class="activity-time bg-warning text-dark">
                                <i class="fas fa-exclamation"></i>
                            </div>
                            <div class="activity-content">
                                <strong><?= $menu->nama_menu ?></strong>
                                <div class="text-warning small">
                                    Stok: <?= number_format($menu->stok_tersedia) ?> porsi
                                </div>
                                <div class="text-muted small">
                                    Minimal: <?= number_format($menu->stok_minimal) ?> porsi
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-success py-3">
                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                        <p>Semua menu tersedia dengan baik</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="section-title mb-0">
                    <i class="fas fa-bolt me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <a href="<?= site_url('kasir') ?>" class="btn btn-kenda-red w-100 py-3">
                            <i class="fas fa-cash-register fa-2x mb-2"></i><br>
                            POS Transaksi
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="<?= site_url('pos/menu') ?>" class="btn btn-kenda w-100 py-3">
                            <i class="fas fa-utensils fa-2x mb-2"></i><br>
                            Kelola Menu
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="<?= site_url('pos/bahan_baku') ?>" class="btn btn-kenda w-100 py-3">
                            <i class="fas fa-boxes fa-2x mb-2"></i><br>
                            Kelola Bahan Baku
                        </a>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <a href="<?= site_url('pos/laporan') ?>" class="btn btn-kenda w-100 py-3">
                            <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                            Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize chart
    var chartDom = document.getElementById('salesChart');
    var myChart = echarts.init(chartDom);
    
    var option = {
        tooltip: {
            trigger: 'axis',
            formatter: function(params) {
                return params[0].name + '<br/>' +
                       'Penjualan: Rp ' + params[0].value.toLocaleString('id-ID');
            }
        },
        xAxis: {
            type: 'category',
            data: <?= json_encode($chart_hari) ?>
        },
        yAxis: {
            type: 'value',
            axisLabel: {
                formatter: 'Rp {value}'
            }
        },
        series: [{
            data: <?= json_encode($chart_penjualan) ?>,
            type: 'bar',
            itemStyle: {
                color: '#ff0000'
            }
        }]
    };
    
    myChart.setOption(option);
    
    // Handle window resize
    window.addEventListener('resize', function() {
        myChart.resize();
    });
});
</script>