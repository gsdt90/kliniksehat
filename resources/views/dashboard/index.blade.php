<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    {{-- <div class="flashData" data-flashdata="{{ session('success') }}"></div> --}}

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
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-primary bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 44px; height: 44px; font-size: 1.2rem">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <div class="font-heading fw-bold fs-4">128</div>
                    <div class="text-muted small">Pasien Hari Ini</div>
                    <div class="text-success small fw-semibold mt-1">
                        <i class="bi bi-arrow-up-short"></i> 8% dari kemarin
                    </div>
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
                    <div class="font-heading fw-bold fs-4">14</div>
                    <div class="text-muted small">Dokter Bertugas</div>
                    <div class="text-muted small fw-semibold mt-1">
                        <i class="bi bi-dash"></i> Sama seperti kemarin
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-warning bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 44px; height: 44px; font-size: 1.2rem">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <div class="font-heading fw-bold fs-4">42</div>
                    <div class="text-muted small">Janji Temu Terjadwal</div>
                    <div class="text-success small fw-semibold mt-1">
                        <i class="bi bi-arrow-up-short"></i> 5% dari kemarin
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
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
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Kunjungan Terbaru</h5>
                        <a href="#" class="link-primary small text-decoration-none">Lihat semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Poli</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="
                                width: 32px;
                                height: 32px;
                                font-size: 0.78rem;
                              ">SR</span>Siti
                                        Rahma
                                    </td>
                                    <td>dr. Budi Santoso</td>
                                    <td>Umum</td>
                                    <td>09.30</td>
                                    <td>
                                        <span class="badge text-bg-success rounded-pill fw-normal">Selesai</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="
                                width: 32px;
                                height: 32px;
                                font-size: 0.78rem;
                              ">AH</span>Ahmad
                                        Hidayat
                                    </td>
                                    <td>drg. Maya Putri</td>
                                    <td>Gigi</td>
                                    <td>10.00</td>
                                    <td>
                                        <span class="badge text-bg-warning rounded-pill fw-normal">Berlangsung</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="
                                width: 32px;
                                height: 32px;
                                font-size: 0.78rem;
                              ">NW</span>Nina
                                        Wulandari
                                    </td>
                                    <td>dr. Rudi Hartono</td>
                                    <td>Anak</td>
                                    <td>10.30</td>
                                    <td>
                                        <span class="badge text-bg-info rounded-pill fw-normal">Menunggu</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="d-flex align-items-center gap-2">
                                        <span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="
                                width: 32px;
                                height: 32px;
                                font-size: 0.78rem;
                              ">FA</span>Farhan
                                        Al Rasyid
                                    </td>
                                    <td>dr. Budi Santoso</td>
                                    <td>Umum</td>
                                    <td>11.00</td>
                                    <td>
                                        <span class="badge text-bg-info rounded-pill fw-normal">Menunggu</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="mb-3">Poli Terpadat</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Umum</span><span class="text-muted">38 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-primary" style="width: 80%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Gigi</span><span class="text-muted">22 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-success" style="width: 55%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Anak</span><span class="text-muted">18 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-warning" style="width: 42%"></div>
                        </div>
                    </div>
                    <div class="mb-1">
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>Poli Kulit</span><span class="text-muted">10 pasien</span>
                        </div>
                        <div class="progress" style="height: 8px">
                            <div class="progress-bar bg-info" style="width: 25%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-layout.main>
