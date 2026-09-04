// resources/js/pencarian-pasien.js
//
// Pencarian pasien live (AJAX) untuk halaman "Buat Kunjungan".
// Di-load lewat Vite (import module), bukan <script src> biasa.
//
// URL diambil dari data-attribute di HTML, BUKAN dari variabel global window,
// karena file yang di-bundle Vite berjalan dalam scope module — tidak otomatis
// bisa baca variabel yang didefinisikan Blade seperti pola <script> lama.

import $ from "jquery";

function initPencarianPasien() {
    const $input = $("#searchInput");
    const $results = $("#searchResults");

    // Kalau elemen ini tidak ada di halaman (misal file JS ini di-import global
    // lewat app.js dan dipakai di semua halaman), langsung berhenti — tidak error.
    if ($input.length === 0 || $results.length === 0) return;

    const searchUrl = $results.data("search-url");
    const kunjunganUrlTemplate = $results.data("kunjungan-url-template");
    let debounceTimer = null;

    $input.on("keyup", function () {
        const keyword = $(this).val().trim();

        clearTimeout(debounceTimer);

        if (keyword.length === 0) {
            $results.empty();
            return;
        }

        debounceTimer = setTimeout(() => cariPasien(keyword), 400);
    });

    function cariPasien(keyword) {
        $results.html(loadingTemplate());

        $.ajax({
            url: searchUrl,
            method: "GET",
            data: { q: keyword },
            dataType: "json",
        })
            .done(function (pasienList) {
                renderHasil(pasienList);
            })
            .fail(function () {
                $results.html(
                    `<div class="alert alert-danger small mb-0">Gagal memuat data. Coba lagi.</div>`,
                );
            });
    }

    function renderHasil(pasienList) {
        if (!pasienList || pasienList.length === 0) {
            $results.html(kosongTemplate());
            return;
        }

        const cards = pasienList.map((p) => cardTemplate(p)).join("");
        $results.html(
            `<div class="text-muted small fw-semibold text-uppercase mb-2 px-1" style="letter-spacing:.05em;">
         Ditemukan ${pasienList.length} pasien
       </div>
       ${cards}`,
        );

        $results.find(".patient-hit").on("click", function () {
            const pasienId = $(this).data("id");
            window.location.href = kunjunganUrlTemplate.replace(
                ":id",
                pasienId,
            );
        });
    }

    function cardTemplate(p) {
        const inisial = p.nama
            .split(" ")
            .map((w) => w[0])
            .slice(0, 2)
            .join("")
            .toUpperCase();
        return `
      <div class="card border rounded-4 mb-2 patient-hit" style="cursor:pointer;" data-id="${p.id}">
        <div class="card-body p-3 d-flex align-items-center gap-3">
          <span class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold" style="width:42px;height:42px;">${inisial}</span>
          <div class="flex-grow-1">
            <div class="fw-semibold">${escapeHtml(p.nama)}</div>
            <div class="text-muted small">NIK ${escapeHtml(p.nik)} · ${escapeHtml(p.no_telepon)}</div>
          </div>
          <i class="bi bi-chevron-right text-muted"></i>
        </div>
      </div>`;
    }

    function kosongTemplate() {
        return `
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 text-center py-5">
          <i class="bi bi-person-x fs-1 text-muted"></i>
          <div class="fw-semibold mt-2">Pasien tidak ditemukan</div>
          <div class="text-muted small mb-3">Belum ada data pasien yang cocok.</div>
          <a href="/pendaftaran/pasien/baru" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-person-plus me-1"></i>Daftarkan Pasien Baru
          </a>
        </div>
      </div>`;
    }

    function loadingTemplate() {
        return `<div class="text-muted small px-1"><span class="spinner-border spinner-border-sm me-2"></span>Mencari...</div>`;
    }

    function escapeHtml(str) {
        return $("<div>").text(str).html();
    }
}

// Dijalankan setelah DOM siap. Kalau file ini di-import di resources/js/app.js
// yang jadi entry point global, ini otomatis aman untuk semua halaman
// (fungsi di atas sudah ada pengaman `if (...length === 0) return;`).
$(document).ready(initPencarianPasien);

export default initPencarianPasien;
