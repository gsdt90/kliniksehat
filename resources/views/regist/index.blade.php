<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="klinik-admin.html" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                class="bi bi-arrow-left"></i></a>
        <div>
            <div class="text-muted small">{{ $title }}</div>
            <div class="font-heading fw-bold fs-4 text-primary-emphasis">{{ $subtitle }}</div>
        </div>
    </div>

    {{-- Cari Pasien terlebih dahulu --}}

    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body p-4">
            <h6 class="fw-semibold mb-1"><i class="bi bi-search me-2 text-primary-emphasis"></i>Cari Pasien Terdaftar</h6>
            <p class="text-muted small mb-3">Cari dulu berdasarkan nama, NIK, atau no. telepon sebelum mendaftarkan
                pasien baru — supaya data tidak dobel.</p>
            <div class="input-group input-group-md">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control"
                    placeholder="Ketik nama, NIK, atau no. telepon...">
                <button class="btn btn-primary px-4" id="searchBtn">Cari</button>
            </div>
        </div>
    </div>


    {{-- Template 1 card hasil pencarian — disembunyikan, dipakai jQuery untuk di-clone --}}
    <template id="patientCardTemplate">
        <div class="card border rounded-4 mb-2 patient-hit" data-id="" data-nama="" data-nik="" data-hp="">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <span
                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold avatar-text"
                    style="width:42px;height:42px;">--</span>
                <div class="flex-grow-1">
                    <div class="fw-semibold nama-text">-</div>
                    <div class="text-muted small detail-text">-</div>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </div>
        </div>
    </template>

    <div id="searchResults" class="step-hidden">
        <div class="text-muted small fw-semibold text-uppercase mb-2 px-1" style="letter-spacing:.05em;">
            Hasil Pencarian
        </div>
        {{-- card hasil di-append di sini oleh jQuery --}}
    </div>
</x-layout.main>
