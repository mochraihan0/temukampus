<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <div class="text-primary mb-3">
                            <i class="bi bi-person-plus display-4"></i>
                        </div>

                        <h3 class="fw-bold">Buat Akun TemuKampus</h3>

                        <p class="text-secondary">
                            Daftar untuk melaporkan dan mengklaim barang.
                        </p>
                    </div>

                    <div id="register-alert" class="alert d-none"></div>

                    <form id="register-form">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="register-nama"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control"
                                   id="register-email"
                                   placeholder="nama@email.com"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="register-password"
                                   placeholder="Minimal 8 karakter"
                                   minlength="8"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="register-confirm-password"
                                   placeholder="Ulangi password"
                                   minlength="8"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100 rounded-pill py-2"
                                id="register-button">
                            Daftar Sekarang
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        <span class="text-secondary">
                            Sudah punya akun?
                        </span>

                        <a href="<?= base_url('/login') ?>"
                           class="text-primary fw-semibold text-decoration-none">
                            Masuk
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>
