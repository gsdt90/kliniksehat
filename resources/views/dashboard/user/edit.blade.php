<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/manajemen/user" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                    class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">{{ $title }}</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis" id="pageTitle">
                    {{ $subtitle }}
                </div>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="profile-cover"></div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-end gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ $user->firstName }}+{{ $user->lastName }}&background=e9eef7&color=4b678f&rounded=true&bold=true"
                        width="80" height="80" class="rounded-circle">
                    <div class="pb-1">
                        <div class="font-heading fw-bold fs-5" id="displayName">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user['email'] }}</div>
                        <span class="badge text-bg-warning rounded-pill fw-normal mt-1">{{ $user->role->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between">
        <form action="/manajemen/user/{{ $user->username }}" method="post" class="col-md-8">
            @csrf
            @method('put')
            <div class="card border shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi Akun
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="name" class="form-label small fw-medium">Nama Lengkap</label>
                                <div class="position-relative">
                                    <input type="text" id="name" name="name"
                                        class="form-control border-2 @error('name') is-invalid @enderror"
                                        placeholder="Nama Lengkap" value="{{ old('name', $user->name) }}" required
                                        autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label for="username" class="form-label small fw-medium">Username</label>
                                <div class="position-relative">
                                    <input type="text" id="username" name="username"
                                        class="form-control border-2 @error('username') is-invalid @enderror"
                                        placeholder="Username" value="{{ old('username', $user->username) }}" required>
                                    @error('username')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-medium">Email</label>
                            <div class="position-relative">
                                <input type="email" id="email" name="email"
                                    class="form-control border-2 @error('email') is-invalid @enderror"
                                    placeholder="Email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="nip" class="form-label small fw-medium">No. Induk Pegawai (NIP)</label>
                            <div class="position-relative">
                                <input type="text" id="nip" name="nip"
                                    class="form-control border-2 @error('nip') is-invalid @enderror" placeholder="NIP"
                                    value="{{ old('nip', $user->nip) }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label small fw-medium">Role</label>
                            <div class="position-relative">
                                <select id="role" name="role_id"
                                    class="form-select @error('role_id') is-invalid @enderror">
                                    <option value="" selected disabled>Pilih role</option>
                                    @foreach ($roles as $role)
                                        @if (old('role_id', $user->role_id) == $role->id)
                                            <option value="{{ $role->id }}" selected>{{ $role->name }}</option>
                                        @else
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-end flex-wrap gap-2">
                <a href="/manajemen/user" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-check2-circle me-1"></i>Update User
                </button>
            </div>
        </form>
    </div>


    {{-- <div class="col-md-6">
            {{ $title }}
        </div> --}}
</x-layout.main>
