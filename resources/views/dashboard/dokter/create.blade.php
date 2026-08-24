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

    <form action="/dokter" method="post">
        @csrf
        <div class="d-flex gap-2 mb-1">
            <div class="col-md-6">
                <div class="card border-1 shadow-sm rounded-4 mb-2">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Akun
                            User
                        </h6>
                        {{-- List pilih users --}}
                        <label class="form-label small fw-medium">Pilih User</label>
                        <select id="user" name="user_id" class="form-select @error('user_id') is-invalid @enderror"
                            required>
                            <option value="" selected disabled>-- Pilih user dengan role Dokter --</option>
                            @foreach ($dokters as $dokter)
                                @if (old('user_id') == $dokter->id)
                                    <option value="{{ $dokter->id }}" data-name="{{ $dokter->name }}"
                                        data-email="{{ $dokter->email }}" selected>
                                        {{ $dokter->name }} —
                                        {{ $dokter->email }}</option>
                                @else
                                    <option value="{{ $dokter->id }}" data-name="{{ $dokter->name }}"
                                        data-email="{{ $dokter->email }}">
                                        {{ $dokter->name }} —
                                        {{ $dokter->email }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-text">
                            Belum ada akunnya? <a href="/user" class="link-primary">Buat user baru
                                dengan role Dokter</a> terlebih dahulu.
                        </div>

                        {{-- Muncul setelah user dipilih, preview dari data users --}}
                        <div id="userPreview"
                            class="d-none mt-3 bg-primary-subtle rounded-3 p-3 d-flex align-items-center gap-3">
                            <span id="userPreviewAvatar"
                                class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                                style="width:42px;height:42px;">--</span>
                            <div>
                                <div class="fw-semibold text-primary-emphasis" id="userPreviewName">-</div>
                                <div class="text-primary-emphasis small" id="userPreviewEmail">-</div>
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
                                        @if (old('poli_id') == $poli->id)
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
                                    value="{{ old('str_number') }}">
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

            {{-- Jadwal Praktik --}}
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
                            {{-- baris jadwal di-clone dari template lewat JS --}}

                        </div>
                    </div>
                </div>

                {{-- Template 1 baris jadwal (disembunyikan, dipakai JS untuk clone) --}}
                <template id="jadwalRowTemplate">
                    <div class="row g-2 align-items-center jadwal-row">
                        <div class="col-5 col-md-5">
                            <select name="schedules[__INDEX__][day_of_week]"
                                class="form-select form-select-sm field-day_of_week @error('day_of_week') is-invalid @enderror"
                                required>
                                <option value="" selected disabled>Hari</option>
                                <option value="Senin">Senin</option>
                                <option value="Selasa">Selasa</option>
                                <option value="Rabu">Rabu</option>
                                <option value="Kamis">Kamis</option>
                                <option value="Jumat">Jumat</option>
                                <option value="Sabtu">Sabtu</option>
                                <option value="Minggu">Minggu</option>
                            </select>
                        </div>
                        <div class="col-3 col-md-3">
                            <input type="time" name="schedules[__INDEX__][start_time]"
                                class="form-control form-control-sm field-start_time
                                @error('start_time') is-invalid @enderror"
                                required>
                        </div>
                        <div class="col-3 col-md-3">
                            <input type="time" name="schedules[__INDEX__][end_time]"
                                class="form-control form-control-sm field-end_time @error('end_time') is-invalid @enderror"
                                required>
                        </div>
                        <div class="col-1 text-end">
                            <button type="button"
                                class="btn btn-outline-danger btn-sm rounded-circle remove-jadwal-btn"><i
                                    class="bi bi-trash3"></i></button>
                        </div>
                    </div>
                </template>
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
                        Data di halaman ini hanya <strong>melengkapi profil profesi</strong> untuk user yang dipilih di
                        atas.
                        Akun login (email, password) sudah ditangani lewat proses aktivasi saat user itu pertama dibuat.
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
                <i class="bi bi-check2-circle me-1"></i>Simpan
                Dokter</button>
        </div>
    </form>

</x-layout.main>
