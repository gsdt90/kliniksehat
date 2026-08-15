<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">
                {{ $title }}
            </div>
            <div class="text-muted small">
                Daftar dokter, spesialisasi, dan jadwal praktik
            </div>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#doctorModal">
            <i class="bi bi-plus-lg"></i> Tambah Dokter
        </button>
    </div>

    <div class="row g-3">
        @foreach ($dokters as $dokter)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex gap-3 align-items-center">
                        <img src="https://ui-avatars.com/api/?name=dr.+Andini+Putri&background=8FC1BE&color=fff&rounded=true"
                            width="56" height="56" class="rounded-circle">
                        <div class="flex-grow-1">
                            <div class="fw-bold">dr. {{ $dokter->user->name }}</div>
                            <div class="small text-muted">Poli {{ $dokter->poli->poli_name }}</div>
                            <span
                                class="badge bg-success-subtle text-success-emphasis mt-1">{{ $dokter->status_praktik }}</span>
                        </div>
                        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Dokter --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Jadwal Praktik Minggu Ini</h6>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th>Senin</th>
                            <th>Selasa</th>
                            <th>Rabu</th>
                            <th>Kamis</th>
                            <th>Jumat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $columnDay = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
                        @endphp
                        @foreach ($dokters as $dokter)
                            <tr>
                                <td>dr. {{ $dokter->user->name }}</td>
                                <td>{{ $dokter->poli->poli_name }}</td>
                                @foreach ($columnDay as $day)
                                    @php
                                        $schedule = $dokter->schedule->firstWhere('day_of_week', $day);
                                    @endphp
                                    @if ($schedule)
                                        <td>{{ $schedule->start_time->format('H:i') }} -
                                            {{ $schedule->end_time->format('H:i') }}
                                        </td>
                                    @else
                                        <td class="text-muted">-</td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Modal Untuk Tambah Dokter --}}
    <div class="modal fade" id="doctorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Dokter</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nama Dokter</label>
                            <input type="text" class="form-control" placeholder="dr. Nama Lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Spesialisasi / Poli</label>
                            <select class="form-select">
                                <option>Poli Umum</option>
                                <option>Poli Anak</option>
                                <option>Poli Gigi</option>
                                <option>Poli Kandungan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. STR</label>
                            <input type="text" class="form-control" placeholder="Nomor Surat Tanda Registrasi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal Praktik</label>
                            <input type="text" class="form-control"
                                placeholder="Contoh: Senin, Rabu, Jumat 08.00-12.00">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-klinik-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>

</x-layout.main>
