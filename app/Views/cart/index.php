<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Keranjang Belanja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2>Keranjang Belanja</h2>

<?php if (!empty($cart)): ?>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Deskripsi</th>
            <th>Harga Satuan</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; foreach ($cart as $id => $item): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $item['name'] ?></td>
            <td><?= $item['description'] ?></td>
            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?> / <?= $item['unit'] ?></td>
            <td>
                <form method="POST" action="<?= base_url('/cart/update/' . $id) ?>" class="d-flex">
                    <?= csrf_field() ?>
                    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" 
                           min="1" class="form-control form-control-sm" style="width: 80px;">
                    <button type="submit" class="btn btn-sm btn-primary ms-2">Update</button>
                </form>
            </td>
            <td>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></td>
            <td>
                <a href="<?= base_url('/cart/remove/' . $id) ?>" class="btn btn-sm btn-danger" 
                   onclick="return confirm('Hapus item?')">
                    <i class="fas fa-trash"></i> Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" class="text-end">Total:</th>
            <th colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
    </tfoot>
</table>

<div class="mt-3">
    <a href="<?= base_url('/cart/destroy') ?>" class="btn btn-warning" 
       onclick="return confirm('Kosongkan keranjang?')">
        <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
    </a>
</div>
<?php else: ?>
<div class="alert alert-info">
    Keranjang belanja masih kosong. 
    <a href="<?= base_url('/services') ?>">Lihat layanan laundry</a>
</div>
<?php endif; ?>
<?= $this->endSection() ?>