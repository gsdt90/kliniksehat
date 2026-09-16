<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">Jadwal Saya</div>
            <div class="text-muted small">Atur jam praktik dan ajukan cuti</div>
        </div>
        <button class="btn btn-primary rounded-pill"><i class="bi bi-calendar-x me-1"></i>Ajukan Cuti</button>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold">Senin</td>
                            <td>08.00</td>
                            <td>14.00</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Aktif</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Selasa</td>
                            <td>08.00</td>
                            <td>14.00</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Aktif</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Rabu</td>
                            <td>08.00</td>
                            <td>14.00</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Aktif</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Kamis</td>
                            <td>08.00</td>
                            <td>14.00</td>
                            <td><span class="badge text-bg-warning rounded-pill fw-normal">Cuti diajukan</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Jumat</td>
                            <td>08.00</td>
                            <td>14.00</td>
                            <td><span class="badge text-bg-success rounded-pill fw-normal">Aktif</span></td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Sabtu &amp; Minggu</td>
                            <td colspan="2" class="text-muted">Libur tetap</td>
                            <td><span class="badge text-bg-secondary rounded-pill fw-normal">Nonaktif</span></td>
                            <td class="text-end">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
