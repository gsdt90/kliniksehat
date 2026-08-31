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
                    <div class="font-heading fw-bold fs-4">12</div>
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
                    <div class="font-heading fw-bold fs-4">356</div>
                    <div class="text-muted small">Total Pasien Terdaftar</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">Antrian Hari Ini</div>
            <div class="text-muted small">Kelola check-in pasien yang sudah punya jadwal kunjungan</div>
        </div>
        <a href="kunjungan-baru.html" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> Buat
            Kunjungan</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="btn-group mb-3" role="group">
                <input type="radio" class="btn-check" name="poliFilter" id="pAll" checked>
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="pAll">Semua Poli</label>
                <input type="radio" class="btn-check" name="poliFilter" id="pUmum">
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="pUmum">Umum</label>
                <input type="radio" class="btn-check" name="poliFilter" id="pGigi">
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="pGigi">Gigi</label>
                <input type="radio" class="btn-check" name="poliFilter" id="pAnak">
                <label class="btn btn-outline-primary btn-sm rounded-pill" for="pAnak">Anak</label>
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
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>A-08</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">FA</span>Farhan Al Rasyid</td>
                            <td>Umum</td>
                            <td>dr. Budi Santoso</td>
                            <td>11.00</td>
                            <td><span class="badge text-bg-warning rounded-pill fw-normal">Belum check-in</span></td>
                            <td class="text-end"><button class="btn btn-primary btn-sm rounded-pill">Check-in</button>
                            </td>
                        </tr>
                        <tr>
                            <td>A-09</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">RP</span>Rani Puspita</td>
                            <td>Umum</td>
                            <td>dr. Budi Santoso</td>
                            <td>11.20</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Sudah check-in</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                    disabled>Selesai</button></td>
                        </tr>
                        <tr>
                            <td>G-04</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">AH</span>Ahmad Hidayat</td>
                            <td>Gigi</td>
                            <td>drg. Maya Putri</td>
                            <td>10.00</td>
                            <td><span class="badge text-bg-info rounded-pill fw-normal">Sedang diperiksa</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                    disabled>Selesai</button></td>
                        </tr>
                        <tr>
                            <td>N-02</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">NW</span>Nina Wulandari</td>
                            <td>Anak</td>
                            <td>dr. Rudi Hartono</td>
                            <td>10.30</td>
                            <td><span class="badge text-bg-warning rounded-pill fw-normal">Belum check-in</span></td>
                            <td class="text-end"><button class="btn btn-primary btn-sm rounded-pill">Check-in</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layout.main>
