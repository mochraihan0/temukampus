<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="container py-5">
    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Dashboard Mahasiswa
        </span>
        <h2 class="fw-bold">Klaim Saya</h2>
        <p class="text-secondary">
            Pantau status pengajuan klaim barang yang kamu ajukan.
        </p>
    </div>

    <div id="my-claims-loading" class="text-center py-5">
        <div class="spinner-border text-primary"></div>
        <p class="text-secondary mt-2">Memuat data klaim...</p>
    </div>

    <div id="my-claims-error" class="alert alert-danger d-none"></div>

    <div id="my-claims-empty" class="text-center py-5 d-none">
        <i class="bi bi-hand-thumbs-up fs-1 text-secondary"></i>
        <h5 class="mt-3">Belum Ada Pengajuan Klaim</h5>
        <p class="text-secondary">
            Kamu belum mengajukan klaim barang temuan.
        </p>
        <a href="/" class="btn btn-primary rounded-pill">
            Cari Barang
        </a>
    </div>

    <div id="my-claims-list" class="row g-4"></div>
</section>

<?= $this->endSection() ?>
