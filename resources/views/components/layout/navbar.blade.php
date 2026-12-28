<nav class="navbar bg-white border-bottom rounded-2 shadow-sm px-3 mb-4">
    <button class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
        <i class="bi bi-list"></i>
    </button>

    {{-- Search --}}
    <form action="" style="max-width: 520px">
        {{-- <div class="input-group d-none d-md-flex ms-2" style="max-width: 480px">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" name="search" id="search" class="form-control border-start-0 ps-0"
                @if (request('search')) value="{{ request('search') }}" @endif
                placeholder="Cari pasien, dokter, atau user..." />
        </div> --}}
        <div class="input-group d-none d-md-flex ms-2">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="search" name="search" class="form-control"
                @if (request('search')) value="{{ request('search') }}" @endif
                placeholder="Cari pasien, dokter, atau user...">
            <button type="submit" class="btn btn-primary px-4" id="searchBtn">Cari</button>
        </div>
    </form>

    {{-- Dropdown Menu --}}
    <div class="ms-auto d-flex align-items-center gap-2">
        <div class="dropdown">
            <button class="btn btn-light d-flex align-items-center gap-2 dropdown-toggle" type="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->firstName }}+{{ auth()->user()->lastName }}&background=3e6b67&color=e3f0ee&rounded=true&bold=true"
                    width="34px" height="34px" class="rounded-circle">
                <span class="d-none d-sm-inline text-start">
                    <span class="d-block fw-semibold small lh-1">{{ auth()->user()->name }}</span>
                    <span class="d-block text-muted lh-1"
                        style="font-size: 0.72rem">{{ auth()->user()->role->name }}</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="min-width: 240px">
                <li>
                    <div class="d-flex align-items-center gap-2 px-2 py-2">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->firstName }}+{{ auth()->user()->lastName }}&background=3e6b67&color=e3f0ee&rounded=true&bold=true"
                            width="34px" height="34px" class="rounded-circle">
                        <div>
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem">
                                {{ auth()->user()->email }}
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li class="px-3 py-2 d-flex align-items-center gap-2 text-muted" style="font-size: 0.82rem">
                    <i class="bi bi-person-badge"></i> Role:
                    <span
                        class="badge text-bg-{{ auth()->user()->role->colors }} rounded-pill">{{ auth()->user()->role->name }}</span>
                </li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li>
                    <a class="dropdown-item rounded-3 d-flex align-items-center gap-2"
                        href="/profile/{{ auth()->user()->username }}"><i class="bi bi-person"></i> Profil Saya</a>
                </li>
                {{-- <li>
                    <a class="dropdown-item rounded-3 d-flex align-items-center gap-2" href="#"><i
                            class="bi bi-gear"></i> Pengaturan</a>
                </li> --}}
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li>
                    <form action="/auth/logout" method="post">
                        @csrf
                        <button class="dropdown-item rounded-3 d-flex align-items-center gap-2">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
