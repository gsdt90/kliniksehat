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
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>No. Rekam Medis</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosa</th>
                            <th>Resep</th>
                            <th>Catatan Tambahan</th>
                            <th>Tanggal Periksa</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach ($registrations as $registration) --}}
                        <tr>
                            <td>RM-261215-001</td>
                            <td class="d-flex align-items-center gap-2"><span
                                    class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                    style="width:30px;height:30px;font-size:.75rem;">AD</span>
                                Ahmad Dhani</td>
                            <td>Batuk Berdahak</td>
                            <td>OBH Combi plus</td>
                            <td></td>
                            <td>2026-12-15</td>
                            {{-- <td><span
                                    class="badge {{ $registration->status === 'menunggu' ? 'text-bg-warning' : 'text-bg-success' }} rounded-pill fw-normal">{{ str($registration->status)->replace('_', ' ')->ucfirst() }}</span>
                            </td>
                            @if ($registration->status == 'diperiksa')
                                <td class="text-end"><a href=""
                                        class="btn btn-outline-secondary btn-sm rounded-pill"
                                        data-nav="rekam-medis">Lihat Rekam Medis</a></td>
                            @else
                                <td class="text-end">
                                    <form action="/pasien/{{ $registration->id }}/periksa" method="post">
                                        @method('put')
                                        @csrf
                                        <button class="btn btn-primary btn-sm rounded-pill"
                                            data-nav="rekam-medis">Periksa</button>
                                    </form>
                                </td>
                            @endif --}}
                        </tr>
                        {{-- @endforeach --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.main>
