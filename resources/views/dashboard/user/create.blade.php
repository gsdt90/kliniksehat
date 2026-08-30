<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="/dashboard/user" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                    class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">{{ $title }}</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis" id="pageTitle">
                    {{ $subtitle }}
                </div>
            </div>
        </div>
    </div>

    <form action="/dashboard/user" method="post">
        @csrf
        <div class="d-flex gap-3 mb-1 mx-1">
            <div class="col-md-6">
                <div class="card border shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3">
                            <i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi Akun
                        </h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-medium">Nama Lengkap</label>
                                <input type="text" id="name" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Contoh: Lina Wijaya" required autofocus value="{{ old('name') }}" />
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Username</label>
                                <input type="text" id="username" name="username"
                                    class="form-control @error('username') is-invalid @enderror"
                                    placeholder="Contoh: linawijaya01" required autofocus
                                    value="{{ old('username') }}" />
                                @error('username')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Email</label>
                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nama@kliniksehati.id" required value="{{ old('email') }}" />
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Role</label>
                                <select id="role" name="role_id"
                                    class="form-select @error('role_id') is-invalid @enderror">
                                    <option value="" selected disabled>Pilih role</option>
                                    @foreach ($roles as $role)
                                        @if (old('role_id') == $role->id)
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

            <div class="col-md-6">
                <div class="card border shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3">
                            <i class="bi bi-shield-lock me-2 text-primary-emphasis"></i>Password
                        </h6>
                        <div class="row g-3">
                            <div class="mb-2">
                                <label for="password" class="form-label small">Password</label>
                                <div class="position-relative">
                                    <input type="password" id="InputPassword" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Masukan Password">
                                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-4 "
                                        style="cursor: pointer" id="togglePassword"></i>
                                    @error('password')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="password_confirmation" class="form-label small">Konfirmasi Password</label>
                                <div class="position-relative">
                                    <input type="password" id="InputPassword2" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        placeholder="Masukan Password Konfirmasi">
                                    <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-4 "
                                        style="cursor: pointer" id="togglePassword2"></i>
                                    @error('password_confirmation')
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
                    <a href="/dashboard/user" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i>Simpan User
                    </button>
                </div>
            </div>
        </div>
    </form>


    {{-- <div class="col-md-6">
            {{ $title }}
        </div> --}}
</x-layout.main>
