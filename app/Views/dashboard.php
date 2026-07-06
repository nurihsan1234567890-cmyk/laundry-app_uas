<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Laundry App</title>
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
        .sidebar a:hover {
            background: #495057;
        }
        .card-stat {
            border-left: 4px solid;
        }
        .card-stat.primary { border-left-color: #007bff; }
        .card-stat.success { border-left-color: #28a745; }
        .card-stat.info { border-left-color: #17a2b8; }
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
                    <a href="<?= base_url('/dashboard') ?>" class="<?= uri_string() == 'dashboard' ? 'active bg-primary' : '' ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="<?= base_url('/services') ?>" class="<?= uri_string() == 'services' ? 'active bg-primary' : '' ?>">
                        <i class="fas fa-concierge-bell"></i> Layanan
                    </a>
                    <a href="<?= base_url('/customers') ?>" class="<?= uri_string() == 'customers' ? 'active bg-primary' : '' ?>">
                        <i class="fas fa-users"></i> Pelanggan
                    </a>
                    <a href="<?= base_url('/cart') ?>" class="<?= uri_string() == 'cart' ? 'active bg-primary' : '' ?>">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                    </a>
                    <a href="<?= base_url('/logout') ?>" class="text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <h2>Dashboard</h2>
                <hr>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-stat primary">
                            <div class="card-body">
                                <h5 class="text-muted">Total Layanan</h5>
                                <h2><?= $totalServices ?? 0 ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-stat success">
                            <div class="card-body">
                                <h5 class="text-muted">Total Pelanggan</h5>
                                <h2><?= $totalCustomers ?? 0 ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-stat info">
                            <div class="card-body">
                                <h5 class="text-muted">Transaksi Hari Ini</h5>
                                <h2><?= $todayTransactions ?? 0 ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h4>Selamat Datang, <?= session()->get('name') ?>!</h4>
                    <p>Sistem Manajemen Laundry</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>