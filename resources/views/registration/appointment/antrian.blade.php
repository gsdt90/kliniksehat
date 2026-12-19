<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Kelola check-in pasien yang sudah punya jadwal kunjungan</div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form id="filterForm">
                <div class="d-flex justify-content-between align-items-center mb-0 flex-wrap gap-2">
                    <div class="btn-group" role="group">
                        <button type="submit" name="poli" value=""
                            class="btn btn-sm rounded-pill me-1 {{ !request('poli') ? 'btn-primary' : 'btn-outline-primary' }}">Semua
                        </button>
                        @foreach ($polis as $poli)
                            <button type="submit" name="poli" value="{{ $poli->poli_name }}"
                                class="btn btn-sm rounded-pill me-1 {{ request('poli') === $poli->poli_name ? 'btn-primary' : 'btn-outline-primary' }}">{{ $poli->poli_name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>No.</th>
                            <th>Pasien</th>
                            <th>Poli</th>
                            <th>Dokter</th>
                            <th>Didaftarkan Oleh</th>
                            <th>Jam</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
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
                                    <td>{{ $registration->reg_by->name }}</td>
                                    <td>{{ $registration->registration_time->format('H:i') }}</td>
                                    <td><span
                                            class="badge {{ $registration->status === 'belum_checkin' ? 'text-bg-warning' : ($registration->status === 'menunggu' ? 'text-bg-info' : 'text-bg-success') }} rounded-pill fw-normal">{{ str($registration->status)->replace('_', ' ')->ucfirst() }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if ($registration->status !== 'belum_checkin')
                                            <button class="btn btn-secondary btn-sm rounded-pill" disabled>Sudah
                                                Check-in
                                            </button>
                                        @else
                                            <form action="/pendaftaran/{{ $registration->id }}/appointment/checkin"
                                                method="post">
                                                @method('put')
                                                @csrf
                                                <button class="btn btn-primary btn-sm rounded-pill">Check-in
                                                </button>
                                            </form>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="12" class="text-center text-muted py-4">
                                    Belum ada antrian hari ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
