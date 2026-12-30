<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-end mb-4 flex-wrap gap-2">
        <a href="/pendaftaran/pasien" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                class="bi bi-arrow-left"></i></a>
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            {{-- <div class="text-muted small">Semua pasien yang pernah didaftarkan</div> --}}
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="profile-cover"></div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-end gap-4">
                    <span
                        class="rounded-circle bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold me-2"
                        style="width:85px;height:85px;font-size:2.25rem;">{{ $patient->initials }}</span>
                    <div class="pb-1">
                        <div class="font-heading fw-bold fs-5">{{ $patient->name }}</div>
                        <div class="text-muted small">Alamat: {{ $patient->address }}</div>
                    </div>
                </div>
                <a href="/pendaftaran/pasien/{{ $patient->uuid }}/edit" class="btn btn-primary rounded-pill px-4"><i
                        class="bi bi-pencil-square me-1"></i>Edit Profil</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi Pribadi
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="fw-medium">{{ $patient->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Alamat</div>
                            <div class="fw-medium">{{ $patient->address }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">No. Induk Kependudukan (NIK)</div>
                            <div class="fw-medium">{{ $patient->nik }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">No. HP</div>
                            <div class="fw-medium">{{ $patient->phone }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Tanggal Daftar</div>
                            <div class="fw-medium">{{ $patient->created_at->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Didaftarkan Oleh</div>
                            <span
                                class="badge text-bg-success rounded-pill fw-normal">{{ $patient->create_by->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
