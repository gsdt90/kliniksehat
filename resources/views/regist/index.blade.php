<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center gap-2">
        <a href="/pendaftaran/dashboard" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                class="bi bi-arrow-left"></i></a>
        <div>
            <div class="text-muted small">{{ $title }}</div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $subtitle }}</div>
        </div>
    </div>

    <div class="d-flex flex-column justify-content-center">
        {{-- Cari Pasien terlebih dahulu --}}
        <div class="card-body p-4 col-md-6">
            <form action="">
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}" />
                @endif
                <h6 class="fw-semibold mb-1"><i class="bi bi-search me-2 text-primary-emphasis"></i>Cari Pasien
                    Terdaftar
                </h6>
                <p class="text-muted small mb-3">Cari pasien berdasarkan nama, NIK, atau no. telepon sebelum
                    mendaftarkan
                    pasien
                    baru.</p>
                <div class="input-group input-group-md" style="max-width: 520px">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="search" name="search" class="form-control"
                        placeholder="Ketik nama, NIK, atau no. telepon...">
                    <button type="submit" class="btn btn-primary px-4" id="searchBtn">Cari</button>
                </div>
            </form>
        </div>

        <div id="searchResults" class="step-hidden">
            <div class="text-muted small fw-semibold text-uppercase mb-2 px-1" style="letter-spacing:.05em;"
                id="searchResultsLabel">Hasil Pencarian</div>
            <div class="text-center mt-2">
                <span class="text-muted small">Tidak ketemu pasien yang dimaksud?</span>
                <a href="pendaftaran-pasien.html" class="small fw-semibold text-decoration-none ms-1">Daftarkan
                    sebagai
                    pasien baru →</a>
            </div>
            @forelse ($patients as $patient)
                @include('regist.create')
            @empty
                {{-- Jika tidak ada sama sekali --}}
                <div id="searchEmpty" class="step-hidden card border shadow-sm rounded-4">
                    <div class="card-body p-4 text-center py-5">
                        <i class="bi bi-person-x fs-1 text-muted"></i>
                        <div class="fw-semibold mt-2">Pasien tidak ditemukan</div>
                        <div class="text-muted small mb-3">Belum ada data pasien yang cocok dengan pencarian
                            tersebut.</div>
                        <a href="pendaftaran-pasien.html" class="btn btn-primary rounded-pill px-4"><i
                                class="bi bi-person-plus me-1"></i>Daftarkan Pasien Baru</a>
                    </div>
                </div>
            @endforelse

        </div>


    </div>

</x-layout.main>
