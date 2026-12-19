<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Semua pasien yang pernah didaftarkan</div>
        </div>
    </div>

    <div class="card border shadow-sm rounded-4">
        <div class="card-body p-4">
            <form>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    {{-- <div class="btn-group" role="group">
                        <button type="submit" class="btn btn-sm rounded-pill me-1 btn-primary">Semua
                            ({{ $patients->count() }})
                        </button>
                    </div> --}}
                    <div class="position-relative">
                        <i class="bi bi-search text-muted position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                        <input type="search" id="search" name="search" class="form-control ps-5"
                            placeholder="Cari nama / NIK..."
                            @if (request('search')) value="{{ request('search') }}" @endif
                            autocomplete="off" />
                    </div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Tanggal Daftar</th>
                        <th>Didaftarkan Oleh</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($patients as $patient)
                        <tr>
                            <td><a href="/pendaftaran/{{ $patient->uuid }}/appointment"
                                    class="text-decoration-none text-reset link-primary"><span
                                        class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold me-2"
                                        style="width:30px;height:30px;font-size:.75rem;">{{ $patient->initials }}</span>{{ $patient->name }}</a>
                            </td>
                            <td>{{ Str::mask($patient->nik, 'x', 4, 7) }}</td>
                            <td>{{ $patient->phone }}</td>
                            <td>{{ $patient->created_at->translatedFormat('d M Y') }}</td>
                            <td>{{ $patient->create_by->name }}</td>
                            <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-eye"></i></button>
                                <button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                        class="bi bi-pencil"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Data tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
            <span class="text-muted small">Menampilkan {{ $patients->currentPage() }} dari
                {{ $patients->lastPage() }}
            </span>
            {{ $patients->onEachSide(1)->links() }}
        </div>
    </div>
    </div>

</x-layout.main>
