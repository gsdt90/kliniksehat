<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/dokter" class="btn btn-outline-secondary btn-sm rounded-circle"><i class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">{{ $title }}</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis" id="pageTitle">
                    {{ $subtitle }}
                </div>
            </div>
        </div>
    </div>
    {{-- @dump($dokter->user->name) --}}
    <form action="/dokter/{{ $dokter->id }}" method="post">
        @method('put')
        @csrf
        <div class="d-flex gap-2 mb-1">
            <div class="col-md-6">
                <div class="card border-1 shadow-sm rounded-4 mb-2">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Akun
                            User
                        </h6>
                        {{-- List pilih users --}}
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-medium">Nama Dokter</label>
                            <input type="text" id="user" name="name"
                                class="form-control @error('name') is-invalid @enderror" required
                                value="{{ $dokter->user->name }}">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="form-label small fw-medium">Email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror" required
                                value="{{ $dokter->user->email }}">
                        </div>
                        {{-- <select id="user" name="user_id" class="form-select @error('user_id') is-invalid @enderror"
                            required>
                            <option value="{{ $dokter->user->id }}" data-name="{{ $dokter->user->name }}"
                                data-email="{{ $dokter->user->email }}" selected>
                                {{ $dokter->user->name }} |
                                {{ $dokter->user->email }}
                            </option>
                        </select> --}}
                        @error('user_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        {{-- Muncul setelah user dipilih, preview dari data users --}}
                        <div id="userPreview"
                            class="mt-3 bg-primary-subtle rounded-3 p-3 d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name={{ $dokter->firstName }}+{{ $dokter->lastName }}&background=8FC1BE&color=fff&rounded=true&bold=true"
                                width="56" height="56" class="rounded-circle">
                            <div>
                                <div class="fw-semibold text-primary-emphasis">{{ $dokter->user->name }}</div>
                                <div class="text-primary-emphasis small">{{ $dokter->user->email }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Data Dokter --}}
                <div class="card border-1 shadow-sm rounded-4 mb-2">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i
                                class="bi bi-clipboard2-pulse me-2 text-primary-emphasis"></i>Informasi
                            Profesi</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Spesialisasi</label>
                                <select id="poli" name="poli_id"
                                    class="form-select @error('poli_id') is-invalid @enderror " required>
                                    <option value="" selected disabled>Pilih spesialisasi</option>
                                    @foreach ($polis as $poli)
                                        @if (old('poli_id', $dokter->poli_id) == $poli->id)
                                            <option value="{{ $poli->id }}" selected>Dokter {{ $poli->poli_name }}
                                            </option>
                                        @else
                                            <option value="{{ $poli->id }}">Dokter {{ $poli->poli_name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('poli_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">No. STR</label>
                                <input type="text" id="str_number" name="str_number"
                                    class="form-control @error('str_number') is-invalid @enderror"
                                    placeholder="Nomor Surat Tanda Registrasi" required
                                    value="{{ old('str_number', $dokter->str_number) }}">
                            </div>
                            @error('str_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Update Jadwal Praktik --}}
            <div class="col-md-6">
                <div class="card border-1 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-semibold mb-0"><i
                                    class="bi bi-calendar2-week me-2 text-primary-emphasis"></i>Jadwal Praktik</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill"
                                id="addJadwalBtn"><i class="bi bi-plus-lg"></i> Tambah Jadwal</button>
                        </div>
                        <div id="jadwalList" class="d-flex flex-column gap-2">
                            @foreach ($schedules as $schedule)
                                <div class="row g-2 align-items-center jadwal-row">
                                    <div class="col-5 col-md-5">
                                        <select name="schedules[{{ $loop->index }}][day_of_week]"
                                            class="form-select form-select-sm field-day_of_week @error('day_of_week') is-invalid @enderror"
                                            required>
                                            @foreach ($days as $day)
                                                <option value="{{ $day }}"
                                                    {{ old("schedules.{$loop->index}.day_of_week", $schedule->day_of_week) == $day ? 'selected' : '' }}>
                                                    {{ $day }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-3 col-md-3">
                                        <input type="time" name="schedules[{{ $loop->index }}][start_time]"
                                            class="form-control form-control-sm field-start_time @error('start_time') is-invalid @enderror"
                                            required
                                            value="{{ old("schedules.{$loop->index}.start_time", $schedule->start_time->format('H:i')) }}">
                                    </div>
                                    <div class="col-3 col-md-3">
                                        <input type="time" name="schedules[{{ $loop->index }}][end_time]"
                                            class="form-control form-control-sm field-end_time @error('end_time') is-invalid @enderror"
                                            required
                                            value="{{ old("schedules.{$loop->index}.end_time", $schedule->end_time->format('H:i')) }}">
                                    </div>
                                    <div class="col-1 text-end">
                                        <button type="button"
                                            class="btn btn-outline-danger btn-sm rounded-circle remove-jadwal-btn"><i
                                                class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Template 1 baris jadwal (disembunyikan, dipakai JS untuk clone) --}}
                <x-common.jadwal-dokter :$days />


                {{-- JS mulai index dari mana, SETELAH jadwal lama --}}
                <script>
                    var jadwalStartIndex = {{ count($schedules) }};
                </script>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-info-circle me-2 text-primary-emphasis"></i>Status Akun
                </h6>

                <div id="statusTambah"
                    class="alert bg-info-subtle text-info-emphasis border-0 rounded-3 d-flex gap-2 mb-0">
                    <i class="bi bi-link-45deg fs-5"></i>
                    <div class="small">
                        Data di halaman ini hanya <strong>melengkapi profil profesi</strong> untuk user yang dipilih
                        di
                        atas.
                        Akun login (email, password) sudah ditangani lewat proses aktivasi saat user itu pertama
                        dibuat.
                    </div>
                </div>

                {{-- Informasi --}}
                <div class="d-none text-muted small">
                    Akun terhubung ke user <span class="fw-medium text-body" id="statusEditNama">-</span> —
                    untuk urusan reset password, buka user ini di <a href="form-user.html"
                        class="link-primary">halaman
                        Edit User</a>.
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">
            <a href="/dokter" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-primary rounded-pill px-4"">
                <i class="bi bi-check2-circle me-1"></i>Ubah Data
                Dokter</button>
        </div>
    </form>

</x-layout.main>
