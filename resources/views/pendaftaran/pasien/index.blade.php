<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">{{ now()->translatedFormat('l, d F Y') }} — ringkasan pendaftaran hari ini
            </div>
        </div>
        <div class="pulse-line d-none d-md-block"></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <a href="/pendaftaran/create" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 cta-card h-100">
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
            <a href="" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 cta-card h-100">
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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Pendaftaran Terbaru</h5>
                <a href="#" class="link-primary small text-decoration-none" data-nav="riwayat">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Pasien</th>
                            <th>NIK</th>
                            <th>Waktu Daftar</th>
                            <th>Didaftarkan Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">DP</span>Dewi Puspita</td>
                            <td>3204xxxxxxxx0155</td>
                            <td>09.12</td>
                            <td>Lina Wijaya</td>
                        </tr>
                        <tr>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">HS</span>Hendra Saputra</td>
                            <td>3204xxxxxxxx0201</td>
                            <td>08.47</td>
                            <td>Lina Wijaya</td>
                        </tr>
                        <tr>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">YA</span>Yuni Astuti</td>
                            <td>3204xxxxxxxx0233</td>
                            <td>08.20</td>
                            <td>Lina Wijaya</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
