<x-layout.main>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">Pasien Hari Ini</div>
            <div class="text-muted small">Daftar lengkap pasien yang terjadwal hari ini</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="btn-group mb-3" role="group">
                <input type="radio" class="btn-check" name="antrianFilter" id="afAll" checked>
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="afAll">Semua (8)</label>
                <input type="radio" class="btn-check" name="antrianFilter" id="afMenunggu">
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="afMenunggu">Menunggu (5)</label>
                <input type="radio" class="btn-check" name="antrianFilter" id="afSelesai">
                <label class="btn btn-outline-primary btn-sm rounded-pill" for="afSelesai">Selesai (3)</label>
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
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">SR</span>Siti Rahma</td>
                            <td>Sakit kepala</td>
                            <td>09.30</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Selesai</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                    data-nav="rekam-medis">Lihat Rekam Medis</button></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">AH</span>Ahmad Hidayat</td>
                            <td>Kontrol darah tinggi</td>
                            <td>10.15</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Selesai</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                    data-nav="rekam-medis">Lihat Rekam Medis</button></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">FA</span>Farhan Al Rasyid</td>
                            <td>Demam, batuk</td>
                            <td>11.00</td>
                            <td><span class="badge text-bg-warning rounded-pill fw-normal">Menunggu</span></td>
                            <td class="text-end"><button class="btn btn-primary btn-sm rounded-pill"
                                    data-nav="rekam-medis">Periksa</button></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">RP</span>Rani Puspita</td>
                            <td>Kontrol rutin</td>
                            <td>11.20</td>
                            <td><span class="badge text-bg-warning rounded-pill fw-normal">Menunggu</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-pill"
                                    disabled>Menunggu</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
