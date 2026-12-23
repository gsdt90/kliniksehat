<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">Selamat datang,
                {{ auth()->user()->name }}</div>
            <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
        <div class="pulse-line d-none d-md-block"></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-primary bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-person-plus-fill"></i></div>
                    <div class="font-heading fw-bold fs-4">{{ $newPatients }}</div>
                    <div class="text-muted small">Pasien Baru Terdaftar</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-info bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <div class="font-heading fw-bold fs-4">{{ $registrations->count() }}</div>
                    <div class="text-muted small">Kunjungan Dibuat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-success bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 44px; height: 44px; font-size: 1.2rem">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <div class="font-heading fw-bold fs-4">{{ $dokters }}</div>
                    <div class="text-muted small">Dokter Bertugas</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-success bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-database-fill"></i></div>
                    <div class="font-heading fw-bold fs-4">{{ $patients->total() }}</div>
                    <div class="text-muted small">Total Pasien Terdaftar</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol daftar dan buat kunjungan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="/pendaftaran/pasien/daftar" class="text-decoration-none">
                <div class="card border-1 shadow-sm rounded-4 cta-card h-100">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="bg-primary-subtle text-primary-emphasis rounded-3 d-inline-flex align-items-center justify-content-center"
                            style="width:52px;height:52px;font-size:1.4rem;"><i class="bi bi-person-plus"></i></div>
                        <div>
                            <div class="fw-semibold text-body">Daftarkan Pasien Baru</div>
                            <div class="text-muted small">Isi data diri pasien yang belum terdaftar</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted ms-auto"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="/pendaftaran/appointment" class="text-decoration-none">
                <div class="card border-1 shadow-sm rounded-4 cta-card h-100">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="bg-info-subtle text-info-emphasis rounded-3 d-inline-flex align-items-center justify-content-center"
                            style="width:52px;height:52px;font-size:1.4rem;"><i class="bi bi-calendar2-plus"></i></div>
                        <div>
                            <div class="fw-semibold text-body">Buat Kunjungan</div>
                            <div class="text-muted small">Cari pasien lalu jadwalkan kunjungan</div>
                        </div>
                        <i class="bi bi-chevron-right text-muted ms-auto"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Pendaftaran Terbaru --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-12">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Pendaftaran Terbaru</h5>
                        <a href="/pendaftaran/pasien" class="link-primary small text-decoration-none"
                            data-nav="riwayat">Lihat
                            semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th>Nama Pasien</th>
                                    <th>NIK</th>
                                    <th>Waktu Daftar</th>
                                    <th>Didaftarkan Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($patients as $patient)
                                    <tr>
                                        <td class="d-flex align-items-center gap-2"><span
                                                class="rounded-circle bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                                style="width:30px;height:30px;font-size:.75rem;">{{ $patient->initials }}</span><a
                                                href="/pendaftaran/appointment/{{ $patient->uuid }}"
                                                class="text-decoration-none text-reset link-primary">{{ $patient->name }}</a>
                                        </td>
                                        <td>{{ Str::mask($patient->nik, 'x', 4, 7) }}</td>
                                        <td>{{ $patient->created_at->translatedFormat('d M y - H:i') }}</td>
                                        <td>{{ $patient->create_by->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <span class="text-muted small">Menampilkan {{ $patients->perPage() }} dari
                                {{ $patients->total() }} Pasien
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Antrian hari ini --}}
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Antrian Hari ini</h5>
                        <a href="/pendaftaran/antrian" class="link-primary small text-decoration-none"
                            data-nav="riwayat">Lihat
                            semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th>No.</th>
                                    <th>Pasien</th>
                                    <th>Poli</th>
                                    <th>Dokter</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($registrations->isNotEmpty())
                                    @foreach ($registrations as $registration)
                                        <tr>
                                            <td>{{ $registration->queueNumber }}</td>
                                            <td class="d-flex align-items-center gap-2"><span
                                                    class="rounded-circle bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                                    style="width:30px;height:30px;font-size:.75rem;">{{ $registration->patient->initials }}</span>{{ $registration->patient->name }}
                                            </td>
                                            <td>{{ $registration->poli->poli_name }}</td>
                                            <td>{{ $registration->dokter->user->name }}</td>
                                            <td>{{ $registration->registration_time->format('H:i') }}</td>
                                            <td><x-common.status-badge :registration="$registration" />
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Belum ada antrian hari ini.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="mb-3">Poli Terpadat</h5>
                    @foreach ($polis as $poli)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1 small">
                                <span>{{ $poli->poli_name }}</span><span class="text-muted">{{ $poli->total_today }}
                                    pasien</span>
                            </div>
                            <div class="progress" style="height: 8px">
                                <div class="progress-bar bg-primary"
                                    style="width: {{ round(($poli->total_today / $maxTotal) * 100) }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
