<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Harian_<?= $tanggal ?>.xls");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Harian <?= $tanggal ?></title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Harian</h2>
    <p>Tanggal: <?= date('d F Y', strtotime($tanggal)) ?></p>
    
    <?php if(!empty($transaksi)): ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Waktu</th>
                <th>Total Harga</th>
                <th>Total Bayar</th>
                <th>Kembalian</th>
                <th>Metode Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; $total_all = 0; ?>
            <?php foreach($transaksi as $trx): ?>
            <?php $total_all += $trx->total_harga; ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $trx->no_transaksi ?></td>
                <td><?= date('H:i', strtotime($trx->tanggal_transaksi)) ?></td>
                <td class="text-right">Rp <?= number_format($trx->total_harga, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($trx->total_bayar, 0, ',', '.') ?></td>
                <td class="text-right">Rp <?= number_format($trx->kembalian, 0, ',', '.') ?></td>
                <td><?= $trx->metode_bayar ?></td>
                <td><?= $trx->status_pesanan ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">TOTAL</th>
                <th class="text-right">Rp <?= number_format($total_all, 0, ',', '.') ?></th>
                <th colspan="4"></th>
            </tr>
        </tfoot>
    </table>
    <?php else: ?>
    <p>Tidak ada transaksi pada tanggal <?= $tanggal ?></p>
    <?php endif; ?>
</body>
</html>