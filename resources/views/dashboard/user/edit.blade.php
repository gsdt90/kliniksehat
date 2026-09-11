<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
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

    <div class="d-flex justify-content-between">
        <form action="/manajemen/user/{{ $user->username }}" method="post" class="col-md-8">
            @csrf
            @method('put')
            <div class="card border shadow-sm rounded-4 mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">
                        <i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi Akun
                    </h6>
                    <div class="row g-4">
                        <div class="col-md-2">
                            <label class="form-label small fw-medium">Nama Lengkap</label>
                        </div>
                        <div class="col-10">
                            <input type="text" id="name" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Contoh: Lina Wijaya" required autofocus
                                value="{{ old('name', $user->name) }}" />
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-medium">NIP</label>
                        </div>
                        <div class="col-10">
                            {{-- <label class="form-label small fw-medium">NIP</label> --}}
                            <input type="text" id="nip" name="nip" class="form-control" disabled
                                value="{{ old('nip', $user->nip) }}" />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-medium">Username</label>
                        </div>
                        <div class="col-10">
                            {{-- <label class="form-label small fw-medium">Username</label> --}}
                            <input type="text" id="username" name="username"
                                class="form-control @error('username') is-invalid @enderror" required
                                value="{{ old('username', $user->username) }}" />
                            @error('username')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-medium">Email</label>
                        </div>
                        <div class="col-10">
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@kliniksehati.id" required value="{{ old('email', $user->email) }}" />
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-medium">Role</label>
                        </div>
                        <div class="col-10">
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
