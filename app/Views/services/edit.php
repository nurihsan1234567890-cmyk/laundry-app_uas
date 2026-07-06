<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Edit Layanan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2>Edit Layanan Laundry</h2>

<form action="<?= base_url('/services/update/' . $service['id']) ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="name" class="form-label">Nama Layanan</label>
        <input type="text" class="form-control" id="name" name="name" 
               value="<?= old('name', $service['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="3"><?= old('description', $service['description']) ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="price" class="form-label">Harga (Rp)</label>
            <input type="number" class="form-control" id="price" name="price" 
                   value="<?= old('price', $service['price']) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="unit" class="form-label">Satuan</label>
            <select class="form-select" id="unit" name="unit" required>
                <option value="kg" <?= old('unit', $service['unit']) == 'kg' ? 'selected' : '' ?>>Kilogram (kg)</option>
                <option value="pcs" <?= old('unit', $service['unit']) == 'pcs' ? 'selected' : '' ?>>Pieces (pcs)</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= base_url('/services') ?>" class="btn btn-secondary">Kembali</a>
</form>
<?= $this->endSection() ?>