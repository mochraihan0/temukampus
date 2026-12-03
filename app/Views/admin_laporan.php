<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="container py-5">
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Panel Admin
        </span>
        <h2 class="fw-bold">Verifikasi Laporan</h2>
        <p class="text-secondary">
            Periksa laporan barang hilang dan temuan dari mahasiswa.
        </p>
    </div>

    <div id="admin-report-loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-secondary mt-2">Memuat laporan...</p>
    </div>

    <div id="admin-report-error" class="alert alert-danger d-none"></div>

    <div id="admin-report-empty" class="text-center py-5 d-none">
        <i class="bi bi-clipboard-check fs-1 text-secondary"></i>
        <h5 class="mt-3">Belum Ada Laporan</h5>
    </div>

    <div id="admin-report-list" class="row g-4"></div>

    <a href="/dashboard/admin" class="btn btn-outline-secondary rounded-pill mt-4">
        Kembali ke Dashboard
    </a>
</section>

<?= $this->endSection() ?>
