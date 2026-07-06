<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tambah Pelanggan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h2>Tambah Pelanggan</h2>

<form action="<?= base_url('/customers/store') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" class="form-control" id="name" name="name" 
               value="<?= old('name') ?>" required>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control" id="phone" name="phone" 
               value="<?= old('phone') ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" 
               value="<?= old('email') ?>">
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="3"><?= old('address') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= base_url('/customers') ?>" class="btn btn-secondary">Kembali</a>
</form>
<?= $this->endSection() ?>