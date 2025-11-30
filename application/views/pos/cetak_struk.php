<!DOCTYPE html>
<html>
<head>
    <title>Struk <?= $transaksi->no_transaksi ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 10px; }
        .info { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 3px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .border-top { border-top: 1px dashed #000; }
    </style>
</head>
<body>
    <div class="header">
        <h3><?= $warung->nama_warung ?? 'WARUNG MAKAN' ?></h3>
        <p><?= $warung->alamat ?? 'Alamat Warung' ?></p>
        <p>Telp: <?= $warung->telepon ?? '-' ?></p>
    </div>
    
    <div class="info">
        <p>No: <?= $transaksi->no_transaksi ?></p>
        <p>Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi->tanggal_transaksi)) ?></p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($detail as $item): ?>
            <tr>
                <td><?= $item->nama_menu ?></td>
                <td class="text-center"><?= $item->jumlah ?></td>
                <td class="text-right"><?= number_format($item->harga, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($item->subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="border-top" style="margin-top: 10px; padding-top: 10px;">
        <table>
            <tr>
                <td>Total Harga:</td>
                <td class="text-right">Rp <?= number_format($transaksi->total_harga, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Total Bayar:</td>
                <td class="text-right">Rp <?= number_format($transaksi->total_bayar, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Kembalian:</td>
                <td class="text-right">Rp <?= number_format($transaksi->kembalian, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td>Metode Bayar:</td>
                <td class="text-right"><?= $transaksi->metode_bayar ?></td>
            </tr>
        </table>
    </div>
    
    <div class="text-center" style="margin-top: 20px;">
        <p>*** Terima Kasih ***</p>
    </div>
    
    <script>
        window.print();
    </script>
</body>
</html>