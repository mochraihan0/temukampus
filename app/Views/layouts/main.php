<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'TemuKampus') ?> | TemuKampus</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= base_url('/') ?>">
            <i class="bi bi-search me-2"></i>TemuKampus
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/#daftar-barang') ?>">
                        Cari Barang
                    </a>
                </li>

                <li class="nav-item" id="login-menu">
                    <a class="nav-link" href="<?= base_url('/login') ?>">Masuk</a>
                </li>

                <li class="nav-item" id="register-menu">
                    <a class="btn btn-primary px-3 rounded-pill"
                       href="<?= base_url('/register') ?>">
                        Daftar Sekarang
                    </a>
                </li>

                <li class="nav-item" id="dashboard-menu" style="display: none;">
                    <a class="btn btn-outline-primary rounded-pill px-3"
                       id="dashboard-link" href="#">
                        <i class="bi bi-grid me-1"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item" id="logout-menu" style="display: none;">
                    <button type="button"
                            class="btn btn-outline-danger rounded-pill px-3"
                            id="logout-button">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Keluar
                    </button>
                </li>

            </ul>
        </div>
    </div>
</nav>

    <!-- Main Content -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5 py-4">
        <div class="container text-center">
            <h5 class="fw-bold text-primary">TemuKampus</h5>
            <p class="text-secondary mb-2">
                Sistem Informasi Barang Hilang dan Temuan Berbasis Web
            </p>
            <small class="text-secondary">
                &copy; <?= date('Y') ?> TemuKampus. All rights reserved.
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>
