<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="bg-white border rounded-4 shadow-sm p-4 p-md-5">

                <div class="text-center mb-4">
                    <div class="text-primary fs-1 mb-2">
                        <i class="bi bi-person-circle"></i>
                    </div>

                    <h3 class="fw-bold">Selamat Datang</h3>

                    <p class="text-secondary">
                        Masuk ke akun TemuKampus kamu.
                    </p>
                </div>

                <div id="login-alert" class="alert d-none"></div>

                <form id="login-form">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email"
                               id="login-email"
                               class="form-control form-control-lg"
                               placeholder="nama@email.com"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            Password
                        </label>

                        <input type="password"
                               id="login-password"
                               class="form-control form-control-lg"
                               placeholder="Masukkan password"
                               required>
                    </div>

                    <button type="submit"
                            id="login-button"
                            class="btn btn-primary btn-lg w-100 rounded-pill">
                        Masuk
                    </button>

                </form>

                <div class="text-center mt-4">
                    <p class="text-secondary mb-0">
                        Belum punya akun?
                        <a href="<?= base_url('/register') ?>"
                           class="fw-semibold text-primary">
                            Daftar sekarang
                        </a>
                    </p>
                </div>

            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>
