
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold">Buat Laporan Barang</h2>
        <p class="text-secondary">
            Isi informasi barang hilang atau barang yang kamu temukan.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div id="report-alert" class="alert d-none"></div>

            <form id="create-report-form">

                <div class="mb-3">
                    <label for="report-type" class="form-label">
                        Jenis Laporan
                    </label>
                    <select class="form-select" id="report-type" required>
                        <option value="">Pilih jenis laporan</option>
                        <option value="hilang">Barang Hilang</option>
                        <option value="ditemukan">Barang Ditemukan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="report-category" class="form-label">
                        Kategori Barang
                    </label>
                    <select class="form-select" id="report-category" required>
                        <option value="">Memuat kategori...</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="report-name" class="form-label">
                        Nama Barang
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="report-name"
                        placeholder="Contoh: Dompet hitam"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="report-description" class="form-label">
                        Deskripsi Barang
                    </label>
                    <textarea
                        class="form-control"
                        id="report-description"
                        rows="4"
                        placeholder="Jelaskan ciri-ciri barang..."
                        required
                    ></textarea>
                </div>

                <div class="mb-3">
                    <label for="report-location" class="form-label">
                        Lokasi Kejadian
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="report-location"
                        placeholder="Contoh: Gedung Fakultas Teknik"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="report-date" class="form-label">
                        Tanggal Kejadian
                    </label>
                    <input
                        type="date"
                        class="form-control"
                        id="report-date"
                        required
                    >
                </div>

                <div class="d-flex gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary rounded-pill px-4"
                        id="create-report-button"
                    >
                        Kirim Laporan
                    </button>

                    <a
                        href="/dashboard/mahasiswa"
                        class="btn btn-outline-secondary rounded-pill px-4"
                    >
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
