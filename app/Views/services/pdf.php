<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Layanan Laundry</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>DAFTAR LAYANAN LAUNDRY</h2>
    <p style="text-align: center;">Laundry Bersih Wangi</p>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Layanan</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($services as $service): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $service['name'] ?></td>
                <td><?= $service['description'] ?></td>
                <td>Rp <?= number_format($service['price'], 0, ',', '.') ?></td>
                <td><?= $service['unit'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>