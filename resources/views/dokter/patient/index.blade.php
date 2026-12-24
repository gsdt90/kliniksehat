<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Daftar lengkap pasien yang terjadwal hari ini</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            {{-- <div class="btn-group mb-3" role="group">
                <input type="radio" class="btn-check" name="antrianFilter" id="afAll" checked>
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="afAll">Semua (8)</label>
                <input type="radio" class="btn-check" name="antrianFilter" id="afMenunggu">
                <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="afMenunggu">Menunggu (5)</label>
                <input type="radio" class="btn-check" name="antrianFilter" id="afSelesai">
                <label class="btn btn-outline-primary btn-sm rounded-pill" for="afSelesai">Selesai (3)</label>
            </div> --}}
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>No.</th>
                            <th>Nama Pasien</th>
                            <th>Keluhan</th>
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
                                            class="rounded-circle bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                            style="width:30px;height:30px;font-size:.75rem;">{{ $registration->patient->initials }}</span>
                                        {{ $registration->patient->name }}</td>
                                    <td>{{ $registration->complaint }}</td>
                                    <td>{{ $registration->registration_time->format('H:i') }}</td>
                                    <td><x-common.status-badge :registration="$registration" />
                                    </td>
                                    @if ($registration->status != 'menunggu')
                                        <td class="text-center"><a
                                                href="/rekammedis/{{ $registration->medicalRecord->uuid }}"
                                                class="btn btn-outline-secondary btn-sm rounded-pill">Lihat Rekam
                                                Medis</a>
                                        </td>
                                    @else
                                        <td class="text-center">
                                            <form action="/pasien/{{ $registration->uuid }}/periksa" method="post">
                                                @method('put')
                                                @csrf
                                                <button class="btn btn-primary btn-sm rounded-pill">Periksa</button>
                                            </form>
                                        </td>
                                    @endif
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
</x-layout.main>
