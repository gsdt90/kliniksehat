<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="/pendaftaran/dashboard" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                class="bi bi-arrow-left"></i></a>
        <div>
            <div class="text-muted small">{{ $title }} - {{ now()->translatedFormat('l, d F Y') }}</div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $subtitle }}</div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <div class="col-md-8">
            <form action="/pendaftaran/pasien" method="POST">
                @csrf
                <div class="card border-1 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Data
                            Diri
                        </h6>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Nama Lengkap</label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap"
                                    required value="{{ old('name') }}">
                            </div>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">NIK</label>
                                <input type="text" id="nik" name="nik"
                                    class="form-control @error('nik') is-invalid @enderror" placeholder="16 digit NIK"
                                    maxlength="16" required value="{{ old('nik') }}">
                                @error('nik')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label small fw-medium">Tanggal Lahir</label>
                                <input type="date" id="birth_date" name="birth_date"
                                    class="form-control @error('birth_date') is-invalid @enderror"
                                    value="{{ old('birth_date') }}" required>
                            </div>
                            @error('birth_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="col-md-4">
                                <label class="form-label small fw-medium">Jenis Kelamin</label>
                                <select id="gender" name="gender"
                                    class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="" selected disabled>Pilih</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-medium">Golongan Darah</label>
                                <select id="blood_type" name="blood_type"
                                    class="form-select @error('blood_type') is-invalid @enderror">
                                    <option value="Tidak Tahu" selected>Tidak Tahu</option>
                                    @foreach ($bloods as $blood)
                                        @if (old('blood_type') == $blood)
                                            <option value="{{ $blood }}" selected>{{ $blood }}</option>
                                        @else
                                            <option value="{{ $blood }}">{{ $blood }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('blood_type')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-1 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3"><i class="bi bi-telephone me-2 text-primary-emphasis"></i>Kontak
                            &amp;
                            Alamat</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i
                                            class="bi bi-phone text-muted"></i></span>
                                    <input id="phone" name="phone" type="tel"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="08xx-xxxx-xxxx" value="{{ old('phone') }}" required>
                                </div>
                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Email <span
                                        class="text-muted fw-normal">(opsional)</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i
                                            class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="nama@email.com" value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Alamat Lengkap</label>
                                <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="2"
                                    placeholder="Nama jalan, RT/RW, kelurahan, kecamatan">{{ old('address') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end align-items-center flex-wrap gap-2">
                    <div class="d-flex gap-2">
                        <a href="/pendaftaran/dashboard" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"><i
                                class="bi bi-check2-circle me-1"></i>Daftarkan Pasien</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</x-layout.main>
