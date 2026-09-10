<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="mb-4">
        <div class="font-heading fw-600 fs-4 text-primary-emphasis">Selamat datang, {{ auth()->user()->name }}</div>
        <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }} — berikut ringkasan praktik Anda hari ini
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-primary bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-people-fill"></i></div>
                    <div class="font-heading fw-bold fs-4">8</div>
                    <div class="text-muted small">Pasien Hari Ini</div>
                    <div class="text-muted small fw-semibold mt-1">3 sudah selesai</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-warning bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-hourglass-split"></i></div>
                    <div class="font-heading fw-bold fs-4">5</div>
                    <div class="text-muted small">Menunggu Diperiksa</div>
                    <div class="text-muted small fw-semibold mt-1">Antrian saat ini</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-info bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-clock-fill"></i></div>
                    <div class="font-heading fw-bold fs-4">08.00–14.00</div>
                    <div class="text-muted small">Jam Praktik Hari Ini</div>
                    <div class="text-success small fw-semibold mt-1"><i class="bi bi-record-circle-fill"
                            style="font-size:.6rem;"></i> Sedang berlangsung</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="bg-success bg-opacity-75 text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                        style="width:44px;height:44px;font-size:1.2rem;"><i class="bi bi-graph-up"></i></div>
                    <div class="font-heading fw-bold fs-4">142</div>
                    <div class="text-muted small">Pasien Bulan Ini</div>
                    <div class="text-success small fw-semibold mt-1"><i class="bi bi-arrow-up-short"></i> 6% dari bulan
                        lalu</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Antrian Pasien Sekarang</h5>
                        <a href="#" class="link-primary small text-decoration-none"
                            data-nav="pasien-hari-ini">Lihat semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="text-muted small text-uppercase">
                                    <th>No.</th>
                                    <th>Pasien</th>
                                    <th>Keluhan</th>
                                    <th>Jam</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td class="d-flex align-items-center gap-2"><span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="width:30px;height:30px;font-size:.75rem;">FA</span>Farhan Al Rasyid
                                    </td>
                                    <td>Demam, batuk</td>
                                    <td>11.00</td>
                                    <td><span class="badge text-bg-warning rounded-pill fw-normal">Menunggu</span></td>
                                    <td><button class="btn btn-primary btn-sm rounded-pill">Periksa</button></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td class="d-flex align-items-center gap-2"><span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="width:30px;height:30px;font-size:.75rem;">RP</span>Rani Puspita</td>
                                    <td>Kontrol rutin</td>
                                    <td>11.20</td>
                                    <td><span class="badge text-bg-warning rounded-pill fw-normal">Menunggu</span></td>
                                    <td><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                            disabled>Periksa</button></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td class="d-flex align-items-center gap-2"><span
                                            class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="width:30px;height:30px;font-size:.75rem;">SR</span>Siti Rahma</td>
                                    <td>Sakit kepala</td>
                                    <td>09.30</td>
                                    <td><span class="badge text-bg-success rounded-pill fw-normal">Selesai</span></td>
                                    <td><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                            disabled>Selesai</button></td>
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
                    <h5 class="mb-3">Jadwal Praktik Minggu Ini</h5>
                    <div class="list-group list-group-flush">
                        <div
                            class="list-group-item px-0 d-flex justify-content-between align-items-center bg-primary-subtle rounded-3 mb-2 border-0 px-3">
                            <span class="fw-semibold">Jumat (Hari ini)</span>
                            <span class="text-primary-emphasis small">08.00–14.00</span>
                        </div>
                        <div
                            class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 px-3">
                            <span>Sabtu</span><span class="text-muted small">Libur</span>
                        </div>
                        <div
                            class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 px-3">
                            <span>Senin</span><span class="text-muted small">08.00–14.00</span>
                        </div>
                        <div
                            class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 px-3">
                            <span>Selasa</span><span class="text-muted small">08.00–14.00</span>
                        </div>
                        <div
                            class="list-group-item px-0 d-flex justify-content-between align-items-center border-0 px-3">
                            <span>Rabu</span><span class="text-muted small">08.00–14.00</span>
                        </div>
                    </div>
                    <a href="#" class="btn btn-outline-primary btn-sm rounded-pill w-100 mt-3"
                        data-nav="jadwal">Kelola Jadwal</a>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
