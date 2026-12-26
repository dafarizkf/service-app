<header class="admin-topbar">
    <div class="d-flex align-items-center gap-2 min-w-0">
        {{-- Toggle Sidebar (Desktop collapse & Mobile drawer) --}}
        <button type="button" class="btn btn-light btn-icon border" id="sidebarToggle" aria-label="Toggle menu">
            <i class="bi bi-list fs-5"></i>
        </button>

        {{-- Page Title / Breadcrumb --}}
        <div class="min-w-0 ms-1">
            <h1 class="h6 fw-semibold mb-0 text-truncate">@yield('page_title', 'Dashboard')</h1>
            @hasSection('breadcrumb')
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0 small" style="font-size: 0.75rem;">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        {{-- Quick search by service_code --}}
        <form action="{{ route('admin.services.index') }}" method="GET" class="d-none d-md-flex align-items-center">
            <div class="input-group input-group-sm" style="width: 240px;">
                <span class="input-group-text bg-light border-end-0 text-body-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control bg-light border-start-0"
                       placeholder="Cari service code..."
                       aria-label="Cari service code">
            </div>
        </form>

        {{-- Notifications Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-light btn-icon border position-relative"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                    <span class="visually-hidden">Notifikasi baru</span>
                </span>
            </button>
            <div class="dropdown-menu dropdown-menu-end shadow-sm border p-0" style="width: 290px;">
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                    <span class="fw-semibold small">Notifikasi</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill">2 baru</span>
                </div>
                <div class="list-group list-group-flush small">
                    <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action py-2">
                        <div class="fw-medium">Servis baru masuk</div>
                        <div class="text-body-secondary">Kode <span class="font-monospace">SRV-261226-X9A2K</span> menunggu cek.</div>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="list-group-item list-group-item-action py-2">
                        <div class="fw-medium">Status selesai</div>
                        <div class="text-body-secondary">Unit siap diambil oleh pelanggan.</div>
                    </a>
                </div>
            </div>
        </div>

        {{-- User Profile Dropdown --}}
        <div class="dropdown">
            <button class="btn btn-light border d-flex align-items-center gap-2 py-1 px-2"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="avatar-sm" style="width: 28px; height: 28px; font-size: 0.72rem;">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </span>
                <span class="d-none d-sm-inline small fw-medium">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
                <i class="bi bi-chevron-down small text-body-secondary d-none d-sm-inline"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                <li>
                    <span class="dropdown-item-text small text-body-secondary">
                        Masuk sebagai <strong class="text-body">{{ auth()->user()->email ?? 'admin@example.com' }}</strong>
                    </span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item small" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                <li><a class="dropdown-item small" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
