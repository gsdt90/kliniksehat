<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/profile/{{ auth()->user()->username }}" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                    class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">Akun</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis">{{ $title }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="profile-cover"></div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-end gap-3">
                    <img src="https://ui-avatars.com/api/?name={{ $user->firstName }}+{{ $user->lastName }}&background=e3f0ee&color=3e6b67&rounded=true&bold=true"
                        width="80" height="80" class="rounded-circle">
                    <div class="pb-1">
                        <div class="font-heading fw-bold fs-5" id="displayName">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user['email'] }}</div>
                        <span class="badge text-bg-warning rounded-pill fw-normal mt-1">{{ $user->role->name }}</span>
                    </div>
                </div>
                {{-- Tombol ganti foto --}}
                {{-- <div class="d-flex gap-2">
                    <label class="btn btn-outline-secondary btn-sm rounded-pill mb-0" for="fotoInput"><i
                            class="bi bi-camera me-1"></i>Ganti Foto</label>
                    <input type="file" id="fotoInput" class="d-none" accept="image/png,image/jpeg">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill text-danger"><i
                            class="bi bi-trash3 me-1"></i>Hapus</button>
                </div> --}}
            </div>
            {{-- <div class="text-muted small mt-3">Format JPG atau PNG, maksimal 2 MB.</div> --}}
        </div>
    </div>

    <form action="/profile/{{ $user->username }}" method="POST">
        @csrf
        @method('put')
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi
                    Pribadi</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-2">
                            <label for="name" class="form-label small fw-medium">Nama Lengkap</label>
                            <div class="position-relative">
                                <input type="text" id="name" name="name"
                                    class="form-control border-2 @error('name') is-invalid @enderror"
                                    placeholder="Nama Lengkap" value="{{ $user->name }}" required>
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
                                    placeholder="Username" value="{{ $user->username }}" required>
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
                                class="form-control border-2 @error('email') is-invalid @enderror" placeholder="Email"
                                value="{{ $user->email }}" required>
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
                                value="{{ $user->nip }}" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="role" class="form-label small fw-medium">Role</label>
                        <div class="position-relative">
                            <input type="text" id="role" name="role"
                                class="form-control border-2 @error('role') is-invalid @enderror" placeholder="Role"
                                value="{{ $user->role->name }}" disabled>
                        </div>
                        <div class="form-text">Role hanya bisa diubah oleh administrator.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-shield-lock me-2 text-primary-emphasis"></i>Ganti
                    Password
                </h6>
                <div class="row g-3">
                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-medium">Password saat ini</label>
                        <div class="position-relative">
                            <input type="password" name="current_password"
                                class="form-control border-2 password-input @error('current_password') is-invalid @enderror"
                                placeholder="Masukan password saat ini">
                            <i class="bi bi-eye-fill position-absolute top-50 end-0 translate-middle-y me-3 toggle-password"
                                role="button"></i>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-medium">Password Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password"
                                    class="form-control border-2 password-input @error('password') is-invalid @enderror"
                                    placeholder="Masukan password baru">
                                <i class="bi bi-eye-fill position-absolute top-50 end-0 translate-middle-y me-3 toggle-password"
                                    role="button" id="togglePassword"></i>
                            </div>
                            <div class="form-text">● Minimal 8 karakter.</div>
                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label small fw-medium">Konfirmasi Password
                                Baru</label>
                            <div class="position-relative">
                                <input type="password" name="password_confirmation"
                                    class="form-control border-2 password-input @error('password_confirmation') is-invalid @enderror"
                                    placeholder="Masukan konfirmasi password">
                                <i class="bi bi-eye-fill position-absolute top-50 end-0 translate-middle-y me-3 toggle-password"
                                    role="button"></i>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="reset" class="btn btn-outline-secondary rounded-pill px-4">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i
                            class="bi bi-check2-circle me-1"></i>Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</x-layout.main>
