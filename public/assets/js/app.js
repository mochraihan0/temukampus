document.addEventListener("DOMContentLoaded", function () {
  // ==================================
  // NAVBAR DAN LOGOUT
  // ==================================

  const tokenNavbar = localStorage.getItem("temukampus_token");

  const loginMenu = document.getElementById("login-menu");
  const registerMenu = document.getElementById("register-menu");
  const dashboardMenu = document.getElementById("dashboard-menu");
  const dashboardLink = document.getElementById("dashboard-link");
  const logoutMenu = document.getElementById("logout-menu");
  const logoutButton = document.getElementById("logout-button");

  function showLoggedInNavbar(role) {
    if (loginMenu) loginMenu.style.display = "none";
    if (registerMenu) registerMenu.style.display = "none";
    if (dashboardMenu) dashboardMenu.style.display = "block";
    if (logoutMenu) logoutMenu.style.display = "block";

    if (dashboardLink) {
      dashboardLink.href =
        role === "admin" ? "/dashboard/admin" : "/dashboard/mahasiswa";
    }
  }

  async function checkNavbarLogin() {
    if (!tokenNavbar) return;

    try {
      const response = await fetch("/api/me", {
        headers: {
          Authorization: "Bearer " + tokenNavbar,
        },
      });

      const result = await response.json();

      if (!response.ok || result.status !== "success") {
        localStorage.removeItem("temukampus_token");
        localStorage.removeItem("temukampus_user_id");
        return;
      }

      showLoggedInNavbar(result.data.role);
    } catch (error) {
      console.error("Gagal memeriksa login Navbar:", error);
    }
  }

  checkNavbarLogin();

  if (logoutButton) {
    logoutButton.addEventListener("click", async function () {
      const token = localStorage.getItem("temukampus_token");

      logoutButton.disabled = true;
      logoutButton.textContent = "Memproses...";

      try {
        if (token) {
          await fetch("/api/logout", {
            method: "POST",
            headers: {
              Authorization: "Bearer " + token,
            },
          });
        }
      } catch (error) {
        console.error("Logout API gagal:", error);
      } finally {
        localStorage.removeItem("temukampus_token");
        window.location.href = "/";
      }
    });
  }

  // ==================================
  // LOGIN MAHASISWA DAN ADMIN
  // ==================================

  const loginForm = document.getElementById("login-form");

  if (loginForm) {
    loginForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const email = document.getElementById("login-email").value.trim();
      const password = document.getElementById("login-password").value;
      const alertBox = document.getElementById("login-alert");
      const button = document.getElementById("login-button");

      button.disabled = true;
      button.textContent = "Memproses...";

      alertBox.className = "alert d-none";

      try {
        const response = await fetch("/api/login", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            email: email,
            password: password,
          }),
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Login gagal.");
        }

        const token = result.token || result.data?.token;

        if (!token) {
          throw new Error("Token login tidak ditemukan.");
        }

        // Simpan token pada browser.
        localStorage.setItem("temukampus_token", token);

        // Ambil profil pengguna.
        const profileResponse = await fetch("/api/me", {
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const profileResult = await profileResponse.json();

        if (!profileResponse.ok || profileResult.status !== "success") {
          throw new Error("Gagal mengambil profil pengguna.");
        }

        const user = profileResult.data;

        // Simpan ID pengguna untuk kebutuhan fitur klaim.
        localStorage.setItem("temukampus_user_id", user.id);

        if (user.role === "admin") {
          window.location.href = "/dashboard/admin";
        } else if (user.role === "mahasiswa") {
          window.location.href = "/dashboard/mahasiswa";
        } else {
          throw new Error("Role pengguna tidak dikenali.");
        }
      } catch (error) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = error.message;
      } finally {
        button.disabled = false;
        button.textContent = "Masuk";
      }
    });
  }

  // ==================================
  // PROTEKSI DASHBOARD
  // ==================================

  const currentPath = window.location.pathname;

  const isDashboardPage =
    currentPath === "/dashboard/admin" ||
    currentPath === "/dashboard/mahasiswa";

  if (isDashboardPage) {
    const token = localStorage.getItem("temukampus_token");

    const isAdminPage = currentPath === "/dashboard/admin";

    async function checkDashboardAccess() {
      if (!token) {
        window.location.href = "/login";
        return;
      }

      try {
        const response = await fetch("/api/me", {
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          localStorage.removeItem("temukampus_token");
          window.location.href = "/login";
          return;
        }

        const user = result.data;

        if (isAdminPage && user.role !== "admin") {
          window.location.href = "/dashboard/mahasiswa";
          return;
        }

        if (!isAdminPage && user.role !== "mahasiswa") {
          window.location.href = "/dashboard/admin";
          return;
        }

        const dashboardName = document.getElementById("dashboard-name");

        if (dashboardName) {
          dashboardName.textContent = user.nama;
        }

        const userName = document.getElementById("user-name");
        const userEmail = document.getElementById("user-email");

        if (userName) userName.textContent = user.nama;
        if (userEmail) userEmail.textContent = user.email;
      } catch (error) {
        console.error(error);
        window.location.href = "/login";
      }
    }

    checkDashboardAccess();
  }

  // ==================================
  // DAFTAR LAPORAN DI BERANDA
  // ==================================

  const reportList = document.getElementById("report-list");

  if (reportList) {
    const loading = document.getElementById("report-loading");
    const empty = document.getElementById("report-empty");
    const error = document.getElementById("report-error");
    const searchInput = document.getElementById("search-report");
    const filterType = document.getElementById("filter-type");

    let reports = [];

    async function loadReports() {
      loading.classList.remove("d-none");
      empty.classList.add("d-none");
      error.classList.add("d-none");

      try {
        const response = await fetch("/api/reports");
        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error("Gagal mengambil data laporan.");
        }

        reports = result.data || [];
        renderReports();
      } catch (err) {
        console.error(err);
        error.classList.remove("d-none");
      } finally {
        loading.classList.add("d-none");
      }
    }

    function renderReports() {
      const keyword = searchInput.value.toLowerCase().trim();
      const type = filterType.value;

      const filteredReports = reports.filter((report) => {
        const name = (report.nama_barang || "").toLowerCase();
        const location = (report.lokasi || "").toLowerCase();

        const matchesKeyword =
          name.includes(keyword) || location.includes(keyword);

        const matchesType = !type || report.jenis_laporan === type;

        return matchesKeyword && matchesType;
      });

      reportList.innerHTML = "";

      if (filteredReports.length === 0) {
        empty.classList.remove("d-none");
        return;
      }

      empty.classList.add("d-none");

      filteredReports.forEach((report) => {
        const isLost = report.jenis_laporan === "hilang";
        const currentToken = localStorage.getItem("temukampus_token");
        const currentUserId = localStorage.getItem("temukampus_user_id");

        const canClaim =
          !isLost &&
          currentToken &&
          currentUserId &&
          Number(report.user_id) !== Number(currentUserId);

        const typeLabel = isLost ? "Barang Hilang" : "Barang Ditemukan";
        const typeClass = isLost
          ? "bg-danger-subtle text-danger"
          : "bg-success-subtle text-success";

        const icon = isLost ? "bi-exclamation-circle" : "bi-check-circle";

        const card = document.createElement("div");
        card.className = "col-md-6 col-lg-4";

        card.innerHTML = `
                <div class="report-card">
                    <div class="report-icon">
                        <i class="bi ${icon}"></i>
                    </div>

                    <span class="badge ${typeClass} mb-3">
                        ${typeLabel}
                    </span>

                    <h5>${escapeHTML(report.nama_barang || "Tanpa nama")}</h5>

                    <p class="text-secondary small mb-2">
                        <i class="bi bi-geo-alt me-1"></i>
                        ${escapeHTML(report.lokasi || "-")}
                    </p>

                    <p class="text-secondary small mb-2">
                        <i class="bi bi-calendar me-1"></i>
                        ${escapeHTML(report.tanggal_kejadian || "-")}
                    </p>

                    <p class="text-secondary mb-0">
                        ${escapeHTML(report.deskripsi || "Tidak ada deskripsi.")}
                    </p>
                    ${
                      canClaim
                        ? `
      <button
        class="btn btn-primary btn-sm rounded-pill mt-3"
        data-claim-report="${report.id}">
        <i class="bi bi-hand-thumbs-up me-1"></i>
        Ajukan Klaim
      </button>
    `
                        : ""
                    }
                </div>
            `;

        reportList.appendChild(card);
      });
    }

    function escapeHTML(value) {
      return String(value).replace(
        /[&<>"']/g,
        (char) =>
          ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;",
          })[char],
      );
    }

    searchInput.addEventListener("input", renderReports);
    filterType.addEventListener("change", renderReports);

    loadReports();
  }

  // ==================================
  // REGISTRASI MAHASISWA
  // ==================================

  const registerForm = document.getElementById("register-form");

  if (registerForm) {
    registerForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const nama = document.getElementById("register-nama").value.trim();
      const email = document.getElementById("register-email").value.trim();
      const password = document.getElementById("register-password").value;
      const confirmPassword = document.getElementById(
        "register-confirm-password",
      ).value;

      const alertBox = document.getElementById("register-alert");
      const button = document.getElementById("register-button");

      if (password !== confirmPassword) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = "Konfirmasi password tidak cocok.";
        return;
      }

      button.disabled = true;
      button.textContent = "Memproses...";

      alertBox.className = "alert d-none";

      try {
        const response = await fetch("/api/register", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            nama: nama,
            email: email,
            password: password,
          }),
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Registrasi gagal.");
        }

        alertBox.className = "alert alert-success";
        alertBox.textContent = "Registrasi berhasil! Silakan masuk.";

        registerForm.reset();

        setTimeout(function () {
          window.location.href = "/login";
        }, 1500);
      } catch (error) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = error.message;
      } finally {
        button.disabled = false;
        button.textContent = "Daftar Sekarang";
      }
    });
  }

  // ==================================
  // FORM BUAT LAPORAN
  // ==================================

  const createReportForm = document.getElementById("create-report-form");

  if (createReportForm) {
    const categorySelect = document.getElementById("report-category");

    async function loadCategories() {
      try {
        const response = await fetch("/api/categories");
        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error("Gagal mengambil kategori.");
        }

        categorySelect.innerHTML =
          '<option value="">Pilih kategori barang</option>';

        result.data.forEach((category) => {
          const option = document.createElement("option");
          option.value = category.id;
          option.textContent = category.nama_kategori;
          categorySelect.appendChild(option);
        });
      } catch (error) {
        console.error(error);
        categorySelect.innerHTML =
          '<option value="">Gagal memuat kategori</option>';
      }
    }

    loadCategories();

    // PROSES KIRIM LAPORAN
    createReportForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const token = localStorage.getItem("temukampus_token");
      const alertBox = document.getElementById("report-alert");
      const button = document.getElementById("create-report-button");

      if (!token) {
        window.location.href = "/login";
        return;
      }

      const data = {
        category_id: document.getElementById("report-category").value,
        jenis_laporan: document.getElementById("report-type").value,
        nama_barang: document.getElementById("report-name").value.trim(),
        deskripsi: document.getElementById("report-description").value.trim(),
        lokasi: document.getElementById("report-location").value.trim(),
        tanggal_kejadian: document.getElementById("report-date").value,
      };

      button.disabled = true;
      button.textContent = "Mengirim...";
      alertBox.className = "alert d-none";

      try {
        const response = await fetch("/api/reports", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            Authorization: "Bearer " + token,
          },
          body: JSON.stringify(data),
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(
            result.messages
              ? Object.values(result.messages).join(" ")
              : result.message || "Laporan gagal dikirim.",
          );
        }

        alertBox.className = "alert alert-success";
        alertBox.textContent =
          "Laporan berhasil dikirim dan menunggu verifikasi admin.";

        createReportForm.reset();
      } catch (error) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = error.message;
      } finally {
        button.disabled = false;
        button.textContent = "Kirim Laporan";
      }
    });
  }

  // ==================================
  // DAFTAR LAPORAN SAYA
  // ==================================

  const myReportList = document.getElementById("my-report-list");

  if (myReportList) {
    const loading = document.getElementById("my-report-loading");
    const empty = document.getElementById("my-report-empty");
    const errorBox = document.getElementById("my-report-error");

    function escapeMyReportHTML(value) {
      return String(value ?? "").replace(/[&<>"']/g, function (char) {
        return {
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#039;",
        }[char];
      });
    }

    async function loadMyReports() {
      const token = localStorage.getItem("temukampus_token");

      if (!token) {
        window.location.href = "/login";
        return;
      }

      try {
        const response = await fetch("/api/my-reports", {
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Gagal mengambil laporan.");
        }

        loading.classList.add("d-none");

        if (!result.data || result.data.length === 0) {
          empty.classList.remove("d-none");
          return;
        }

        myReportList.innerHTML = result.data
          .map((report) => {
            const statusClass = {
              menunggu: "bg-warning text-dark",
              disetujui: "bg-success",
              ditolak: "bg-danger",
            };

            const statusBarang = {
              tersedia: "Tersedia",
              dalam_klaim: "Dalam proses klaim",
              dikembalikan: "Sudah dikembalikan",
            };

            const statusLabel = {
              menunggu: "Menunggu Verifikasi",
              disetujui: "Disetujui",
              ditolak: "Ditolak",
            };

            return `
            <div class="col-md-6">
              <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                  <div class="d-flex justify-content-between gap-2 mb-3">
                    <span class="badge ${report.jenis_laporan === "hilang" ? "bg-danger-subtle text-danger" : "bg-primary-subtle text-primary"}">
                      ${report.jenis_laporan === "hilang" ? "Barang Hilang" : "Barang Ditemukan"}
                    </span>
                    <span class="badge ${statusClass[report.status_verifikasi] || "bg-secondary"}">
                      ${statusLabel[report.status_verifikasi] || escapeMyReportHTML(report.status_verifikasi)}
                    </span>
                  </div>

                  <h5 class="fw-bold">
                    ${escapeMyReportHTML(report.nama_barang)}
                  </h5>

                  <p class="text-secondary small mb-2">
                    ${escapeMyReportHTML(report.nama_kategori)}
                  </p>

                  <p class="mb-2">
                    ${escapeMyReportHTML(report.deskripsi)}
                  </p>

                  <hr>

                  <p class="small mb-1">
                    <i class="bi bi-geo-alt me-1"></i>
                    ${escapeMyReportHTML(report.lokasi)}
                  </p>

                  <p class="small mb-2">
                    <i class="bi bi-calendar me-1"></i>
                    ${escapeMyReportHTML(report.tanggal_kejadian)}
                  </p>

                  <p class="small mb-3">
                    Status barang:
                    <strong>${statusBarang[report.status_barang] || escapeMyReportHTML(report.status_barang)}</strong>
                  </p>

                  ${
                    report.catatan_admin
                      ? `
                    <div class="alert alert-light border small mb-3">
                      <strong>Catatan Admin:</strong><br>
                      ${escapeMyReportHTML(report.catatan_admin)}
                    </div>
                  `
                      : ""
                  }

                  ${
                    report.status_verifikasi === "menunggu"
                      ? `
                    <button
                      class="btn btn-outline-danger btn-sm rounded-pill delete-my-report"
                      data-id="${escapeMyReportHTML(report.id)}">
                      <i class="bi bi-trash me-1"></i> Hapus Laporan
                    </button>
                  `
                      : ""
                  }
                </div>
              </div>
            </div>
          `;
          })
          .join("");
      } catch (error) {
        loading.classList.add("d-none");
        errorBox.textContent = error.message;
        errorBox.classList.remove("d-none");
      }
    }

    myReportList.addEventListener("click", async function (event) {
      const button = event.target.closest(".delete-my-report");

      if (!button) return;

      const reportId = button.dataset.id;

      if (!confirm("Yakin ingin menghapus laporan ini?")) return;

      const token = localStorage.getItem("temukampus_token");

      try {
        const response = await fetch("/api/reports/" + reportId, {
          method: "DELETE",
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Gagal menghapus laporan.");
        }

        alert("Laporan berhasil dihapus.");
        loadMyReports();
      } catch (error) {
        alert(error.message);
      }
    });

    loadMyReports();
  }

  // ==================================
  // DAFTAR KLAIM SAYA
  // ==================================

  const myClaimsList = document.getElementById("my-claims-list");

  if (myClaimsList) {
    const loading = document.getElementById("my-claims-loading");
    const empty = document.getElementById("my-claims-empty");
    const errorBox = document.getElementById("my-claims-error");

    function escapeClaimHTML(value) {
      return String(value ?? "").replace(/[&<>"']/g, function (char) {
        return {
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#039;",
        }[char];
      });
    }

    async function loadMyClaims() {
      const token = localStorage.getItem("temukampus_token");

      if (!token) {
        window.location.href = "/login";
        return;
      }

      try {
        const response = await fetch("/api/claims", {
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Gagal mengambil data klaim.");
        }

        loading.classList.add("d-none");

        if (!result.data || result.data.length === 0) {
          empty.classList.remove("d-none");
          return;
        }

        const statusLabel = {
          menunggu: "Menunggu Verifikasi",
          disetujui: "Disetujui",
          ditolak: "Ditolak",
          selesai: "Selesai",
        };

        const statusClass = {
          menunggu: "bg-warning text-dark",
          disetujui: "bg-success",
          ditolak: "bg-danger",
          selesai: "bg-primary",
        };

        myClaimsList.innerHTML = result.data
          .map(
            (claim) => `
          <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between gap-2 mb-3">
                  <span class="badge bg-primary-subtle text-primary">
                    ${claim.jenis_laporan === "hilang" ? "Barang Hilang" : "Barang Ditemukan"}
                  </span>

                  <span class="badge ${statusClass[claim.status_klaim] || "bg-secondary"}">
                    ${statusLabel[claim.status_klaim] || escapeClaimHTML(claim.status_klaim)}
                  </span>
                </div>

                <h5 class="fw-bold">
                  ${escapeClaimHTML(claim.nama_barang)}
                </h5>

                <p class="text-secondary small mb-2">
                  <i class="bi bi-geo-alt me-1"></i>
                  ${escapeClaimHTML(claim.lokasi)}
                </p>

                <hr>

                <p class="mb-2">
                  <strong>Alasan Klaim:</strong>
                </p>

                <p class="text-secondary">
                  ${escapeClaimHTML(claim.alasan_klaim)}
                </p>

                <p class="small text-secondary mb-0">
                  <i class="bi bi-calendar me-1"></i>
                  ${escapeClaimHTML(claim.created_at)}
                </p>

                ${
                  claim.catatan_admin
                    ? `
                  <div class="alert alert-light border small mt-3 mb-0">
                    <strong>Catatan Admin:</strong><br>
                    ${escapeClaimHTML(claim.catatan_admin)}
                  </div>
                `
                    : ""
                }
              </div>
            </div>
          </div>
        `,
          )
          .join("");
      } catch (error) {
        loading.classList.add("d-none");
        errorBox.textContent = error.message;
        errorBox.classList.remove("d-none");
      }
    }

    loadMyClaims();
  }

  // ==================================
  // ADMIN - DAFTAR VERIFIKASI LAPORAN
  // ==================================

  const adminReportList = document.getElementById("admin-report-list");

  if (adminReportList) {
    const loading = document.getElementById("admin-report-loading");
    const empty = document.getElementById("admin-report-empty");
    const errorBox = document.getElementById("admin-report-error");

    function escapeAdminReportHTML(value) {
      return String(value ?? "").replace(/[&<>"']/g, function (char) {
        return {
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#039;",
        }[char];
      });
    }

    async function loadAdminReports() {
      const token = localStorage.getItem("temukampus_token");

      if (!token) {
        window.location.href = "/login";
        return;
      }

      try {
        const response = await fetch("/api/admin/reports", {
          headers: {
            Authorization: "Bearer " + token,
          },
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Gagal mengambil laporan.");
        }

        loading.classList.add("d-none");

        if (!result.data || result.data.length === 0) {
          empty.classList.remove("d-none");
          return;
        }

        const pendingReports = result.data.filter(
          (report) => report.status_verifikasi === "menunggu",
        );

        if (pendingReports.length === 0) {
          empty.classList.remove("d-none");
          empty.querySelector("h5").textContent =
            "Tidak Ada Laporan Menunggu Verifikasi";
        }

        adminReportList.innerHTML = result.data
          .map(
            (report) => `
          <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between gap-2 mb-3">
                  <span class="badge bg-primary-subtle text-primary">
                    ${report.jenis_laporan === "hilang" ? "Barang Hilang" : "Barang Ditemukan"}
                  </span>

                  <span class="badge ${
                    report.status_verifikasi === "menunggu"
                      ? "bg-warning text-dark"
                      : report.status_verifikasi === "disetujui"
                        ? "bg-success"
                        : "bg-danger"
                  }">
                    ${escapeAdminReportHTML(report.status_verifikasi)}
                  </span>
                </div>

                <h5 class="fw-bold">
                  ${escapeAdminReportHTML(report.nama_barang)}
                </h5>

                <p class="small text-secondary mb-2">
                  ${escapeAdminReportHTML(report.nama_kategori)}
                </p>

                <p>${escapeAdminReportHTML(report.deskripsi)}</p>

                <hr>

                <p class="small mb-1">
                  <i class="bi bi-person me-1"></i>
                  Pelapor: ${escapeAdminReportHTML(report.nama_pelapor)}
                </p>

                <p class="small mb-1">
                  <i class="bi bi-geo-alt me-1"></i>
                  ${escapeAdminReportHTML(report.lokasi)}
                </p>

                <p class="small mb-3">
                  <i class="bi bi-calendar me-1"></i>
                  ${escapeAdminReportHTML(report.tanggal_kejadian)}
                </p>

                ${
                  report.catatan_admin
                    ? `
                  <div class="alert alert-light border small">
                    Catatan: ${escapeAdminReportHTML(report.catatan_admin)}
                  </div>
                `
                    : ""
                }

                ${
                  report.status_verifikasi === "menunggu"
                    ? `
                  <div class="d-flex gap-2">
                    <button class="btn btn-success btn-sm rounded-pill verify-report"
                      data-id="${escapeAdminReportHTML(report.id)}"
                      data-status="disetujui">
                      <i class="bi bi-check-circle me-1"></i> Setujui
                    </button>

                    <button class="btn btn-outline-danger btn-sm rounded-pill verify-report"
                      data-id="${escapeAdminReportHTML(report.id)}"
                      data-status="ditolak">
                      <i class="bi bi-x-circle me-1"></i> Tolak
                    </button>
                  </div>
                `
                    : ""
                }
              </div>
            </div>
          </div>
        `,
          )
          .join("");

        if (pendingReports.length === 0) {
          empty.classList.remove("d-none");
        }
      } catch (error) {
        loading.classList.add("d-none");
        errorBox.textContent = error.message;
        errorBox.classList.remove("d-none");
      }
    }

    adminReportList.addEventListener("click", async function (event) {
      const button = event.target.closest(".verify-report");

      if (!button) return;

      const reportId = button.dataset.id;
      const status = button.dataset.status;

      const label = status === "disetujui" ? "menyetujui" : "menolak";

      if (!confirm(`Yakin ingin ${label} laporan ini?`)) return;

      let catatan = "";

      if (status === "ditolak") {
        catatan = prompt("Masukkan alasan penolakan:");

        if (catatan === null) return;

        if (!catatan.trim()) {
          alert("Alasan penolakan wajib diisi.");
          return;
        }
      }

      const token = localStorage.getItem("temukampus_token");

      try {
        const response = await fetch("/api/reports/" + reportId + "/verify", {
          method: "PUT",
          headers: {
            "Content-Type": "application/json",
            Authorization: "Bearer " + token,
          },
          body: JSON.stringify({
            status_verifikasi: status,
            catatan_admin: catatan,
          }),
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Verifikasi gagal.");
        }

        alert(
          "Laporan berhasil " +
            (status === "disetujui" ? "disetujui." : "ditolak."),
        );
        loadAdminReports();
      } catch (error) {
        alert(error.message);
      }
    });

    loadAdminReports();
  }

  // ==================================
  // ADMIN - KELOLA PENGAJUAN KLAIM
  // ==================================

  const adminClaimList = document.getElementById("admin-claim-list");
  const adminClaimLoading = document.getElementById("admin-claim-loading");
  const adminClaimError = document.getElementById("admin-claim-error");
  const adminClaimEmpty = document.getElementById("admin-claim-empty");

  if (adminClaimList) {
    const token = localStorage.getItem("temukampus_token");

    const escapeClaimHTML = (value) => {
      return String(value ?? "").replace(
        /[&<>"']/g,
        (char) =>
          ({
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;",
          })[char],
      );
    };

    async function loadAdminClaims() {
      try {
        const response = await fetch("/api/admin/claims", {
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: "application/json",
          },
        });

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.message || "Gagal memuat pengajuan klaim.");
        }

        const claims = result.data || [];

        adminClaimLoading.classList.add("d-none");
        adminClaimList.innerHTML = "";

        if (claims.length === 0) {
          adminClaimEmpty.classList.remove("d-none");
          return;
        }

        adminClaimEmpty.classList.add("d-none");

        claims.forEach((claim) => {
          let statusClass = "bg-warning text-dark";

          if (claim.status_klaim === "disetujui") {
            statusClass = "bg-success";
          } else if (claim.status_klaim === "ditolak") {
            statusClass = "bg-danger";
          } else if (claim.status_klaim === "selesai") {
            statusClass = "bg-primary";
          }

          let actionButtons = "";

          if (claim.status_klaim === "menunggu") {
            actionButtons = `
              <button class="btn btn-success btn-sm rounded-pill"
                data-claim-action="disetujui"
                data-claim-id="${claim.id}">
                Setujui
              </button>

              <button class="btn btn-outline-danger btn-sm rounded-pill"
                data-claim-action="ditolak"
                data-claim-id="${claim.id}">
                Tolak
              </button>
            `;
          } else if (claim.status_klaim === "disetujui") {
            actionButtons = `
              <button class="btn btn-primary btn-sm rounded-pill"
                data-claim-action="selesai"
                data-claim-id="${claim.id}">
                Tandai Selesai
              </button>
            `;
          }

          adminClaimList.innerHTML += `
            <div class="col-md-6">
              <div class="info-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <h5 class="fw-bold">
                    ${escapeClaimHTML(claim.nama_barang)}
                  </h5>

                  <span class="badge ${statusClass}">
                    ${escapeClaimHTML(claim.status_klaim)}
                  </span>
                </div>

                <p class="mb-2">
                  <strong>Pengklaim:</strong>
                  ${escapeClaimHTML(claim.nama_pengklaim)}
                </p>

                <p class="mb-2">
                  <strong>Lokasi:</strong>
                  ${escapeClaimHTML(claim.lokasi)}
                </p>

                <p class="mb-2">
                  <strong>Alasan Klaim:</strong><br>
                  ${escapeClaimHTML(claim.alasan_klaim)}
                </p>

                <p class="mb-2">
                  <strong>Tanggal Pengajuan:</strong>
                  ${escapeClaimHTML(claim.created_at)}
                </p>

                ${
                  claim.catatan_admin
                    ? `<p class="mb-2"><strong>Catatan Admin:</strong> ${escapeClaimHTML(claim.catatan_admin)}</p>`
                    : ""
                }

                <div class="d-flex gap-2 mt-3">
                  ${actionButtons}
                </div>
              </div>
            </div>
          `;
        });
      } catch (error) {
        adminClaimLoading.classList.add("d-none");
        adminClaimError.textContent = error.message;
        adminClaimError.classList.remove("d-none");
      }
    }

    adminClaimList.addEventListener("click", async function (event) {
      const button = event.target.closest("[data-claim-action]");

      if (!button) return;

      const claimId = button.dataset.claimId;
      const action = button.dataset.claimAction;

      let catatanAdmin = "";

      if (action === "ditolak") {
        catatanAdmin = prompt("Masukkan alasan penolakan klaim:");

        if (catatanAdmin === null) return;
      }

      const confirmation = confirm(
        `Apakah Anda yakin ingin mengubah status klaim menjadi ${action}?`,
      );

      if (!confirmation) return;

      try {
        button.disabled = true;

        const response = await fetch(`/api/admin/claims/${claimId}/review`, {
          method: "PUT",
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
            Accept: "application/json",
          },
          body: JSON.stringify({
            status_klaim: action,
            catatan_admin: catatanAdmin,
          }),
        });

        const result = await response.json();

        if (!response.ok) {
          throw new Error(result.message || "Gagal memperbarui status klaim.");
        }

        alert(result.message || "Status klaim berhasil diperbarui.");

        loadAdminClaims();
      } catch (error) {
        alert(error.message);
        button.disabled = false;
      }
    });

    if (!token) {
      window.location.href = "/login";
    } else {
      loadAdminClaims();
    }
  }

  // ==================================
  // PENGAJUAN KLAIM DARI BERANDA
  // ==================================

  if (reportList) {
    reportList.addEventListener("click", async function (event) {
      const button = event.target.closest("[data-claim-report]");

      if (!button) return;

      const reportId = button.dataset.claimReport;
      const token = localStorage.getItem("temukampus_token");

      if (!token) {
        alert("Silakan login terlebih dahulu untuk mengajukan klaim.");
        window.location.href = "/login";
        return;
      }

      const alasan = prompt("Jelaskan alasan Anda mengklaim barang ini:");

      if (alasan === null) return;

      if (!alasan.trim()) {
        alert("Alasan klaim wajib diisi.");
        return;
      }

      try {
        button.disabled = true;
        button.textContent = "Mengirim...";

        const response = await fetch("/api/claims", {
          method: "POST",
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
            Accept: "application/json",
          },
          body: JSON.stringify({
            report_id: Number(reportId),
            alasan_klaim: alasan.trim(),
          }),
        });

        const result = await response.json();

        if (!response.ok || result.status !== "success") {
          throw new Error(result.message || "Pengajuan klaim gagal.");
        }

        alert(
          "Pengajuan klaim berhasil dikirim. Silakan pantau statusnya di menu Klaim Saya.",
        );

        button.textContent = "Sudah Diajukan";
      } catch (error) {
        alert(error.message);
        button.disabled = false;
        button.innerHTML =
          '<i class="bi bi-hand-thumbs-up me-1"></i> Ajukan Klaim';
      }
    });
  }
});
