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
    <div class="row g-3">
        <div class="col-md-8 justify-content-center">
            <div class="card border-0 bg-primary-subtle rounded-4 mb-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <span id="selNama-avatar"
                        class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                        style="width:44px;height:44px;">{{ strtoupper(substr($patient->name, 0, 2)) }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-semibold text-primary-emphasis">{{ $patient->name }}</div>
                        <div class="text-primary-emphasis small">{{ $patient->address }}</div>
                        <div class="text-primary-emphasis small">NIK {{ $patient->nik }}</div>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill" id="gantiPasienBtn">Ganti
                        Pasien</button>
                </div>
            </div>

            <form action="/pendaftaran/kunjungan/{{ $patient->name }}" method="POST">
                @csrf
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i
                                class="bi bi-calendar2-plus me-2 text-primary-emphasis"></i>Detail
                            Kunjungan
                        </h6>
                        <div class="row g-3">

                            <input type="hidden" id="patient_id" name="patient_id" value="{{ $patient->id }}">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Poli</label>
                                <select class="form-select @error('poli_id') is-invalid @enderror" id="poli_id"
                                    name="poli_id" required>
                                    <option value="" selected disabled>Pilih poli</option>
                                    @foreach ($polis as $poli)
                                        <option value="{{ $poli->id }}" @selected(old('poli') == $poli->id)>
                                            {{ $poli->poli_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Dokter</label>
                                <select class="form-select @error('dokter_id') is-invalid @enderror" id="dokter_id"
                                    name="dokter_id" required>
                                    <option value="" selected disabled>Pilih dokter</option>
                                    @foreach ($dokters as $dokter)
                                        <option value="{{ $dokter->id }}" data-poli-id="{{ $dokter->poli_id }}"
                                            class="d-none" @selected(old('dokter_id') == $dokter->id)>{{ $dokter->user->name }} -
                                            Poli {{ $dokter->poli->poli_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Tanggal</label>
                                <input type="date" name="registration_date" id="registration_date"
                                    class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Jam</label>
                                <input type="time" name="registration_time" id="registration_time"
                                    class="form-control" value="{{ now()->format('H:i') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Keluhan</label>
                                <textarea class="form-control" name="complaint" rows="2" placeholder="Contoh: demam sejak 2 hari, batuk kering">{{ old('complaint') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">
                    <a href="" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i
                            class="bi bi-check2-circle me-1"></i>Simpan Kunjungan</button>
                </div>
            </form>
        </div>

        {{-- Detail Pernah Kunjungan Pasien --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3"><i class="bi bi-calendar2-plus me-2 text-primary-emphasis"></i>Riwayat
                        Kunjungan
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Poli</label>
                            <select class="form-select" id="poli" name="poli" required>
                                <option value="" selected disabled>Pilih poli</option>
                                @foreach ($polis as $poli)
                                    <option value="{{ $poli->id }}" @selected(old('poli') == $poli->poli_name)>
                                        {{ $poli->poli_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Dokter</label>
                            <select class="form-select" id="dokter" name="dokter" required>
                                <option value="" selected disabled>Pilih dokter</option>
                                @foreach ($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" data-poli-id="{{ $dokter->poli_id }}"
                                        class="d-none">{{ $dokter->user->name }} -
                                        Poli {{ $dokter->poli->poli_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Tanggal</label>
                            <input type="date" id="registration_date" name="registration_date" class="form-control"
                                value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Jam</label>
                            <input type="time" class="form-control" value="{{ now()->format('H:i') }}" disabled
                                required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-medium">Keluhan</label>
                            <textarea class="form-control" rows="2" placeholder="Contoh: demam sejak 2 hari, batuk kering"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
