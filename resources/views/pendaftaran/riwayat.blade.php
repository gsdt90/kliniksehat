<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Semua pasien yang pernah didaftarkan</div>
        </div>
        <div class="input-group" style="max-width:220px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari nama / NIK...">
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Tanggal Daftar</th>
                            <th>Didaftarkan Oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patients as $patient)
                            <tr>
                                <td class="d-flex align-items-center gap-2">{{ $patient->name }}</td>
                                <td>{{ Str::mask($patient->nik, 'x', 4, 8) }}</td>
                                <td>{{ $patient->created_at->format('d M Y') }}</td>
                                <td>{{ $patient->create_by->name }}</td>
                                <td class="text-end"><button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                            class="bi bi-eye"></i></button>
                                    <button class="btn btn-outline-secondary btn-sm rounded-circle"><i
                                            class="bi bi-pencil"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <span class="text-muted small">Menampilkan {{ $patients->currentPage() }} dari
                    {{ $patients->lastPage() }}
                </span>
                {{ $patients->links() }}
            </div>
        </div>
    </div>

</x-layout.main>
