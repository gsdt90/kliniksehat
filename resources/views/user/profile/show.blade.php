<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                    class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">Akun</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis">
                    {{ $title }}
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="profile-cover"></div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-end gap-4">
                    <img src="https://ui-avatars.com/api/?name={{ $user->firstName }}+{{ $user->lastName }}&background=e9eef7&color=4b678f&rounded=true&bold=true"
                        width="80" height="80" class="rounded-circle">
                    <div class="pb-1">
                        <div class="font-heading fw-bold fs-5">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user->email }}</div>
                        <span class="badge text-bg-warning rounded-pill fw-normal mt-1">{{ $user->role->name }}</span>
                    </div>
                </div>
                <a href="/profile/{{ $user->username }}/edit" class="btn btn-primary rounded-pill px-4"><i
                        class="bi bi-pencil-square me-1"></i>Edit Profil</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi Pribadi
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-label">Nama Lengkap</div>
                            <div class="fw-medium">{{ $user->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Email</div>
                            <div class="fw-medium">{{ $user->email }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Username</div>
                            <div class="fw-medium">{{ $user->username }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">No. Induk Pegawai (NIP)</div>
                            <div class="fw-medium">{{ $user->nip }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Role</div>
                            <div class="fw-medium">{{ $user->role->name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Status Akun</div>
                            <span class="badge text-bg-success rounded-pill fw-normal">Aktif</span>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-label">Bergabung</div>
                            <div class="fw-medium">{{ $user->created_at->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
