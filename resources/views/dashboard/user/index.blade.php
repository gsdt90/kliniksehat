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

        {{-- Tombol Tambah User dengan Modal --}}
        {{-- <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#userModal">
            <i class="bi bi-plus-lg"></i> Tambah User
        </button> --}}

        <a href="/user/create" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> Tambah User</a>

    </div>

    <!-- For Sweetalert -->
    <div class="flashData" data-flashdata="{{ session('success') }}"></div>

    @if ($errors->any())
        <div class="my-3">
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    <div class="card border shadow-sm rounded-4">
        <div class="card-body p-4">
            {{-- Tombol tampilkan User berdasarkan role dan pencarian --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="btn-group" role="group">
                    <input type="radio" class="btn-check" name="userFilter" id="allUser" checked />
                    <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="fAll">Semua (24)</label>
                    <input type="radio" class="btn-check" name="userFilter" id="fAdmin" />
                    <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="fAdmin">Admin (3)</label>
                    <input type="radio" class="btn-check" name="userFilter" id="fDokter" />
                    <label class="btn btn-outline-primary btn-sm rounded-pill me-1" for="fDokter">Dokter (14)</label>
                    <input type="radio" class="btn-check" name="userFilter" id="fStaf" />
                    <label class="btn btn-outline-primary btn-sm rounded-pill" for="fStaf">Staf (7)</label>
                </div>
                <form>
                    <div class="position-relative">
                        <i class="bi bi-search text-muted position-absolute top-50 start-0 translate-middle-y ms-3"></i>
                        <input type="search" id="search" name="search" class="form-control ps-5"
                            placeholder="Cari user..." autocomplete="off" />
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small text-uppercase">
                            {{-- <th>
                                <input type="checkbox" class="form-check-input" />
                            </th> --}}
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Bergabung</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                {{-- <td>
                                    <input type="checkbox" class="form-check-input" />
                                </td> --}}
                                <td class="d-flex align-items-center gap-2">
                                    {{-- <span
                                        class="rounded-circle bg-secondary-subtle text-secondary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                                        style="width: 32px; height: 32px; font-size: 0.78rem">BS</span> --}}
                                    <img src="https://ui-avatars.com/api/?name={{ $user->firstName }}+{{ $user->lastName }}&background=e9eef7&color=4b678f&rounded=true&bold=true"
                                        width="32" height="32" class="rounded-circle">
                                    {{-- @if ($user->role->name == 'Dokter')
                                        dr. {{ $user->name }}
                                    @else
                                        {{ $user->name }}
                                        @endif --}}
                                    {{ $user->name }}
                                </td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span
                                        class="badge text-bg-{{ $user->role->colors }} rounded-pill fw-normal">{{ $user->role->name }}</span>
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="/user/{{ $user->username }}/edit"
                                        class="btn btn-outline-secondary btn-sm rounded-circle">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="/user/{{ $user->username }}" method="post" class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-outline-danger btn-sm rounded-circle border-01"
                                            data-confirm-delete>
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- paginate --}}
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                <span class="text-muted small">Menampilkan {{ $users->currentPage() }} dari
                    {{ $users->lastPage() }}</span>
                {{ $users->links() }}
            </div>
        </div>
    </div>



    {{-- Modal Untuk Tambah User --}}
    {{-- @include('dashboard.user.create.modal') --}}
</x-layout.main>
