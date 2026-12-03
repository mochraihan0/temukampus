<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">

    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary mb-2">
            Dashboard Mahasiswa
        </span>

        <h2 class="fw-bold">
            Selamat Datang, <span id="dashboard-name">Mahasiswa</span>!
        </h2>

        <p class="text-secondary">
            Kelola laporan barang hilang dan temuan kamu melalui TemuKampus.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-plus-circle text-primary"></i>
                <h5>Buat Laporan</h5>
                <p>Laporkan barang yang hilang atau ditemukan.</p>
                <a href="/buat-laporan" class="btn btn-primary rounded-pill">
    Buat Laporan
</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-folder2-open text-primary"></i>
                <h5>Laporan Saya</h5>
                <p>Lihat dan kelola laporan barang milik kamu.</p>
                <a href="/laporan-saya" class="btn btn-outline-primary rounded-pill">
                    Laporan Saya
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="info-card">
                <i class="bi bi-hand-thumbs-up text-primary"></i>
                <h5>Klaim Barang</h5>
                <p>Pantau proses klaim barang yang kamu ajukan.</p>
               <a href="/klaim-saya" class="btn btn-outline-primary rounded-pill">
    Klaim Saya
</a>
            </div>
        </div>

    </div>

    <div class="mt-5">
        <h4 class="fw-bold">Informasi Akun</h4>
        <div class="bg-white border rounded-4 p-4">
            <p class="mb-2">
                <strong>Nama:</strong>
                <span id="user-name">-</span>
            </p>
            <p class="mb-0">
                <strong>Email:</strong>
                <span id="user-email">-</span>
            </p>
        </div>
    </div>

</section>

<?= $this->endSection() ?>
