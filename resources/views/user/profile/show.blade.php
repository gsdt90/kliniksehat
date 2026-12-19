<x-layout.main>
    <x-slot:title>{{ $title }}</x-slot:title>
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm rounded-circle"><i
                    class="bi bi-arrow-left"></i></a>
            <div>
                <div class="text-muted small">Akun</div>
                <div class="font-heading fw-bold fs-4 text-primary-emphasis">{{ $title }}</div>
            </div>
        </div>
    </div>

    <!-- Kartu identitas -->
    <div class="card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
        <div class="profile-cover"></div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-end gap-3">
                    <span
                        class="avatar-xl rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold font-heading"
                        id="avatarInitials">AS</span>
                    <div class="pb-1">
                        <div class="font-heading fw-bold fs-5" id="displayName">{{ $user->name }}</div>
                        <div class="text-muted small">{{ $user['email'] }}</div>
                        <span class="badge text-bg-warning rounded-pill fw-normal mt-1">{{ $user->role->name }}</span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <label class="btn btn-outline-secondary btn-sm rounded-pill mb-0" for="fotoInput"><i
                            class="bi bi-camera me-1"></i>Ganti Foto</label>
                    <input type="file" id="fotoInput" class="d-none" accept="image/png,image/jpeg">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill text-danger"><i
                            class="bi bi-trash3 me-1"></i>Hapus</button>
                </div>
            </div>
            <div class="text-muted small mt-3">Format JPG atau PNG, maksimal 2 MB.</div>
        </div>
    </div>

    <!-- Informasi pribadi -->
    <form>
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-person-vcard me-2 text-primary-emphasis"></i>Informasi
                    Pribadi</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="name" placeholder="Nama lengkap"
                                value="{{ $user->name }}" required>
                            <label for="name">Nama Lengkap</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" class="form-control" id="fEmail" placeholder="Email"
                                value="{{ $user->email }}" required>
                            <label for="fEmail">Email</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="tel" class="form-control" id="fTelp" placeholder="NIP"
                                value="{{ $user->nip }}" disabled>
                            <label for="fTelp">NIP</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" class="form-control bg-light" id="fRole" placeholder="Role"
                                value="{{ $user->role->name }}" disabled>
                            <label for="fRole">Role</label>
                        </div>
                        <div class="form-text">Role hanya bisa diubah oleh administrator.</div>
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

    <!-- Ganti password -->
    <form>
        <div class="card border-0 shadow-sm rounded-4 mb-3">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-shield-lock me-2 text-primary-emphasis"></i>Ganti Password
                </h6>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="input-group">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password"
                                    placeholder="Password saat ini" required>
                                <label for="password">Password Saat Ini</label>
                            </div>
                            <span class="input-group-text bg-white toggle-pw" data-target="password"
                                style="cursor:pointer;"><i class="bi bi-eye text-muted"></i></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" placeholder="Password baru"
                                    minlength="8" required>
                                <label for="password">Password Baru</label>
                            </div>
                            <span class="input-group-text bg-white toggle-pw" data-target="password"
                                style="cursor:pointer;"><i class="bi bi-eye text-muted"></i></span>
                        </div>
                        <div class="form-text">Minimal 8 karakter.</div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_confirmation"
                                    placeholder="Konfirmasi password baru" required>
                                <label for="password_confirmation">Konfirmasi Password Baru</label>
                            </div>
                            <span class="input-group-text bg-white toggle-pw" data-target="password_confirmation"
                                style="cursor:pointer;"><i class="bi bi-eye text-muted"></i></span>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i
                            class="bi bi-key me-1"></i>Perbarui Password</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Aktivitas login -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h6 class="fw-semibold mb-3"><i class="bi bi-clock-history me-2 text-primary-emphasis"></i>Aktivitas Login
                Terakhir</h6>
            <div class="list-group list-group-flush">
                <div class="list-group-item px-0 d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success-emphasis rounded-3 d-inline-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;"><i class="bi bi-laptop"></i></div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">Chrome di Windows <span
                                class="badge text-bg-success rounded-pill fw-normal ms-1">Sesi ini</span></div>
                        <div class="text-muted" style="font-size:.78rem;">Hari ini, 08.42</div>
                    </div>
                </div>
                <div class="list-group-item px-0 d-flex align-items-center gap-3">
                    <div class="bg-secondary-subtle text-secondary-emphasis rounded-3 d-inline-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;"><i class="bi bi-phone"></i></div>
                    <div class="flex-grow-1">
                        <div class="small fw-semibold">Safari di iPhone</div>
                        <div class="text-muted" style="font-size:.78rem;">Kemarin, 16.10</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.main>
