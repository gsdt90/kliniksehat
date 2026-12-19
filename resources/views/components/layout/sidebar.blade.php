<div class="offcanvas-lg offcanvas-start bg-white border-end" tabindex="-1" id="sidebarOffcanvas">
    <div class="offcanvas-body d-flex flex-column p-3" style="width:260px;">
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

        {{-- Menu --}}
        @canany(['admin', 'staf admin'])
            <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: 0.06em; font-size: 0.7rem">
                Menu Utama
            </div>
            <ul class="nav nav-pills flex-column gap-1 mb-4" id="mainNav">
                <x-layout.nav-link href="/dashboard" :active="request()->is('dashboard')"><i
                        class="bi bi-grid-1x2-fill"></i>Dashboard</x-layout.nav-link>
                @can('admin')
                    <x-layout.nav-link href="/manajemen/user" :active="request()->is('manajemen/user*')"><i class="bi bi-people-fill"></i>Manajemen
                        User</x-layout.nav-link>
                    <x-layout.nav-link href="/manajemen/dokter" :active="request()->is('manajemen/dokter*')"><i
                            class="bi bi-clipboard2-pulse-fill"></i>Manajemen
                        Dokter</x-layout.nav-link>
                @endcan
            </ul>
            {{-- Menu --}}

            {{-- Halaman Admin Pendaftaran --}}
            <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: 0.06em; font-size: 0.7rem">
                Menu Pendaftaran
            </div>
            <ul class="nav nav-pills flex-column gap-1" id="mainNav">
                <x-layout.nav-link href="/pendaftaran/pasien/daftar" :active="request()->is('pendaftaran/pasien/daftar')"><i
                        class="bi bi-person-plus-fill"></i>Daftarkan Pasien Baru</x-layout.nav-link>
                <x-layout.nav-link href="/pendaftaran/pasien" :active="request()->is('pendaftaran/pasien')"><i class="bi bi-clock-history"></i>Riwayat
                    Pendaftaran</x-layout.nav-link>
                <x-layout.nav-link href="/pendaftaran/appointment" :active="request()->is('pendaftaran/appointment')"><i
                        class="bi bi-calendar2-plus-fill"></i>Buat
                    Kunjungan</x-layout.nav-link>
                <x-layout.nav-link href="/pendaftaran/appointment/antrian" :active="request()->is('pendaftaran/appointment/antrian')"><i
                        class="bi bi-list-ol"></i>Antrian Hari
                    Ini</x-layout.nav-link>
            </ul>
        @endcanany
        {{-- Halaman Admin Pendaftaran --}}

        {{-- Halaman Dokter --}}
        @can('dokter')
            <div class="text-uppercase text-muted fw-semibold mb-2 px-2" style="letter-spacing: .06em; font-size: .7rem;">
                Menu
                Saya</div>
            <ul class="nav nav-pills flex-column gap-1">
                <x-layout.nav-link href="/dokter/dashboard" :active="request()->is('dokter/dashboard')"><i
                        class="bi bi-grid-1x2-fill"></i>Dashboard</x-layout.nav-link>
                <x-layout.nav-link href="/pasien/antrean/hari-ini" :active="request()->is('pasien/antrean/hari-ini')"><i class="bi bi-people-fill"></i>Pasien
                    Hari
                    Ini</x-layout.nav-link>
            </ul>
        @endcan
        @canany(['dokter', 'admin', 'staf admin'])
            <ul class="nav nav-pills flex-column gap-1">
                <x-layout.nav-link href="/pasien/rekammedis" :active="request()->is('pasien/rekammedis*')"><i
                        class="bi bi-file-earmark-medical-fill"></i>Rekam
                    Medis</x-layout.nav-link>
            </ul>
        @endcanany
        {{-- Akhir Halaman Dokter --}}

        <div class="text-uppercase text-muted fw-semibold my-2 px-2 pt-2"
            style="letter-spacing: 0.06em; font-size: 0.7rem">
            Lainnya
        </div>
        <ul class="nav nav-pills flex-column gap-1">
            @can('dokter')
                <x-layout.nav-link href="/dokter/schedules" :active="request()->is('dokter/schedules')"><i
                        class="bi bi-calendar2-week-fill"></i>Jadwal
                    Saya</x-layout.nav-link>
            @endcan
            <x-layout.nav-link href="/profile/{{ auth()->user()->username }}" :active="request()->is('profile*')"><i
                    class="bi bi-person"></i>Profil
                Saya</x-layout.nav-link>
            {{-- <x-layout.nav-link href="" :active="request()->is('')"><i
                    class="bi bi-gear"></i>Pengaturan</x-layout.nav-link> --}}
        </ul>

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
