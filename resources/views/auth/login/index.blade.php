<x-auth.layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="row g-0 flex-grow-1">
        {{-- KIRI: Ilustrasi --}}
        @include('auth.login.sidepanel')
        {{-- Kanan --}}
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-lg-5">
            <div class="d-flex align-items-center justify-content-center p-4 p-md-0" style="flex:1; max-width:520px;">
                <div class="w-100" style="max-width:360px;">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center"
                            style="width:36px;height:36px;font-size:1rem;">
                            <img src="/images/logo/logo-kivasya-medika-icon.svg" alt="kivasya-medika"
                                style="width: 40px; height: 40px; font-size:1.1rem">
                        </div>
                        <div>
                            <div class="fw-bold font-heading lh-1">Klinik Sehat</div>
                            <div class="fw-normal text-primary-emphasis lh-1">
                                Medika
                            </div>
                            {{-- <div class="opacity-75 lh-1" style="font-size:.72rem;">Sistem Administrasi</div> --}}
                        </div>
                    </div>
                    <div class="text-primary-emphasis fw-semibold text-uppercase small" style="letter-spacing:.04em;">
                        Selamat datang kembali</div>
                    <div class="fw-bold font-heading fs-3 mt-1">Masuk ke akun Anda</div>
                    <div class="text-muted small mt-1 mb-4">Masukkan akun Anda untuk mengakses dashboard.
                    </div>

                    <form action="" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label for="login" class="form-label small fw-medium">Username, Email atau NIP</label>
                            <div class="position-relative">
                                <input type="text" id="login" name="login"
                                    class="form-control border-2 @error('login') is-invalid @enderror"
                                    placeholder="Masukan Username, Email atau NIP">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label small fw-medium">Password</label>
                            <div class="position-relative">
                                <input type="password" name="password"
                                    class="form-control border-2 password-input @error('password') is-invalid @enderror"
                                    placeholder="Masukan Password">
                                <i class="bi bi-eye-fill position-absolute top-50 end-0 translate-middle-y me-3 toggle-password"
                                    role="button"></i>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat
                                    saya</label>
                            </div>
                            {{-- <a href="#" class="link-primary small text-decoration-none">Lupa kata sandi?</a> --}}
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Masuk</button>
                    </form>
                    {{-- <div class="text-center mt-4 small text-muted">
                        Butuh akun? <a href="#" class="link-primary text-decoration-none">Hubungi
                            administrator</a>
                    </div> --}}

                </div>
            </div>
        </div>
    </div>

</x-auth.layout>
