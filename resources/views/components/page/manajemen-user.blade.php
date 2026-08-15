<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
        <div>
            <div class="font-heading fw-600 fs-4 text-primary-emphasis">
                {{ $title }}
            </div>
            <div class="text-muted small">
                Kelola akun admin, dokter, dan staf klinik
            </div>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#doctorModal">
            <i class="bi bi-plus-lg"></i> Tambah User
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="input-group" style="max-width: 220px">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari user..." />
                </div>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            <th>
                                <input type="checkbox" class="form-check-input" />
                            </th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Bergabung</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input" />
                                </td>
                                <td class="d-flex align-items-center gap-2">
                                    <span
                                        class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                        style="width: 32px; height: 32px; font-size: 0.78rem">BS</span>
                                    @if ($user->role->name == 'Dokter')
                                        dr. {{ $user->name }}
                                    @else
                                        {{ $user->name }}
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span
                                        class="badge text-bg-{{ $user->role->colors }} rounded-pill fw-normal">{{ $user->role->name }}</span>
                                </td>
                                <td>
                                    <span class="badge text-bg-success rounded-pill fw-normal">Aktif</span>
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <button class="btn btn-outline-secondary btn-sm rounded-circle">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm rounded-circle">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <span class="text-muted small">Menampilkan 5 dari 24 user</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item">
                            <a class="page-link" href="#">‹</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">›</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>



    {{-- Modal Untuk Tambah User --}}
    <div class="modal fade" id="doctorModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah User</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nama Dokter</label>
                            <input type="text" class="form-control" placeholder="dr. Nama Lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Spesialisasi / Poli</label>
                            <select class="form-select">
                                <option>Poli Umum</option>
                                <option>Poli Anak</option>
                                <option>Poli Gigi</option>
                                <option>Poli Kandungan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. STR</label>
                            <input type="text" class="form-control" placeholder="Nomor Surat Tanda Registrasi">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jadwal Praktik</label>
                            <input type="text" class="form-control"
                                placeholder="Contoh: Senin, Rabu, Jumat 08.00-12.00">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-klinik-primary">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
