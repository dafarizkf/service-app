<aside class="admin-sidebar" aria-label="Menu utama">
    {{-- Brand --}}
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <span class="admin-brand-mark">
            <i class="bi bi-tools"></i>
        </span>
        <span class="admin-brand-text">{{ config('app.name', 'ServisKu') }}</span>
    </a>

    {{-- Navigation --}}
    <nav class="admin-nav">
        <div class="admin-nav-label">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            <span class="admin-nav-text">Dashboard</span>
        </a>

        <a href="{{ route('admin.services.index') }}"
           class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-check"></i>
            <span class="admin-nav-text">Manajemen Services</span>
            @isset($activeServicesCount)
                <span class="badge bg-primary-subtle text-primary admin-nav-badge">{{ $activeServicesCount }}</span>
            @endisset
        </a>

        <a href="{{ route('admin.services.index', ['status' => 'in_progress']) }}"
           class="admin-nav-link">
            <i class="bi bi-hourglass-split"></i>
            <span class="admin-nav-text">Sedang Diproses</span>
        </a>

        <div class="admin-nav-label mt-2">Operasional</div>

        <a href="#" class="admin-nav-link">
            <i class="bi bi-search"></i>
            <span class="admin-nav-text">Cek Tracking</span>
        </a>

        <a href="#" class="admin-nav-link">
            <i class="bi bi-people"></i>
            <span class="admin-nav-text">Pelanggan</span>
        </a>

        <a href="#" class="admin-nav-link">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span class="admin-nav-text">Laporan</span>
        </a>

        <div class="admin-nav-label mt-2">Sistem</div>

        <a href="#" class="admin-nav-link">
            <i class="bi bi-gear"></i>
            <span class="admin-nav-text">Pengaturan</span>
        </a>
    </nav>

    {{-- Sidebar Footer --}}
    <div class="admin-sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <span class="avatar-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </span>
            <div class="min-w-0 admin-sidebar-footer-text">
                <div class="fw-semibold small text-truncate">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="text-body-secondary text-truncate" style="font-size: 0.75rem;">
                    {{ auth()->user()->email ?? 'admin@example.com' }}
                </div>
            </div>
        </div>
    </div>
</aside>
