<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2">
                    <i class="bi bi-mortarboard me-1"></i>
                    Platform Barang Hilang dan Temuan Kampus
                </span>

                <h1 class="display-5 fw-bold mb-3">
                    Kehilangan atau Menemukan Barang?
                    <span class="text-primary">Temukan di Sini.</span>
                </h1>

                <p class="text-secondary fs-5 mb-4">
                    TemuKampus membantu mahasiswa melaporkan dan mencari
                    barang hilang maupun barang temuan di lingkungan kampus.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('/register') ?>"
                       class="btn btn-primary btn-lg rounded-pill px-4">
                        Mulai Sekarang
                    </a>

                    <a href="#daftar-barang"
                       class="btn btn-outline-primary btn-lg rounded-pill px-4">
                        Cari Barang
                    </a>
                </div>
            </div>

            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <div class="hero-icon">
                    <i class="bi bi-search"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="container py-4">
    <div class="row g-3">
        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-megaphone text-primary"></i>
                <h5>Laporkan Barang</h5>
                <p>Laporkan barang yang hilang atau ditemukan.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-search text-primary"></i>
                <h5>Cari Barang</h5>
                <p>Temukan informasi barang melalui satu platform.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-shield-check text-primary"></i>
                <h5>Verifikasi Admin</h5>
                <p>Setiap laporan diperiksa oleh admin kampus.</p>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Barang -->
<section class="container py-5" id="daftar-barang">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Laporan Barang</h2>
            <p class="text-secondary mb-0">
                Informasi barang hilang dan ditemukan di lingkungan kampus.
            </p>
        </div>
    </div>

    <!-- Search -->
    <div class="row g-2 mb-4">
        <div class="col-md-8">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" id="search-report"
                       class="form-control"
                       placeholder="Cari nama barang atau lokasi...">
            </div>
        </div>

        <div class="col-md-4">
            <select id="filter-type" class="form-select">
                <option value="">Semua Laporan</option>
                <option value="hilang">Barang Hilang</option>
                <option value="ditemukan">Barang Ditemukan</option>
            </select>
        </div>
    </div>

    <!-- Loading -->
    <div id="report-loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="text-secondary mt-2">Memuat laporan barang...</p>
    </div>

    <!-- Report List -->
    <div class="row g-4" id="report-list"></div>

    <!-- Empty State -->
    <div id="report-empty" class="text-center py-5 d-none">
        <i class="bi bi-inbox display-3 text-secondary"></i>
        <h5 class="mt-3">Belum Ada Laporan</h5>
        <p class="text-secondary">
            Belum ada laporan barang yang tersedia.
        </p>
    </div>

    <!-- Error State -->
    <div id="report-error" class="alert alert-warning d-none">
        Gagal memuat data laporan. Silakan coba muat ulang halaman.
    </div>
</section>

<?= $this->endSection() ?>
