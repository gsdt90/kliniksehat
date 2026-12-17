<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- DASHBOARD --}}
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">
                {{ $title }}
            </div>
            <div class="text-muted small">
                Ringkasan aktivitas klinik hari ini, {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <div class="card-body d-flex align-items-center gap-3 py-2">
                <div class="bg-primary-subtle text-primary-emphasis rounded-3 d-inline-flex align-items-center justify-content-center"
                    style="width:38px;height:38px;font-size:1rem;">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <div id="digital-clock" class="font-heading fw-light fs-5 lh-1"></div>
                </div>
            </div>
        </div>
        <div class="pulse-line d-none d-md-block"></div>
    </div>
    {{-- Main Dashboard --}}
    {{-- Card informasi --}}
    <div class="row g-3 mb-4 justify-content-between">
        <div class="col-6 col-lg-4">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-primary bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 44px; height: 44px; font-size: 1.2rem">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <div class="font-heading fw-bold fs-4">128</div>
                            <div class="text-muted small">Pasien Hari Ini</div>
                        </div>
                        <div class="text-success small fw-semibold mt-1">
                            <i class="bi bi-arrow-up-short"></i> 8% dari kemarin
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-success bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 44px; height: 44px; font-size: 1.2rem">
                            <i class="bi bi-heart-pulse"></i>
                        </div>
                        <div>
                            <div class="font-heading fw-bold fs-4">6</div>
                            <div class="text-muted small">Dokter Bertugas</div>
                        </div>
                        <div class="text-muted small fw-semibold mt-1">
                            <i class="bi bi-dash"></i> Sama seperti kemarin
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-warning bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                            style="width: 44px; height: 44px; font-size: 1.2rem">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <div>
                            <div class="font-heading fw-bold fs-4">42</div>
                            <div class="text-muted small">Janji Temu Terjadwal</div>
                        </div>
                        <div class="text-success small fw-semibold mt-1">
                            <i class="bi bi-arrow-up-short"></i> 5% dari kemarin
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Pendapatan --}}
        {{-- <div class="col-6 col-lg-3">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-info bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 44px; height: 44px; font-size: 1.2rem">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="font-heading fw-bold fs-4">Rp 18,4jt</div>
                    <div class="text-muted small">Pendapatan Hari Ini</div>
                    <div class="text-success small fw-semibold mt-1">
                        <i class="bi bi-arrow-up-short"></i> 12% dari kemarin
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    {{-- Tabel Pendaftaran terbaru --}}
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
                                                class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                                style="width:30px;height:30px;font-size:.75rem;">{{ $patient->initials }}</span><a
                                                href="/pendaftaran/appointment/{{ $patient->name }}"
                                                class="text-decoration-none text-reset link-primary">{{ $patient->name }}</a>
                                        </td>
                                        <td>{{ Str::mask($patient->nik, 'x', 4, 7) }}</td>
                                        <td>{{ $patient->created_at->format('d/m/y H:i') }}</td>
                                        <td>{{ $patient->create_by->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- tabel Antrian --}}
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Antrian Hari ini</h5>
                        <a href="/pendaftaran/appointment/antrian" class="link-primary small text-decoration-none"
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
                                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                                    style="width:30px;height:30px;font-size:.75rem;">{{ $registration->patient->initials }}</span>{{ $registration->patient->name }}
                                            </td>
                                            <td>{{ $registration->poli->poli_name }}</td>
                                            <td>{{ $registration->dokter->user->name }}</td>
                                            <td>{{ $registration->registration_time }}</td>
                                            <td><span
                                                    class="badge {{ $registration->status === 'belum_checkin' ? 'text-bg-warning' : ($registration->status === 'menunggu' ? 'text-bg-info' : 'text-bg-success') }} rounded-pill fw-normal">{{ str($registration->status)->replace('_', ' ')->ucfirst() }}</span>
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
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Umum</span><span class="text-muted">10 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-primary" style="width: 10%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Gigi</span><span class="text-muted">1 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-success" style="width: 1%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Anak</span><span class="text-muted">1 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-warning" style="width: 1%"></div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Kulit</span><span class="text-muted">10 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-info" style="width: 10%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout.main>
