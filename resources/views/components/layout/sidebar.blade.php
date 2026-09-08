<div class="offcanvas-lg offcanvas-start bg-white border-end" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-body d-flex flex-column p-3" style="width: 260px">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
            <div class="d-flex align-items-center gap-2">
                {{-- Logo --}}
                <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center">
                    <img src="/images/logo/logo-kivasya-medika-icon.svg" alt="kivasya-medika"
                        style="width: 40px; height: 40px; font-size:1.1rem">
                </div>
                <div>
                    <div class="fw-bold font-heading text-primary-emphasis lh-1">
                        Klinik Sehat
                    </div>
                    <div class="fw-normal text-primary-emphasis lh-1">
                        Medika
                    </div>
                    {{-- <div class="text-muted lh-1" style="font-size: 0.7rem">
                        Sistem Administrasi
                    </div> --}}
                </div>
            </div>
            {{-- End Logo --}}

            <button type="button" class="btn-close d-lg-none" data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarOffcanvas"></button>
        </div>
        @can('admin')
            {{-- Menu --}}
            <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: 0.06em; font-size: 0.7rem">
                Menu Utama
            </div>
            <ul class="nav nav-pills flex-column gap-1 mb-4" id="mainNav">
                <x-layout.nav-link href="/dashboard" :active="request()->is('dashboard')"><i
                        class="bi bi-grid-1x2-fill"></i>Dashboard</x-layout.nav-link>
                <x-layout.nav-link href="/dashboard/user" :active="request()->is('dashboard/user*')"><i class="bi bi-people-fill"></i>Manajemen
                    User</x-layout.nav-link>
                <x-layout.nav-link href="/dashboard/dokter" :active="request()->is('dashboard/dokter*')"><i
                        class="bi bi-clipboard2-pulse-fill"></i>Manajemen
                    Dokter</x-layout.nav-link>
            </ul>
        @endcan

        @canany(['admin', 'staf admin'])
            {{-- Halaman Admin Pendaftaran --}}
            <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: 0.06em; font-size: 0.7rem">
                Halaman Pendaftaran
            </div>
            <ul class="nav nav-pills flex-column gap-1">
                <li class="nav-item">
                    <x-layout.nav-link href="/dashboard/pendaftaran" :active="request()->is('dashboard/pendaftaran')"><i
                            class="bi bi-grid-1x2-fill"></i>Dashboard</x-layout.nav-link>
                </li>
                <li class="nav-item">
                    <x-layout.nav-link href="/pendaftaran/pasien/daftar" :active="request()->is('pendaftaran/pasien/daftar')"><i
                            class="bi bi-person-plus-fill"></i>Daftarkan Pasien Baru</x-layout.nav-link>
                </li>
                <li class="nav-item">
                    <x-layout.nav-link href="/pendaftaran/kunjungan" :active="request()->is('pendaftaran/kunjungan')"><i
                            class="bi bi-calendar2-plus-fill"></i>Buat
                        Kunjungan</x-layout.nav-link>
                </li>
                <li class="nav-item">
                    <x-layout.nav-link href="/pendaftaran/kunjungan/antrian" :active="request()->is('pendaftaran/kunjungan/antrian')"><i
                            class="bi bi-list-ol"></i>Antrian Hari
                        Ini</x-layout.nav-link>
                </li>
                <li class="nav-item">
                    <x-layout.nav-link href="/pendaftaran/pasien" :active="request()->is('pendaftaran/pasien')"><i
                            class="bi bi-clock-history"></i>Riwayat
                        Pendaftaran</x-layout.nav-link>
                </li>
            </ul>
            {{-- Halaman Admin Pendaftaran --}}
        @endcanany
        {{-- Halaman Admin Pendaftaran --}}
        <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: 0.06em; font-size: 0.7rem">
            Halaman Dokter
        </div>
        <ul class="nav nav-pills flex-column mt-3 px-2">
            <li class="nav-item"><a class="nav-link" href="dashboard.html"><i
                        class="bi bi-grid-1x2 me-2"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="user-management.html"><i
                        class="bi bi-people me-2"></i>Manajemen User</a></li>
            <li class="nav-item"><a class="nav-link" href="doctor-management.html"><i
                        class="bi bi-heart-pulse me-2"></i>Manajemen Dokter</a></li>
            <li class="nav-item"><a class="nav-link" href="registrasi-pasien.html"><i
                        class="bi bi-clipboard2-pulse me-2"></i>Portal Pendaftaran</a></li>
            <li class="nav-item"><a class="nav-link active" href="portal-dokter.html"><i
                        class="bi bi-file-earmark-medical me-2"></i>Portal Dokter</a></li>
        </ul>
        {{-- End Menu --}}

        <div class="mt-auto pt-3 border-top">
            <div class="d-flex align-items-center gap-2 bg-light rounded-3 p-2 mt-3 border">
                <div class="rounded-circle bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center justify-content-center fw-semibold"
                    style="width: 34px; height: 34px; font-size: 0.75rem">
                    AS
                </div>
                <div>
                    <div class="fw-semibold small lh-1">{{ auth()->user()->name }}</div>
                    <div class="text-muted lh-1" style="font-size: 0.72rem">
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
