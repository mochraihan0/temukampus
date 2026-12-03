<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary mb-2">
                Dashboard Mahasiswa
            </span>
            <h2 class="fw-bold">Laporan Saya</h2>
            <p class="text-secondary mb-0">
                Daftar laporan barang hilang dan temuan yang pernah kamu buat.
            </p>
        </div>
        <a href="/buat-laporan" class="btn btn-primary rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> Buat Laporan
        </a>
    </div>

    <div id="my-report-loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-secondary mt-2">Memuat laporan...</p>
    </div>

    <div id="my-report-error" class="alert alert-danger d-none"></div>

    <div id="my-report-empty" class="text-center py-5 d-none">
        <i class="bi bi-folder2-open fs-1 text-secondary"></i>
        <h5 class="mt-3">Belum Ada Laporan</h5>
        <p class="text-secondary">
            Kamu belum membuat laporan barang.
        </p>
    </div>

    <div id="my-report-list" class="row g-4"></div>
</section>

<?= $this->endSection() ?>
