<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel') &mdash; {{ config('app.name', 'ServisKu') }}</title>

    {{-- Google Font: Inter (opsional, ringan) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 & Bootstrap Icons (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Custom Admin Theme (Ringan, tanpa jQuery) --}}
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Overlay backdrop untuk mobile --}}
        <div class="admin-backdrop" id="sidebarBackdrop"></div>

        {{-- Konten Utama --}}
        <div class="admin-main">
            {{-- Topbar --}}
            @include('admin.partials.topbar')

            {{-- Isi Halaman --}}
            <main class="admin-content">
                {{-- Flash Alert Messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <div class="fw-semibold mb-1">
                            <i class="bi bi-exclamation-circle-fill me-1"></i>
                            Periksa kembali input Anda:
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="admin-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'ServisKu') }}. All rights reserved.</span>
                <span class="text-body-secondary">Laravel Admin &middot; Bootstrap 5.3</span>
            </footer>
        </div>
    </div>

    {{-- Reusable Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="stat-icon bg-danger-subtle text-danger mx-auto mb-3">
                        <i class="bi bi-trash3"></i>
                    </div>
                    <h5 class="fw-semibold mb-1" id="deleteConfirmTitle">Hapus Data?</h5>
                    <p class="text-body-secondary small mb-4">
                        Yakin ingin menghapus <strong id="deleteConfirmLabel">data ini</strong>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                    <form id="deleteConfirmForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-3">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap 5.3 Bundle JS & Custom Admin JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>

    @stack('scripts')
</body>
</html>
