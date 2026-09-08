<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">Selamat datang,
                {{ auth()->user()->name }}</div>
            <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }} — ringkasan pendaftaran hari ini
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
                    <div class="font-heading fw-bold fs-4">42</div>
                    <div class="text-muted small">Kunjungan Dibuat</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-warning bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-hourglass-split"></i></div>
                    <div class="font-heading fw-bold fs-4">7</div>
                    <div class="text-muted small">Belum Check-in</div>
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
            <a href="/pendaftaran/kunjungan" class="text-decoration-none">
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
    <div class="card border-1 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Pendaftaran Terbaru</h5>

                <a href="/pendaftaran/pasien" class="link-primary small text-decoration-none" data-nav="riwayat">Lihat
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
                                <td class="d-flex align-items-center gap-2">
                                <td class="d-flex align-items-center gap-2"><span
                                        class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                        style="width:30px;height:30px;font-size:.75rem;">{{ strtoupper(substr($patient->name, 0, 2)) }}</span><a
                                        href="/pendaftaran/kunjungan/{{ $patient->name }}"
                                        class="text-decoration-none text-reset link-primary">{{ $patient->name }}</a>
                                </td>
                                <td>{{ Str::mask($patient->nik, 'x', 4, 7) }}</td>
                                <td>{{ $patient->created_at->format('d-m-Y H:i') }}</td>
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

    {{-- Antrian hari ini --}}
    <div class="card border-1 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Antrian Hari ini</h5>

                <a href="/pendaftaran/kunjungan/antrian" class="link-primary small text-decoration-none"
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
                        @foreach ($registrations as $registration)
                            <tr>
                                <td>{{ $registration->queueNumber }}</td>
                                <td class="d-flex align-items-center gap-2"><span
                                        class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                        style="width:30px;height:30px;font-size:.75rem;">{{ strtoupper(substr($registration->patient->name, 0, 2)) }}</span>{{ $registration->patient->name }}
                                </td>
                                <td>{{ $registration->poli->poli_name }}</td>
                                <td>{{ $registration->dokter->user->name }}</td>
                                <td>{{ $registration->registration_time }}</td>
                                <td><span
                                        class="badge text-bg-{{ $registration->status === 'belum_checkin' ? 'warning' : 'success' }} rounded-pill fw-normal">{{ str($registration->status)->replace('_', ' ')->ucfirst() }}</span>
                                </td>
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
</x-layout.main>
