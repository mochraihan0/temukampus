<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">

    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Dashboard Admin
        </span>

        <h2 class="fw-bold">
            Panel Administrasi TemuKampus
        </h2>

        <p class="text-secondary">
            Kelola laporan barang, klaim, dan pengguna kampus.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-clipboard-check text-primary"></i>
                <h5>Verifikasi Laporan</h5>
                <p>Periksa dan verifikasi laporan barang dari mahasiswa.</p>
                <a href="/admin/laporan" class="btn btn-primary rounded-pill">
                    Kelola Laporan
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-hand-thumbs-up text-primary"></i>
                <h5>Kelola Klaim</h5>
                <p>Periksa pengajuan klaim barang dari mahasiswa.</p>
                <a href="/admin/klaim" class="btn btn-outline-primary rounded-pill">
                    Kelola Klaim
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-people text-primary"></i>
                <h5>Data Pengguna</h5>
                <p>Lihat informasi pengguna TemuKampus.</p>
                <button class="btn btn-outline-primary rounded-pill" disabled>
                    Data Pengguna
                </button>
            </div>
        </div>

    </div>

</section>

<?= $this->endSection() ?>
