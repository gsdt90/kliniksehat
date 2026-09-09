<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="/pendaftaran/dashboard" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                class="bi bi-arrow-left"></i></a>
        <div>
            <div class="text-muted small">{{ $title }}</div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $subtitle }}</div>
        </div>
    </div>

    <div class="d-flex flex-column align-items-center justify-content-center">
        {{-- Cari Pasien terlebih dahulu --}}
        <div class="card-body p-4 col-md-8">
            <div class="mb-3">
                <form>
                    <h6 class="fw-semibold mb-1"><i class="bi bi-search me-2 text-primary-emphasis"></i>Cari Pasien
                        Terdaftar
                    </h6>
                    <p class="text-muted small mb-3">Cari pasien berdasarkan Nama, NIK, atau No. HP sebelum
                        mendaftarkan
                        pasien
                        baru.</p>
                    <div class="input-group input-group-md" style="max-width: 520px">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="search" name="search" class="form-control"
                            @if (request('search')) value="{{ request('search') }}" @endif
                            placeholder="Ketik nama, NIK, atau no. telepon...">
                        <button type="submit" class="btn btn-primary px-4" id="searchBtn">Cari</button>
                    </div>
                </form>
            </div>
            @if ($patients !== null)
                @forelse ($patients as $patient)
                    {{-- Baris pertama loop, cuma dicetak sekali --}}
                    @if ($loop->first)
                        <div class="text-muted small fw-semibold text-uppercase mb-2 px-1"
                            style="letter-spacing:.05em;">
                            Ditemukan {{ $patients->count() }} pasien
                        </div>
                    @endif
                    <a href="/pendaftaran/appointment/{{ $patient->name }}" class="text-decoration-none">
                        <div class="card border rounded-4 mb-2">
                            <div class="card-body p-3 d-flex align-items-center gap-3 patient-hit">
                                <span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:42px;height:42px;">
                                    {{ strtoupper(substr($patient->name, 0, 2)) }}
                                </span>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark">{{ $patient->name }}</div>
                                    <div class="text-muted small">NIK {{ $patient->nik }} · {{ $patient->phone }}</div>
                                    <div class="text-muted small">{{ $patient->address }}</div>
                                </div>
                                @if ($patient->registrations->isNotEmpty())
                                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fw-normal">
                                        Kunjungan terakhir:
                                        {{ $patient->registrations->first()->registration_date->format('d m Y') }}
                                    </span>
                                @else
                                    <span
                                        class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill fw-normal">
                                        Belum ada kunjungan
                                    </span>
                                @endif

                                <i class="bi bi-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 text-center py-5">
                            <i class="bi bi-person-x fs-1 text-muted"></i>
                            <div class="fw-semibold mt-2">Pasien tidak ditemukan</div>
                            <div class="text-muted small mb-3">Belum ada data pasien yang cocok dengan
                                Nama, NIK, atau No. HP.</div>
                            <a href="/pendaftaran/pasien/daftar" class="btn btn-primary rounded-pill px-4">
                                <i class="bi bi-person-plus me-1"></i>Daftarkan Pasien Baru
                            </a>
                        </div>
                    </div>
                @endforelse
            @endif
        </div>
    </div>

</x-layout.main>
