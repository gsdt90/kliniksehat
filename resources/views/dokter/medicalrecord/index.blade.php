<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">{{ $title }}</div>
            <div class="text-muted small">Daftar riwayat rekam medis pasien</div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table align-middle mb-0 fs-6">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>No. Rekam Medis</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosa</th>
                            <th>Resep</th>
                            <th>Catatan Tambahan</th>
                            <th>Dokter</th>
                            <th>Tanggal Periksa</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($medicalrecords as $mr)
                            <tr>
                                <td>{{ $mr->record_number }}</td>
                                <td class="align-items-center">
                                    {{ $mr->patient->name }}</td>
                                <td style="white-space: pre-line">{{ $mr->diagnose }}</td>
                                <td style="white-space: pre-line">{{ Str::limit($mr->prescription, 20) }}</td>
                                <td>{{ $mr->note }}</td>
                                <td>{{ $mr->dokter->user->name }}</td>
                                <td>{{ $mr->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="text-end"><a href="/rekammedis/{{ $mr->uuid }}"
                                        class="btn btn-outline-secondary btn-sm rounded-pill"
                                        data-nav="rekam-medis">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
