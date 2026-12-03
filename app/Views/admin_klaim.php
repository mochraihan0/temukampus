<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="container py-5">
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Panel Admin
        </span>

        <h2 class="fw-bold">Kelola Klaim Barang</h2>

        <p class="text-secondary">
            Periksa pengajuan klaim dan proses pengembalian barang kepada pemiliknya.
        </p>
    </div>

    <div id="admin-claim-loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-secondary mt-2">Memuat pengajuan klaim...</p>
    </div>

    <div id="admin-claim-error" class="alert alert-danger d-none"></div>

    <div id="admin-claim-empty" class="text-center py-5 d-none">
        <i class="bi bi-hand-thumbs-up fs-1 text-secondary"></i>
        <h5 class="mt-3">Belum Ada Pengajuan Klaim</h5>
    </div>

    <div id="admin-claim-list" class="row g-4"></div>

    <a href="/dashboard/admin" class="btn btn-outline-secondary rounded-pill mt-4">
        Kembali ke Dashboard
    </a>
</section>

<?= $this->endSection() ?>
