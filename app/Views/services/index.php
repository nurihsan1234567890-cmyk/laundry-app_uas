<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #495057;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3 bg-dark text-white">
                    <h5><i class="fas fa-tshirt"></i> Laundry App</h5>
                </div>
                <nav class="mt-3">
                    <a href="<?= base_url('/dashboard') ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="<?= base_url('/services') ?>" class="active">
                        <i class="fas fa-concierge-bell"></i> Layanan
                    </a>
                    <a href="<?= base_url('/customers') ?>">
                        <i class="fas fa-users"></i> Pelanggan
                    </a>
                    <a href="<?= base_url('/cart') ?>">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                    <a href="<?= base_url('/logout') ?>" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Kelola Layanan Laundry</h2>
                    <a href="<?= base_url('/services/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Layanan
                    </a>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Layanan</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Satuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach ($services as $service): 
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($service['name']) ?></td>
                                    <td><?= esc($service['description']) ?></td>
                                    <td>Rp <?= number_format($service['price'], 0, ',', '.') ?></td>
                                    <td><?= ucfirst($service['unit']) ?></td>
                                    <td>
                                        <a href="<?= base_url('/services/edit/' . $service['id']) ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= base_url('/services/delete/' . $service['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>