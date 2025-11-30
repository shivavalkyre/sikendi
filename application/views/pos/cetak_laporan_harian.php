<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian - <?= date('d/m/Y', strtotime($tanggal)) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #333; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary { margin-bottom: 20px; }
        .summary-box { 
            display: inline-block; 
            padding: 10px; 
            margin: 5px; 
            border: 1px solid #ddd; 
            border-radius: 5px;
            min-width: 150px;
        }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h2><?= $warung->nama_warung ?? 'WARUNG MAKAN' ?></h2>
        <p><?= $warung->alamat ?? 'Alamat Warung' ?> - Telp: <?= $warung->telepon ?? '-' ?></p>
        <h3>LAPORAN HARIAN</h3>
        <p>Tanggal: <?= date('d F Y', strtotime($tanggal)) ?></p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <strong>Total Transaksi:</strong><br>
            <?= number_format($summary->total_transaksi) ?>
        </div>
        <div class="summary-box">
            <strong>Total Penjualan:</strong><br>
            Rp <?= number_format($summary->total_penjualan, 0, ',', '.') ?>
        </div>
        <div class="summary-box">
            <strong>Rata-rata/Transaksi:</strong><br>
            Rp <?= number_format($summary->rata_rata_transaksi, 0, ',', '.') ?>
        </div>
    </div>

    <?php if(!empty($transaksi)): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Waktu</th>
                <th class="text-right">Total Harga</th>
                <th class="text-right">Total Bayar</th>
                <th class="text-right">Kembalian</th>
                <th>Metode Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; $total_all = 0; ?>
            <?php foreach($transaksi as $trx): ?>
            <?php $total_all += $trx->total_harga; ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $trx->no_transaksi ?></td>
                <td><?= date('H:i', strtotime($trx->tanggal_transaksi)) ?></td>
                <td class="text-right">Rp <?= number_format($trx->total_harga, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($trx->total_bayar, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($trx->kembalian, 0, ',', '.') ?></td>
                <td><?= $trx->metode_bayar ?></td>
                <td><?= ucfirst($trx->status_pesanan) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">TOTAL:</th>
                <th class="text-right">Rp <?= number_format($total_all, 0, ',', '.') ?></th>
                <th colspan="4"></th>
            </tr>
        </tfoot>
    </table>

    <!-- Menu Terlaris -->
    <?php if(!empty($menu_terlaris)): ?>
    <h4>10 Menu Terlaris</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th class="text-center">Terjual</th>
                <th class="text-right">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no_menu = 1; ?>
            <?php foreach($menu_terlaris as $menu): ?>
            <tr>
                <td class="text-center"><?= $no_menu++ ?></td>
                <td><?= $menu->nama_menu ?></td>
                <td class="text-center"><?= number_format($menu->total_terjual) ?></td>
                <td class="text-right">Rp <?= number_format($menu->total_pendapatan, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <?php else: ?>
    <p style="text-align: center; color: #666; font-style: italic;">
        Tidak ada transaksi pada tanggal <?= date('d/m/Y', strtotime($tanggal)) ?>
    </p>
    <?php endif; ?>

    <div class="footer">
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
        <p>Oleh: Sistem POS Warung Makan</p>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>