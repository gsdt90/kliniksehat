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
            {{-- <div class="text-muted small">
                {{ now()->translatedFormat('l, d F Y') }}
            </div> --}}
        </div>
        <a href="/dashboard/dokter/create" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> Tambah
            Dokter</a>
    </div>

    <!-- For Sweetalert -->
    <div class="flashData" data-flashdata="{{ session('success') }}"></div>

    <div class="row g-3">
        @foreach ($dokters as $dokter)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex gap-3 align-items-center">
                        <img src="https://ui-avatars.com/api/?name={{ $dokter->firstName }}+{{ $dokter->lastName }}&background=8FC1BE&color=fff&rounded=true&bold=true"
                            width="56" height="56" class="rounded-circle">
                        <div class="flex-grow-1">
                            <div class="fw-bold">{{ $dokter->user->name }}</div>
                            <div class="small text-muted">Poli {{ $dokter->poli->poli_name }}</div>
                            <div class="mt-3 text-muted small">
                                <div class="mb-1">
                                    <i class="bi bi-clock-history me-1"></i>
                                    @if ($dokter->todaySchedule)
                                        {{ $today }},
                                        {{ $dokter->todaySchedule->start_time->format('H:i') }}-{{ $dokter->todaySchedule->end_time->format('H:i') }}
                                    @else
                                        -
                                    @endif
                                </div>
                                {{-- <div><i class="bi bi-people"></i> 8 pasien hari ini</div> --}}
                            </div>

                            <span
                                class="badge {{ $dokter->todaySchedule ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }} mt-1">{{ $dokter->todaySchedule ? 'Praktik' : 'Cuti' }}</span>
                        </div>
                        <a href="/dashboard/dokter/{{ $dokter->id }}/edit"
                            class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Tabel Dokter --}}
    <div class="card border-1 shadow-sm mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-calendar2-week me-2 text-primary-emphasis"></i>Jadwal Praktik Minggu Ini
            </h6>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Poli</th>
                            <th class="text-center">Minggu</th>
                            <th class="text-center">Senin</th>
                            <th class="text-center">Selasa</th>
                            <th class="text-center">Rabu</th>
                            <th class="text-center">Kamis</th>
                            <th class="text-center">Jumat</th>
                            <th class="text-center">Sabtu</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($dokters as $dokter)
                            <tr>
                                <td>{{ $dokter->user->name }}</td>
                                <td>{{ $dokter->poli->poli_name }}</td>
                                @foreach ($days as $day)
                                    @php
                                        $schedule = $dokter->schedule->firstWhere('day_of_week', $day);
                                    @endphp
                                    @if ($schedule)
                                        <td class="text-center">{{ $schedule->start_time->format('H:i') }} -
                                            {{ $schedule->end_time->format('H:i') }}
                                        </td>
                                    @else
                                        <td class="text-muted text-center">-</td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
