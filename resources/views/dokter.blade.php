<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">
                Halaman Dokter
            </div>
            <div class="text-muted small">
                Daftar dokter, spesialisasi, dan jadwal praktik
            </div>
        </div>
        <button class="btn btn-primary rounded-pill">
            <i class="bi bi-plus-lg"></i> Tambah Dokter
        </button>
    </div>

    <div class="row g-3">
        @foreach ($dokters as $dokter)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span
                                class="rounded-3 bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                                style="width: 54px; height: 54px; font-size: 1.05rem">BS</span>
                            <span class="badge text-bg-success rounded-pill fw-normal">Praktik</span>
                        </div>
                        <h6 class="mb-1">{{ $dokter }}</h6>
                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fw-normal"></span>
                        <div class="mt-3 text-muted small">
                            <div class="mb-1">
                                <i class="bi bi-clock-history me-1"></i>Senin–Jumat,
                                08.00–14.00
                            </div>
                            <div><i class="bi bi-people"></i> 8 pasien hari ini</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        {{-- <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span
                            class="rounded-3 bg-danger text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                            style="width: 54px; height: 54px; font-size: 1.05rem">MP</span>
                        <span class="badge text-bg-success rounded-pill fw-normal">Praktik</span>
                    </div>
                    <h6 class="mb-1">{{ $dokter['nama_dokter'][1] }}</h6>
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fw-normal">Dokter
                        Gigi</span>
                    <div class="mt-3 text-muted small">
                        <div class="mb-1">
                            <i class="bi bi-clock-history me-1"></i>Senin, Rabu,
                            Jumat, 10.00–16.00
                        </div>
                        <div><i class="bi bi-people"></i> 5 pasien hari ini</div>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="col-md-6 col-xl-4">
            <div class="card border-2 border-dashed rounded-4 h-100 d-flex align-items-center justify-content-center text-center"
                style="border-style: dashed; min-height: 190px; cursor: pointer">
                <div>
                    <i class="bi bi-plus-circle text-primary fs-3"></i>
                    <div class="mt-2 text-muted small">Tambah dokter baru</div>
                </div>
            </div>
        </div>
    </div>

</x-layout.main>
